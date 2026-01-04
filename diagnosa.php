<?php include 'header.php'; include 'functions.php'; ?>

<div class="hero" style="padding: 2rem 0; margin-bottom: 1rem;">
    <h1>Pilih Gejala</h1>
    <p>Silahkan centang gejala yang sedang Anda rasakan pada kulit wajah Anda.</p>
</div>

<div class="container diagnosis-card">
    <form action="hasil.php" method="POST">
        <div style="margin-bottom: 2rem;">
            <label for="nama" style="font-weight: 600; display: block; margin-bottom: 0.5rem;">Nama Anda:</label>
            <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama anda..." style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: var(--radius);" required>
        </div>

        <div class="symptom-group">
            <?php
            // Fetch symptoms
            // Note: In a real complex expert system, we might only show filtering questions.
            // For this scope, we show all relevant symptoms found in the rules or just all symptoms.
            // Let's show all symptoms ordered by code.
            $gejalas = get_gejala();
            foreach ($gejalas as $g) {
                ?>
                <div class="checkbox-wrapper">
                    <input type="checkbox" name="gejala[]" id="g_<?php echo $g['id']; ?>" value="<?php echo $g['id']; ?>">
                    <label for="g_<?php echo $g['id']; ?>">
                        <strong><?php echo $g['kode_gejala']; ?></strong> - <?php echo $g['nama_gejala']; ?>
                    </label>
                </div>
                <?php
            }
            ?>
        </div>
        
        <div class="text-center">
            <button type="submit" name="submit_diagnosa" class="btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">
                <i class="fas fa-search-plus"></i> Analisa Penyakit
            </button>
        </div>
    </form>
</div>

<br><br>

<?php include 'footer.php'; ?>
