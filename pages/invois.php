<?php
require_once __DIR__ . '/../function/invois.php';
$invois = dapatkanInvois();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invois</title>
    <link rel="stylesheet" href="assets/style.css"> 
</head>
<body>
<div class="invoice-box">
    <h2>INVOIS TEMPAHAN</h2>

    <div class="info">
        <span class="label">No Invois:</span>
        <?php echo htmlspecialchars($invois['invoice_no']); ?>
    </div>

    <div class="info">
        <span class="label">Nama Pelanggan:</span>
        <?php echo htmlspecialchars($invois['nama_pelanggan']); ?>
    </div>

    <div class="info">
        <span class="label">Tarikh:</span>
        <?php echo date("d-m-Y"); ?>
    </div>

    <hr>
    <p>Terima kasih kerana membuat tempahan di <strong>Biskut Klasik</strong> 🍪</p>
    <a href="index.php?menu=tempah" class="btn">Buat Tempahan Baru</a>
</div>
</body>
</html>
