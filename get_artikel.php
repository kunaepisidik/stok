<?php
require 'connection.php';

header('Content-Type: application/json');

$id_brand = isset($_GET['id_brand']) ? intval($_GET['id_brand']) : 0;
$q = isset($_GET['q']) ? $_GET['q'] : '';

$data = [];

if ($id_brand > 0) {
    $stmt = $conn->prepare("SELECT nama_artikel 
                            FROM artikel 
                            WHERE id_brand = ? AND nama_artikel LIKE ?
                            ORDER BY nama_artikel ASC");
    $like = "%" . $q . "%";
    $stmt->bind_param("is", $id_brand, $like);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $data[] = [
            "id" => $row['nama_artikel'],   // kirim nama, bukan ID
            "text" => $row['nama_artikel']
        ];
    }
}

echo json_encode($data);
