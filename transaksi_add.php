<?php 
require 'connection.php'; 
checkLogin();

// Ambil daftar artikel dari database
$artikels = mysqli_query($conn, "
    SELECT a.id_artikel, a.nama_artikel, b.nama_brand 
    FROM artikel a 
    JOIN brand b ON a.id_brand = b.id_brand
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'include/css.php'; ?>
    <title>Tambah Transaksi</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <?php include 'include/navbar.php'; ?>
    <?php include 'include/sidebar.php'; ?>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 class="m-0 text-dark">Tambah Transaksi</h1>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="card shadow">
                    <div class="card-body">
                        <form action="transaksi_save.php" method="POST">
                            
                            <!-- Tanggal -->
                            <div class="form-group">
                                <label>Tanggal Transaksi</label>
                                <input type="date" name="tanggal" class="form-control" required>
                            </div>

                            <!-- Artikel -->
                            <div class="form-group">
                                <label>Artikel</label>
                                <select name="id_artikel" id="id_artikel" class="form-control" required>
                                    <option value="">-- Pilih Artikel --</option>
                                    <?php while($a = mysqli_fetch_assoc($artikels)): ?>
                                        <option value="<?= $a['id_artikel']; ?>">
                                            <?= $a['nama_brand']; ?> - <?= $a['nama_artikel']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <!-- Info otomatis (brand, diskon, brutto, stok) -->
                            <div id="artikel_info" style="display:none;">
                                <div class="form-group">
                                    <label>Brand</label>
                                    <input type="text" id="nama_brand" class="form-control" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Diskon (%)</label>
                                    <input type="text" id="diskon" class="form-control" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Brutto</label>
                                    <input type="text" id="brutto" class="form-control" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Sisa Stok</label>
                                    <input type="text" id="stok" class="form-control" readonly>
                                </div>
                            </div>

                            <!-- Jumlah Pcs -->
                            <div class="form-group">
                                <label>Jumlah Pcs</label>
                                <select name="jumlah_pcs" id="jumlah_pcs" class="form-control" required>
                                    <option value="">-- Pilih Artikel Dulu --</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="Laporan_Bulanan.php" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script>
$(document).ready(function(){
    $("#id_artikel").change(function(){
        var id_artikel = $(this).val();
        if(id_artikel != ""){
            $.ajax({
                url: "get_artikel.php",
                type: "GET",
                data: { id_artikel: id_artikel },
                dataType: "json",
                success: function(data){
                    if(data.success){
                        $("#artikel_info").show();
                        $("#nama_brand").val(data.nama_brand);
                        $("#diskon").val(data.diskon);
                        $("#brutto").val(data.brutto);
                        $("#stok").val(data.stock);

                        // isi dropdown jumlah pcs sesuai stok
                        var stok = parseInt(data.stock);
                        var options = "<option value=''>-- Pilih Jumlah --</option>";
                        for(var i=1; i<=stok; i++){
                            options += "<option value='"+i+"'>"+i+"</option>";
                        }
                        $("#jumlah_pcs").html(options);
                    } else {
                        alert("Data artikel tidak ditemukan!");
                    }
                }
            });
        } else {
            $("#artikel_info").hide();
            $("#jumlah_pcs").html("<option value=''>-- Pilih Artikel Dulu --</option>");
        }
    });
});
</script>

</body>
</html>
