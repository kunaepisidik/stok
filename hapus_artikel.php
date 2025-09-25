<?php
require 'connection.php';
checkLogin();

if (isset($_GET['id_artikel']) && isset($_GET['id_brand'])) {
    $id_artikel = intval($_GET['id_artikel']);
    $id_brand   = intval($_GET['id_brand']);

    // Ambil nama artikel dulu
    $stmt = $conn->prepare("SELECT nama_artikel FROM artikel WHERE id_artikel = ?");
    $stmt->bind_param("i", $id_artikel);
    $stmt->execute();
    $result = $stmt->get_result();
    $artikel = $result->fetch_assoc();
    $nama_artikel = $artikel ? $artikel['nama_artikel'] : "Artikel";

    // Hapus artikel
    $stmt = $conn->prepare("DELETE FROM artikel WHERE id_artikel = ?");
    $stmt->bind_param("i", $id_artikel);

    if ($stmt->execute()) {
        setAlert("Berhasil", "Artikel " . htmlspecialchars($nama_artikel) . " berhasil dihapus", "success");
    } else {
        setAlert("Gagal", "Artikel <b>" . htmlspecialchars($nama_artikel) . "</b> gagal dihapus!", "error");
    }

    header("Location: detail_brand.php?id=" . $id_brand);
    exit;
} else {
    header("Location: brand.php");
    exit;
}
