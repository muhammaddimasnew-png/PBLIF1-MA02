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
$v_judul = "";
$v_diberikan = "";
$v_deadline = "";
$v_prioritas = "Sedang";
$v_status = "Belum Mulai";
$v_catatan = "";

if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM tugas WHERE id_tugas='$id_edit'");
    if (mysqli_num_rows($q_edit) == 1) {
        $edit = mysqli_fetch_assoc($q_edit);
        $v_id = $edit['id_tugas'];
        $v_id_mk = $edit['id_mk'];
        $v_judul = $edit['judul'];
        $v_diberikan = $edit['tgl_diberikan'];
        $v_deadline = $edit['deadline'];
        $v_prioritas = $edit['prioritas'];
        $v_status = $edit['status'];
        $v_catatan = $edit['catatan'];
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
$f_status = "";
if (isset($_GET['f_status'])) {
    $f_status = $_GET['f_status'];
}
$f_prioritas = "";
if (isset($_GET['f_prioritas'])) {
    $f_prioritas = $_GET['f_prioritas'];
}
$f_awal = "";
if (isset($_GET['f_awal'])) {
    $f_awal = $_GET['f_awal'];
}
$f_akhir = "";
if (isset($_GET['f_akhir'])) {
    $f_akhir = $_GET['f_akhir'];
}

$sql = "SELECT t.*, m.kode_mk, m.nama_mk, DATEDIFF(t.deadline, CURDATE()) AS sisa_hari
        FROM tugas t
        JOIN mata_kuliah m ON t.id_mk = m.id_mk
        WHERE 1=1";
if ($cari != "") {
    $sql = $sql . " AND (t.judul LIKE '%$cari%' OR m.nama_mk LIKE '%$cari%' OR m.kode_mk LIKE '%$cari%' OR t.catatan LIKE '%$cari%')";
}
if ($f_mk != "") {
    $sql = $sql . " AND t.id_mk='$f_mk'";
}
if ($f_status != "") {
    $sql = $sql . " AND t.status='$f_status'";
}
if ($f_prioritas != "") {
    $sql = $sql . " AND t.prioritas='$f_prioritas'";
}
if ($f_awal != "") {
    $sql = $sql . " AND t.deadline >= '$f_awal'";
}
if ($f_akhir != "") {
    $sql = $sql . " AND t.deadline <= '$f_akhir'";
}
$sql = $sql . " ORDER BY t.deadline ASC";
$result = mysqli_query($koneksi, $sql);

$ada_filter = false;
if ($cari != "" || $f_mk != "" || $f_status != "" || $f_prioritas != "" || $f_awal != "" || $f_akhir != "") {
    $ada_filter = true;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas</title>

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

                    <a class="list-group-item list-group-item-action active" href="tugas.php">
                        📝 Tugas
                    </a>

                    <a class="list-group-item list-group-item-action" href="jadwal.php">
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

            <h3 class="fw-bold mb-4">Tugas Kuliah 📝</h3>

            <!-- FORM -->

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-success text-white">
                    <?php
                    if ($v_id != "") {
                        echo "Ubah Tugas";
                    } else {
                        echo "Tambah Tugas";
                    }
                    ?>
                </div>

                <div class="card-body">

                    <form method="POST" action="<?php if ($v_id != "") { echo "ubah_tugas.php"; } else { echo "tambah_tugas.php"; } ?>">

                        <input type="hidden" name="id_tugas" value="<?php echo $v_id; ?>">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Judul Tugas <span class="text-danger">*</span></label>
                                <input type="text" name="judul" value="<?php echo $v_judul; ?>" class="form-control" placeholder="Judul tugas">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
                                <select name="id_mk" class="form-select">
                                    <option value="">Pilih Mata Kuliah</option>
                                    <?php
                                    $q_pilih = mysqli_query($koneksi, "SELECT id_mk, kode_mk, nama_mk FROM mata_kuliah ORDER BY nama_mk");
                                    while ($m = mysqli_fetch_assoc($q_pilih)) {
                                    ?>
                                    <option value="<?php echo $m['id_mk']; ?>" <?php if ($v_id_mk == $m['id_mk']) { echo "selected"; } ?>>
                                        <?php echo $m['kode_mk'] . " - " . $m['nama_mk']; ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tanggal Diberikan <span class="text-danger">*</span></label>
                                <input type="date" name="tgl_diberikan" value="<?php echo $v_diberikan; ?>" class="form-control" placeholder="">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Deadline <span class="text-danger">*</span></label>
                                <input type="date" name="deadline" value="<?php echo $v_deadline; ?>" class="form-control" placeholder="">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Prioritas <span class="text-danger">*</span></label>
                                <select name="prioritas" class="form-select">
                                    <option <?php if ($v_prioritas == "Rendah") { echo "selected"; } ?>>Rendah</option>
                                    <option <?php if ($v_prioritas == "Sedang") { echo "selected"; } ?>>Sedang</option>
                                    <option <?php if ($v_prioritas == "Tinggi") { echo "selected"; } ?>>Tinggi</option>

                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select">
                                    <option <?php if ($v_status == "Belum Mulai") { echo "selected"; } ?>>Belum Mulai</option>
                                    <option <?php if ($v_status == "Dikerjakan") { echo "selected"; } ?>>Dikerjakan</option>
                                    <option <?php if ($v_status == "Selesai") { echo "selected"; } ?>>Selesai</option>

                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Catatan</label>
                                <textarea name="catatan" rows="3" class="form-control" placeholder="Catatan tambahan (opsional)"><?php echo $v_catatan; ?></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">
                            <i class="bi bi-save"></i> Simpan
                        </button>

                        <?php if ($v_id != "") { ?>
                        <a href="tugas.php" class="btn btn-secondary mt-3">Batal</a>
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
                            <div class="col-md-6">
                                <label class="form-label">Kata kunci</label>
                                <input type="text" name="search" value="<?php echo $cari; ?>" class="form-control" placeholder="Cari judul, mata kuliah, atau catatan">
                            </div>
                            <div class="col-md-6">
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
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select name="f_status" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option <?php if ($f_status == "Belum Mulai") { echo "selected"; } ?>>Belum Mulai</option>
                                    <option <?php if ($f_status == "Dikerjakan") { echo "selected"; } ?>>Dikerjakan</option>
                                    <option <?php if ($f_status == "Selesai") { echo "selected"; } ?>>Selesai</option>

                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Prioritas</label>
                                <select name="f_prioritas" class="form-select">
                                    <option value="">Semua Prioritas</option>
                                    <option <?php if ($f_prioritas == "Rendah") { echo "selected"; } ?>>Rendah</option>
                                    <option <?php if ($f_prioritas == "Sedang") { echo "selected"; } ?>>Sedang</option>
                                    <option <?php if ($f_prioritas == "Tinggi") { echo "selected"; } ?>>Tinggi</option>

                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Deadline dari</label>
                                <input type="date" name="f_awal" value="<?php echo $f_awal; ?>" class="form-control" placeholder="">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Deadline sampai</label>
                                <input type="date" name="f_akhir" value="<?php echo $f_akhir; ?>" class="form-control" placeholder="">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">
                            <i class="bi bi-search"></i> Cari
                        </button>

                        <a href="tugas.php" class="btn btn-secondary mt-3">Reset</a>

                    </form>

                </div>

            </div>

            <!-- TABEL -->

            <div class="card shadow-sm">

                <div class="card-header bg-dark text-white">Daftar Tugas</div>

                <div class="card-body table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr><th>No</th><th>Judul</th><th>Mata Kuliah</th><th>Diberikan</th><th>Deadline</th><th>Prioritas</th><th>Status</th><th>Catatan</th><th>Aksi</th></tr>
                        </thead>

                        <tbody>

                        <?php
                        $no = 1;
                        while ($item = mysqli_fetch_assoc($result)) {
                            // warna badge prioritas
                            $warnaPrioritas = "success";
                            if ($item['prioritas'] == "Sedang") {
                                $warnaPrioritas = "warning text-dark";
                            }
                            if ($item['prioritas'] == "Tinggi") {
                                $warnaPrioritas = "danger";
                            }

                            // warna badge status
                            $warnaStatus = "secondary";
                            if ($item['status'] == "Dikerjakan") {
                                $warnaStatus = "primary";
                            }
                            if ($item['status'] == "Selesai") {
                                $warnaStatus = "success";
                            }
                        ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo $item['judul']; ?></td>
                                <td><?php echo $item['nama_mk']; ?></td>
                                <td><?php echo $item['tgl_diberikan']; ?></td>
                                <td>
                                    <?php echo $item['deadline']; ?>
                                    <?php
                                    // keterangan sisa waktu (hanya untuk tugas yang belum selesai)
                                    if ($item['status'] != "Selesai") {
                                        if ($item['sisa_hari'] < 0) {
                                            echo "<br><small class='text-danger fw-bold'>Lewat " . (-$item['sisa_hari']) . " hari</small>";
                                        } else if ($item['sisa_hari'] == 0) {
                                            echo "<br><small class='text-danger fw-bold'>Hari ini</small>";
                                        } else if ($item['sisa_hari'] <= 3) {
                                            echo "<br><small class='text-warning fw-bold'>H-" . $item['sisa_hari'] . "</small>";
                                        }
                                    }
                                    ?>
                                </td>
                                <td><span class="badge bg-<?php echo $warnaPrioritas; ?>"><?php echo $item['prioritas']; ?></span></td>
                                <td>
                                    <span class="badge bg-<?php echo $warnaStatus; ?>"><?php echo $item['status']; ?></span>

                                    <form method="POST" action="ubah_status.php" class="mt-2">
                                        <input type="hidden" name="id_tugas" value="<?php echo $item['id_tugas']; ?>">
                                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <option <?php if ($item['status'] == "Belum Mulai") { echo "selected"; } ?>>Belum Mulai</option>
                                            <option <?php if ($item['status'] == "Dikerjakan") { echo "selected"; } ?>>Dikerjakan</option>
                                            <option <?php if ($item['status'] == "Selesai") { echo "selected"; } ?>>Selesai</option>
                                        </select>
                                    </form>
                                </td>
                                <td><?php echo $item['catatan']; ?></td>
                                <td>
                                    <a href="tugas.php?edit=<?php echo $item['id_tugas']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="hapus_tugas.php?id_tugas=<?php echo $item['id_tugas']; ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php $no++; } ?>

                        <?php if (mysqli_num_rows($result) == 0) { ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted">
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
                        Total: <strong><?php echo mysqli_num_rows($result); ?></strong> tugas
                    </div>

                </div>

            </div>

        </div>

        </div>

    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
