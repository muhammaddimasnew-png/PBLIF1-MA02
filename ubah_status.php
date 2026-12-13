<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_POST['id_tugas'];
$status = $_POST['status'];

$result = mysqli_query($koneksi, "UPDATE tugas SET status='$status' WHERE id_tugas='$id'");

if ($result) {
    echo "<script>
        alert('Status Berhasil Diubah');
        window.location.href='tugas.php';
      </script>";
} else {
    echo "<script>
        alert('Gagal Mengubah Status');
        window.location.href='tugas.php';
      </script>";
}
?>
