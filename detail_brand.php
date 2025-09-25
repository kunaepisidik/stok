<?php
require 'connection.php';
checkLogin();

if (isset($_POST['btnTambahArtikel'])) {
  $result = addArtikel($_POST);

  if ($result > 0) {
    $namaArtikel = htmlspecialchars($_POST['nama_artikel']);
    setAlert("Berhasil", "Artikel \"$namaArtikel\" Telah Ditambahkan", "success");
  } else {
    setAlert("Gagal", "Artikel gagal ditambahkan!", "error");
  }

  header("Location: detail_brand.php?id=" . $_POST['id_brand']);
  exit;
}

if (isset($_POST['btnEditArtikel'])) {
  $result = editArtikel($_POST);

  if ($result) {
    setAlert("Berhasil", "Artikel " . htmlspecialchars($_POST['nama_artikel']) . " berhasil diubah", "success");
    header("Location: detail_brand.php?id=" . $result);
    exit;
  } else {
    setAlert("Gagal", "Artikel gagal diubah!", "error");
    header("Location: detail_brand.php?id=" . $_POST['id_brand']);
    exit;
  }
}

// Ambil id_brand dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
  header("Location: brand.php");
  exit;
}

$id_brand = intval($_GET['id']);

// Query ambil data brand
$stmt = $conn->prepare("SELECT * FROM brand WHERE id_brand = ?");
$stmt->bind_param("i", $id_brand);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  header("Location: brand.php");
  exit;
}

$brand = $result->fetch_assoc();

