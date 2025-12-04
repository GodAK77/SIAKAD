<?php
if ($_POST['btnsimpan'] ?? false) {
    $pwdBaru1 = $_POST['pwdBaru1'] ?? '';
    $pwdBaru2 = $_POST['pwdBaru2'] ?? '';

    if ($pwdBaru1 !== $pwdBaru2) {
        echo "<script>alert('Password Tidak Sesuai');</script>";
    } else {
        echo "<script>alert('Password Sudah Sesuai');</script>";
    }
}
?>

<main class="app-main">
  <!-- App Content Header -->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Dashboard Admin</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard admin</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- App Content -->
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Ganti Password</h3>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                  <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                  <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove">
                  <i class="bi bi-x-lg"></i>
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <form method="post" action="">
                    <table class="table table-borderless">
                      <tr>
                        <td><label>Password Lama</label></td>
                        <td><input type="password" name="pwdLama" required class="form-control"></td>
                      </tr>
                      <tr>
                        <td><label>Password Baru</label></td>
                        <td><input type="password" name="pwdBaru1" required class="form-control"></td>
                      </tr>
                      <tr>
                        <td><label>Ulangi Password Baru</label></td>
                        <td><input type="password" name="pwdBaru2" required class="form-control"></td>
                      </tr>
                      <tr>
                        <td></td>
                        <td><input type="submit" name="btnsimpan" value="Submit" class="btn btn-success"></td>
                      </tr>
                    </table>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>