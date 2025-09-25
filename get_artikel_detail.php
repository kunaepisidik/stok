<?php
require 'connection.php';

$id_artikel = intval($_GET['id_artikel']);

$stmt = $conn->prepare("SELECT a.*, b.nama_brand 
                        FROM artikel a
                        JOIN brand b ON a.id_brand = b.id_brand
                        WHERE a.id_artikel = ?");
$stmt->bind_param("i", $id_artikel);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

header('Content-Type: application/json');
echo json_encode($data);
