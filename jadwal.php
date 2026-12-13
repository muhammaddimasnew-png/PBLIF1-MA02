<?php
session_start();
include 'koneksi.php';

// Harus login dulu
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Jumlah notifikasi di ikon lonceng (tugas belum selesai, deadline 0-3 hari lagi)
$q_notif = mysqli_query($koneksi, "SELECT id_tugas FROM tugas WHERE status<>'Selesai' AND DATEDIFF(deadline, CURDATE()) BETWEEN 0 AND 3");
$jumlah_notif = mysqli_num_rows($q_notif);

// Mode edit : isi form dengan data yang dipilih
$v_id = "";
$v_id_mk = "";
$v_tanggal = "";
$v_mulai = "";
$v_selesai = "";
$v_topik = "";

if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM jadwal_belajar WHERE id_jadwal='$id_edit'");
    if (mysqli_num_rows($q_edit) == 1) {
        $edit = mysqli_fetch_assoc($q_edit);
        $v_id = $edit['id_jadwal'];
        $v_id_mk = $edit['id_mk'];
        $v_tanggal = $edit['tanggal'];
        $v_mulai = $edit['jam_mulai'];
        $v_selesai = $edit['jam_selesai'];
        $v_topik = $edit['topik'];
    }
}

// Tampil data (dengan pencarian dan filter)
$cari = "";
if (isset($_GET['search'])) {
    $cari = $_GET['search'];
}
$f_mk = "";
if (isset($_GET['f_mk'])) {
    $f_mk = $_GET['f_mk'];
}
$f_waktu = "";
if (isset($_GET['f_waktu'])) {
    $f_waktu = $_GET['f_waktu'];
}
$f_awal = "";
if (isset($_GET['f_awal'])) {
    $f_awal = $_GET['f_awal'];
}
$f_akhir = "";
if (isset($_GET['f_akhir'])) {
    $f_akhir = $_GET['f_akhir'];
}

$sql = "SELECT j.*, m.kode_mk, m.nama_mk, DATEDIFF(j.tanggal, CURDATE()) AS selisih
        FROM jadwal_belajar j
        JOIN mata_kuliah m ON j.id_mk = m.id_mk
        WHERE 1=1";
if ($cari != "") {
    $sql = $sql . " AND (j.topik LIKE '%$cari%' OR m.nama_mk LIKE '%$cari%' OR m.kode_mk LIKE '%$cari%')";
}
if ($f_mk != "") {
    $sql = $sql . " AND j.id_mk='$f_mk'";
}
if ($f_waktu == "hari_ini") {
    $sql = $sql . " AND j.tanggal = CURDATE()";
}
if ($f_waktu == "mendatang") {
    $sql = $sql . " AND j.tanggal >= CURDATE()";
}
if ($f_awal != "") {
    $sql = $sql . " AND j.tanggal >= '$f_awal'";
}
if ($f_akhir != "") {
    $sql = $sql . " AND j.tanggal <= '$f_akhir'";
}
$sql = $sql . " ORDER BY j.tanggal ASC, j.jam_mulai ASC";
$result = mysqli_query($koneksi, $sql);

