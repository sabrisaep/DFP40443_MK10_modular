<?php
session_start();
include "../config/produk.php";

// Ambil data dari borang
$nama = htmlspecialchars(trim($_POST['namapelanggan'])); // Pastikan nama input sepadan dengan borang (namapelanggan)
$tempahan = $_POST['tempahan'] ?? [];

$items = [];
$total = 0;

// Mulakan proses tapisan tempahan
foreach ($tempahan as $id => $saiz_list) {
    foreach ($data as $p) {
        if ($p['id'] == $id) {
            foreach ($saiz_list as $saiz => $qty) {
                $qty = (int)$qty;

                if ($qty > 0) {
                    $harga = $p['harga'][$saiz];
                    $jumlah = $qty * $harga;

                    // Masukkan item ke dalam array untuk invois
                    $items[] = [
                        'nama_produk' => $p['nama'],
                        'saiz'        => $saiz,
                        'harga'       => $harga,
                        'qty'         => $qty,
                        'jumlah'      => $jumlah
                    ];

                    $total += $jumlah;
                }
            }
        }
    }
}

// Jika tiada item dipilih, hantar balik ke borang
if ($total == 0) {
    header("Location: ../index.php?menu=tempah");
    exit();
}

// Simpan data dalam sesi untuk dipaparkan di halaman invois
$_SESSION['invois_data'] = [
    'no'     => 'INV-' . rand(10000, 99999),
    'nama'   => $nama,
    'tarikh' => date("d/m/Y"),
    'items'  => $items,
    'total'  => $total
];

// Pergi ke halaman invois
header("Location: ../index.php?menu=invois");
exit();