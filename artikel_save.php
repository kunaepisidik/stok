<?php
require 'connection.php';
checkLogin();

// Fungsi hitung diskon bertingkat
function hitungDiskon($brutto, $diskonStr) {
    $harga = $brutto;
    $diskons = explode('+', $diskonStr); // pecah berdasarkan tanda +
    foreach ($diskons as $d) {
        $d = (float) trim($d);
        if ($d > 0) {
            $harga -= ($harga * $d / 100);
        }
    }
    return round($harga); // dibulatkan ke integer
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_brand = intval($_POST['id_brand']);
    $nama_artikel = trim($_POST['nama_artikel']);
    $diskon = trim($_POST['diskon']); // contoh "50+20"
    $brutto = (int) $_POST['brutto'];
    $stok = (int) $_POST['stok'];

    // Hitung harga netto (setelah diskon bertingkat)
    $netto = hitungDiskon($brutto, $diskon);

    // Simpan ke DB
    $stmt = $conn->prepare("INSERT INTO artikel (id_brand, nama_artikel, diskon, brutto, stok, netto) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issiii", $id_brand, $nama_artikel, $diskon, $brutto, $stok, $netto);

    if ($stmt->execute()) {
        header("Location: detail_brand.php?id=" . $id_brand . "&success=1");
        exit;
    } else {
        echo "Gagal menambahkan artikel: " . $stmt->error;
    }
} else {
    header("Location: brand.php");
    exit;
}
