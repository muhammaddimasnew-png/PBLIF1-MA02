<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$lama = $_POST['password_lama'];
$baru = $_POST['password_baru'];
$konfirmasi = $_POST['konfirmasi'];

$cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$lama'");

if ($baru == "") {
    echo "<script>
        alert('Password baru wajib diisi!');
        window.location.href='profil.php';
      </script>";
} else if (mysqli_num_rows($cek) == 0) {
    echo "<script>
        alert('Password lama salah!');
        window.location.href='profil.php';
      </script>";
} else if ($baru != $konfirmasi) {
    echo "<script>
        alert('Konfirmasi password tidak sama!');
        window.location.href='profil.php';
      </script>";
} else {
    mysqli_query($koneksi, "UPDATE user SET password='$baru' WHERE username='$username'");
    echo "<script>
        alert('Password Berhasil Diubah');
        window.location.href='profil.php';
      </script>";
}
?>
