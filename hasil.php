<?php include 'header.php'; include 'functions.php'; ?>

<div class="container" style="margin-top: 2rem;">
    <?php
    if (isset($_POST['submit_diagnosa'])) {
        $gejala_selected = isset($_POST['gejala']) ? $_POST['gejala'] : [];

        if (empty($gejala_selected)) {
            echo "<div class='alert alert-danger text-center'>Anda belum memilih gejala apapun. Silahkan kembali dan pilih gejala.</div>";
            echo "<div class='text-center'><a href='diagnosa.php' class='btn-primary'>Kembali</a></div>";
        } else {
            // --- ALGORITMA CERTAINTY FACTOR ---

            // 1. Ambil semua aturan yang berkaitan dengan gejala yang dipilih
            // Structure: [id_penyakit => [CF1, CF2, ...]]
            $penyakit_cf = [];
            $penyakit_details = [];

            // Convert array to comma separated string for SQL IN clause
            $ids = implode(',', array_map('intval', $gejala_selected));
            
            // Query rule
            // Kita asumsi user CF = 1 (Pasti Mengalami)
            // Maka CF(H,E) = CF(Pakar) = MB - MD
            $sql = "SELECT aturan.id_penyakit, aturan.mb, aturan.md, penyakit.kode_penyakit, penyakit.nama_penyakit, penyakit.solusi, penyakit.gambar, penyakit.deskripsi 
                    FROM aturan 
                    JOIN penyakit ON aturan.id_penyakit = penyakit.id 
                    WHERE aturan.id_gejala IN ($ids)
                    ORDER BY aturan.id_penyakit";
            
            $result = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
                $pid = $row['id_penyakit'];
                $mb = $row['mb'];
                $md = $row['md'];
                
                // Menghitung CF tunggal untuk aturan ini
                $cf = $mb - $md;
                
                // Simpan CF di array grouping by penyakit
                $penyakit_cf[$pid][] = $cf;

                // Simpan info penyakit biar tidak query ulang
                if (!isset($penyakit_details[$pid])) {
                    $penyakit_details[$pid] = [
                        'nama' => $row['nama_penyakit'],
                        'kode' => $row['kode_penyakit'],
                        'solusi' => $row['solusi'],
                        'deskripsi' => $row['deskripsi'],
                        'gambar' => $row['gambar']
                    ];
                }
            }

            // 2. Hitung CF Combine untuk setiap penyakit
            // Rumus: CFcombine = CFold + CFnew * (1 - CFold)
            $final_results = [];

            foreach ($penyakit_cf as $pid => $cfs) {
                $cf_old = 0;
                foreach ($cfs as $cf) {
                    if ($cf_old == 0) {
                        $cf_old = $cf;
                    } else {
                        $cf_old = $cf_old + $cf * (1 - $cf_old);
                    }
                }
                $final_results[$pid] = $cf_old;
            }

            // 3. Urutkan dari nilai tertinggi
            arsort($final_results); // Sort associative arrays in descending order, according to the value

            if (empty($final_results)) {
                echo "<div class='alert alert-danger text-center'>Tidak ada penyakit yang cocok dengan kombinasi gejala tersebut.</div>";
            } else {
                // Ambil penyakit dengan nilai tertinggi
                $top_disease_id = array_key_first($final_results);
                $top_score = $final_results[$top_disease_id];
                $top_percentage = number_format($top_score * 100, 2);
                $top_disease = $penyakit_details[$top_disease_id];

                // Simpan ke database riwayat
                $nama_pengunjung = isset($_POST['nama']) ? mysqli_real_escape_string($conn, $_POST['nama']) : "Guest";
                $hasil_log = $top_disease['nama'] . " (" . $top_percentage . "%)";
                
                // Pastikan tabel riwayat ada atau ignore error jika belum sync
                $insert_query = "INSERT INTO riwayat (nama_pengunjung, hasil_json) VALUES ('$nama_pengunjung', '$hasil_log')";
                mysqli_query($conn, $insert_query);
                ?>

                <div class="result-card">
                    <h2>Hasil Diagnosa</h2>
                    <p>Berdasarkan gejala yang Anda pilih, sistem mendeteksi kemungkinan terbesar Anda mengalami:</p>
                    
                    <div class="result-score"><?php echo $top_percentage; ?>%</div>
                    <h3><?php echo $top_disease['nama']; ?> (<?php echo $top_disease['kode']; ?>)</h3>
                    
                    <?php if (!empty($top_disease['gambar']) && file_exists("img/" . $top_disease['gambar'])): ?>
                        <img src="img/<?php echo $top_disease['gambar']; ?>" alt="<?php echo $top_disease['nama']; ?>" class="disease-img">
                    <?php endif; ?>

                    <div class="text-left" style="margin-top: 20px; text-align: left;">
                        <p><strong>Deskripsi:</strong><br> <?php echo $top_disease['deskripsi']; ?></p>
                    </div>

                    <div class="solution-box">
                        <h4><i class="fas fa-medkit"></i> Solusi & Pencegahan:</h4>
                        <p><?php echo nl2br($top_disease['solusi']); ?></p>
                    </div>

                    <div style="margin-top: 30px;">
                        <a href="diagnosa.php" class="btn-primary">Diagnosa Ulang</a>
                    </div>
                </div>

                <!-- Kemungkinan Lain -->
                <div style="margin-top: 40px;">
                    <h4>Kemungkinan Penyakit Lain:</h4>
                    <table border="1" style="width: 100%; border-collapse: collapse; margin-top: 10px; background: white;">
                        <tr style="background: #f4f7f6;">
                            <th style="padding: 10px;">Penyakit</th>
                            <th style="padding: 10px;">Tingkat Keyakinan</th>
                        </tr>
                        <?php
                        $count = 0;
                        foreach ($final_results as $pid => $score) {
                            if ($pid == $top_disease_id) continue;
                            if ($score < 0) $score = 0; // No negative probability display
                            ?>
                            <tr>
                                <td style="padding: 10px;"><?php echo $penyakit_details[$pid]['nama']; ?></td>
                                <td style="padding: 10px;"><?php echo number_format($score * 100, 2); ?>%</td>
                            </tr>
                            <?php
                            $count++;
                        }
                        if ($count == 0) {
                            echo "<tr><td colspan='2' style='padding:10px; text-align:center;'>Tidak ada kemungkinan lain yang signifikan.</td></tr>";
                        }
                        ?>
                    </table>
                </div>

                <?php
            }
        }
    } else {
        echo "<script>window.location='diagnosa.php';</script>";
    }
    ?>
</div>

<div style="height: 50px;"></div>

<?php include 'footer.php'; ?>
