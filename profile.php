<?php
include 'auth.php';
include 'header.php';
include 'koneksi.php';

$curr_user = $_SESSION['username'] ?? 'admin'; // Fallback if session username not set (should set it in login)

// Fetch current data
$query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$curr_user' OR id=1 LIMIT 1"); // Simplification for single admin
$admin = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $new_username = $_POST['username'];
    $new_password = $_POST['password'];
    $curr_password = $_POST['curr_password'];

    // Verify current password
    if (password_verify($curr_password, $admin['password'])) {
        $update_query = "UPDATE admin SET username='$new_username'";
        
        // Only update password if filled
        if (!empty($new_password)) {
            $hashed_pass = password_hash($new_password, PASSWORD_DEFAULT);
            $update_query .= ", password='$hashed_pass'";
        }
        
        $update_query .= " WHERE id=" . $admin['id'];
        
        if (mysqli_query($conn, $update_query)) {
            echo "<script>alert('Profil berhasil diperbarui!'); window.location='profile.php';</script>";
            // Update session username if changed
            $_SESSION['username'] = $new_username;
        } else {
            echo "<script>alert('Gagal update: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Password saat ini salah!');</script>";
    }
}
?>

<div class="container" style="margin-top: 2rem;">
    <div class="diagnosis-card" style="max-width: 600px; margin: 0 auto;">
        <h2 class="text-center" style="margin-bottom: 2rem;">Edit Profil Admin</h2>
        
        <form action="" method="POST">
            <div style="margin-bottom: 15px;">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo $admin['username']; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" required>
            </div>
            
            <div style="margin-bottom: 15px;">
                <label>Password Baru (Kosongkan jika tidak ubah)</label>
                <input type="password" name="password" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>

            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

            <div style="margin-bottom: 20px;">
                <label style="color: var(--accent-color);">Password Saat Ini (Konfirmasi)</label>
                <input type="password" name="curr_password" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" required>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" name="update" class="btn-primary" style="flex: 1;">Simpan Perubahan</button>
                <a href="admin.php" class="btn-primary" style="flex: 1; background-color: var(--text-muted); text-align: center;">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
