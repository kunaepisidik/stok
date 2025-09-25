<?php 
require 'connection.php'; // Pastikan koneksi database sudah terhubung
checkLogin();

if (isset($_POST['btnEditBrand'])) {
    if (editBrand($_POST) > 0) {
      setAlert("Brand has been changed", "Successfully changed", "success");
      header("Location: brand.php");
    }
  }

if (isset($_POST['btnAddBrand'])) {
    if (addBrand($_POST) > 0) {
      setAlert("Berhasil", "Brand Ditambahkan!", "success");
      header("Location: brand.php");
    }
  }

$stmt = $conn->prepare("SELECT * FROM brand ORDER BY `id_brand` DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'include/css.php'; ?>
    <title>Brand</title>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  
    <?php include 'include/navbar.php'; ?>
    <?php include 'include/sidebar.php'; ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-3">
                    <div class="col text-center">
                        <h1 class="m-0 text-dark">Brand</h1>
                    </div>
                </div>

                <div class="row mb-3 justify-content-center">
                    <div class="col-auto">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-fw fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addBrandModal">
                            <i class="fas fa-fw fa-plus"></i> Tambah Brand
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Konten Utama -->
        <section class="content">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg text-left"><center>
                        <h5>Pilih Brand</h5></center>
                    </div>
                </div>

                <div class="row">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-lg-3">
                <div class="card shadow">
                    <div class="card-body">
                        <h5><a href="detail_brand.php?id=<?php echo $row['id_brand']; ?>" class="text-dark"><?php echo htmlspecialchars($row['nama_brand']); ?></a></h5>

                        <a href="detail_brand.php?id=<?php echo $row['id_brand']; ?>" class="btn btn-info"><i class="fas fa-eye fa-align-justify"></i></a>

                        <a href="ubah_brand.php?id_brand=<?= $row['id_brand']; ?>" class="btn btn-success" data-toggle="modal" data-target="#editBrandModal<?= $row['id_brand']; ?>">
                            <i class="fas fa-fw fa-edit"></i>
                          </a>

<div class="modal fade" id="editBrandModal<?= $row['id_brand']; ?>" tabindex="-1" role="dialog" aria-labelledby="editBrandModalLabel<?= $row['id_brand']; ?>" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                              <form method="post">
                                <input type="hidden" name="id_brand" value="<?= $row['id_brand']; ?>">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="editBrandModalLabel<?= $row['id_brand']; ?>">Ubah Nama Brand</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <div class="modal-body">
                                    <div class="form-group">
                                      <label for="nama_Brand<?= $row['id_brand']; ?>">Nama Brand</label>
                                      <input type="text" name="nama_brand" id="nama_brand<?= $row['id_brand']; ?>" class="form-control" value="<?= $row['nama_brand']; ?>">
                                    </div>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fas fa-fw fa-times"></i> Close</button>
                                    <button type="submit" name="btnEditBrand" class="btn btn-primary"><i class="fas fa-fw fa-save"></i> Save</button>
                                  </div>
                                </div>
                              </form>
                            </div>
                          </div>

                        <a href="hapus_brand.php?id_brand=<?= $row['id_brand']; ?>" class="btn btn-danger btn-delete" data-nama="<?= ucwords($row['nama_brand']); ?>"><i class="fas fa-fw fa-trash"></i></a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="container-fluid">
        <div class="row mb-3">
                    <div class="col text-center">
            <div class="alert alert-warning mb-0 text-center text-bold">
                Tidak ada data brand.
            </div>
                    </div>
                </div>
        </div>
    <?php endif; ?>
</div>


                <!-- Struktur Modal -->
                <div class="modal fade" id="addBrandModal" tabindex="-1" role="dialog" aria-labelledby="addBrandModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addBrandModalLabel">Tambah Brand</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form method="post">
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="nama_brand">Nama Brand</label>
                                        <input type="text" class="form-control" id="nama_brand" name="nama_brand" required placeholder="Silahkan Tulis Nama Brand">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fas fa-fw fa-times"></i> Batal</button>
                                    <button type="submit" name="btnAddBrand" class="btn btn-primary"> <i class="fas fa-fw fa-save"></i>Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

</div>

<!-- Sertakan Bootstrap JS dan jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>