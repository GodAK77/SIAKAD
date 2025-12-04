<?php
session_start();

if (isset($_POST['btnLogin'])) {
    $tuser = $_POST['tuser'] ?? '';
    $tpass = $_POST['tpass'] ?? '';

    // Pastikan file konfigurasi database ada dan berfungsi
    require_once "config.php";

    // Gunakan prepared statement untuk mencegah SQL Injection
    $stmt = $db->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->bind_param("s", $tuser);
    $stmt->execute();
    $hasil = $stmt->get_result();
    $data = $hasil->fetch_assoc();
    $jml = $hasil->num_rows;

    // Perbaikan utama: Ganti operator bitwise AND (&) menjadi operator logika AND (&&)
    if ($jml > 0 && md5($tpass) === $data['password']) {
        
        // Pastikan level pengguna ada sebelum menggunakannya
        if (isset($data['level'])) {
            $_SESSION['isLogin'] = true;
            $_SESSION['level'] = $data['level'];
            $_SESSION['user'] = $tuser;

            switch ($data['level']) {
                case 'admin':
                    header("Location: admin/");
                    exit();
                case 'dosen':
                    header("Location: dosen/");
                    exit();
                case 'mhs':
                    header("Location: mahasiswa/");
                case 'pegawai';
                    header("Location: pegawai");
                    exit();
                default:
                    // Kasus ini yang menghasilkan error "Level pengguna tidak valid." jika data['level']
                    // tidak cocok dengan 'admin', 'dosen', atau 'mhs'
                    $error = "Level pengguna tidak valid. (Level ditemukan: " . htmlspecialchars($data['level']) . ")";
                    $_SESSION['isLogin'] = false; // Reset session jika level tidak valid
            }
        } else {
            // Jika kolom 'level' tidak ditemukan di database
            $error = "Data pengguna tidak memiliki level.";
            $_SESSION['isLogin'] = false;
        }

    } else {
        // Login gagal (username tidak ditemukan atau password salah)
        $_SESSION['isLogin'] = false;
        $error = "Username atau password salah!";
    }
}
?>

<!doctype html>

<!doctype html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>AdminLTE 4 | Login Page</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <meta name="color-scheme" content="light dark" />
  <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
  <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
  <meta name="title" content="AdminLTE 4 | Login Page" />
  <meta name="author" content="ColorlibHQ" />
  <meta name="description" content="AdminLTE is a Free Bootstrap 5 Admin Dashboard..." />
  <meta name="keywords" content="bootstrap 5, admin dashboard, ..." />

  <!-- Fonts & Styles -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" media="print"
    onload="this.media='all'" />
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="assets/css/adminlte.css" />
</head>

<body class="login-page bg-body-secondary">
  <div class="login-box">
    <div class="login-logo">
      <a href="./"><b>SIAKAD</b></a> Login
    </div>
    <div class="card">
      <div class="card-body login-card-body">
        <?php if (isset($error)): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <form action="" method="post">
          <div class="input-group mb-3">
            <input type="text" name="tuser" class="form-control" placeholder="Username" required />
            <div class="input-group-text">
              <span class="bi bi-person"></span>
            </div>
          </div>
          <div class="input-group mb-3">
            <input type="password" name="tpass" class="form-control" placeholder="Password" required />
            <div class="input-group-text">
              <span class="bi bi-lock-fill"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-8">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="flexCheckDefault" />
                <label class="form-check-label" for="flexCheckDefault">Remember Me</label>
              </div>
            </div>
            <div class="col-4">
              <div class="d-grid gap-2">
                <button type="submit" name="btnLogin" class="btn btn-primary">Sign In</button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script
    src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"></script>
  <script src="../js/adminlte.js"></script>
</body>

</html>