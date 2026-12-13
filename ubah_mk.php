<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id = $_POST['id_mk'];
$kode = $_POST['kode_mk'];
$nama = $_POST['nama_mk'];
$dosen = $_POST['dosen'];

if ($kode == "" || $nama == "") {
    echo "<script>
        alert('Kode dan nama mata kuliah wajib diisi!');
        window.location.href='matkul.php';
      </script>";
    exit();
}

// kode tidak boleh sama dengan mata kuliah lain
$cek = mysqli_query($koneksi, "SELECT id_mk FROM mata_kuliah WHERE kode_mk='$kode' AND id_mk<>'$id'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Kode mata kuliah sudah dipakai!');
        window.location.href='matkul.php';
      </script>";
    exit();
}

$result = mysqli_query(
    $koneksi,
    "UPDATE mata_kuliah
     SET kode_mk='$kode',
         nama_mk='$nama',
         dosen='$dosen'
     WHERE id_mk='$id'"
);

if ($result) {
    echo "<script>
        alert('Data Berhasil Diubah');
        window.location.href='matkul.php';
      </script>";
} else {
    echo "<script>
        alert('Gagal Mengubah Data');
        window.location.href='matkul.php';
      </script>";
}
?>
