<!DOCTYPE html>
<html lang="en">
<?php 
    session_start();
    // ... (Validasi Session tetap sama) ...
    if (empty($_SESSION['role'])) {
        echo "<script>alert('Anda tidak memiliki hak akses.'); window.location.href = '../../../index.php'</script>";
    } 
    elseif ($_SESSION['role'] == 1) {
        if (empty($_SESSION['email'])) {
            header('location:../../../index.php');
        } 
        else {
            include "../../../koneksi.php";
        }
    }else{
        echo "<script>alert('Anda tidak memiliki hak akses.'); window.location.href = '../../../index.php'</script>";
    }

// Function untuk memanggil API Flask
function callFlaskAPI($endpoint, $data = null) {
    // Pastikan port sesuai dengan backend Python Anda (5003 di kode python sebelumnya)
    $api_url = "http://localhost:5003" . $endpoint; 
    
    $options = [
        'http' => [
            'header' => "Content-type: application/json\r\n",
            'method' => $data ? 'POST' : 'GET',
            'timeout' => 30
        ]
    ];
    
    if ($data) {
        $options['http']['content'] = json_encode($data);
    }
    
    $context = stream_context_create($options);
    
    try {
        $response = file_get_contents($api_url, false, $context);
        return json_decode($response, true);
    } catch (Exception $e) {
        return ['success' => false, 'error' => 'Tidak dapat terhubung ke API: ' . $e->getMessage()];
    }
}

// Proses optimasi jika form disubmit
$hasil_optimasi = null;
$jenis_optimasi = 'keuntungan';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['jenis_optimasi'])) {
    $jenis_optimasi = $_POST['jenis_optimasi'];
    // PERBAIKAN: Menambahkan endpoint yang benar '/api/optimasi'
    $hasil_optimasi = callFlaskAPI('/api/optimasi', ['jenis_optimasi' => $jenis_optimasi]);
}

// Ambil data formulasi
$formulasi = callFlaskAPI('/api/formulasi');

// // Ambil data hijab untuk ditampilkan
// $data_hijab = callFlaskAPI('/api/data-hijab');

// Test koneksi database
$test_db = callFlaskAPI('/api/test-db');
?>

<?php include 'head.php'; ?>

