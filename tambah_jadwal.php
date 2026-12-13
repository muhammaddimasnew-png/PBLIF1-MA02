<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$id_mk = $_POST['id_mk'];
$tanggal = $_POST['tanggal'];
$jam_mulai = $_POST['jam_mulai'];
$jam_selesai = $_POST['jam_selesai'];
$topik = $_POST['topik'];

// field wajib tidak boleh kosong
if ($id_mk == "" || $tanggal == "" || $jam_mulai == "" || $jam_selesai == "" || $topik == "") {
    echo "<script>
        alert('Semua field wajib diisi!');
        window.location.href='jadwal.php';
      </script>";
    exit();
}

// jam selesai harus setelah jam mulai
if ($jam_selesai <= $jam_mulai) {
    echo "<script>
        alert('Jam selesai harus lebih besar dari jam mulai!');
        window.location.href='jadwal.php';
      </script>";
    exit();
}

$input = mysqli_query(
    $koneksi,
    "INSERT INTO jadwal_belajar (id_mk, tanggal, jam_mulai, jam_selesai, topik)
     VALUES ('$id_mk', '$tanggal', '$jam_mulai', '$jam_selesai', '$topik')"
);

if ($input) {
    echo "<script>
        alert('Data Berhasil Disimpan');
        window.location.href='jadwal.php';
      </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data');
        window.location.href='jadwal.php';
      </script>";
}
?>
