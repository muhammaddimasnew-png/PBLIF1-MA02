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
$v_kode = "";
$v_nama = "";
$v_dosen = "";

if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $q_edit = mysqli_query($koneksi, "SELECT * FROM mata_kuliah WHERE id_mk='$id_edit'");
    if (mysqli_num_rows($q_edit) == 1) {
        $edit = mysqli_fetch_assoc($q_edit);
        $v_id = $edit['id_mk'];
        $v_kode = $edit['kode_mk'];
        $v_nama = $edit['nama_mk'];
        $v_dosen = $edit['dosen'];
    }
}

// Tampil data (dengan pencarian)
$cari = "";
if (isset($_GET['search'])) {
    $cari = $_GET['search'];
}

$sql = "SELECT * FROM mata_kuliah WHERE 1=1";
if ($cari != "") {
    $sql = $sql . " AND (kode_mk LIKE '%$cari%' OR nama_mk LIKE '%$cari%' OR dosen LIKE '%$cari%')";
}
$sql = $sql . " ORDER BY nama_mk";
$result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Kuliah</title>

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

                    <a class="list-group-item list-group-item-action active" href="matkul.php">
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

            <h3 class="fw-bold mb-4">Data Master Mata Kuliah 📚</h3>

            <!-- FORM -->

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-success text-white">
                    <?php
                    if ($v_id != "") {
                        echo "Ubah Mata Kuliah";
                    } else {
                        echo "Tambah Mata Kuliah";
                    }
                    ?>
                </div>

                <div class="card-body">

                    <form method="POST" action="<?php if ($v_id != "") { echo "ubah_mk.php"; } else { echo "tambah_mk.php"; } ?>">

                        <input type="hidden" name="id_mk" value="<?php echo $v_id; ?>">

                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Kode MK <span class="text-danger">*</span></label>
                                <input type="text" name="kode_mk" value="<?php echo $v_kode; ?>" class="form-control" placeholder="Contoh: IF101">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                                <input type="text" name="nama_mk" value="<?php echo $v_nama; ?>" class="form-control" placeholder="Contoh: Dasar Pemrograman Web">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Dosen</label>
                                <input type="text" name="dosen" value="<?php echo $v_dosen; ?>" class="form-control" placeholder="Nama dosen pengampu">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">
                            <i class="bi bi-save"></i> Simpan
                        </button>

                        <?php if ($v_id != "") { ?>
                        <a href="matkul.php" class="btn btn-secondary mt-3">Batal</a>
                        <?php } else { ?>
                        <button type="reset" class="btn btn-secondary mt-3">Batal</button>
                        <?php } ?>

                    </form>

                </div>

            </div>

            <!-- PENCARIAN -->

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" action="">
                        <div class="input-group">
                            <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
                            <input type="text" name="search" value="<?php echo $cari; ?>" class="form-control"
                                placeholder="Cari kode, nama mata kuliah, atau dosen">
                            <a href="matkul.php" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TABEL -->

            <div class="card shadow-sm">

                <div class="card-header bg-dark text-white">Daftar Mata Kuliah</div>

                <div class="card-body table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr><th>No</th><th>Kode</th><th>Mata Kuliah</th><th>Dosen</th><th>Jumlah Tugas</th><th>Jumlah Jadwal</th><th>Aksi</th></tr>
                        </thead>

                        <tbody>

                        <?php
                        $no = 1;
                        while ($item = mysqli_fetch_assoc($result)) {
                            $id_item = $item['id_mk'];
                            $jml_tugas = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_tugas FROM tugas WHERE id_mk='$id_item'"));
                            $jml_jadwal = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_jadwal FROM jadwal_belajar WHERE id_mk='$id_item'"));
                        ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo $item['kode_mk']; ?></td>
                                <td><?php echo $item['nama_mk']; ?></td>
                                <td><?php echo $item['dosen']; ?></td>
                                <td><?php echo $jml_tugas; ?></td>
                                <td><?php echo $jml_jadwal; ?></td>
                                <td>
                                    <a href="matkul.php?edit=<?php echo $item['id_mk']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="hapus_mk.php?id_mk=<?php echo $item['id_mk']; ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php $no++; } ?>

                        <?php if (mysqli_num_rows($result) == 0) { ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    <?php
                                    if ($cari != "") {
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
                        Total: <strong><?php echo mysqli_num_rows($result); ?></strong> mata kuliah
                    </div>

                </div>

            </div>

        </div>

        </div>

    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
