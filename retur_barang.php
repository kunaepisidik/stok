<?php
// retur_barang.php
require 'connection.php';
checkLogin();

// Ambil data artikel
$artikel_result = mysqli_query($conn, "SELECT * FROM artikel ORDER BY nama_artikel ASC");
$artikel = [];
if ($artikel_result) {
    while ($row = mysqli_fetch_assoc($artikel_result)) {
        $artikel[] = $row;
    }
}
// Proses simpan retur barang
if (isset($_POST['btnAddReturBarang'])) {
    $id_artikel     = intval($_POST['id_artikel']);
    $tanggal_retur  = $_POST['tanggal_retur'];
    $jumlah_retur   = intval($_POST['jumlah_retur']);

    // Ambil data artikel dari DB
    $stmt = $conn->prepare("SELECT id_brand, nama_artikel, diskon, brutto, netto, stok FROM artikel WHERE id_artikel = ?");
    $stmt->bind_param("i", $id_artikel);
    $stmt->execute();
    $result = $stmt->get_result();
    $artikel = $result->fetch_assoc();
    $stmt->close();

    if (!$artikel) {
        setAlert("Gagal", "Artikel tidak ditemukan.", "error");
        header("Location: retur_barang.php");
        exit;
    }

    $id_brand    = $artikel['id_brand'];
    $nama_artikel = $artikel['nama_artikel'];
    $diskon       = $artikel['diskon'];
    $brutto       = $artikel['brutto'];
    $netto        = $artikel['netto'];
    $stok_saat_ini = $artikel['stok'];

    if ($jumlah_retur > $stok_saat_ini) {
        setAlert("Gagal", "Jumlah retur tidak boleh lebih besar dari stok saat ini ($stok_saat_ini).", "error");
        header("Location: retur_barang.php");
        exit;
    }

    // 1. Simpan ke tabel retur_barang
    $stmt = $conn->prepare("INSERT INTO retur_barang (tanggal_retur, id_artikel, jumlah_retur, nama_brand, diskon, brutto, netto) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siissdd", $tanggal_retur, $id_artikel, $jumlah_retur, $nama_artikel, $diskon, $brutto, $netto);
    $sukses = $stmt->execute();
    $stmt->close();

    // 2. Kurangi stok di tabel artikel
    if ($sukses) {
        $stmt = $conn->prepare("UPDATE artikel SET stok = stok - ? WHERE id_artikel = ?");
        $stmt->bind_param("ii", $jumlah_retur, $id_artikel);
        $stmt->execute();
        $stmt->close();

        setAlert("Berhasil", "Data retur barang berhasil disimpan dan stok artikel diperbarui.", "success");
    } else {
        setAlert("Gagal", "Terjadi kesalahan saat menyimpan data retur.", "error");
    }

    header("Location: retur_barang.php");
    exit;
}
?>



<!DOCTYPE html>
<html>

