<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id_tugas'];

$result = mysqli_query($koneksi, "DELETE FROM tugas WHERE id_tugas='$id'");

if ($result) {
    echo "<script>
        alert('Data Berhasil Dihapus');
        window.location.href='tugas.php';
      </script>";
} else {
    echo "<script>
        alert('Gagal Menghapus Data');
        window.location.href='tugas.php';
      </script>";
}
?>