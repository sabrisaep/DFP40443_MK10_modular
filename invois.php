<?php
if (!isset($_SESSION['invois_data'])) {
    echo "<script>alert('Sila buat tempahan dahulu.'); window.location='index.php?menu=tempah';</script>";
    exit;
}

$invois = $_SESSION['invois_data'];
?>
<div class="invoice-box">

    <div class="invoice-header">
        <div>
            <h2>Biskut Klasik</h2>
            <p>Tempahan Biskut Tradisional</p>
        </div>

        <div style="text-align:right;">
            <strong>No. Invois:</strong> <?= $invois['no_invois'] ?><br>
            <strong>Tarikh:</strong> <?= $invois['tarikh'] ?>
        </div>
    </div>

    <div class="invoice-info">
        <strong>Kepada:</strong><br>
        <?= $invois['nama_pelanggan'] ?>
    </div>

    <table class="invoice-table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Saiz</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($invois['items'] as $item): ?>
            <tr>
                <td><?= $item['nama_produk'] ?></td>
                <td><?= $item['saiz'] ?></td>
                <td class="text-center"><?= $item['kuantiti'] ?></td>
                <td class="text-right">RM <?= number_format($item['harga_seunit'], 2) ?></td>
                <td class="text-right">RM <?= number_format($item['jumlah_harga'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>

        <tfoot>
            <tr>
                <td colspan="4" class="total-label-cell">Jumlah Besar</td>
                <td class="total-amount-cell">
                    RM <?= number_format($invois['jumlah_besar'], 2) ?>
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="invoice-note">
        <p>* Sila cetak invois ini semasa pengambilan.</p>
        <p>* Bayaran: Tunai / QR Pay</p>
    </div>

    <div class="action-buttons">
        <button onclick="window.print()" class="print-btn">
            Cetak Invois
        </button>
    </div>

</div>