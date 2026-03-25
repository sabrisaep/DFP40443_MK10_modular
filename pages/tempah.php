<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $invoice_no = "INV" . date("Ymd") . rand(100,999);

    $_SESSION['invois_data'] = [
        'invoice_no' => $invoice_no,
        'nama_pelanggan' => $_POST['nama_pelanggan']
    ];

    header("Location: index.php?menu=invois");
    exit();
}
?>

<?php include "data/produk.php"; ?>

<h1 class="page-title">Borang Tempahan</h1>
<form method="POST">
    <div class="product-grid">
        <?php foreach ($data as $produk): ?>
            <?php include "components/product-card.php"; ?>
            <?php endforeach; ?>
    </div>
    
    <div class="checkout-section">
        <div class="total-display">
            <span class="total-label"> Jumlah Harga: </span>
            <span id="total-price" class="total-amount"> RM 0.00 </span>
        </div>
        <input type="text" name="nama_pelanggan" required placeholder="Nama Penuh" class="checkout-input">
        <button class="checkout-button"> Teruskan </button>
    </div>
</form>
<script src="assets/script.js"></script>