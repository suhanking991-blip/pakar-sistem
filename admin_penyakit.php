<?php
include 'auth.php';
include 'header.php';
include 'koneksi.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM penyakit WHERE id=$id");
    echo "<script>alert('Data berhasil dihapus'); window.location='admin_penyakit.php';</script>";
}

// Handle Add/Edit
$edit_mode = false;
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM penyakit WHERE id=$id"));
}

if (isset($_POST['submit'])) {
    $kode = $_POST['kode_penyakit'];
    $nama = $_POST['nama_penyakit'];
    $desc = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $solusi = mysqli_real_escape_string($conn, $_POST['solusi']);
    
    // Image Upload
    $gambar = $edit_mode ? $edit_data['gambar'] : '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "img/";
        if (!file_exists($target_dir)) mkdir($target_dir);
        $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
        $gambar = basename($_FILES["gambar"]["name"]);
    }

    if ($edit_mode) {
        $id = $_POST['id'];
        $query = "UPDATE penyakit SET kode_penyakit='$kode', nama_penyakit='$nama', deskripsi='$desc', solusi='$solusi', gambar='$gambar' WHERE id=$id";
    } else {
        $query = "INSERT INTO penyakit (kode_penyakit, nama_penyakit, deskripsi, solusi, gambar) VALUES ('$kode', '$nama', '$desc', '$solusi', '$gambar')";
    }
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil disimpan'); window.location='admin_penyakit.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<div class="container" style="margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Kelola Penyakit</h1>
        <a href="admin.php" class="btn-primary" style="background-color: var(--text-muted);">Kembali ke Dashboard</a>
    </div>

    <!-- Form Section -->
    <div class="diagnosis-card" style="margin-bottom: 2rem;">
        <h3><?php echo $edit_mode ? "Edit Penyakit" : "Tambah Penyakit Baru"; ?></h3>
        <form action="" method="POST" enctype="multipart/form-data" style="margin-top: 15px;">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
            <?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px;">
                <div>
                    <label>Kode Penyakit</label>
                    <input type="text" name="kode_penyakit" class="form-control" required value="<?php echo $edit_mode ? $edit_data['kode_penyakit'] : ''; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 10px;">
                </div>
                <div>
                    <label>Nama Penyakit</label>
                    <input type="text" name="nama_penyakit" class="form-control" required value="<?php echo $edit_mode ? $edit_data['nama_penyakit'] : ''; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 10px;">
                </div>
            </div>

            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 10px;"><?php echo $edit_mode ? $edit_data['deskripsi'] : ''; ?></textarea>

            <label>Solusi</label>
            <textarea name="solusi" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 10px;"><?php echo $edit_mode ? $edit_data['solusi'] : ''; ?></textarea>

            <label>Gambar (Optional)</label>
            <input type="file" name="gambar" style="margin-bottom: 15px;">
            <?php if ($edit_mode && $edit_data['gambar']): ?>
                <br><small>Gambar saat ini: <?php echo $edit_data['gambar']; ?></small>
            <?php endif; ?>

            <button type="submit" name="submit" class="btn-primary" style="display: block; margin-top: 10px;"><?php echo $edit_mode ? "Simpan Perubahan" : "Tambah Data"; ?></button>
            <?php if ($edit_mode): ?>
                <a href="admin_penyakit.php" style="display: inline-block; margin-top: 10px; color: var(--accent-color);">Batal Edit</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Table Section -->
    <div class="diagnosis-card">
        <h3>Daftar Penyakit</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background: #f4f7f6; text-align: left;">
                    <th style="padding: 10px;">Kode</th>
                    <th style="padding: 10px;">Nama Penyakit</th>
                    <th style="padding: 10px; width: 30%;">Deskripsi</th>
                    <th style="padding: 10px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM penyakit ORDER BY kode_penyakit ASC");
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 10px;"><?php echo $row['kode_penyakit']; ?></td>
                        <td style="padding: 10px;"><?php echo $row['nama_penyakit']; ?></td>
                        <td style="padding: 10px; font-size: 0.9rem;"><?php echo substr($row['deskripsi'], 0, 100); ?>...</td>
                        <td style="padding: 10px;">
                            <a href="admin_penyakit.php?edit=<?php echo $row['id']; ?>" style="color: blue; margin-right: 10px;">Edit</a>
                            <a href="admin_penyakit.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus? Selekuruh aturan terkait penyakit ini juga akan terhapus.');" style="color: red;">Hapus</a>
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
