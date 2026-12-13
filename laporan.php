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

// Filter laporan (periode deadline dan mata kuliah)
$f_awal = "";
if (isset($_GET['f_awal'])) {
    $f_awal = $_GET['f_awal'];
}
$f_akhir = "";
if (isset($_GET['f_akhir'])) {
    $f_akhir = $_GET['f_akhir'];
}
$f_mk = "";
if (isset($_GET['f_mk'])) {
    $f_mk = $_GET['f_mk'];
}

// tanggal awal tidak boleh lebih besar dari tanggal akhir
$pesan_error = "";
if ($f_awal != "" && $f_akhir != "" && $f_awal > $f_akhir) {
    $pesan_error = "Tanggal awal tidak boleh lebih besar dari tanggal akhir, filter periode diabaikan.";
    $f_awal = "";
    $f_akhir = "";
}

// syarat periode deadline (alias tabel tugas = t)
$syarat_tgl = "";
if ($f_awal != "") {
    $syarat_tgl = $syarat_tgl . " AND t.deadline >= '$f_awal'";
}
if ($f_akhir != "") {
    $syarat_tgl = $syarat_tgl . " AND t.deadline <= '$f_akhir'";
}
$syarat = $syarat_tgl;
if ($f_mk != "") {
    $syarat = $syarat . " AND t.id_mk = '$f_mk'";
}

// REKAP 1 : jumlah tugas berdasarkan status
$jml_bm = mysqli_num_rows(mysqli_query($koneksi, "SELECT t.id_tugas FROM tugas t WHERE t.status='Belum Mulai' $syarat"));
$jml_dk = mysqli_num_rows(mysqli_query($koneksi, "SELECT t.id_tugas FROM tugas t WHERE t.status='Dikerjakan' $syarat"));
$jml_sl = mysqli_num_rows(mysqli_query($koneksi, "SELECT t.id_tugas FROM tugas t WHERE t.status='Selesai' $syarat"));
$total_status = $jml_bm + $jml_dk + $jml_sl;

// REKAP 2 : jumlah tugas per mata kuliah (dan per status)
$sql_mk = "SELECT id_mk, kode_mk, nama_mk FROM mata_kuliah WHERE 1=1";
if ($f_mk != "") {
    $sql_mk = $sql_mk . " AND id_mk = '$f_mk'";
}
$sql_mk = $sql_mk . " ORDER BY nama_mk";
$q_rekap_mk = mysqli_query($koneksi, $sql_mk);

$tot_bm = 0;
$tot_dk = 0;
$tot_sl = 0;
$tot_all = 0;

