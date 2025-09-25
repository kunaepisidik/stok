<?php 
require 'connection.php'; 
checkLogin();

// Ambil daftar brand untuk dropdown
$brands = mysqli_query($conn, "SELECT * FROM brand");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'include/css.php'; ?>
    <title>Tambah Artikel</title>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <?php include 'include/navbar.php'; ?>
    <?php include 'include/sidebar.php'; ?>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 class="m-0 text-dark">Tambah Artikel</h1>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="card shadow">
                    <div class="card-body">
                        <form action="artikel_save.php" method="POST">

                            <!-- Brand -->
                            <div class="form-group">
                                <label>Brand</label>
                                <select name="id_brand" class="form-control" required>
                                    <option value="">-- Pilih Brand --</option>
                                    <?php while($b = mysqli_fetch_assoc($brands)): ?>
                                        <option value="<?= $b['id_brand']; ?>"><?= $b['nama_brand']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <!-- Nama Artikel -->
                            <div class="form-group">
                                <label>Nama Artikel</label>
                                <input type="text" name="nama_artikel" class="form-control" required>
                            </div>

                            <!-- Diskon -->
                            <div class="form-group">
                                <label>Diskon (%)</label>
                                <input type="number" name="diskon" class="form-control" value="0">
                            </div>

                            <!-- Brutto -->
                            <div class="form-group">
                                <label>Brutto (Rp)</label>
                                <input type="number" name="brutto" class="form-control" required>
                            </div>

                            <!-- Stok Awal -->
                            <div class="form-group">
                                <label>Stok Awal</label>
                                <input type="number" name="stok" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="artikel_list.php" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
</body>
</html>
