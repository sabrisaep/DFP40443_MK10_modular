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