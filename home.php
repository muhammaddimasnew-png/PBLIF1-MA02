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

// ringkasan singkat untuk halaman depan
$jml_belum_selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_tugas FROM tugas WHERE status<>'Selesai'"));
$jml_matkul = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_mk FROM mata_kuliah"));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Aplikasi Daftar Tugas Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="icon" href="logoapk1.png">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #f4f6f9;
        }
    </style>
</head>

<body>

    <!-- Navbar -->

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">

        <div class="container-fluid">

            <a class="navbar-brand fw-bold" href="home.php">
                <i class="bi bi-journal-check text-primary"></i>
                Aplikasi Daftar Tugas Mahasiswa
            </a>

            <div class="ms-auto d-flex align-items-center gap-3 fs-5">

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

    <!-- Hero -->

    <div class="container mt-5 pt-5">

        <div class="p-5 mb-4 bg-primary text-white rounded-4 shadow">

            <h1 class="display-5 fw-bold">
                Selamat Datang, <?php echo $_SESSION['nama']; ?>! 👋
            </h1>

            <p class="lead">
                Kelola mata kuliah, tugas, deadline, jadwal belajar,
                dan rekap tugasmu dalam satu aplikasi.
            </p>

            <p>
                Saat ini ada <strong><?php echo $jml_belum_selesai; ?></strong> tugas yang belum selesai
                dari <strong><?php echo $jml_matkul; ?></strong> mata kuliah.
            </p>

            <a href="dashboard.php" class="btn btn-light btn-lg">
                Buka Dashboard
            </a>

        </div>

    </div>

    <!-- Menu Cepat -->

    <div class="container">

        <h3 class="mb-4">Menu Cepat</h3>

        <div class="row g-4">

            <div class="col-md-4 col-lg">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-speedometer2 display-3 text-primary"></i>
                        <h5 class="mt-3">Dashboard</h5>
                        <a href="dashboard.php" class="btn btn-primary">Buka</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-lg">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-book display-3 text-secondary"></i>
                        <h5 class="mt-3">Mata Kuliah</h5>
                        <a href="matkul.php" class="btn btn-secondary">Buka</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-lg">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-plus-square display-3 text-success"></i>
                        <h5 class="mt-3">Tugas</h5>
                        <a href="tugas.php" class="btn btn-success">Buka</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-event display-3 text-warning"></i>
                        <h5 class="mt-3">Jadwal Belajar</h5>
                        <a href="jadwal.php" class="btn btn-warning">Buka</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-file-earmark-text display-3 text-danger"></i>
                        <h5 class="mt-3">Rekap</h5>
                        <a href="laporan.php" class="btn btn-danger">Buka</a>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Tentang -->

    <div class="container mt-5">

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <h4>Tentang Aplikasi</h4>

                <p>
                    Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa digunakan untuk
                    membantu mahasiswa mencatat mata kuliah, tugas, deadline,
                    jadwal belajar, dan rekap tugas secara teratur dan efisien.
                </p>

            </div>

        </div>

    </div>

    <footer class="text-center mt-5 mb-3">
        <small>
            © 2026 PBLIF1-MA02 -
            Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa
        </small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>