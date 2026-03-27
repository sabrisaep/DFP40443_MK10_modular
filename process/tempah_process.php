<?php include "config/produk.php"; ?>

<h1 class="title-center">Borang Tempahan</h1>

<form method="POST" action="process/tempah_process.php" onsubmit="return semakTempahan()">
    
    <?php foreach ($data as $produk): ?>
        <div class="produk-container">
            <h3><?= htmlspecialchars($produk['nama']) ?></h3>

            <?php foreach ($produk['harga'] as $saiz => $harga): ?>
                <div class="input-group">
                    <label>
                        <?= ucfirst($saiz) ?> (RM <?= number_format($harga, 2) ?>)
                    </label>
                    
                    <input type="number" 
                           name="tempahan[<?= $produk['id'] ?>][<?= $saiz ?>]" 
                           value="0" 
                           min="0" 
                           data-price="<?= $harga ?>" 
                           class="qty-input">
                    <br>
                </div>
            <?php endforeach; ?>
        </div>
        <hr>
    <?php endforeach; ?>

    <div class="summary-section">
        <h3>Jumlah: <span id="total-price">RM 0.00</span></h3>
        
        <input type="text" name="namapelanggan" placeholder="Nama Anda" required>
        <button type="submit">Teruskan</button>
    </div>

</form>

<script src="js/script.js"></script>