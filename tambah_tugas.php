<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id_mk = $_POST['id_mk'];
$judul = $_POST['judul'];
$tgl_diberikan = $_POST['tgl_diberikan'];
$deadline = $_POST['deadline'];
$prioritas = $_POST['prioritas'];
$status = $_POST['status'];
$catatan = $_POST['catatan'];

// field wajib tidak boleh kosong
if ($judul == "" || $id_mk == "" || $tgl_diberikan == "" || $deadline == "") {
    echo "<script>
        alert('Judul, mata kuliah, tanggal diberikan, dan deadline wajib diisi!');
        window.location.href='tugas.php';
      </script>";
    exit();
}

// deadline tidak boleh sebelum tanggal diberikan
if ($deadline < $tgl_diberikan) {
    echo "<script>
        alert('Deadline tidak boleh lebih awal dari tanggal diberikan!');
        window.location.href='tugas.php';
      </script>";
    exit();
}

$input = mysqli_query(
    $koneksi,
    "INSERT INTO tugas (id_mk, judul, tgl_diberikan, deadline, prioritas, status, catatan)
     VALUES ('$id_mk', '$judul', '$tgl_diberikan', '$deadline', '$prioritas', '$status', '$catatan')"
);

if ($input) {
    echo "<script>
        alert('Data Berhasil Disimpan');
        window.location.href='tugas.php';
      </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data');
        window.location.href='tugas.php';
      </script>";
}
?>
