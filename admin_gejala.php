<?php
include 'auth.php';
include 'header.php';
include 'koneksi.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM gejala WHERE id=$id");
    echo "<script>alert('Data berhasil dihapus'); window.location='admin_gejala.php';</script>";
}

// Handle Add/Edit
$edit_mode = false;
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM gejala WHERE id=$id"));
}

if (isset($_POST['submit'])) {
    $kode = $_POST['kode_gejala'];
    $nama = $_POST['nama_gejala'];

    if ($edit_mode) {
        $id = $_POST['id'];
        $query = "UPDATE gejala SET kode_gejala='$kode', nama_gejala='$nama' WHERE id=$id";
    } else {
        $query = "INSERT INTO gejala (kode_gejala, nama_gejala) VALUES ('$kode', '$nama')";
    }
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil disimpan'); window.location='admin_gejala.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<div class="container" style="margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Kelola Gejala</h1>
        <a href="admin.php" class="btn-primary" style="background-color: var(--text-muted);">Kembali ke Dashboard</a>
    </div>

    <!-- Form Section -->
    <div class="diagnosis-card" style="margin-bottom: 2rem;">
        <h3><?php echo $edit_mode ? "Edit Gejala" : "Tambah Gejala Baru"; ?></h3>
        <form action="" method="POST" style="margin-top: 15px;">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
            <?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 3fr; gap: 20px;">
                <div>
                    <label>Kode Gejala</label>
                    <input type="text" name="kode_gejala" class="form-control" required value="<?php echo $edit_mode ? $edit_data['kode_gejala'] : ''; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 10px;">
                </div>
                <div>
                    <label>Nama Gejala</label>
                    <input type="text" name="nama_gejala" class="form-control" required value="<?php echo $edit_mode ? $edit_data['nama_gejala'] : ''; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 10px;">
                </div>
            </div>

            <button type="submit" name="submit" class="btn-primary" style="display: block; margin-top: 10px;"><?php echo $edit_mode ? "Simpan Perubahan" : "Tambah Data"; ?></button>
            <?php if ($edit_mode): ?>
                <a href="admin_gejala.php" style="display: inline-block; margin-top: 10px; color: var(--accent-color);">Batal Edit</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Table Section -->
    <div class="diagnosis-card">
        <h3>Daftar Gejala</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background: #f4f7f6; text-align: left;">
                    <th style="padding: 10px;">Kode</th>
                    <th style="padding: 10px;">Nama Gejala</th>
                    <th style="padding: 10px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM gejala ORDER BY kode_gejala ASC");
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 10px;"><?php echo $row['kode_gejala']; ?></td>
                        <td style="padding: 10px;"><?php echo $row['nama_gejala']; ?></td>
                        <td style="padding: 10px;">
                            <a href="admin_gejala.php?edit=<?php echo $row['id']; ?>" style="color: blue; margin-right: 10px;">Edit</a>
                            <a href="admin_gejala.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus? Seluruh aturan terkait gejala ini juga akan terhapus.');" style="color: red;">Hapus</a>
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
