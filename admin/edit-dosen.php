<?php
$idx = $_GET['id'];
require_once "../config.php";

$sql = "select * from dosen where id='$idx'";
$data = $db->query($sql);

if ($_POST['simpanEdit']) {
    $nidn = $_POST['nidn'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $alamat = $_POST['alamat'];
    $matkul = $_POST['matkul'];

    $sql = "update mhs set nidn='$nidn', nama='$nama', gender='$jk', alamat='$alamat', matkul='$matkul' where id='$idx'";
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
              <h3 class="card-title">Edit Dosen</h3>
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

                        switch ($d['matkul']) {
                            case '1':
                                $matkul = "Pemograman Berbasis Objek";
                                break;
                            case '2':
                                $matkul = "Pemograman Berbasis Platform";
                                break;
                            case '3':
                                $matkul = "Sistem Informasi";
                                break;
                            case '4':
                                $matkul = "Sistem Basis Data";
                                break;
                            default:
                                $matkul = "Tidak dikenal";
                                break;
                        }

                        echo "<tr><td>nidn</td><td><input type='number' name='nidn' value='$d[nidn]' class='form-control'></td></tr>";
                        echo "<tr><td>NAMA</td><td><input type='text' name='nama' value='$d[nama]' class='form-control'></td></tr>";
                        echo "<tr><td>JENIS KELAMIN</td><td>
                              <input type='radio' name='jk' value='L' $jkL> Laki-laki
                              <input type='radio' name='jk' value='P' $jkP> Perempuan
                              </td></tr>";
                        echo "<tr><td>ALAMAT</td><td><textarea class='form-control' name='alamat'>$d[alamat]</textarea></td></tr>";
                        echo "<tr><td>matkul</td><td>
                              <select name='matkul' class='form-control'>
                                <option value='1' " . ($d['matkul'] == '1' ? 'selected' : '') . ">Pemograman Berbasis Objek</option>
                                <option value='2' " . ($d['matkul'] == '2' ? 'selected' : '') . ">Pemograman Berbasis Platform</option>
                                <option value='3' " . ($d['matkul'] == '3' ? 'selected' : '') . ">Sistem Informasi</option>
                                <option value='4' " . ($d['matkul'] == '3' ? 'selected' : '') . ">Sistem Basis Data</option>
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