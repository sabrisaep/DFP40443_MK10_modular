<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function dapatkanInvois() {
    if (!isset($_SESSION['invois_data'])) {
        echo "<script>
        alert('Invois belum ada kerana belum ada tempahan.');
        window.location='index.php?menu=tempah';
        </script>";
        exit();
    }
    return $_SESSION['invois_data'];
}
?>