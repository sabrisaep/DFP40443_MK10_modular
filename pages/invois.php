<?php

if(!isset($_SESSION['invois_data']))
    {
        echo "<script>
        alert('Invois belum ada kerana belum ada tempahan.');
        window.location='index.php?menu=tempah';
        </script>";
        
        exit();
    }
$invois = $_SESSION['invois_data'];
?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['invois_data'])) 
    {
         echo "<script>
         alert('Invois belum ada kerana belum ada tempahan.');
         window.location='index.php?menu=tempah';
         </script>";
         exit();
    }
$invois = $_SESSION['invois_data'];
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
        <?php echo $invois['invoice_no']; ?>
    </div>

    <div class="info">
        <span class="label">Nama Pelanggan:</span>
        <?php echo $invois['nama_pelanggan']; ?>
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