<head>
    <?php include 'include/css.php'; ?>
    <title>Retur Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* CSS untuk menyelaraskan Select2 dengan gaya Bootstrap 4 */
        .select2-container--default .select2-selection--single {
            height: calc(2.25rem + 2px);
            padding: .375rem .75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: .25rem;
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100%;
            right: 1px;
            width: 20px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #495057;
            padding-left: 0;
            line-height: 1.5;
        }

        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 .2rem rgba(0, 123, 255, .25);
        }

        .select2-dropdown {
            border: 1px solid #ced4da;
            border-top: none;
            border-radius: 0 0 .25rem .25rem;
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15);
        }

        .select2-results__option {
            font-size: 1rem;
        }

        .select2-container .select2-selection--single .select2-selection__arrow b {
            border-color: #888 transparent transparent transparent !important;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php include 'include/navbar.php'; ?>
        <?php include 'include/sidebar.php'; ?>

        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-3">
                        <div class="col text-center">
                            <h1 class="m-0 text-dark">Retur Barang</h1>
                        </div>
                    </div>
                    <div class="row mb-3 justify-content-center">
                        <div class="col-auto">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-fw fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addReturBarangModal">
                                <i class="fas fa-fw fa-plus"></i> Tambah Retur Barang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <?php
                        // Ambil data retur terbaru
                        $retur_result = $conn->query("SELECT r.*, a.nama_artikel FROM retur_barang r 
                                          LEFT JOIN artikel a ON r.id_artikel = a.id_artikel
                                          ORDER BY r.tanggal_retur DESC, r.id_retur DESC");
                        if ($retur_result && $retur_result->num_rows > 0):
                            while ($row = $retur_result->fetch_assoc()):
                        ?>
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="card shadow-sm border-left-danger h-100">
                                        <div class="card-body">
                                            <h5 class="card-title"><i class="fas fa-box"></i> <?= htmlspecialchars($row['nama_artikel']); ?></h5>
                                            <p class="card-text mb-1"><strong>Brand:</strong> <?= htmlspecialchars($row['nama_brand']); ?></p>
                                            <p class="card-text mb-1"><strong>Diskon:</strong> <?= htmlspecialchars($row['diskon']); ?>%</p>
                                            <p class="card-text mb-1"><strong>Brutto:</strong> Rp <?= number_format($row['brutto'], 0, ',', '.'); ?></p>
                                            <p class="card-text mb-1"><strong>Netto:</strong> Rp <?= number_format($row['netto'], 0, ',', '.'); ?></p>
                                            <p class="card-text mb-1"><strong>Jumlah Retur:</strong> <?= $row['jumlah_retur']; ?></p>
                                            <p class="card-text"><small class="text-muted">Tanggal Retur: <?= date("d M Y", strtotime($row['tanggal_retur'])); ?></small></p>
                                        </div>
                                        <div class="card-footer text-right">
                                        </div>
                                    </div>
                                </div>
                            <?php
                            endwhile;
                        else:
                            ?>
                            <div class="col-12">
                                <div class="alert alert-warning text-center">
                                    Tidak ada data retur barang.
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

        </div>
    </div>

    <div class="modal fade" id="addReturBarangModal" tabindex="-1" role="dialog" aria-labelledby="addReturBarangModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addReturBarangModalLabel">Retur Barang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="">
                    <div class="modal-body">

                        <div class="form-group">
                            <label for="tanggal_retur">Tanggal Retur</label>
                            <input type="date" name="tanggal_retur" id="tanggal_retur" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="id_artikel">Nama Artikel</label>
                            <select name="id_artikel" class="form-control" id="id_artikel" required>
                                <option value="">--- Pilih Artikel ---</option>
                                <?php foreach ($artikel as $rtkl): ?>
                                    <?php if ($rtkl['id_artikel'] !== '1'): ?>
                                        <option value="<?= $rtkl['id_artikel']; ?>"><?= htmlspecialchars($rtkl['nama_artikel']); ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="jumlah_retur">Jumlah Retur</label>
                            <select name="jumlah_retur" class="form-control" id="jumlah_retur" required>
                                <option value="">--- Pilih Jumlah ---</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="nama_brand">Brand</label>
                            <input type="text" name="nama_brand" id="nama_brand" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label for="diskon">Diskon (%)</label>
                            <input type="text" name="diskon" id="diskon" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label for="brutto">Brutto</label>
                            <input type="text" name="brutto" id="brutto" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label for="netto">Netto</label>
                            <input type="text" name="netto" id="netto" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">
                            <i class="fas fa-fw fa-times"></i> Batal
                        </button>
                        <button type="submit" name="btnAddReturBarang" class="btn btn-primary">
                            <i class="fas fa-fw fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inisialisasi Select2 pada dropdown artikel
            $('#id_artikel').select2({
                dropdownParent: $('#addReturBarangModal'),
                placeholder: "Cari artikel...",
                allowClear: true
            });

            // Event listener saat pilihan artikel berubah
            $('#id_artikel').on('change', function() {
                var id_artikel = $(this).val();

                // Bersihkan semua input dan dropdown
                $('#nama_brand').val('');
                $('#diskon').val('');
                $('#brutto').val('');
                $('#netto').val('');
                $('#jumlah_retur').html('<option value="">--- Pilih Jumlah ---</option>');

                if (id_artikel !== '') {
                    // Panggil file PHP untuk mengambil data
                    $.ajax({
                        url: 'get_brand.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            id_artikel: id_artikel
                        },
                        success: function(response) {
                            if (response) {
                                // Isi input dengan data yang diterima dari server
                                $('#nama_brand').val(response.nama_brand);
                                $('#diskon').val(response.diskon);
                                $('#brutto').val(response.brutto);
                                $('#netto').val(response.netto);

                                // Buat dropdown jumlah retur secara dinamis
                                var jumlahStok = parseInt(response.stok);
                                var jumlahReturDropdown = $('#jumlah_retur');
                                jumlahReturDropdown.empty(); // Bersihkan opsi sebelumnya
                                jumlahReturDropdown.append($('<option>', {
                                    value: '',
                                    text: '--- Pilih Jumlah ---'
                                }));

                                if (jumlahStok > 0) {
                                    for (var i = 1; i <= jumlahStok; i++) {
                                        jumlahReturDropdown.append($('<option>', {
                                            value: i,
                                            text: i
                                        }));
                                    }
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX Error:', status, error);
                            alert('Gagal mengambil data. Silakan coba lagi.');
                        }
                    });
                }
            });
        });
    </script>
</body>

</html>