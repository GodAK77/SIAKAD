<?php
// Pastikan session dimulai
session_start();
if (!isset($_SESSION['isLogin']) || $_SESSION['isLogin'] !== true || $_SESSION['level'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Koneksi database
require_once "../config.php";

// Hitung jumlah berdasarkan level di tabel users
$dosen = $db->query("SELECT COUNT(*) as total FROM user WHERE level = 'dosen'")->fetch_assoc()['total'];
$mahasiswa = $db->query("SELECT COUNT(*) as total FROM user WHERE level = 'mahasiwa'")->fetch_assoc()['total'];
$pegawai = $db->query("SELECT COUNT(*) as total FROM user WHERE level = 'pegawai'")->fetch_assoc()['total'];
?>
<!-- App Content -->
<div class="app-content">
  <div class="container-fluid">
    <!-- Container untuk menengahkan card -->
    <div class="container mt-4">
      <div class="row justify-content-center">
        <!-- Card: Mahasiswa -->
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
              <div class="flex-grow-1">
                <h5 class="text-dark mb-1">Mahasiswa</h5>
                <h2 class="text-dark mb-0"><?php echo $mahasiswa; ?></h2>
              </div>
              <div class="bg-primary p-3 rounded-circle text-white">
                <i class="bi bi-people fs-2"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Card: Dosen -->
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
              <div class="flex-grow-1">
                <h5 class="text-dark mb-1">Dosen</h5>
                <h2 class="text-dark mb-0"><?php echo $dosen; ?></h2>
              </div>
              <div class="bg-success p-3 rounded-circle text-white">
                <i class="bi bi-person-video3 fs-2"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Card: Pegawai -->
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
              <div class="flex-grow-1">
                <h5 class="text-dark mb-1">Pegawai</h5>
                <h2 class="text-dark mb-0"><?php echo $pegawai; ?></h2>
              </div>
              <div class="bg-warning p-3 rounded-circle text-white">
                <i class="bi bi-person-workspace fs-2"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Welcome Message -->
    <div class="container mt-4">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Selamat Datang, Admin!</h3>
            </div>
            <div class="card-body">
              <h1>WELCOME</h1>
              <p>Gunakan menu di sebelah kiri untuk mengelola data sistem.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>