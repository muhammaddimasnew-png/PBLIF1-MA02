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

// Ambil data dari database
$total = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_tugas FROM tugas"));
$belum_mulai = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_tugas FROM tugas WHERE status='Belum Mulai'"));
$dikerjakan = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_tugas FROM tugas WHERE status='Dikerjakan'"));
$selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_tugas FROM tugas WHERE status='Selesai'"));

// tugas belum selesai = Belum Mulai + Dikerjakan
$belum_selesai = $belum_mulai + $dikerjakan;

// lebar progress bar (persen dari seluruh tugas)
$w_belum = 0;
$w_kerja = 0;
$w_selesai = 0;
if ($total > 0) {
    $w_belum = $belum_mulai / $total * 100;
    $w_kerja = $dikerjakan / $total * 100;
    $w_selesai = $selesai / $total * 100;
}

// Tugas mendekati deadline (belum selesai, 7 hari ke depan, termasuk yang sudah lewat)
$q_deadline = mysqli_query($koneksi, "SELECT t.judul, t.deadline, t.prioritas, t.status, m.nama_mk, DATEDIFF(t.deadline, CURDATE()) AS sisa_hari
    FROM tugas t
    JOIN mata_kuliah m ON t.id_mk = m.id_mk
    WHERE t.status<>'Selesai' AND DATEDIFF(t.deadline, CURDATE()) <= 7
    ORDER BY t.deadline");

// Jadwal belajar hari ini
$q_jadwal = mysqli_query($koneksi, "SELECT j.jam_mulai, j.jam_selesai, j.topik, m.nama_mk
    FROM jadwal_belajar j
    JOIN mata_kuliah m ON j.id_mk = m.id_mk
    WHERE j.tanggal = CURDATE()
    ORDER BY j.jam_mulai");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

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

                        <a class="list-group-item list-group-item-action active" href="dashboard.php">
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

                        <a class="list-group-item list-group-item-action" href="laporan.php">
                            📄 Rekap
                        </a>

                    </div>

                </div>

            </div>

            <!-- ISI HALAMAN -->
            <div class="col-md-9 col-lg-10">

                <h3 class="fw-bold mb-4">Dashboard 📊</h3>

                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card stat-card shadow-sm">
                            <div class="card-body text-center">
                                <i class="bi bi-list-task text-primary display-4"></i>
                                <h5 class="mt-2">Belum Selesai</h5>
                                <h2><?php echo $belum_selesai; ?></h2><small class="text-muted">dari
                                    <?php echo $total; ?> tugas</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card shadow-sm">
                            <div class="card-body text-center">
                                <i class="bi bi-hourglass text-secondary display-4"></i>
                                <h5 class="mt-2">Belum Mulai</h5>
                                <h2><?php echo $belum_mulai; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card shadow-sm">
                            <div class="card-body text-center">
                                <i class="bi bi-clock-history text-warning display-4"></i>
                                <h5 class="mt-2">Dikerjakan</h5>
                                <h2><?php echo $dikerjakan; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card shadow-sm">
                            <div class="card-body text-center">
                                <i class="bi bi-check-circle-fill text-success display-4"></i>
                                <h5 class="mt-2">Selesai</h5>
                                <h2><?php echo $selesai; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5>Progress Penyelesaian Tugas</h5>
                        <div class="progress mt-3" style="height:25px;">
                            <div class="progress-bar bg-success" style="width:<?php echo $w_selesai; ?>%">
                                <?php echo $selesai; ?> dari <?php echo $total; ?> tugas selesai
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mb-4">

                    <div class="col-lg-7" id="deadline">
                        <div class="card shadow-sm h-100">
                            <div class="card-header bg-warning">🔔 Tugas Mendekati Deadline (7 hari ke depan)</div>
                            <div class="card-body table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tugas</th>
                                            <th>Mata Kuliah</th>
                                            <th>Deadline</th>
                                            <th>Sisa Waktu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($d = mysqli_fetch_assoc($q_deadline)) {
                                            $warnaSisa = "warning text-dark";
                                            if ($d['sisa_hari'] < 0) {
                                                $teksSisa = "Lewat " . (-$d['sisa_hari']) . " hari";
                                                $warnaSisa = "danger";
                                            } else if ($d['sisa_hari'] == 0) {
                                                $teksSisa = "Hari ini";
                                                $warnaSisa = "danger";
                                            } else {
                                                $teksSisa = "H-" . $d['sisa_hari'];
                                            }
                                            ?>
                                            <tr>
                                                <td>
                                                    <?php echo $d['judul']; ?>
                                                    <br><small class="text-muted"><?php echo $d['status']; ?> · Prioritas
                                                        <?php echo $d['prioritas']; ?></small>
                                                </td>
                                                <td><?php echo $d['nama_mk']; ?></td>
                                                <td><?php echo $d['deadline']; ?></td>
                                                <td><span
                                                        class="badge bg-<?php echo $warnaSisa; ?>"><?php echo $teksSisa; ?></span>
                                                </td>
                                            </tr>
                                        <?php } ?>

                                        <?php if (mysqli_num_rows($q_deadline) == 0) { ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">✅ Tidak ada tugas yang
                                                    mendekati deadline</td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="card shadow-sm h-100">
                            <div class="card-header bg-info text-white">🗓️ Jadwal Belajar Hari Ini</div>
                            <div class="card-body">
                                <ul class="list-group">
                                    <?php while ($j = mysqli_fetch_assoc($q_jadwal)) { ?>
                                        <li class="list-group-item">
                                            <strong><?php echo $j['jam_mulai']; ?> -
                                                <?php echo $j['jam_selesai']; ?></strong>
                                            · <?php echo $j['nama_mk']; ?>
                                            <br><small class="text-muted"><?php echo $j['topik']; ?></small>
                                        </li>
                                    <?php } ?>

                                    <?php if (mysqli_num_rows($q_jadwal) == 0) { ?>
                                        <li class="list-group-item text-muted">Tidak ada jadwal belajar hari ini</li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">Statistik Tugas Berdasarkan Status</div>
                    <div class="card-body">
                        <p class="mb-1">Belum Mulai: <strong><?php echo $belum_mulai; ?></strong></p>
                        <div class="progress mb-3" style="height:20px;">
                            <div class="progress-bar bg-secondary" style="width:<?php echo $w_belum; ?>%"></div>
                        </div>
                        <p class="mb-1">Dikerjakan: <strong><?php echo $dikerjakan; ?></strong></p>
                        <div class="progress mb-3" style="height:20px;">
                            <div class="progress-bar bg-primary" style="width:<?php echo $w_kerja; ?>%"></div>
                        </div>
                        <p class="mb-1">Selesai: <strong><?php echo $selesai; ?></strong></p>
                        <div class="progress" style="height:20px;">
                            <div class="progress-bar bg-success" style="width:<?php echo $w_selesai; ?>%"></div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>