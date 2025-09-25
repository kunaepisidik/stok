<?php
require 'connection.php'; // Pastikan koneksi database sudah terhubung
checkLogin();

// function helper untuk hitung netto
function hitungDiskon($brutto, $diskonStr)
{
    $harga = $brutto;
    $diskons = explode('+', $diskonStr);
    foreach ($diskons as $d) {
        $d = (float) trim($d);
        if ($d > 0) {
            $harga -= ($harga * $d / 100);
        }
    }
    return round($harga);
}

if (isset($_POST['btnAddDatangBarang'])) {
    $id_brand     = intval($_POST['id_brand']);
    $nama_artikel = trim($_POST['nama_artikel']); // dari select2
    $tanggal      = $_POST['tanggal_datang'];
    $diskon       = trim($_POST['diskon']);       // contoh "50+20"
    $brutto       = intval($_POST['brutto']);     // hidden input (angka tanpa format ribuan)
    $stok         = intval($_POST['stok']);

    // hitung netto berdasarkan brutto & diskon
    $netto = hitungDiskon($brutto, $diskon);

    // 1. Cek apakah artikel sudah ada untuk brand ini
    $stmt = $conn->prepare("SELECT id_artikel FROM artikel WHERE nama_artikel = ? AND id_brand = ?");
    $stmt->bind_param("si", $nama_artikel, $id_brand);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // artikel sudah ada
        $id_artikel = $row['id_artikel'];

        // update stok & data terakhir
        $stmt = $conn->prepare("UPDATE artikel 
                        SET diskon = ?, brutto = ?, netto = ?, stok = stok + ?
                        WHERE id_artikel = ?");
        $stmt->bind_param("siiii", $diskon, $brutto, $netto, $stok, $id_artikel);

        $stmt->execute();
    } else {
        // 2. Insert artikel baru
        $stmt = $conn->prepare("INSERT INTO artikel 
            (id_brand, nama_artikel, diskon, brutto, netto, stok) 
            VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issiii", $id_brand, $nama_artikel, $diskon, $brutto, $netto, $stok);
        $stmt->execute();
        $id_artikel = $stmt->insert_id;
    }

    // 3. Simpan ke tabel datang_barang (sebagai history transaksi)
    $stmt = $conn->prepare("INSERT INTO datang_barang 
        (id_brand, id_artikel, tanggal_datang, diskon, brutto, stok) 
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissii", $id_brand, $id_artikel, $tanggal, $diskon, $brutto, $stok);

    if ($stmt->execute()) {
        setAlert("Berhasil", "Data datang barang berhasil ditambahkan", "success");
    } else {
        setAlert("Gagal", "Terjadi kesalahan saat menambahkan data", "error");
    }

    header("Location: datang_barang.php");
    exit;
}



$stmt = $conn->prepare("SELECT * FROM brand ORDER BY `id_brand` DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <?php include 'include/css.php'; ?>
    <title>Datang Barang</title>
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
                            <h1 class="m-0 text-dark">Datang Barang</h1>
                        </div>
                    </div>

                    <div class="row mb-3 justify-content-center">
                        <div class="col-auto">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-fw fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addDatangBarangModal">
                                <i class="fas fa-fw fa-plus"></i> Tambah Datang Barang
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Konten Utama -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row justify-content-center mb-3">
                        <div class="col-lg text-center">
                            <h5>Data Datang Barang</h5>
                        </div>
                    </div>

                    <div class="row">
                        <?php
                        $query = "SELECT db.*, b.nama_brand, a.nama_artikel 
                      FROM datang_barang db
                      JOIN brand b ON db.id_brand = b.id_brand
                      JOIN artikel a ON db.id_artikel = a.id_artikel
                      ORDER BY db.tanggal_datang DESC";
                        $result = $conn->query($query);

                        if ($result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                        ?>
                                <div class="col-lg-4 col-md-6">
                                    <div class="card shadow">
                                        <div class="card-body">
                                            <h5 class="card-title">
                                                <?= htmlspecialchars($row['nama_artikel']); ?>
                                            </h5>
                                            <h6 class="text-muted">
                                                Brand: <?= htmlspecialchars($row['nama_brand']); ?>
                                            </h6>
                                            <p class="mb-1"><i class="fas fa-calendar"></i> <?= date("d-m-Y", strtotime($row['tanggal_datang'])); ?></p>
                                            <p class="mb-1"><i class="fas fa-percent"></i> Diskon: <?= htmlspecialchars($row['diskon']); ?></p>
                                            <p class="mb-1"><i class="fas fa-money-bill"></i> Brutto: Rp <?= number_format($row['brutto'], 0, ',', '.'); ?></p>
                                            <p class="mb-1"><i class="fas fa-box"></i> Stok: <?= $row['stok']; ?></p>

                                            <a href="detail_brand.php?id=<?= $row['id_brand']; ?>"
                                                class="btn btn-info btn-sm w-100 mt-3">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            endwhile;
                        else: ?>
                            <div class="col text-center">
                                <div class="alert alert-warning text-bold">
                                    Tidak ada data datang barang.
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>



            <!-- Struktur Modal -->
            <div class="modal fade" id="addDatangBarangModal" tabindex="-1" role="dialog" aria-labelledby="addDatangBarangModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addDatangBarangModalLabel">
                                <i class="fas fa-box"></i> Tambah Datang Barang
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <form method="post">
                            <div class="modal-body">
                                <!-- Tanggal -->
                                <div class="form-group">
                                    <label for="tanggal_datang">Tanggal Datang</label>
                                    <input type="date" name="tanggal_datang" id="tanggal_datang" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="id_brand">Pilih Brand</label>
                                    <select name="id_brand" id="id_brand" class="form-control" required>
                                        <option value="">-- Pilih Brand --</option>
                                        <?php
                                        $brandList = mysqli_query($conn, "SELECT id_brand, nama_brand FROM brand ORDER BY nama_brand ASC");
                                        while ($a = mysqli_fetch_assoc($brandList)) {
                                            echo "<option value='{$a['id_brand']}'>" . htmlspecialchars($a['nama_brand']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <script>
                                    $(document).ready(function() {
                                        $('#id_brand').select2({
                                            placeholder: "-- Pilih Brand --",
                                            allowClear: true,
                                            width: '100%', // biar full lebar
                                            dropdownParent: $('#addDatangBarangModal') // <<< ini yang ditambah
                                        });
                                    });
                                </script>


                                <div class="form-group">
                                    <label for="nama_artikel">Pilih / Tambah Artikel</label>
                                    <select name="nama_artikel" id="nama_artikel" class="form-control" required>
                                        <?php
                                        $artikelList = mysqli_query($conn, "SELECT nama_artikel FROM artikel ORDER BY nama_artikel ASC");
                                        while ($a = mysqli_fetch_assoc($artikelList)) {
                                            echo "<option value='" . htmlspecialchars($a['nama_artikel']) . "'>" . htmlspecialchars($a['nama_artikel']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <script>
                                    $(document).ready(function() {
                                        $('#nama_artikel').select2({
                                            placeholder: "-- Pilih atau ketik Artikel --",
                                            tags: true, // ✅ ini yang bikin bisa input baru
                                            allowClear: true,
                                            width: '100%',
                                            dropdownParent: $('#addDatangBarangModal')
                                        });
                                    });
                                </script>

                                <div class="form-group">
                                    <label>Diskon (%)</label>
                                    <input type="text" name="diskon" class="form-control"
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
                                        <input type="text" id="brutto_display" class="form-control" required>
                                        <input type="hidden" name="brutto" id="brutto" value="">
                                    </div>
                                </div>
                                <script>
                                    // Format angka pakai titik ribuan
                                    function formatRibuan(angka) {
                                        return angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                                    }

                                    // Hilangkan titik saat ambil nilai asli
                                    function cleanRibuan(angka) {
                                        return angka.replace(/\./g, "");
                                    }

                                    const bruttoDisplay = document.getElementById("brutto_display");
                                    const bruttoHidden = document.getElementById("brutto");

                                    bruttoDisplay.addEventListener("input", function(e) {
                                        // Hapus semua non-digit
                                        let value = this.value.replace(/\D/g, "");

                                        // Update hidden input (untuk ke DB)
                                        bruttoHidden.value = value;

                                        // Tampilkan dengan format ribuan
                                        this.value = formatRibuan(value);
                                    });
                                </script>
                                <!-- Stok -->
                                <div class="form-group">
                                    <label for="stok">Stok</label>
                                    <input type="number" name="stok" id="stok" class="form-control" min="1" required>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-dismiss="modal">
                                    <i class="fas fa-fw fa-times"></i> Batal
                                </button>
                                <button type="submit" name="btnAddDatangBarang" class="btn btn-primary">
                                    <i class="fas fa-fw fa-save"></i> Simpan
                                </button>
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
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</body>

</html>