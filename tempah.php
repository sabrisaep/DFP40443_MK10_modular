<h1 class="page-title">Borang Tempahan</h1>

<form method="POST">

<div class="product-grid">

<?php foreach ($data as $produk): ?>
    <div class="product-card">

        <img src="gambar/<?= htmlspecialchars($produk['gambar']) ?>" class="product-image">

        <h3 class="product-name"><?= htmlspecialchars($produk['nama']) ?></h3>

        <?php foreach ($produk['harga'] as $saiz => $harga): ?>
            <div class="product-option">

                <label class="option-label">
                    <span class="option-name">
                        <?= ucwords(str_replace('_',' ',$saiz)) ?>
                    </span>
                    <span class="option-price">
                        RM <?= number_format($harga,2) ?>
                    </span>
                </label>

                <input type="number"
                    name="tempahan[<?= $produk['id'] ?>][<?= $saiz ?>]"
                    value="0"
                    min="0"
                    class="qty-input"
                    data-price="<?= $harga ?>">
            </div>
        <?php endforeach; ?>

    </div>
<?php endforeach; ?>

</div>

<!-- CHECKOUT CARD -->
<div class="checkout-card">

    <div class="price-row">
        <span class="total-label">Jumlah Harga</span>
        <span id="totalPrice" class="grand-total">RM 0.00</span>
    </div>

    <div class="name-input-section">
        <label>Nama Penuh</label>
        <input type="text" name="nama_pelanggan" placeholder="Contoh: Ali Bin Abu" required>
    </div>

    <button type="submit" class="btn-teruskan">
        Teruskan Tempahan
    </button>

</div>

</form>

<script src="app.js"></script>