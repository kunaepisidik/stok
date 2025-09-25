<?php
include 'connection.php';

// ambil semua brand
$brands = mysqli_query($conn, "SELECT * FROM brand");

// contoh user pilih bulan & tahun
$bulan = "september"; 
$tahun = "2025";

// konversi nama bulan ke angka
$bulanAngka = date("m", strtotime($bulan . " " . $tahun));
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Bulanan</title>
  <style>
    body { font-family: Arial, sans-serif; font-size: 14px; }
    h2 { text-align: center; margin-bottom: 5px; }
    table { width: 100%; border-collapse: collapse; font-size: 12px; }
    th, td { border: 1px solid #000; padding: 4px; text-align: center; }
    th { background: #f2f2f2; }
    .header-info { margin-bottom: 15px; }
    .header-info td { border: none; text-align: left; }
  </style>
</head>
<body>
  <h2>Laporan Bulanan</h2>

  <?php while($row = mysqli_fetch_assoc($brands)) { ?>
    <!-- Bagian Header Info -->
    <table class="header-info">
      <tr>
        <td><b>Dept. Store :</b> <?= $row['nama_brand']; ?></td>
        <td><b>Counter :</b> Matahari Festival Citylink</td>
        <td><b>Bulan :</b> <?= strtoupper($bulan . " " . $tahun); ?></td>
      </tr>
    </table>

    <!-- Tabel Data Barang -->
    <table>
      <thead>
        <tr>
          <th rowspan="2">Disc</th>
          <th rowspan="2">Artikel</th>
          <th rowspan="2">Harga (Rp.)</th>
          <th rowspan="2">Stok Awal</th>
          <th colspan="2">Barang</th>
          <th colspan="31">Penjualan per Tanggal</th>
          <th rowspan="2">Total Jual/pc</th>
          <th rowspan="2">Stok Akhir/pc</th>
          <th rowspan="2">Total Jual Rp.</th>
          <th rowspan="2">Ket.</th>
        </tr>
        <tr>
          <th>Masuk</th>
          <th>Retur</th>
          <?php for($i=1;$i<=31;$i++){ echo "<th>$i</th>"; } ?>
        </tr>
      </thead>
      <tbody>
        <?php
        // ambil semua artikel berdasarkan brand
        $brand_id = $row['id_brand'];
        $artikels = mysqli_query($conn, "SELECT * FROM artikel WHERE id_brand='$brand_id'");
        while($art = mysqli_fetch_assoc($artikels)) {

          // --- Stok Awal ---
          if ($bulan == "Januari" && $tahun == "2025") {
              $stok_awal = $art['stok']; // stok awal Januari dari artikel
          } else {
              $stok_awal = 0; // nanti bisa hitung dari transaksi bulan sebelumnya
          }

          // --- Barang Masuk ---
          $qMasuk = mysqli_query($conn, "
            SELECT SUM(stok) as total_masuk 
            FROM datang_barang 
            WHERE id_artikel = '{$art['id_artikel']}'
              AND MONTH(tanggal_datang) = '$bulanAngka'
              AND YEAR(tanggal_datang) = '$tahun'
          ");
          $dMasuk = mysqli_fetch_assoc($qMasuk);
          $barang_masuk = $dMasuk['total_masuk'] ?? 0;

          // --- Barang Retur ---
          $qRetur = mysqli_query($conn, "
            SELECT SUM(jumlah_retur) as total_retur 
            FROM retur_barang 
            WHERE id_artikel = '{$art['id_artikel']}'
              AND MONTH(tanggal_retur) = '$bulanAngka'
              AND YEAR(tanggal_retur) = '$tahun'
          ");
          $dRetur = mysqli_fetch_assoc($qRetur);
          $barang_retur = $dRetur['total_retur'] ?? 0;
        ?>
          <tr>
            <td><?= $art['diskon']; ?></td>
            <td><?= $art['nama_artikel']; ?></td>
            <td><?= number_format($art['brutto'],0,',','.'); ?></td>
            <td><?= $stok_awal; ?></td>
            <td><?= $barang_masuk; ?></td>
            <td><?= $barang_retur; ?></td>
            <?php for($i=1;$i<=31;$i++){ echo "<td></td>"; } ?>
            <td>0</td>
            <td>0</td>
            <td>Rp 0</td>
            <td>-</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
    <br>
  <?php } ?>
</body>
</html>
