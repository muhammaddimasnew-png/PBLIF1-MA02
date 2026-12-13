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

$username = $_SESSION['username'];

$total = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_tugas FROM tugas"));
$belum_selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_tugas FROM tugas WHERE status<>'Selesai'"));
$selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_tugas FROM tugas WHERE status='Selesai'"));
$jml_matkul = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_mk FROM mata_kuliah"));
$jml_jadwal = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_jadwal FROM jadwal_belajar"));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>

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

                    <a class="list-group-item list-group-item-action" href="laporan.php">
                        📄 Rekap
                    </a>

                </div>

            </div>

        </div>

        <!-- ISI HALAMAN -->
        <div class="col-md-9 col-lg-10">

            <h3 class="fw-bold mb-4">Profil 👤</h3>

            <div class="row g-4">

                <div class="col-lg-4">
                    <div class="card shadow-sm"><div class="card-body text-center">
                        <i class="bi bi-person-circle text-primary" style="font-size:140px;"></i>
                        <h5 class="mt-3 mb-0"><?php echo $username; ?></h5>
                        <div class="text-muted">Mahasiswa</div>
                        <hr>
                        <div class="row text-center">
                            <div class="col-4"><h4><?php echo $total; ?></h4><small class="text-muted">Tugas</small></div>
                            <div class="col-4"><h4><?php echo $belum_selesai; ?></h4><small class="text-muted">Belum selesai</small></div>
                            <div class="col-4"><h4><?php echo $selesai; ?></h4><small class="text-muted">Selesai</small></div>
                        </div>
                        <div class="small text-muted mt-3"><?php echo $jml_matkul; ?> mata kuliah · <?php echo $jml_jadwal; ?> jadwal belajar</div>
                    </div></div>
                </div>

                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-dark text-white">Ganti Password</div>
                        <div class="card-body">
                            <form method="POST" action="ubah_password.php">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Password lama</label>
                                        <input type="password" name="password_lama" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Password baru</label>
                                        <input type="password" name="password_baru" class="form-control">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Konfirmasi password baru</label>
                                        <input type="password" name="konfirmasi" class="form-control">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary mt-3">Ganti Password</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        </div>

    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
