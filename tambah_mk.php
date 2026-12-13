<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$kode = $_POST['kode_mk'];
$nama = $_POST['nama_mk'];
$dosen = $_POST['dosen'];

// field wajib tidak boleh kosong
if ($kode == "" || $nama == "") {
    echo "<script>
        alert('Kode dan nama mata kuliah wajib diisi!');
        window.location.href='matkul.php';
      </script>";
    exit();
}

// kode mata kuliah tidak boleh sama
$cek = mysqli_query($koneksi, "SELECT id_mk FROM mata_kuliah WHERE kode_mk='$kode'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Kode mata kuliah sudah dipakai!');
        window.location.href='matkul.php';
      </script>";
    exit();
}

$input = mysqli_query(
    $koneksi,
    "INSERT INTO mata_kuliah (kode_mk, nama_mk, dosen)
     VALUES ('$kode', '$nama', '$dosen')"
);

if ($input) {
    echo "<script>
        alert('Data Berhasil Disimpan');
        window.location.href='matkul.php';
      </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data');
        window.location.href='matkul.php';
      </script>";
}
?>
