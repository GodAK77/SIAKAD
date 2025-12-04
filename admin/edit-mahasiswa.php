<?php
$idx = $_GET['id'];
require_once "../config.php";

$sql = "select * from mhs where id='$idx'";
$data = $db->query($sql);

if ($_POST['simpanEdit']) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $alamat = $_POST['alamat'];
    $prodi = $_POST['prodi'];

    $sql = "update mhs set nim='$nim', nama='$nama', gender='$jk', alamat='$alamat', prodi='$prodi' where id='$idx'";
    $hasil = $db->query($sql);

    if ($hasil) {
        echo "<div class='alert alert-success'>Data berhasil diedit!</div>. ";
    } else {
        echo "<div class='alert alert-danger'>Data gagal diedit!</div>. ";
    }
}
?>

<main class="app-main">
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Edit Mahasiswa</h3>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <form method="post" action="#">
                    <?php
                    foreach ($data as $d) {
                        if ($d['gender'] == 'L') {
                            $jkL = "checked";
                            $jkP = "";
                        } else {
                            $jkL = "";
                            $jkP = "checked";
                        }

                        switch ($d['prodi']) {
                            case '1':
                                $prodi = "Informatika";
                                break;
                            case '2':
                                $prodi = "Arsitektur";
                                break;
                            case '3':
                                $prodi = "Ilmu Lingkungan";
                                break;
                            default:
                                $prodi = "Tidak dikenal";
                                break;
                        }

                        echo "<tr><td>NIM</td><td><input type='number' name='nim' value='$d[nim]' class='form-control'></td></tr>";
                        echo "<tr><td>NAMA</td><td><input type='text' name='nama' value='$d[nama]' class='form-control'></td></tr>";
                        echo "<tr><td>JENIS KELAMIN</td><td>
                              <input type='radio' name='jk' value='L' $jkL> Laki-laki
                              <input type='radio' name='jk' value='P' $jkP> Perempuan
                              </td></tr>";
                        echo "<tr><td>ALAMAT</td><td><textarea class='form-control' name='alamat'>$d[alamat]</textarea></td></tr>";
                        echo "<tr><td>PRODI</td><td>
                              <select name='prodi' class='form-control'>
                                <option value='1' " . ($d['prodi'] == '1' ? 'selected' : '') . ">Informatika</option>
                                <option value='2' " . ($d['prodi'] == '2' ? 'selected' : '') . ">Arsitektur</option>
                                <option value='3' " . ($d['prodi'] == '3' ? 'selected' : '') . ">Ilmu Lingkungan</option>
                              </select>
                              </td></tr>";
                        echo "<tr><td></td><td><input type='submit' name='simpanEdit' value='Simpan Perubahan' class='btn btn-primary'></td></tr>";
                    }
                    ?>
                  </form>
                  <a href="./?p=mahasiswa" class="btn btn-secondary">Kembali</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>