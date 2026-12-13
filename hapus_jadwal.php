<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id_jadwal'];

$result = mysqli_query($koneksi, "DELETE FROM jadwal_belajar WHERE id_jadwal='$id'");

if ($result) {
    echo "<script>
        alert('Data Berhasil Dihapus');
        window.location.href='jadwal.php';
      </script>";
} else {
    echo "<script>
        alert('Gagal Menghapus Data');
        window.location.href='jadwal.php';
      </script>";
}
?>