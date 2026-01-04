<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Diagnosa Penyakit Kulit</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">
                    <i class="fas fa-stethoscope"></i> FaceExpert
                </a>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="diagnosa.php">Diagnosis</a>
                    <a href="riwayat.php">History</a>
                    <?php 
                    if (session_status() === PHP_SESSION_NONE) session_start();
                    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                        <div class="dropdown" style="margin-left: 20px;">
                            <a href="#" class="btn-primary" style="padding: 10px 20px;">
                                <i class="fas fa-user-circle"></i> <span class="admin-label">Menu Admin</span> <i class="fas fa-caret-down"></i>
                            </a>
                            <div class="dropdown-content">
                                <a href="admin.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                                <a href="profile.php"><i class="fas fa-user-edit"></i> Edit Profil</a>
                                <a href="tentang.php"><i class="fas fa-info-circle"></i> Tentang</a>
                                <a href="logout.php" style="color: red;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="tentang.php" style="margin-left: 10px;">Tentang</a>
                        <a href="login.php" class="btn-primary" style="margin-left: 20px; padding: 5px 15px; font-size: 0.9rem;">Admin Login</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>
    <main class="container">