$ada_filter = false;
if ($cari != "" || $f_mk != "" || $f_waktu != "" || $f_awal != "" || $f_akhir != "") {
    $ada_filter = true;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Belajar</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .card {
            border: none;
            border-radius: 15px;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, .1);
        }

        .bi-bell-fill {
            cursor: pointer;
        }

        .list-group-item.active {
            background: #0d6efd;
            border-color: #0d6efd;
        }

        .stat-card {
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>

</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">

        <div class="container-fluid">

            <a class="navbar-brand fw-bold" href="home.php">
                <i class="bi bi-journal-check text-primary"></i>
                Aplikasi Daftar Tugas Mahasiswa
            </a>

            <!-- Pencarian tugas -->
            <form class="d-none d-md-flex mx-auto" method="GET" action="tugas.php" style="width:340px;">

                <div class="input-group">

                    <input type="text" name="search" class="form-control" placeholder="Cari tugas...">

                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-search"></i>
                    </button>

                </div>

            </form>

            <div class="ms-auto d-flex align-items-center gap-3 fs-5">

                <!-- Notifikasi -->
                <a href="dashboard.php#deadline" class="text-dark position-relative">
                    <i class="bi bi-bell-fill"></i>
                    <?php if ($jumlah_notif > 0) { ?>
                        <span class="badge rounded-pill bg-danger position-absolute top-0 start-100 translate-middle"
                            style="font-size:10px;"><?php echo $jumlah_notif; ?></span>
                    <?php } ?>
                </a>

                <a href="profil.php" class="text-dark" title="Profil">
                    <i class="bi bi-person-circle"></i>
                </a>

                <a href="logout.php" class="text-danger" title="Logout" onclick="return confirm('Yakin ingin logout?')">
                    <i class="bi bi-box-arrow-right"></i>
                </a>

            </div>

        </div>

    </nav>

    <div class="container-fluid mt-4 px-4">

        <div class="row">

            <!-- SIDEBAR MENU -->
            <div class="col-md-3 col-lg-2 mb-4">

                <div class="card shadow-sm">

                    <div class="list-group list-group-flush rounded-4">

                        <a class="list-group-item list-group-item-action" href="dashboard.php">
                            📊 Dashboard
                        </a>

                        <div class="list-group-item small fw-bold text-muted bg-light">DATA MASTER</div>

                        <a class="list-group-item list-group-item-action" href="matkul.php">
                            📚 Mata Kuliah
                        </a>

                        <div class="list-group-item small fw-bold text-muted bg-light">TRANSAKSI</div>

                        <a class="list-group-item list-group-item-action" href="tugas.php">
                            📝 Tugas
                        </a>

                        <a class="list-group-item list-group-item-action active" href="jadwal.php">
                            🗓️ Jadwal Belajar
                        </a>

                        <div class="list-group-item small fw-bold text-muted bg-light">LAPORAN</div>

                        <a class="list-group-item list-group-item-action" href="laporan.php">
                            📄 Rekap
                        </a>

                    </div>

                </div>

            </div>

            <!-- ISI HALAMAN -->
            <div class="col-md-9 col-lg-10">

                <h3 class="fw-bold mb-4">Jadwal Belajar 🗓️</h3>

                <!-- FORM -->

                <div class="card shadow-sm mb-4">

                    <div class="card-header bg-success text-white">
                        <?php
                        if ($v_id != "") {
                            echo "Ubah Jadwal Belajar";
                        } else {
                            echo "Tambah Jadwal Belajar";
                        }
                        ?>
                    </div>

                    <div class="card-body">

                        <form method="POST"
                            action="<?php if ($v_id != "") {
                                echo "ubah_jadwal.php";
                            } else {
                                echo "tambah_jadwal.php";
                            } ?>">

                            <input type="hidden" name="id_jadwal" value="<?php echo $v_id; ?>">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
                                    <select name="id_mk" class="form-select">
                                        <option value="">Pilih Mata Kuliah</option>
                                        <?php
                                        $q_pilih = mysqli_query($koneksi, "SELECT id_mk, kode_mk, nama_mk FROM mata_kuliah ORDER BY nama_mk");
                                        while ($m = mysqli_fetch_assoc($q_pilih)) {
                                            ?>
                                            <option value="<?php echo $m['id_mk']; ?>" <?php if ($v_id_mk == $m['id_mk']) {
                                                   echo "selected";
                                               } ?>>
                                                <?php echo $m['kode_mk'] . " - " . $m['nama_mk']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Topik <span class="text-danger">*</span></label>
                                    <input type="text" name="topik" value="<?php echo $v_topik; ?>" class="form-control"
                                        placeholder="Topik yang akan dipelajari">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal" value="<?php echo $v_tanggal; ?>"
                                        class="form-control" placeholder="">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                    <input type="time" name="jam_mulai" value="<?php echo $v_mulai; ?>"
                                        class="form-control" placeholder="">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                    <input type="time" name="jam_selesai" value="<?php echo $v_selesai; ?>"
                                        class="form-control" placeholder="">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mt-3">
                                <i class="bi bi-save"></i> Simpan
                            </button>

                            <?php if ($v_id != "") { ?>
                                <a href="jadwal.php" class="btn btn-secondary mt-3">Batal</a>
                            <?php } else { ?>
                                <button type="reset" class="btn btn-secondary mt-3">Batal</button>
                            <?php } ?>

                        </form>

                    </div>

                </div>

                <!-- PENCARIAN DAN FILTER -->

                <div class="card shadow-sm mb-4">

                    <div class="card-header bg-primary text-white">
                        <i class="bi bi-funnel"></i> Pencarian dan Filter
                    </div>

                    <div class="card-body">

                        <form method="GET" action="">

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Kata kunci</label>
                                    <input type="text" name="search" value="<?php echo $cari; ?>" class="form-control"
                                        placeholder="Cari topik atau mata kuliah">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Mata Kuliah</label>
                                    <select name="f_mk" class="form-select">
                                        <option value="">Semua Mata Kuliah</option>
                                        <?php
                                        $q_pilih = mysqli_query($koneksi, "SELECT id_mk, kode_mk, nama_mk FROM mata_kuliah ORDER BY nama_mk");
                                        while ($m = mysqli_fetch_assoc($q_pilih)) {
                                            ?>
                                            <option value="<?php echo $m['id_mk']; ?>" <?php if ($f_mk == $m['id_mk']) {
                                                   echo "selected";
                                               } ?>>
                                                <?php echo $m['kode_mk'] . " - " . $m['nama_mk']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tampilkan</label>
                                    <select name="f_waktu" class="form-select">
                                        <option value="">Semua jadwal</option>
                                        <option value="hari_ini" <?php if ($f_waktu == "hari_ini") {
                                            echo "selected";
                                        } ?>>Hari ini</option>
                                        <option value="mendatang" <?php if ($f_waktu == "mendatang") {
                                            echo "selected";
                                        } ?>>Hari ini dan mendatang</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tanggal dari</label>
                                    <input type="date" name="f_awal" value="<?php echo $f_awal; ?>" class="form-control"
                                        placeholder="">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tanggal sampai</label>
                                    <input type="date" name="f_akhir" value="<?php echo $f_akhir; ?>"
                                        class="form-control" placeholder="">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mt-3">
                                <i class="bi bi-search"></i> Cari
                            </button>

                            <a href="jadwal.php" class="btn btn-secondary mt-3">Reset</a>

                        </form>

                    </div>

                </div>

                <!-- TABEL -->

                <div class="card shadow-sm">

                    <div class="card-header bg-dark text-white">Daftar Jadwal Belajar</div>

                    <div class="card-body table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Waktu</th>
                                    <th>Mata Kuliah</th>
                                    <th>Topik</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php
                                $no = 1;
                                while ($item = mysqli_fetch_assoc($result)) {

                                    ?>
                                    <tr>
                                        <td><?php echo $no; ?></td>
                                        <td>
                                            <?php echo $item['tanggal']; ?>
                                            <?php
                                            if ($item['selisih'] == 0) {
                                                echo "<span class='badge bg-primary ms-1'>Hari ini</span>";
                                            }
                                            if ($item['selisih'] < 0) {
                                                echo "<span class='badge bg-secondary ms-1'>Lewat</span>";
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo $item['jam_mulai']; ?> - <?php echo $item['jam_selesai']; ?></td>
                                        <td><?php echo $item['nama_mk']; ?></td>
                                        <td><?php echo $item['topik']; ?></td>
                                        <td>
                                            <a href="jadwal.php?edit=<?php echo $item['id_jadwal']; ?>"
                                                class="btn btn-warning btn-sm">Edit</a>
                                            <a href="hapus_jadwal.php?id_jadwal=<?php echo $item['id_jadwal']; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php $no++;
                                } ?>

                                <?php if (mysqli_num_rows($result) == 0) { ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            <?php
                                            if ($ada_filter) {
                                                echo "Data tidak ditemukan";
                                            } else {
                                                echo "Belum ada data";
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                <?php } ?>

                            </tbody>

                        </table>

                        <div class="text-muted small">
                            Total: <strong><?php echo mysqli_num_rows($result); ?></strong> jadwal
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>