<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['last_activity'] = time(); // Init timeout
            header("Location: admin.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SkinExpert</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body style="display: flex; align-items: center; justify-content: center; background-color: #e0f2f1;">

    <div class="container" style="max-width: 400px;">
        <div class="diagnosis-card" style="padding: 3rem 2rem;">
            <h2 class="text-center" style="margin-bottom: 2rem; color: var(--primary-color);">Admin Login</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger text-center">Username atau Password salah!</div>
            <?php endif; ?>
            
            <?php if (isset($_GET['timeout'])): ?>
                <div class="alert alert-warning text-center">Sesi Anda telah habis. Silahkan login kembali.</div>
            <?php endif; ?>

            <form action="" method="POST">
                <div style="margin-bottom: 15px;">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" required>
                </div>
                <div style="margin-bottom: 20px;">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" required>
                </div>
                <button type="submit" name="login" class="btn-primary" style="width: 100%;">Login</button>
            </form>
            <div class="text-center" style="margin-top: 15px;">
                <a href="index.php" style="color: var(--text-muted); text-decoration: none;">Kembali ke Beranda</a>
            </div>
        </div>
    </div>

</body>
</html>
