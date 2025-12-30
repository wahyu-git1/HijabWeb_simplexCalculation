<!DOCTYPE html>
<html>
<?php 
session_start();

// 1. Cek Keamanan Session
if (empty($_SESSION['role'])) {
    echo "<script>alert('Akses ditolak.'); window.location.href = '../../../index.php'</script>";
    exit;
} elseif ($_SESSION['role'] == 2) {
    if (empty($_SESSION['email'])) {
        header('location:../../../index.php');
        exit;
    } else {
        include "../../../koneksi.php";
    }
} else {
    echo "<script>alert('Anda tidak memiliki hak akses.'); window.location.href = '../../../index.php'</script>";
    exit;
}

// 2. Logika Data PHP
// Ambil data hijab
$hijabQuery = mysqli_query($koneksi, "SELECT * FROM hijab ORDER BY kode_hijab");
$hijabList = [];
while ($h = mysqli_fetch_assoc($hijabQuery)) {
    $hijabList[] = $h;
}

// Ambil data kendala
$kendalaQuery = mysqli_query($koneksi, "SELECT * FROM kendala ORDER BY kode_kendala");
$kendalaList = [];
while ($k = mysqli_fetch_assoc($kendalaQuery)) {
    $kendalaList[] = $k;
}

// Hitung kebutuhan sumber daya
$kebutuhanSumberDaya = [];
foreach ($hijabList as $hijab) {
    $hijabId = $hijab['hijab_id'];
    $kebutuhan = [
        'bahan_baku' => 0,
        'waktu_mesin' => 0,
        'hari_kerja' => 0
    ];
    
    // C01: Bahan Baku (Konversi * 20 jika meter/kodi)
    $bahanBakuQuery = mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM detail_kendala WHERE id_hijab = '$hijabId' AND id_kendala = (SELECT kendala_id FROM kendala WHERE kode_kendala = 'C01')");
    $bahanBaku = mysqli_fetch_assoc($bahanBakuQuery);
    $kebutuhan['bahan_baku'] = $bahanBaku['total'] ? round($bahanBaku['total'] * 20, 2) : 0;
    
    // C02: Waktu Mesin
    $waktuMesinQuery = mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM detail_kendala WHERE id_hijab = '$hijabId' AND id_kendala = (SELECT kendala_id FROM kendala WHERE kode_kendala = 'C02')");
    $waktuMesin = mysqli_fetch_assoc($waktuMesinQuery);
    $kebutuhan['waktu_mesin'] = $waktuMesin['total'] ? round($waktuMesin['total'], 2) : 0;
    
    // C03: Hari Kerja
    $hariKerjaQuery = mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM detail_kendala WHERE id_hijab = '$hijabId' AND id_kendala = (SELECT kendala_id FROM kendala WHERE kode_kendala = 'C03')");
    $hariKerja = mysqli_fetch_assoc($hariKerjaQuery);
    $kebutuhan['hari_kerja'] = $hariKerja['total'] ? round($hariKerja['total'], 2) : 0;
    
    $kebutuhanSumberDaya[$hijabId] = $kebutuhan;
}

// Include Head (Pastikan path benar)
include 'head.php'; 
?>

<style>
    .math-box {
        background-color: #f6f9fc;
        border-left: 4px solid #5e72e4;
        padding: 15px;
        font-family: 'Courier New', Courier, monospace; /* Font coding/matematika */
        font-weight: 600;
        color: #32325d;
        border-radius: 4px;
        margin-bottom: 10px;
        overflow-x: auto; /* Agar bisa digeser di HP */
        white-space: nowrap;
    }
    .variable-highlight {
        color: #fb6340; /* Warna oranye untuk variabel (X1, X2) */
    }
</style>

