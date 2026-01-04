<?php include 'header.php'; include 'functions.php'; ?>

<div class="container" style="margin-top: 2rem;">
    <div class="hero" style="padding: 2rem 0; margin-bottom: 2rem;">
        <h1>Riwayat Diagnosa Terkini</h1>
        <p>Daftar pengunjung yang baru saja melakukan pengecekan kesehatan kulit.</p>
    </div>

    <div class="diagnosis-card">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f4f7f6; text-align: left;">
                    <th style="padding: 15px;">Tanggal</th>
                    <th style="padding: 15px;">Nama (Inisial/Guest)</th>
                    <th style="padding: 15px;">Hasil Diagnosa</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Logic to display latest history
                // Note: ideally we check if table exists and has data.
                $query = "SELECT * FROM riwayat ORDER BY tanggal DESC LIMIT 10";
                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 15px;"><?php echo date('d M Y, H:i', strtotime($row['tanggal'])); ?></td>
                            <td style="padding: 15px;"><?php echo htmlspecialchars($row['nama_pengunjung']) ?: 'Guest'; ?></td>
                            <td style="padding: 15px;"><?php echo $row['hasil_json']; ?></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='3' style='padding:20px; text-align:center;'>Belum ada data riwayat.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<br><br>

<?php include 'footer.php'; ?>
