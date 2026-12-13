<?php
session_start();
include 'koneksi.php';

// Kalau sudah login, langsung ke home
if (isset($_SESSION['username'])) {
    header("Location: home.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $user = mysqli_real_escape_string($koneksi, $user);
    $pass = mysqli_real_escape_string($koneksi, $pass);

    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM user WHERE username='$user' AND password='$pass'"
    );

    $row = mysqli_fetch_array($data);

    if (mysqli_num_rows($data) > 0) {
        $_SESSION['nama'] = $row['nama'];
        header("Location: home.php");
        exit();
    } else {
        $error = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Tugas & Jadwal Belajar</title>
  <link rel="icon" href="logoapk1.png">

  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #fff;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .video-bg {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
    }
    .video-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.4);
      z-index: -1;
    }
    main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .login-box {
      background-color: #f2f2f2;
      padding: 40px 30px;
      border-radius: 20px;
      text-align: center;
      width: 320px;
      max-width: 100%;
      box-sizing: border-box;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .logo {
      width: 150px;
      margin-bottom: 10px;
    }
    .input-group {
      display: flex;
      align-items: center;
      background-color: #fff;
      border-radius: 30px;
      margin: 10px 0;
      padding: 10px 15px;
    }
    .icon {
      margin-right: 10px;
      font-size: 18px;
    }
    input {
      border: none;
      outline: none;
      width: 100%;
      font-size: 14px;
      background: transparent;
    }
    .login-btn {
      width: 100%;
      background-color: #004aad;
      color: white;
      border: none;
      border-radius: 30px;
      padding: 12px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 10px;
    }
    .login-btn:hover {
      background-color: #003a8c;
    }
    .register-btn {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 30px;
      background: #6c757d;
      color: white;
      margin-top: 10px;
      cursor: pointer;
      font-weight: bold;
    }
    .register-btn:hover {
      background: #545b62;
    }
    .note {
      font-size: 12px;
      margin-top: 30px;
      color: #333;
    }
    footer {
      text-align: center;
      font-size: 12px;
      padding: 10px;
      color: #fff;
    }
  </style>
</head>
<body>
  <video autoplay muted loop playsinline class="video-bg">
    <source src="videobg1.mp4" type="video/mp4">
  </video>
  <div class="video-overlay"></div>

  <main>
    <div class="login-box">
      <img src="logoapk1.png" alt="Logo DJ" class="logo">

      <?php if (isset($error)): ?>
      <div style="padding:10px;border-radius:8px;margin-bottom:12px;font-size:14px;text-align:center;background:#f8d7da;color:#842029;">
        <?php echo $error; ?>
      </div>
      <?php endif; ?>

      <form id="loginForm" method="POST" action="">
        <div class="input-group">
          <span class="icon">👤</span>
          <input type="text" name="username" id="username" placeholder="Username (NIM)">
        </div>

        <div class="input-group">
          <span class="icon">🔒</span>
          <input type="password" name="password" id="password" placeholder="Password">
        </div>

        <button type="submit" name="login" class="login-btn">LOGIN</button>
        <button
          type="button"
          class="register-btn"
          onclick="window.location.href='register.php'">
          REGISTER
        </button>
      </form>

      <p class="note">
        Harap login menggunakan NIM yang terdaftar di<br>
        <b>POLITEKNIK NEGERI BATAM</b> sebagai Username.
      </p>
    </div>
  </main>

  <footer>
    <p>© 2026 PBLIF1-MA02 - Aplikasi Daftar Tugas dan Jadwal Belajar Mahasiswa</p>
  </footer>

</body>
</html>