<body>
  <nav class="sidenav navbar navbar-vertical fixed-left navbar-expand-xs navbar-light" id="sidenav-main">
    <div class="scrollbar-inner">
      <?php include 'brand.php'; ?>
      <div class="navbar-inner">
         <?php include '../sidebar.php'; ?>
      </div>
    </div>
  </nav>

  <div class="main-content" id="panel">
    <nav class="navbar navbar-top navbar-expand navbar-dark bg-primary border-bottom">
      <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
           <ul class="navbar-nav align-items-center ml-md-auto">
            <li class="nav-item d-xl-none">
              <div class="pr-3 sidenav-toggler sidenav-toggler-dark" data-action="sidenav-pin" data-target="#sidenav-main">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                </div>
              </div>
            </li>
          </ul>

          <ul class="navbar-nav align-items-center ml-auto ml-md-0">
            <li class="nav-item dropdown">
              <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="media align-items-center">
                  <span class="avatar avatar-sm rounded-circle">
                    <img alt="Image placeholder" src="../../../assets/img/theme/profil.png">
                  </span>
                  <div class="media-body ml-2 d-none d-lg-block">
                    <span class="mb-0 text-sm font-weight-bold">
                      <?php
                      $query = mysqli_query($koneksi, "SELECT id, email, nama_lengkap, role FROM users WHERE email='$_SESSION[email]'");
                      $data = mysqli_fetch_array($query);
                      echo $data['nama_lengkap'];
                      ?>
                    </span>
                  </div>
                </div>
              </a>
              <div class="dropdown-menu dropdown-menu-right">
                <div class="dropdown-header noti-title">
                  <h6 class="text-overflow m-0">Selamat datang!</h6>
                </div>
                  <a href="/simplexPutri/pegawai/data/user/formUser.php?id_user=<?php echo $data['id']; ?>&id_jabatan=<?php echo $data['role']; ?>" class="dropdown-item">
                    <i class="ni ni-single-02"></i>
                    <span>Profil</span>
                  </a>
                <div class="dropdown-divider"></div>
                <a href="../../../logout.php" onclick="return confirm('Keluar?');" class="dropdown-item">
                  <i class="ni ni-user-run"></i>
                  <span>Keluar</span>
                </a>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-8 col-10">
              <h6 class="h2 text-white d-inline-block mb-0">Formulasi Linear Programming</h6>
              <p class="text-white text-sm mt-2 mb-0">Perhitungan matematis fungsi tujuan dan kendala untuk optimasi produksi.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="container-fluid mt--6">
      
      <div class="row">
        <div class="col-12">
          <div class="card shadow">
            <div class="card-header border-0">
               <h3 class="mb-0">Kebutuhan Sumber Daya</h3>
            </div>
            <div class="table-responsive">
               <table class="table align-items-center table-flush table-hover">
                <thead class="thead-light">
                  <tr>
                    <th>Jenis Hijab</th>
                    <th class="text-center">Total Bahan Baku (m)</th>
                    <th class="text-center">Total Waktu Mesin (jam)</th>
                    <th class="text-center">Hari Kerja /Unit</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($hijabList as $hijab): ?>
                  <tr>
                      <td class="font-weight-bold"><?php echo $hijab['nama_hijab']; ?></td>
                      <td class="text-center"><?php echo number_format($kebutuhanSumberDaya[$hijab['hijab_id']]['bahan_baku'], 2); ?></td>
                      <td class="text-center"><?php echo number_format($kebutuhanSumberDaya[$hijab['hijab_id']]['waktu_mesin'], 2); ?></td>
                      <td class="text-center"><?php echo number_format($kebutuhanSumberDaya[$hijab['hijab_id']]['hari_kerja'], 2); ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-5">
            <div class="card shadow">
                <div class="card-header border-0">
                    <h3 class="mb-0">Variabel Keputusan</h3>
                </div>
                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th>Kode</th>
                                <th>Keterangan Variabel</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hijabList as $hijab): ?>
                            <tr>
                                <td><span class="badge badge-pill badge-primary"><?php echo $hijab['kode_hijab']; ?></span></td>
                                <td>Jumlah produksi <b><?php echo $hijab['nama_hijab']; ?></b></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow">
                <div class="card-header border-0">
                    <h3 class="mb-0">Analisis Keuntungan</h3>
                </div>
                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th>Jenis Hijab</th>
                                <th>Harga Jual</th>
                                <th>Keuntungan (Z)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hijabList as $hijab): ?>
                            <tr>
                                <td><?php echo $hijab['nama_hijab']; ?></td>
                                <td>Rp <?php echo number_format($hijab['harga_jual'], 0, ',', '.'); ?></td>
                                <td class="text-success font-weight-bold">Rp <?php echo number_format($hijab['keuntungan'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-transparent">
                    <h3 class="mb-0">Fungsi Tujuan (Objektif)</h3>
                </div>
                <div class="card-body">
                    <h5 class="text-muted text-uppercase ls-1 mb-1">Bentuk Eksplisit (Maksimasi)</h5>
                    <div class="math-box">
                        Z = 
                        <?php 
                        $terms = [];
                        foreach ($hijabList as $index => $hijab) {
                            $terms[] = number_format($hijab['keuntungan'], 0, ',', '.') . '<span class="variable-highlight">' . $hijab['kode_hijab'] . '</span>';
                        }
                        echo implode(' + ', $terms);
                        ?>
                    </div>

                    <h5 class="text-muted text-uppercase ls-1 mb-1 mt-4">Bentuk Implisit (Canonical)</h5>
                    <div class="math-box">
                        Z - 
                        <?php 
                        $terms = [];
                        foreach ($hijabList as $index => $hijab) {
                            $terms[] = number_format($hijab['keuntungan'], 0, ',', '.') . '<span class="variable-highlight">' . $hijab['kode_hijab'] . '</span>';
                        }
                        echo implode(' - ', $terms);
                        ?> = 0
                    </div>
                </div>
            </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header border-0">
                    <h3 class="mb-0">Fungsi Kendala (Constraint)</h3>
                </div>
                
                <div class="card-body pt-0">
                    <h5 class="mt-3">1. Bentuk Pertidaksamaan (Kapasitas Sumber Daya)</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-items-center">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Kendala</th>
                                    <th>Persamaan Matematis</th>
                                    <th>Kapasitas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kendalaList as $kendala): ?>
                                <tr>
                                    <td><b><?php echo $kendala['kode_kendala']; ?></b></td>
                                    <td><?php echo $kendala['nama_kendala']; ?></td>
                                    <td class="font-family-monospace">
                                        <?php
                                        $terms = [];
                                        foreach ($hijabList as $hijab) {
                                            $koefisien = 0;
                                            switch ($kendala['kode_kendala']) {
                                                case 'C01': $koefisien = $kebutuhanSumberDaya[$hijab['hijab_id']]['bahan_baku']; break;
                                                case 'C02': $koefisien = $kebutuhanSumberDaya[$hijab['hijab_id']]['waktu_mesin']; break;
                                                case 'C03': $koefisien = $kebutuhanSumberDaya[$hijab['hijab_id']]['hari_kerja']; break;
                                            }
                                            if ($koefisien > 0) {
                                                $terms[] = number_format($koefisien, 2) . '<span class="text-primary">' . $hijab['kode_hijab'] . '</span>';
                                            }
                                        }
                                        echo implode(' + ', $terms);
                                        ?>
                                        &le;
                                    </td>
                                    <td><?php echo number_format($kendala['kapasitas_max'], 2, ',', '.') . ' ' . $kendala['satuan']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <h5 class="mt-4">2. Bentuk Standar (Slack Variable)</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-items-center">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Persamaan dengan Slack Variable</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kendalaList as $index => $kendala): ?>
                                <tr>
                                    <td><b><?php echo $kendala['kode_kendala']; ?></b></td>
                                    <td class="font-family-monospace">
                                        <?php
                                        $terms = [];
                                        foreach ($hijabList as $hijab) {
                                            $koefisien = 0;
                                            switch ($kendala['kode_kendala']) {
                                                case 'C01': $koefisien = $kebutuhanSumberDaya[$hijab['hijab_id']]['bahan_baku']; break;
                                                case 'C02': $koefisien = $kebutuhanSumberDaya[$hijab['hijab_id']]['waktu_mesin']; break;
                                                case 'C03': $koefisien = $kebutuhanSumberDaya[$hijab['hijab_id']]['hari_kerja']; break;
                                            }
                                            if ($koefisien > 0) {
                                                $terms[] = number_format($koefisien, 2) . '<span class="text-primary">' . $hijab['kode_hijab'] . '</span>';
                                            }
                                        }
                                        echo implode(' + ', $terms);
                                        ?> 
                                        + <span class="text-warning">S<?php echo $index + 1; ?></span> = 
                                        <?php echo number_format($kendala['kapasitas_max'], 2, ',', '.'); ?>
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

      <footer class="footer pt-0">
         <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-6">
               <div class="copyright text-center text-lg-left text-muted">
                  &copy; <?php echo date('Y'); ?> <a href="#" class="font-weight-bold ml-1">Simplex Putri</a>
               </div>
            </div>
         </div>
      </footer>
    </div>
  </div>

  <?php include 'script.php'; ?>
</body>
</html>