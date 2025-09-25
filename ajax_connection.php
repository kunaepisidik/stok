<?php
// ajax_connection.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "uang_kas";

// Buat koneksi
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Periksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>