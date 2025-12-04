<?php
require_once "../config.php";
$keyword = $_POST['keyword'] ?? '';
$category = $_POST['category'] ?? '';

$sql = "select * from mhs";

if (isset($_POST['cari']) && !empty($keyword) && !empty($category)) {
    if ($category == "prodi") {
        if ($keyword == "INF") {
            $prodi = 1;
        } elseif ($keyword == "ARS") {
            $prodi = 2;
        } elseif ($keyword == "ILK") {
            $prodi = 3;
        }
        $sql = "select * from mhs where prodi = '$prodi'";
    } else {
        $sql = "select * from mhs where $category like '%$keyword%'";
    }
}

$data = $db->query($sql);
$nomor = 0; 
?>

<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Dashboard mahasiswa</h3>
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
  <!--end::App Content Header-->
  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Dashboard Admin</h3>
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
                 <div class="d-flex align-items-center gap-3 mb-3 flex-wrap" style="gap: 12px;">
                <a href="./?p=add-mhs" class="btn btn-primary" style="width: 150px; font-size: 14px;">Tambah Mahasiswa</a>
                <form method="post" action="#" class="d-flex align-items-center gap-2 flex-wrap" style="gap: 8px;">
                  <div class="position-relative" style="width: 220px;">
                    <input type="text"
                           name="keyword"
                           id="searchInput"
                           class="form-control"
                           placeholder="Masukkan kata kunci"
                           value="<?= htmlspecialchars($keyword); ?>"
                           style="padding-right: 28px;">
                  </div>
                  <select name="category" class="form-select" style="width: 160px; font-size: 14px;">
                    <option value="nim" <?php if ($category == "nim") echo "selected"; ?>>NIM</option>
                    <option value="nama" <?php if ($category == "nama") echo "selected"; ?>>NAMA</option>
                    <option value="gender" <?php if ($category == "gender") echo "selected"; ?>>Jenis Kelamin</option>
                    <option value="prodi" <?php if ($category == "prodi") echo "selected"; ?>>Prodi</option>
                  </select>
                  <button type="submit" name="cari" class="btn btn-default" style="font-size: 14px; background-color: #FF00FF; border-color: #FF00FF; color: white;">Search</button>
                </form>
              </div>
              <div class="row">
                <div class="col-md-12"> 
                    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cari']) && !empty(trim($keyword))): ?>
                    <?php
                    $jumlah = 0;
                    if ($data) {
                        foreach ($data as $row) { $jumlah++; }
                    }

                    $label = match($category) {
                        'nim' => 'NIM',
                        'nama' => 'Nama',
                        'gender' => 'Jenis Kelamin',
                        'prodi' => 'Program Studi',
                        default => 'kolom'
                    };
                    $keyword_tampil = htmlspecialchars($keyword);
                    ?>
                    <div class="alert alert-info mb-3">
                      Ditemukan <strong><?= $jumlah ?></strong> data dengan <?= strtolower($label) ?> '<strong><?= $keyword_tampil ?></strong>'.
                    </div>
                  <?php endif; ?>
                  <table class="table table-striped table-hover">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th> 
                        <th>Prodi</th>
                        <th>Opsi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($data as $d) :
                          $nomor++;
                          switch ($d['prodi']) {
                              case 1:
                                  $prodi = "INF";
                                  break;
                              case 2:
                                  $prodi = "ARS";
                                  break;
                              default:
                                  $prodi = "Tidak diketahui";
                          }
                      ?>
                        <tr>
                          <td><?= $nomor ?></td>
                          <td><?= htmlspecialchars($d['nim']) ?></td>
                          <td><?= htmlspecialchars($d['nama']) ?></td>
                          <td><?= htmlspecialchars($d['gender']) ?></td>
                          <td><?= htmlspecialchars($d['alamat']) ?></td> 
                          <td><?= htmlspecialchars($prodi) ?></td>
                          <td>
                            <a href='./?p=detail-mhs&id=<?= $d['id'] ?>' class='btn btn-xs btn-info btn-sm'>Detail</a>
                            <a href='./?p=edit-mhs&id=<?= $d['id'] ?>' class='btn btn-xs btn-warning btn-sm'>Edit</a>
                            <a href='./hapus-mhs.php?id=<?= $d['id'] ?>' class='btn btn-xs btn-danger btn-sm' onclick="return confirm('Yakin hapus data <?= htmlspecialchars($d['nama']) ?>?')">Hapus</a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content-->
</main>