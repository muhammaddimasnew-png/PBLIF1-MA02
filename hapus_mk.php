<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id_mk'];

// mata kuliah yang masih dipakai tugas atau jadwal tidak boleh dihapus
$pakai_tugas = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_tugas FROM tugas WHERE id_mk='$id'"));
$pakai_jadwal = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_jadwal FROM jadwal_belajar WHERE id_mk='$id'"));

if ($pakai_tugas > 0 || $pakai_jadwal > 0) {
    echo "<script>
        alert('Mata kuliah tidak bisa dihapus karena masih dipakai oleh tugas atau jadwal belajar!');
        window.location.href='matkul.php';
      </script>";
    exit();
}

$result = mysqli_query($koneksi, "DELETE FROM mata_kuliah WHERE id_mk='$id'");

if ($result) {
    echo "<script>
        alert('Data Berhasil Dihapus');
        window.location.href='matkul.php';
      </script>";
} else {
    echo "<script>
        alert('Gagal Menghapus Data');
        window.location.href='matkul.php';
      </script>";
}
?>