<style>
    .pivot-col { background-color: #e3f2fd !important; } /* Biru Muda */
    .pivot-row { background-color: #fff3cd !important; } /* Kuning Muda */
    .pivot-cell { background-color: #ffe082 !important; font-weight: bold; border: 2px solid #ffc107; } /* Persimpangan */
    .tableau-header { background-color: #343a40; color: white; }
    .iteration-card { margin-bottom: 30px; border-left: 5px solid #5e72e4; }
</style>

<body>
  <nav class="sidenav navbar navbar-vertical fixed-left navbar-expand-xs navbar-light bg-white" id="sidenav-main">
    <div class="scrollbar-inner">
      <?php include 'brand.php'; ?>
        <?php include '../sidebar.php'; ?>
    </div>
  </nav>

    <div class="main-content" id="panel">
    <nav class="navbar navbar-top navbar-expand navbar-dark bg-primary border-bottom">
      <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav align-items-center  ml-md-auto ">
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
          <ul class="navbar-nav align-items-center  ml-auto ml-md-0 ">
            <li class="nav-item dropdown">
              <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="media align-items-center">
                  <span class="avatar avatar-sm rounded-circle">
                    <img alt="Image placeholder" src="../../../assets/img/theme/profil.png">
                  </span>
                  <div class="media-body  ml-2  d-none d-lg-block">
                    <span class="mb-0 text-sm  font-weight-bold">
                      <?php
                      $query = mysqli_query($koneksi, "SELECT id, email, nama_lengkap FROM users WHERE email='$_SESSION[email]'");
                      $data  = mysqli_fetch_array($query);
                      echo $data['nama_lengkap'];
                      ?>
                    </span>
                  </div>
                </div>
              </a>
              <div class="dropdown-menu  dropdown-menu-right ">
                <div class="dropdown-header noti-title">
                  <h6 class="text-overflow m-0">Selamat datang!</h6>
                </div>
                <a href="../profil/form_user.php?id_user=<?php echo $data['id_user'] ?>" class="dropdown-item">
                  <i class="ni ni-single-02"></i>
                  <span>Profil</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="../../../logout.php" onclick="return confirm('Apakah anda akan keluar?');" class="dropdown-item">
                  <i class="ni ni-user-run"></i>
                  <span>Keluar</span>
                </a>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </nav>


    <div class="main-content" id="panel">
        <div class="header bg-primary pb-6">
            <div class="container-fluid">
                <div class="header-body">
                    <div class="row align-items-center py-4">
                        <div class="col-lg-6 col-5 text-right"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="container-fluid mt--6">
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="h3 mb-0">Optimasi Simpleks - Hasil Perhitungan (Satuan Kodi)</h5>
                        </div>
                        <div class="card-body">

                        <div class="card mb-4">
                            <div class="card-header">
                                <h4>Pilih Jenis Optimasi</h4>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <button type="submit" name="jenis_optimasi" value="keuntungan" 
                                                    class="btn btn-primary w-100 btn-lg <?php echo $jenis_optimasi == 'keuntungan' ? 'active' : ''; ?>">
                                                <i class="fas fa-chart-line"></i> Optimasi Keuntungan
                                            </button>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <button type="submit" name="jenis_optimasi" value="omzet" 
                                                    class="btn btn-success w-100 btn-lg <?php echo $jenis_optimasi == 'omzet' ? 'active' : ''; ?>">
                                                <i class="fas fa-money-bill-wave"></i> Optimasi Omzet
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- ====================================== -->
                           <!-- Formulasi Masalah -->
                        <?php if ($formulasi && $formulasi['success']): ?>
                        <div class="card mt-4">
                            <div class="card-header bg-info text-white">
                                <h4>Formulasi Masalah (dalam Satuan Kodi)</h4>
                            </div>
                            <div class="card-body">
                                <ul class="nav nav-tabs" id="formulasiTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="fungsi-tujuan-tab" data-bs-toggle="tab" href="#fungsi-tujuan" role="tab">
                                            Fungsi Tujuan
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="kendala-tab" data-bs-toggle="tab" href="#kendala" role="tab">
                                            Fungsi Kendala
                                        </a>
                                    </li>
                                </ul>
                                
                                <div class="tab-content mt-3" id="formulasiTabContent">
                                    <div class="tab-pane fade show active" id="fungsi-tujuan" role="tabpanel">
                                        <h5>Fungsi Tujuan Keuntungan (per Kodi):</h5>
                                        <div class="function-box">
                                            <?php echo $formulasi['fungsi_tujuan']['keuntungan']; ?>
                                        </div>
                                        <h5 class="mt-3">Fungsi Tujuan Omzet (per Kodi):</h5>
                                        <div class="function-box">
                                            <?php echo $formulasi['fungsi_tujuan']['omzet']; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="tab-pane fade" id="kendala" role="tabpanel">
                                        <h5>Kendala (Pertidaksamaan):</h5>
                                        <?php foreach ($formulasi['kendala_pertidaksamaan'] as $kendala): ?>
                                        <div class="function-box">
                                            <strong><?php echo $kendala['nama']; ?>:</strong><br>
                                            <?php echo $kendala['fungsi']; ?> (<?php echo $kendala['satuan']; ?>)
                                        </div>
                                        <?php endforeach; ?>
                                        
                                        <h5 class="mt-3">Kendala (Persamaan dengan Slack Variables):</h5>
                                        <?php foreach ($formulasi['kendala_persamaan'] as $kendala): ?>
                                        <div class="function-box">
                                            <strong><?php echo $kendala['nama']; ?>:</strong><br>
                                            <?php echo $kendala['fungsi']; ?> (<?php echo $kendala['satuan']; ?>)
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                
                                <p class="mt-3"><strong>Batasan:</strong> <?php echo $formulasi['batasan']; ?></p>
                                <p class="text-muted"><em><?php echo $formulasi['satuan']; ?></em></p>
                            </div>
                        </div>
                        <?php endif; ?>

    

                        <?php if ($hasil_optimasi): ?>
                            <?php if ($hasil_optimasi['success']): ?>
                                
                                <?php if (isset($hasil_optimasi['iterations_data'])): ?>
                                <div class="card mt-4 border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h4 class="text-white mb-0"><i class="fas fa-list-ol"></i> Rincian Iterasi Simpleks</h4>
                                    </div>
                                    <div class="card-body bg-light">
                                        <div id="accordionIterasi">
                                            <?php foreach ($hasil_optimasi['iterations_data'] as $index => $iterasi): ?>
                                                <?php 
                                                    // Tentukan ID unik untuk collapse bootstrap
                                                    $collapseId = "collapseIterasi" . $index;
                                                    // Tentukan kolom dan baris kunci untuk highlighting
                                                    $pivotColIdx = isset($iterasi['pivot_col']) ? $iterasi['pivot_col']['index'] : -1;
                                                    $pivotRowIdx = isset($iterasi['pivot_row']) ? $iterasi['pivot_row']['index'] : -1;
                                                ?>
                                                
                                                <div class="card iteration-card shadow-sm">
                                                    <div class="card-header bg-white" id="heading<?php echo $index; ?>">
                                                        <h5 class="mb-0">
                                                            <button class="btn btn-link btn-block text-left font-weight-bold text-dark" type="button" data-toggle="collapse" data-target="#<?php echo $collapseId; ?>" aria-expanded="true">
                                                                Iterasi Ke-<?php echo $iterasi['step']; ?> 
                                                                <?php if($iterasi['status'] == 'Optimal'): ?>
                                                                    <span class="badge badge-success ml-2">Solusi Optimal Tercapai</span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-warning ml-2">Proses Iterasi</span>
                                                                <?php endif; ?>
                                                            </button>
                                                        </h5>
                                                    </div>

                                                    <div id="<?php echo $collapseId; ?>" class="collapse <?php echo $index === count($hasil_optimasi['iterations_data'])-1 ? 'show' : ''; ?>" aria-labelledby="heading<?php echo $index; ?>" data-parent="#accordionIterasi">
                                                        <div class="card-body">
                                                            
                                                            <?php if(isset($iterasi['pivot_col']) && isset($iterasi['pivot_row'])): ?>
                                                            <div class="alert alert-info">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <strong><i class="fas fa-sign-in-alt"></i> Variabel Masuk (Kolom Kunci):</strong><br>
                                                                        <?php echo $iterasi['pivot_col']['name']; ?> (Nilai Z: <?php echo number_format($iterasi['pivot_col']['value'], 2); ?>)
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <strong><i class="fas fa-sign-out-alt"></i> Variabel Keluar (Baris Kunci):</strong><br>
                                                                        <?php echo $iterasi['pivot_row']['name']; ?> (Rasio: <?php echo number_format($iterasi['pivot_row']['ratio'], 2); ?>)
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <strong><i class="fas fa-sync"></i> Aksi:</strong><br>
                                                                        Ganti <?php echo $iterasi['pivot_row']['name']; ?> dengan <?php echo $iterasi['pivot_col']['name']; ?> di basis.
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php endif; ?>

                                                            <div class="table-responsive">
                                                                <table class="table table-bordered table-sm text-center">
                                                                    <thead class="tableau-header">
                                                                        <tr>
                                                                            <th>Basis</th>
                                                                            <?php foreach ($iterasi['headers'] as $header): ?>
                                                                                <th><?php echo $header; ?></th>
                                                                            <?php endforeach; ?>
                                                                            <?php if($iterasi['status'] != 'Optimal'): ?>
                                                                                <th>Rasio</th>
                                                                            <?php endif; ?>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php 
                                                                        // Loop setiap baris tableau
                                                                        foreach ($iterasi['tableau'] as $rowIndex => $row): 
                                                                            // Tentukan label basis (Baris 0 = Z, Baris lain = Variabel Basis)
                                                                            $basisLabel = ($rowIndex == 0) ? "Z" : $iterasi['basic_vars'][$rowIndex - 1];
                                                                            
                                                                            // Cek apakah ini baris pivot
                                                                            $isPivotRow = ($rowIndex == $pivotRowIdx);
                                                                            $rowClass = $isPivotRow ? 'pivot-row' : '';
                                                                        ?>
                                                                        <tr class="<?php echo $rowClass; ?>">
                                                                            <td class="font-weight-bold bg-light"><?php echo $basisLabel; ?></td>
                                                                            
                                                                            <?php foreach ($row as $colIndex => $val): 
                                                                                // Cek apakah ini kolom pivot (+1 karena kolom pertama kita buat manual "Basis")
                                                                                // Index tableau backend dimulai dari 0 (Z).
                                                                                // colIndex di sini sesuai dengan $iterasi['headers']
                                                                                $isPivotCol = ($colIndex == $pivotColIdx);
                                                                                
                                                                                // Style Cell
                                                                                $cellClass = '';
                                                                                if ($isPivotCol) $cellClass .= 'pivot-col ';
                                                                                if ($isPivotRow && $isPivotCol) $cellClass .= 'pivot-cell ';
                                                                            ?>
                                                                                <td class="<?php echo $cellClass; ?>">
                                                                                    <?php echo number_format($val, 2); ?>
                                                                                </td>
                                                                            <?php endforeach; ?>

                                                                            <?php if($iterasi['status'] != 'Optimal'): ?>
                                                                                <td class="text-muted">
                                                                                    <?php 
                                                                                    if ($rowIndex == 0) {
                                                                                        echo "-";
                                                                                    } else {
                                                                                        // Ambil rasio dari data backend jika ada
                                                                                        // Index rasio biasanya basic_vars length (rowIndex-1)
                                                                                        $ratioVal = isset($iterasi['ratios'][$rowIndex-1]) ? $iterasi['ratios'][$rowIndex-1] : '-';
                                                                                        echo is_numeric($ratioVal) ? number_format($ratioVal, 2) : $ratioVal;
                                                                                    }
                                                                                    ?>
                                                                                </td>
                                                                            <?php endif; ?>
                                                                        </tr>
                                                                        <?php endforeach; ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="card mt-4" id="hasil-container">
                                    <div class="card-header bg-success text-white">
                                        <h4>Hasil Akhir Optimasi <?php echo ucfirst($hasil_optimasi['jenis_optimasi']); ?></h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="alert alert-success">
                                            <h5>Optimasi Berhasil!</h5>
                                            <p>Total Keuntungan Maksimal: <strong>Rp <?php echo number_format($hasil_optimasi['nilai_optimal'], 0, ',', '.'); ?></strong></p>
                                        </div>

                                        <h5>Produksi Optimal</h5>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th>Kode</th>
                                                        <th>Nama Hijab</th>
                                                        <th>Produksi (Kodi)</th>
                                                        <th>Produksi (Unit)</th>
                                                        <th>Total <?php echo ucfirst($hasil_optimasi['jenis_optimasi']); ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($hasil_optimasi['produksi_optimal'] as $kode => $prod): ?>
                                                    <tr class="<?php echo $prod['produksi_kodi'] > 0 ? 'table-success' : ''; ?>">
                                                        <td><strong><?php echo $kode; ?></strong></td>
                                                        <td><?php echo $prod['nama_hijab']; ?></td>
                                                        <td class="text-right"><?php echo $prod['produksi_kodi']; ?></td>
                                                        <td class="text-right"><?php echo $prod['produksi_unit']; ?></td>
                                                        <td class="text-right">
                                                            <?php 
                                                            $val = ($hasil_optimasi['jenis_optimasi'] == 'keuntungan') ? $prod['total_keuntungan'] : $prod['total_omzet'];
                                                            echo "Rp " . number_format($val, 0, ',', '.');
                                                            ?>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                        <h5 class="mt-4">Sisa Sumber Daya (Slack)</h5>
                                        <div class="row">
                                            <?php foreach ($hasil_optimasi['slack_variables'] as $nama => $slack): ?>
                                            <div class="col-md-4">
                                                <div class="card border-info mb-3">
                                                    <div class="card-header bg-info text-white py-2"><?php echo $nama; ?></div>
                                                    <div class="card-body">
                                                        <p class="mb-1">Kapasitas: <?php echo number_format($slack['kapasitas'], 2); ?></p>
                                                        <p class="mb-1">Terpakai: <?php echo number_format($slack['digunakan'], 2); ?></p>
                                                        <h4 class="text-info">Sisa: <?php echo number_format($slack['sisa'], 2); ?></h4>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <div class="text-center mt-4">
                                            <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak Laporan</button>
                                        </div>

                                        <div class="text-center mt-4 no-print">
                                            <form action="cetak_optimasi.php" method="POST" target="_blank">
                                                <input type="hidden" name="jenis_optimasi" value="<?php echo $jenis_optimasi; ?>">
                                                
                                                <button type="submit" class="btn btn-primary btn-lg">
                                                    <i class="fas fa-print"></i> Cetak Laporan PDF
                                                </button>
                                            </form>
                                        </div>

                                    </div>
                                </div>

                            <?php else: ?>
                                <div class="alert alert-danger mt-4">
                                    <h5>Error!</h5>
                                    <p><?php echo $hasil_optimasi['error']; ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'script.php'; ?>
<script src="../../../assets/js/bootstrap.bundle.min.js"></script>
<script>
    // Script untuk tab dan scroll (tetap dipertahankan)
    var triggerTabList = [].slice.call(document.querySelectorAll('#formulasiTab a'))
    triggerTabList.forEach(function (triggerEl) {
        var tabTrigger = new bootstrap.Tab(triggerEl)
        triggerEl.addEventListener('click', function (event) {
            event.preventDefault()
            tabTrigger.show()
        })
    });
</script>
</body>
</html>