// REKAP 3 : daftar tugas pada rentang deadline tertentu
$q_daftar = mysqli_query($koneksi, "SELECT t.judul, t.deadline, t.prioritas, t.status, m.kode_mk, m.nama_mk
    FROM tugas t
    JOIN mata_kuliah m ON t.id_mk = m.id_mk
    WHERE 1=1 $syarat
    ORDER BY t.deadline, t.id_tugas");
$nomor = 1;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari tugas...">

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

                <a href="logout.php" class="text-danger" title="Logout"
                    onclick="return confirm('Yakin ingin logout?')">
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

                    <a class="list-group-item list-group-item-action" href="jadwal.php">
                        🗓️ Jadwal Belajar
                    </a>

                    <div class="list-group-item small fw-bold text-muted bg-light">LAPORAN</div>

                    <a class="list-group-item list-group-item-action active" href="laporan.php">
                        📄 Rekap
                    </a>

                </div>

            </div>

        </div>

        <!-- ISI HALAMAN -->
        <div class="col-md-9 col-lg-10">

            <h3 class="fw-bold mb-4">Rekap Laporan 📄</h3>

            <?php if ($pesan_error != "") { ?>
            <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
            <?php } ?>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white"><i class="bi bi-funnel"></i> Filter Laporan</div>
                <div class="card-body">
                    <form method="GET" action="">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Deadline dari</label>
                                <input type="date" name="f_awal" value="<?php echo $f_awal; ?>" class="form-control" placeholder="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Deadline sampai</label>
                                <input type="date" name="f_akhir" value="<?php echo $f_akhir; ?>" class="form-control" placeholder="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mata Kuliah</label>
                                <select name="f_mk" class="form-select">
                                    <option value="">Semua Mata Kuliah</option>
                                    <?php
                                    $q_pilih = mysqli_query($koneksi, "SELECT id_mk, kode_mk, nama_mk FROM mata_kuliah ORDER BY nama_mk");
                                    while ($m = mysqli_fetch_assoc($q_pilih)) {
                                    ?>
                                    <option value="<?php echo $m['id_mk']; ?>" <?php if ($f_mk == $m['id_mk']) { echo "selected"; } ?>>
                                        <?php echo $m['kode_mk'] . " - " . $m['nama_mk']; ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-search"></i> Tampilkan</button>
                        <a href="laporan.php" class="btn btn-secondary mt-3">Reset</a>
                    </form>
                </div>
            </div>

            <div class="row g-4 mb-4">

                <div class="col-lg-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-dark text-white">Rekap Tugas Berdasarkan Status</div>
                        <div class="card-body table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light"><tr><th>Status</th><th class="text-end">Jumlah</th></tr></thead>
                                <tbody>
                                    <tr><td>Belum Mulai</td><td class="text-end"><?php echo $jml_bm; ?></td></tr>
                                    <tr><td>Dikerjakan</td><td class="text-end"><?php echo $jml_dk; ?></td></tr>
                                    <tr><td>Selesai</td><td class="text-end"><?php echo $jml_sl; ?></td></tr>
                                </tbody>
                                <tfoot><tr class="table-secondary fw-bold"><td>Total Tugas</td><td class="text-end"><?php echo $total_status; ?></td></tr></tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-dark text-white">Rekap Tugas per Mata Kuliah</div>
                        <div class="card-body table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light"><tr><th>Kode</th><th>Mata Kuliah</th><th class="text-end">Belum Mulai</th><th class="text-end">Dikerjakan</th><th class="text-end">Selesai</th><th class="text-end">Total</th></tr></thead>
                                <tbody>
                                <?php while ($r = mysqli_fetch_assoc($q_rekap_mk)) {
                                    // hitung jumlah tugas mata kuliah ini per status
                                    $id_r = $r['id_mk'];
                                    $bm = mysqli_num_rows(mysqli_query($koneksi, "SELECT t.id_tugas FROM tugas t WHERE t.id_mk='$id_r' AND t.status='Belum Mulai' $syarat_tgl"));
                                    $dk = mysqli_num_rows(mysqli_query($koneksi, "SELECT t.id_tugas FROM tugas t WHERE t.id_mk='$id_r' AND t.status='Dikerjakan' $syarat_tgl"));
                                    $sl = mysqli_num_rows(mysqli_query($koneksi, "SELECT t.id_tugas FROM tugas t WHERE t.id_mk='$id_r' AND t.status='Selesai' $syarat_tgl"));
                                    $tot = $bm + $dk + $sl;

                                    $tot_bm = $tot_bm + $bm;
                                    $tot_dk = $tot_dk + $dk;
                                    $tot_sl = $tot_sl + $sl;
                                    $tot_all = $tot_all + $tot;
                                ?>
                                    <tr>
                                        <td><?php echo $r['kode_mk']; ?></td>
                                        <td><?php echo $r['nama_mk']; ?></td>
                                        <td class="text-end"><?php echo $bm; ?></td>
                                        <td class="text-end"><?php echo $dk; ?></td>
                                        <td class="text-end"><?php echo $sl; ?></td>
                                        <td class="text-end fw-bold"><?php echo $tot; ?></td>
                                    </tr>
                                <?php } ?>

                                <?php if (mysqli_num_rows($q_rekap_mk) == 0) { ?>
                                    <tr><td colspan="6" class="text-center text-muted">Data tidak ditemukan</td></tr>
                                <?php } ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-secondary fw-bold">
                                        <td colspan="2">Total Tugas</td>
                                        <td class="text-end"><?php echo $tot_bm; ?></td>
                                        <td class="text-end"><?php echo $tot_dk; ?></td>
                                        <td class="text-end"><?php echo $tot_sl; ?></td>
                                        <td class="text-end"><?php echo $tot_all; ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    Daftar Tugas
                    <?php
                    if ($f_awal != "" || $f_akhir != "") {
                        echo " dengan Deadline ";
                        if ($f_awal != "") {
                            echo "dari " . $f_awal . " ";
                        }
                        if ($f_akhir != "") {
                            echo "sampai " . $f_akhir;
                        }
                    }
                    ?>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light"><tr><th>No</th><th>Judul</th><th>Mata Kuliah</th><th>Deadline</th><th>Prioritas</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php while ($item = mysqli_fetch_assoc($q_daftar)) {
                            $warnaStatus = "secondary";
                            if ($item['status'] == "Dikerjakan") {
                                $warnaStatus = "primary";
                            }
                            if ($item['status'] == "Selesai") {
                                $warnaStatus = "success";
                            }
                        ?>
                            <tr>
                                <td><?php echo $nomor; ?></td>
                                <td><?php echo $item['judul']; ?></td>
                                <td><?php echo $item['nama_mk']; ?></td>
                                <td><?php echo $item['deadline']; ?></td>
                                <td><?php echo $item['prioritas']; ?></td>
                                <td><span class="badge bg-<?php echo $warnaStatus; ?>"><?php echo $item['status']; ?></span></td>
                            </tr>
                        <?php $nomor++; } ?>

                        <?php if (mysqli_num_rows($q_daftar) == 0) { ?>
                            <tr><td colspan="6" class="text-center text-muted">Data tidak ditemukan</td></tr>
                        <?php } ?>
                        </tbody>
                    </table>
                    <div class="fw-bold">Jumlah tugas: <?php echo mysqli_num_rows($q_daftar); ?></div>
                </div>
            </div>

        </div>

        </div>

    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
