<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function prosesTempahan() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $invoice_no = "INV" . date("Ymd") . rand(100,999);

        $_SESSION['invois_data'] = [
            'invoice_no' => $invoice_no,
            'nama_pelanggan' => $_POST['nama_pelanggan']
        ];

        header("Location: index.php?menu=invois");
        exit();
    }
}
?>