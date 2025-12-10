<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!--begin::Col-->
        <div class="col-sm-6"><h3 class="mb-0">Tambah Dosen</h3></div>
        <!--end::Col-->
        <!--begin::Col-->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard admin</li>
          </ol>
        </div>
        <!--end::Col-->
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content Header-->
  <!--begin::App Content-->
  <div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <!--begin::Col-->
        <div class="col-12">
          <!--begin::Card-->
          <div class="card">
            <!--begin::Card Header-->
            <div class="card-header">
              <!--begin::Card Title-->
              <h3 class="card-title">Dashboard Admin</h3>
              <!--end::Card Title-->
              <!--begin::Card Toolbar-->
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                  <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                  <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove">
                  <i class="bi bi-x-lg"></i>
                </button>
              </div>
              <!--end::Card Toolbar-->
            </div>
            <!--end::Card Header-->
            <!--begin::Card Body-->
            <div class="card-body">
              <!--begin::Row-->
              <div class="row">
                <!--begin::Col-->
                <div class="col-md-3">

                <?php
                // Inisialisasi semua variabel agar tidak error
                $nidn = $nama = $jk = $alamat = $matkul = '';
                $error = '';

                // Cek apakah form disubmit
                if (isset($_POST['simpan'])) {
                    // Ambil nilai dari form
                    $nidn = isset($_POST['nidn']) ? trim($_POST['nidn']) : '';
                    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
                    $jk = isset($_POST['jk']) ? $_POST['jk'] : '';
                    $alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';
                    $matkul = isset($_POST['matkul']) ? $_POST['matkul'] : '';

                    // Validasi: semua kolom wajib diisi
                    if (empty($nidn) || empty($nama) || empty($jk) || empty($alamat) || empty($matkul)) {
                        $error = "Semua kolom wajib diisi!";
                    } else {
                        // Jika semua terisi, simpan ke database
                        require_once '../config.php';
                        $waktu = date("Y-m-d H:i:s");
                        $ssql = "INSERT INTO dosen SET nidn='$nidn', nama='$nama', gender='$jk', alamat='$alamat', matkul='$matkul', waktu='$waktu'";
                        $tes = $db->query($ssql);
                        if ($tes) {
                            // Jika sukses, tampilkan pesan & kosongkan form
                            echo "<div class='alert alert-success'>Data berhasil disimpan.<br><a href='./?p=dosen' class='text-primary'>Lihat Data</a></div>";
                            // Reset form setelah sukses
                            $nidn = $nama = $jk = $alamat = $matkul = '';
                        } else {
                            echo "<div class='alert alert-danger'>Gagal menyimpan data.</div>";
                        }
                    }
                }
                ?>

                <?php if (!empty($error)): ?>
                  <div class="alert alert-warning"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="post" action="#">
                  <table>
                    <tr>
                      <td>NIDN</td>
                      <td><input type="number" name="nidn" class="form-control" value="<?= htmlspecialchars($nidn) ?>" required></td>
                    </tr>
                    <tr>
                      <td>Nama lengkap</td>
                      <td><input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($nama) ?>" required></td>
                    </tr>
                    <tr>
                      <td>Jenis Kelamin</td>
                      <td>
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="jk" value="L" id="jkL" <?php if ($jk == "L") echo "checked"; ?>>
                          <label class="form-check-label" for="jkL">Laki-laki</label>
                        </div>
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="jk" value="P" id="jkP" <?php if ($jk == "P") echo "checked"; ?>>
                          <label class="form-check-label" for="jkP">Perempuan</label>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td valign="top">Alamat</td>
                      <td><textarea name="alamat" class="form-control" style="width: 300px;"><?= htmlspecialchars($alamat) ?></textarea></td>
                    </tr>
                    <tr>
                      <td>Program Studi</td>
                      <td>
                        <select class="form-control" name="matkul">
                          <option value=""></option>
                          <option value="1" <?php if($matkul=="1") echo "selected"; ?>>Program Berbasis Objek</option>
                          <option value="2" <?php if($matkul=="2") echo "selected"; ?>>Program Berbasis Platform</option>
                          <option value="3" <?php if($matkul=="3") echo "selected"; ?>>Sistem Informasi</option>
                          <option value="4" <?php if($matkul=="4") echo "selected"; ?>>Sistem Basis Data</option>
                        </select>
                      </td>
                    </tr>
                    <tr>
                      <td></td>
                      <td><input type="submit" name="simpan" value="Simpan" class="btn btn-primary"></td>
                    </tr>
                  </table>
                </form>

                </div>
                <!--end::Col-->
              </div>
              <!--end::Row-->
            </div>
            <!--end::Card Body-->
          </div>
          <!--end::Card-->
        </div>
        <!--end::Col-->
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content-->
</main>