<?php
//session_start(); // Pastikan sesi dimulakan

// Semak sama ada data invois wujud dalam sesi
$invois = $_SESSION['invois_data'] ?? null;
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Invois</title>
<style>
.invoice-box {
    max-width: 800px;
    margin: auto;
    padding: 30px;
    border: 1px solid #eee;
    box-shadow: 0 0 10px rgba(0,0,0,.15);
    font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
    line-height: 24px;
    color: #555;
}
.invoice-box table {
    width: 100%;
    line-height: inherit;
    text-align: left;
    border-collapse: collapse;
}
.invoice-box table th {
    background: #eee;
    border-bottom: 1px solid #ddd;
    font-weight: bold;
    padding: 8px;
}
.invoice-box table td {
    padding: 8px;
    border-bottom: 1px solid #ddd;
}
.invoice-box h1, .invoice-box h3 {
    margin-bottom: 20px;
}
button {
    margin-top: 20px;
    padding: 10px 20px;
    cursor: pointer;
}
@media print {
    button { display: none; }
}
</style>
</head>
<body>

<div class="invoice-box">

<h1 class="page-title">Invois</h1>

<p><strong>Nama:</strong> <?= htmlspecialchars($invois['nama_pelanggan'] ?? '-') ?></p>
<p><strong>No Invois:</strong> <?= htmlspecialchars($invois['no_invois'] ?? '-') ?></p>
<p><strong>Tarikh:</strong> <?= htmlspecialchars($invois['tarikh'] ?? '-') ?></p>

<table class="invoice-table">
<tr>
<th>Produk</th>
<th>Saiz</th>
<th>Harga (RM)</th>
<th>Qty</th>
<th>Jumlah (RM)</th>
</tr>

<?php if (!empty($invois['items'])): ?>
    <?php foreach($invois['items'] as $item): ?>
    <tr>
        <td><?= htmlspecialchars($item['nama_produk'] ?? '-') ?></td>
        <td><?= htmlspecialchars($item['saiz'] ?? '-') ?></td>
        <td><?= number_format($item['harga_seunit'] ?? 0, 2) ?></td>
        <td><?= intval($item['kuantiti'] ?? 0) ?></td>
        <td><?= number_format($item['jumlah_harga'] ?? 0, 2) ?></td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="5" style="text-align:center;">Tiada produk ditempah</td>
</tr>
<?php endif; ?>

</table>

<h3>Total: RM <?= number_format($invois['jumlah_besar'] ?? 0, 2) ?></h3>

<button onclick="window.print()">Cetak</button>

</div>

</body>
</html>