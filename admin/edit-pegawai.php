<?php
$idx = $_GET['id'];
require_once "../config.php";

$sql = "select * from pegawai where id='$idx'";
$data = $db->query($sql);

if ($_POST['simpanEdit']) {
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $alamat = $_POST['alamat'];
    $jabatan = $_POST['jabatan'];

    $sql = "update mhs set nip='$nip', nama='$nama', gender='$jk', alamat='$alamat', jabatan='$jabatan' where id='$idx'";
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

                        switch ($d['jabatan']) {
                            case '1':
                                $jabatan = "Administrator";
                                break;
                            case '2':
                                $jabatan = "Cleaning Service";
                                break;
                            case '3':
                                $jabatan = "Garden Gate";
                                break;
                            case '4':
                                $jabatan = "Satpam";
                                break;
                            default:
                                $jabatan = "Tidak dikenal";
                                break;
                        }

                        echo "<tr><td>nip</td><td><input type='number' name='nip' value='$d[nip]' class='form-control'></td></tr>";
                        echo "<tr><td>NAMA</td><td><input type='text' name='nama' value='$d[nama]' class='form-control'></td></tr>";
                        echo "<tr><td>JENIS KELAMIN</td><td>
                              <input type='radio' name='jk' value='L' $jkL> Laki-laki
                              <input type='radio' name='jk' value='P' $jkP> Perempuan
                              </td></tr>";
                        echo "<tr><td>ALAMAT</td><td><textarea class='form-control' name='alamat'>$d[alamat]</textarea></td></tr>";
                        echo "<tr><td>jabatan</td><td>
                              <select name='jabatan' class='form-control'>
                                <option value='1' " . ($d['jabatan'] == '1' ? 'selected' : '') . ">Administrator</option>
                                <option value='2' " . ($d['jabatan'] == '2' ? 'selected' : '') . ">Cleaning Service/option>
                                <option value='3' " . ($d['jabatan'] == '3' ? 'selected' : '') . ">Garden Gate</option>
                                <option value='4' " . ($d['jabatan'] == '3' ? 'selected' : '') . ">Satpam</option>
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