// Ambil daftar artikel per brand
$artikels = mysqli_query($conn, "SELECT * FROM artikel WHERE id_brand = $id_brand ORDER BY id_artikel DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <?php include 'include/css.php'; ?>
  <title>Detail Brand - <?= htmlspecialchars($brand['nama_brand']); ?></title>

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css" />
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <?php include 'include/navbar.php'; ?>
    <?php include 'include/sidebar.php'; ?>

    <?php if (isset($_GET['success'])): ?>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script>
        document.addEventListener("DOMContentLoaded", function() {
          Swal.fire({
            title: 'Berhasil!',
            text: 'Artikel berhasil ditambahkan.',
            icon: 'success',
            confirmButtonText: 'OK'
          });
        });
      </script>
    <?php endif; ?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
      <!-- Header -->
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-3">
            <div class="col text-center">
              <h1 class="m-0 text-dark">Detail Brand: <strong><?= htmlspecialchars($brand['nama_brand']); ?></strong></h1>
            </div>
          </div>

          <div class="row mb-3 justify-content-center">
            <div class="col-4">
              <a href="brand.php" class="btn btn-secondary">
                <i class="fas fa-fw fa-arrow-left"></i> Kembali <br>
              </a>
            </div>
            <div class="col-8">
              <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addArtikelModal">
                <i class="fas fa-fw fa-plus"></i> Tambah Artikel <?= htmlspecialchars($brand['nama_brand']); ?>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Konten Utama -->
      <section class="content">
        <div class="container-fluid">
          <div class="card shadow">
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered" id="table_id" style="width: auto; white-space: nowrap;">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Nama Artikel</th>
                      <th>Diskon (%)</th>
                      <th>Brutto</th>
                      <th>Netto</th>
                      <th>Stok</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($artikels)): ?>
                      <tr>
                        <td><?= $i++; ?></td>
                        <td><?= htmlspecialchars($row['nama_artikel']); ?></td>
                        <td><?= $row['diskon']; ?>%</td>
                        <td>Rp <?= number_format($row['brutto']); ?></td>
                        <td>Rp <?= number_format($row['netto']); ?></td>
                        <td><?= $row['stok']; ?></td>
                        <td>
                          <a href="#" class="badge badge-success" data-toggle="modal" data-target="#editArtikelModal<?= $row['id_artikel']; ?>">
                            <i class="fas fa-fw fa-edit"></i> Ubah
                          </a>
                          |
                          <a href="hapus_artikel.php?id_artikel=<?= $row['id_artikel']; ?>&id_brand=<?= $brand['id_brand']; ?>"
                            class="badge badge-danger btn-delete">
                            <i class="fas fa-fw fa-trash"></i> Hapus
                          </a>
                        </td>
                      </tr>

                      <!-- Modal Edit -->
                      <div class="modal fade" id="editArtikelModal<?= $row['id_artikel']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                          <form method="post">
                            <input type="hidden" name="id_artikel" value="<?= $row['id_artikel']; ?>">
                            <input type="hidden" name="id_brand" value="<?= $brand['id_brand']; ?>">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">Ubah Artikel</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                              </div>
                              <div class="modal-body">
                                <div class="form-group">
                                  <label>Nama Artikel</label>
                                  <input type="text" name="nama_artikel" class="form-control" value="<?= htmlspecialchars($row['nama_artikel']); ?>" required>
                                </div>
                                <div class="form-group">
                                  <label>Diskon (%)</label>
                                  <input type="text"
                                    name="diskon"
                                    class="form-control"
                                    value="<?= htmlspecialchars($row['diskon']); ?>"
                                    placeholder="cth: 50+20"
                                    pattern="^[0-9]+(\+[0-9]+)*$"
                                    title="Hanya angka dan tanda + yang diperbolehkan"
                                    required>
                                  <small class="text-muted">Bisa input bertingkat, contoh: 50+20</small>
                                </div>

                                <div class="form-group">
                                  <label>Brutto</label>
                                  <div class="input-group mb-3">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text"
                                      id="brutto_display_<?= $row['id_artikel']; ?>"
                                      class="form-control"
                                      value="<?= number_format($row['brutto'], 0, ',', '.'); ?>"
                                      required>
                                    <input type="hidden"
                                      name="brutto"
                                      id="brutto_<?= $row['id_artikel']; ?>"
                                      value="<?= $row['brutto']; ?>">
                                  </div>
                                </div>

                                <script>
                                  function formatRibuan(angka) {
                                    return angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                                  }

                                  function cleanRibuan(angka) {
                                    return angka.replace(/\./g, "");
                                  }

                                  const bruttoDisplay_<?= $row['id_artikel']; ?> = document.getElementById("brutto_display_<?= $row['id_artikel']; ?>");
                                  const bruttoHidden_<?= $row['id_artikel']; ?> = document.getElementById("brutto_<?= $row['id_artikel']; ?>");

                                  bruttoDisplay_<?= $row['id_artikel']; ?>.addEventListener("input", function() {
                                    let value = this.value.replace(/\D/g, "");
                                    bruttoHidden_<?= $row['id_artikel']; ?>.value = value;
                                    this.value = formatRibuan(value);
                                  });
                                </script>

                                <div class="form-group">
                                  <label>Stok</label>
                                  <input type="number" name="stok" class="form-control" value="<?= $row['stok']; ?>" min="0" required>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fas fa-fw fa-times"></i> Batal</button>
                                <button type="submit" name="btnEditArtikel" class="btn btn-primary"><i class="fas fa-fw fa-save"></i> Simpan</button>
                              </div>
                            </div>
                          </form>
                        </div>
                      </div>
                    <?php endwhile; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>

  <!-- Modal Tambah Artikel -->
  <div class="modal fade" id="addArtikelModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header bg-warning text-dark">
          <h5 class="modal-title">
            Tambah Artikel - <?= htmlspecialchars($brand['nama_brand']); ?>
          </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <!-- Alert info -->
          <div class="alert alert-info text-center">
            <i class="fas fa-info-circle"></i>
            <strong>Penambahan artikel sekarang dilakukan melalui halaman <u>Datang Barang</u>.</strong><br>
            Dengan begitu, setiap artikel baru otomatis tercatat pada laporan stok & histori barang masuk.
          </div>

          <input type="hidden" name="id_brand" value="<?= $brand['id_brand']; ?>">

          <div class="form-group">
            <label>Nama Artikel</label>
            <input type="text" class="form-control" disabled placeholder="Tidak bisa diisi di sini">
          </div>
          <div class="form-group">
            <label>Diskon (%)</label>
            <input type="text" class="form-control" disabled placeholder="Tidak bisa diisi di sini">
          </div>
          <div class="form-group">
            <label>Brutto</label>
            <div class="input-group mb-3">
              <span class="input-group-text">Rp</span>
              <input type="text" class="form-control" disabled placeholder="Tidak bisa diisi di sini">
            </div>
          </div>
          <div class="form-group">
            <label>Stok</label>
            <input type="number" class="form-control" disabled placeholder="Tidak bisa diisi di sini">
          </div>
        </div>

        <div class="modal-footer">
          <a href="datang_barang.php" class="btn btn-primary">
            <i class="fas fa-arrow-right"></i> Pergi ke Halaman Datang Barang
          </a>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">
            <i class="fas fa-times"></i> Tutup
          </button>
        </div>
      </div>
    </div>
  </div>


  <!-- jQuery & Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>

  <script>
    $(document).ready(function() {
      if (!$.fn.DataTable.isDataTable('#table_id')) {
        $('#table_id').DataTable({
          "lengthMenu": [5, 10, 25, 50, 100],
          "pageLength": 10,
          "columnDefs": [{
              "orderable": false,
              "targets": -1
            } // kolom terakhir (Aksi) tidak bisa sort
          ]
        });
      }
    });
  </script>

</body>

</html>