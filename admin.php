<?php
include 'auth.php';
include 'header.php';
include 'functions.php';

// Fetch stats
$count_penyakit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM penyakit"))['total'];
$count_gejala = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM gejala"))['total'];
$count_aturan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM aturan"))['total'];
//$count_riwayat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM riwayat"))['total'];
// Riwayat table doesn't have data yet mostly, but let's query it.
$riwayat_query = mysqli_query($conn, "SELECT * FROM riwayat ORDER BY tanggal DESC LIMIT 10");
?>

<div class="container" style="margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Admin Dashboard</h1>
    </div>

    <!-- Quick Action Menu -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 2rem;">
        <a href="admin_penyakit.php" class="diagnosis-card text-center" style="text-decoration: none; color: inherit; transition: transform 0.2s; cursor: pointer;">
            <i class="fas fa-virus" style="font-size: 2rem; color: var(--primary-color); margin-bottom: 10px;"></i>
            <h3>Kelola Penyakit</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Tambah/Edit Data Penyakit</p>
        </a>
        <a href="admin_gejala.php" class="diagnosis-card text-center" style="text-decoration: none; color: inherit; transition: transform 0.2s; cursor: pointer;">
            <i class="fas fa-search" style="font-size: 2rem; color: var(--primary-color); margin-bottom: 10px;"></i>
            <h3>Kelola Gejala</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Tambah/Edit Data Gejala</p>
        </a>
        <a href="admin_aturan.php" class="diagnosis-card text-center" style="text-decoration: none; color: inherit; transition: transform 0.2s; cursor: pointer;">
            <i class="fas fa-cogs" style="font-size: 2rem; color: var(--primary-color); margin-bottom: 10px;"></i>
            <h3>Kelola Aturan</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Setting MB & MD Rules</p>
        </a>
    </div>

    <!-- Stats Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 3rem;">
        <div class="diagnosis-card text-center">
            <h3>Total Penyakit</h3>
            <div class="result-score" style="font-size: 2.5rem;"><?php echo $count_penyakit; ?></div>
        </div>
        <div class="diagnosis-card text-center">
            <h3>Total Gejala</h3>
            <div class="result-score" style="font-size: 2.5rem;"><?php echo $count_gejala; ?></div>
        </div>
        <div class="diagnosis-card text-center">
            <h3>Total Aturan</h3>
            <div class="result-score" style="font-size: 2.5rem;"><?php echo $count_aturan; ?></div>
        </div>
    </div>

    <!-- Riwayat Section -->
    <div class="diagnosis-card">
        <h3>Riwayat Diagnosa Terbaru</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background: #f4f7f6; text-align: left;">
                    <th style="padding: 10px;">ID</th>
                    <th style="padding: 10px;">Tanggal</th>
                    <th style="padding: 10px;">Nama</th>
                    <th style="padding: 10px;">Hasil</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($riwayat_query) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($riwayat_query)): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 10px;">#<?php echo $row['id']; ?></td>
                        <td style="padding: 10px;"><?php echo $row['tanggal']; ?></td>
                        <td style="padding: 10px;"><?php echo htmlspecialchars($row['nama_pengunjung']); ?></td>
                        <td style="padding: 10px;"><?php echo $row['hasil_json']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="padding: 20px; text-align: center;">Belum ada data riwayat.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div style="height: 50px;"></div>

<?php include 'footer.php'; ?>
