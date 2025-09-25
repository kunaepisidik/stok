<?php
// get_brand.php
require 'ajax_connection.php'; // Pastikan file ini ada

if(isset($_POST['id_artikel'])){
    $id_artikel = $_POST['id_artikel'];
    
    // Siapkan respons default
    $response = [
        'nama_brand' => '',
        'diskon' => '',
        'brutto' => '',
        'netto' => '',
        'stok' => 0
    ];
    
    // Gunakan prepared statement untuk keamanan SQL Injection
    $sql = "SELECT b.nama_brand, a.diskon, a.brutto, a.netto, a.stok 
            FROM brand b
            JOIN artikel a ON a.id_brand = b.id_brand
            WHERE a.id_artikel = ?";
    $stmt = $conn->prepare($sql);
    
    if($stmt){
        $stmt->bind_param("i", $id_artikel);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $response['nama_brand'] = $row['nama_brand'];
            $response['diskon'] = $row['diskon'];
            $response['brutto'] = $row['brutto'];
            $response['netto'] = $row['netto'];
            $response['stok'] = $row['stok']; // Tambahkan data stok
        }
        $stmt->close();
    }
    
    // Set header Content-Type agar browser tahu ini adalah JSON
    header('Content-Type: application/json');
    echo json_encode($response);
}
?>