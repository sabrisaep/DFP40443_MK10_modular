<?php include "config/produk.php"; ?>

<h1 class="title-center">Borang Tempahan</h1>

<form method="POST" action="process/tempah_process.php" onsubmit="return semakTempahan()">
    <div class="form-grid">
        <?php foreach ($data as $produk): ?>
            <div class="card-box">
                <h3><?= htmlspecialchars($produk['nama']) ?></h3>

                <?php foreach ($produk['harga'] as $saiz => $harga): ?>
                    <div class="row-between">
                        <label>
                            <?= ucfirst(str_replace('_', ' ', $saiz)) ?> 
                            (RM <?= number_format($harga, 2) ?>)
                        </label>

                        <input type="number" 
                               name="tempahan[<?= $produk['id'] ?>][<?= $saiz ?>]" 
                               value="0" 
                               min="0" 
                               data-price="<?= $harga ?>" 
                               class="qty-input">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="summary-box">
        <h3>Jumlah: <span id="total-price">RM 0.00</span></h3>
        
        <input type="text" name="namapelanggan" placeholder="Nama Penuh" required class="full-input">
        
        <button type="submit" class="full-btn">Teruskan</button>
    </div>
</form>

<script src="js/script.js"></script>