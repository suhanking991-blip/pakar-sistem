<?php
include 'auth.php';
include 'header.php';
include 'koneksi.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM aturan WHERE id=$id");
    echo "<script>alert('Data berhasil dihapus'); window.location='admin_aturan.php';</script>";
}

// Handle Add/Edit
$edit_mode = false;
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM aturan WHERE id=$id"));
}

if (isset($_POST['submit'])) {
    $penyakit = $_POST['id_penyakit'];
    $gejala = $_POST['id_gejala'];
    $mb = $_POST['mb'];
    $md = $_POST['md'];

    if ($edit_mode) {
        $id = $_POST['id'];
        $query = "UPDATE aturan SET id_penyakit='$penyakit', id_gejala='$gejala', mb='$mb', md='$md' WHERE id=$id";
    } else {
        $query = "INSERT INTO aturan (id_penyakit, id_gejala, mb, md) VALUES ('$penyakit', '$gejala', '$mb', '$md')";
    }
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil disimpan'); window.location='admin_aturan.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<div class="container" style="margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Kelola Aturan (Rule Base)</h1>
        <a href="admin.php" class="btn-primary" style="background-color: var(--text-muted);">Kembali ke Dashboard</a>
    </div>

    <!-- Form Section -->
    <div class="diagnosis-card" style="margin-bottom: 2rem;">
        <h3><?php echo $edit_mode ? "Edit Aturan" : "Tambah Aturan Baru"; ?></h3>
        <form action="" method="POST" style="margin-top: 15px;">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
            <?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 10px;">
                <div>
                    <label>Penyakit</label>
                    <select name="id_penyakit" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" required>
                        <option value="">-- Pilih Penyakit --</option>
                        <?php
                        $p_res = mysqli_query($conn, "SELECT * FROM penyakit ORDER BY nama_penyakit ASC");
                        while ($p = mysqli_fetch_assoc($p_res)) {
                            $selected = ($edit_mode && $edit_data['id_penyakit'] == $p['id']) ? "selected" : "";
                            echo "<option value='".$p['id']."' $selected>".$p['kode_penyakit']." - ".$p['nama_penyakit']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label>Gejala</label>
                    <select name="id_gejala" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" required>
                        <option value="">-- Pilih Gejala --</option>
                        <?php
                        $g_res = mysqli_query($conn, "SELECT * FROM gejala ORDER BY nama_gejala ASC");
                        while ($g = mysqli_fetch_assoc($g_res)) {
                            $selected = ($edit_mode && $edit_data['id_gejala'] == $g['id']) ? "selected" : "";
                            echo "<option value='".$g['id']."' $selected>".$g['kode_gejala']." - ".$g['nama_gejala']."</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 10px;">
                <div>
                    <label>MB (Measure of Belief) [0-1]</label>
                    <input type="number" step="0.1" min="0" max="1" name="mb" class="form-control" required value="<?php echo $edit_mode ? $edit_data['mb'] : '0.8'; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <small style="color: #666;">Seberapa yakin pakar bahwa gejala ini menyebabkan penyakit tersebut?</small>
                </div>
                <div>
                    <label>MD (Measure of Disbelief) [0-1]</label>
                    <input type="number" step="0.1" min="0" max="1" name="md" class="form-control" required value="<?php echo $edit_mode ? $edit_data['md'] : '0.2'; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <small style="color: #666;">Seberapa ragu pakar?</small>
                </div>
            </div>

            <button type="submit" name="submit" class="btn-primary" style="display: block; margin-top: 10px;"><?php echo $edit_mode ? "Simpan Perubahan" : "Tambah Data"; ?></button>
            <?php if ($edit_mode): ?>
                <a href="admin_aturan.php" style="display: inline-block; margin-top: 10px; color: var(--accent-color);">Batal Edit</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Table Section -->
    <div class="diagnosis-card">
        <h3>Daftar Aturan</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background: #f4f7f6; text-align: left;">
                    <th style="padding: 10px;">Penyakit</th>
                    <th style="padding: 10px;">Gejala</th>
                    <th style="padding: 10px;">MB</th>
                    <th style="padding: 10px;">MD</th>
                    <th style="padding: 10px;">CF (MB-MD)</th>
                    <th style="padding: 10px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT aturan.*, penyakit.nama_penyakit, penyakit.kode_penyakit, gejala.nama_gejala, gejala.kode_gejala 
                          FROM aturan 
                          JOIN penyakit ON aturan.id_penyakit = penyakit.id 
                          JOIN gejala ON aturan.id_gejala = gejala.id 
                          ORDER BY penyakit.kode_penyakit ASC, gejala.kode_gejala ASC";
                
                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 10px;"><b><?php echo $row['kode_penyakit']; ?></b> - <?php echo $row['nama_penyakit']; ?></td>
                        <td style="padding: 10px;"><b><?php echo $row['kode_gejala']; ?></b> - <?php echo $row['nama_gejala']; ?></td>
                        <td style="padding: 10px;"><?php echo $row['mb']; ?></td>
                        <td style="padding: 10px;"><?php echo $row['md']; ?></td>
                        <td style="padding: 10px; font-weight: bold;"><?php echo number_format($row['mb'] - $row['md'], 2); ?></td>
                        <td style="padding: 10px;">
                            <a href="admin_aturan.php?edit=<?php echo $row['id']; ?>" style="color: blue; margin-right: 10px;">Edit</a>
                            <a href="admin_aturan.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?');" style="color: red;">Hapus</a>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'footer.php'; ?>
