<!DOCTYPE html>
<html lang="en">
<?php 
    session_start();
    if (empty($_SESSION['role'])) {
    echo "<script>alert('Anda tidak memiliki hak akses fsdfsa.'); window.location.href = '../../../index.php'</script>";
    } 
    elseif ($_SESSION['role'] == 2) {
        if (empty($_SESSION['email'])) {
        header('location:../../../index.php');
        } 
        else {
        include "../../../koneksi.php";
        }
    }else{
    echo "<script>alert('Anda tidak memiliki hak akses v  sfdaf.'); window.location.href = '../../../index.php'</script>";
    }

// Function untuk memanggil API Flask
function callFlaskAPI($endpoint, $data = null) {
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
    $hasil_optimasi = callFlaskAPI('    ', ['jenis_optimasi' => $jenis_optimasi]);
}

// Ambil data formulasi
$formulasi = callFlaskAPI('/api/formulasi');

// Ambil data hijab untuk ditampilkan
$data_hijab = callFlaskAPI('/api/data-hijab');

// Test koneksi database
$test_db = callFlaskAPI('/api/test-db');


    ?>


  <?php include 'head.php'; ?>



<body>
  <nav class="sidenav navbar navbar-vertical  fixed-left  navbar-expand-xs navbar-light bg-white" id="sidenav-main">
    <div class="scrollbar-inner">
      <!-- Brand -->
      <?php include 'brand.php'; ?>

        <?php include '../sidebar.php'; ?>
    </div>
  </nav>

    <div class="main-content" id="panel">
    <!-- Topnav -->
    <nav class="navbar navbar-top navbar-expand navbar-dark bg-primary border-bottom">
      <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <!-- Navbar links -->
          <ul class="navbar-nav align-items-center  ml-md-auto ">
            <li class="nav-item d-xl-none">
              <!-- Sidenav toggler -->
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
                  <a href="/simplexPutri/pegawai/data/user/formUser.php?id_user=<?php echo $data['id']; ?>&id_jabatan=<?php echo $data['role']; ?>" class="dropdown-item">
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


                <!-- Main COntent  -->
          <div class="main-content" id="panel">
                <!-- Header -->
                <!-- Header -->
                <div class="header bg-primary pb-6">
                  <div class="container-fluid">
                    <div class="header-body">
                      <div class="row align-items-center py-4">
                        <div class="col-lg-6 col-5 text-right">
                          <div class="btn btn-sm btn-neutral">
                            <span class="btn-inner--icon"><i ></i></span>
                            <!-- <span class="btn-inner--text"><h3>Optimasi Simpleks - Hasil Perhitungan (Satuan Kodi)</h3></span> -->
                        </div> 
                        
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Page content -->
                <div class="container-fluid mt--6">
                  <div class="row">
                    <div class="col">
                      <!-- Members list group card -->
                      <div class="card">
                        <!-- Card header -->
                        <div class="card-header">
                          <!-- Title -->
                          <h5 class="h3 mb-0">Optimasi Simpleks - Hasil Perhitungan (Satuan Kodi) </h5>
                        </div>
                        <!-- Card body -->
                        <div class="card-body">




                                    <!-- Form Pilihan Optimasi -->
                        <div class="card">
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

                            <!-- Data Hijab dalam Satuan Kodi -->
                        <?php if ($data_hijab && $data_hijab['success']): ?>
                        <div class="card mt-4">
                            <div class="card-header">
                                <h4>Data Produk Hijab (dalam Satuan Kodi)</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>Kode</th>
                                                <th>Jenis Hijab</th>
                                                <th>Bahan Baku (meter/kodi)</th>
                                                <th>Waktu Mesin (menit/kodi)</th>
                                                <th>Hari Kerja (menit/kodi)</th>
                                                <th>Harga Jual/Unit</th>
                                                <th>Harga Jual/Kodi</th>
                                                <th>Keuntungan/Unit</th>
                                                <th>Keuntungan/Kodi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($data_hijab['data_hijab'] as $kode => $hijab): ?>
                                            <tr>
                                                <td><strong><?php echo $kode; ?></strong></td>
                                                <td><?php echo $hijab['nama']; ?></td>
                                                <td class="text-right"><?php echo number_format($hijab['bahan_baku'], 2); ?></td>
                                                <td class="text-right"><?php echo number_format($hijab['waktu_mesin'], 2); ?></td>
                                                <td class="text-right"><?php echo number_format($hijab['hari_kerja'], 2); ?></td>
                                                <td class="text-right">Rp <?php echo number_format($hijab['harga_jual_unit'], 0, ',', '.'); ?></td>
                                                <td class="text-right">Rp <?php echo number_format($hijab['harga_jual_kodi'], 0, ',', '.'); ?></td>
                                                <td class="text-right">Rp <?php echo number_format($hijab['keuntungan_unit'], 0, ',', '.'); ?></td>
                                                <td class="text-right">Rp <?php echo number_format($hijab['keuntungan_kodi'], 0, ',', '.'); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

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

                        <!-- Hasil Optimasi -->
                        <?php if ($hasil_optimasi): ?>
                            
                            <?php if ($hasil_optimasi['success']): ?>
                                
                                <!-- Informasi Hasil -->
                                <div class="card mt-4">
                                    <div class="card-header bg-success text-white">
                                        <h4>Hasil Optimasi <?php echo ucfirst($hasil_optimasi['jenis_optimasi']); ?> (dalam Satuan Kodi)</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="alert alert-success">
                                            <h5>Optimasi Berhasil!</h5>
                                            <p>Status: <?php echo $hasil_optimasi['status']; ?></p>
                                            <p>Waktu proses: <?php echo $hasil_optimasi['timestamp']; ?></p>
                                            <p>Iterasi simpleks: <?php echo $hasil_optimasi['iterasi']; ?> iterasi</p>
                                        </div>

                                        <!-- Produksi Optimal -->
                                        <h5>Produksi Optimal</h5>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th>Kode</th>
                                                        <th>Jenis Hijab</th>
                                                        <th>Produksi (Kodi)</th>
                                                        <th>Produksi (Unit)</th>
                                                        <th>Keuntungan/Kodi</th>
                                                        <th>Total Keuntungan</th>
                                                        <th>Harga Jual/Kodi</th>
                                                        <th>Total Omzet</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $total_keuntungan = 0;
                                                    $total_omzet = 0;
                                                    foreach ($hasil_optimasi['produksi_optimal'] as $kode => $produksi): 
                                                        $total_keuntungan += $produksi['total_keuntungan'];
                                                        $total_omzet += $produksi['total_omzet'];
                                                    ?>
                                                    <tr class="<?php echo $produksi['produksi_kodi'] > 0 ? 'hasil-optimal' : ''; ?>">
                                                        <td><strong><?php echo $kode; ?></strong></td>
                                                        <td><?php echo $produksi['nama_hijab']; ?></td>
                                                        <td class="text-right"><?php echo number_format($produksi['produksi_kodi'], 2); ?></td>
                                                        <td class="text-right"><?php echo number_format($produksi['produksi_unit'], 0); ?></td>
                                                        <td class="text-right">Rp <?php echo number_format($produksi['keuntungan_per_kodi'], 0, ',', '.'); ?></td>
                                                        <td class="text-right">Rp <?php echo number_format($produksi['total_keuntungan'], 0, ',', '.'); ?></td>
                                                        <td class="text-right">Rp <?php echo number_format($produksi['harga_jual_per_kodi'], 0, ',', '.'); ?></td>
                                                        <td class="text-right">Rp <?php echo number_format($produksi['total_omzet'], 0, ',', '.'); ?></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                    <tr class="table-success">
                                                        <td colspan="5" class="text-right"><strong>Total</strong></td>
                                                        <td class="text-right"><strong>Rp <?php echo number_format($total_keuntungan, 0, ',', '.'); ?></strong></td>
                                                        <td colspan="2" class="text-right"><strong>Rp <?php echo number_format($total_omzet, 0, ',', '.'); ?></strong></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Perbandingan Hasil -->
                                        <h5 class="mt-4">Perbandingan Hasil</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Metode</th>
                                                            <th><?php echo ucfirst($hasil_optimasi['jenis_optimasi']); ?></th>
                                                            <th>Kenaikan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Awal</td>
                                                            <td>Rp <?php echo number_format($hasil_optimasi['perbandingan']['awal'], 0, ',', '.'); ?></td>
                                                            <td>-</td>
                                                        </tr>
                                                        <tr class="table-success">
                                                            <td><strong>Optimal</strong></td>
                                                            <td><strong>Rp <?php echo number_format($hasil_optimasi['perbandingan']['optimal'], 0, ',', '.'); ?></strong></td>
                                                            <td><strong>+<?php echo number_format($hasil_optimasi['perbandingan']['selisih'], 0, ',', '.'); ?></strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" class="text-right">Persentase Kenaikan</td>
                                                            <td><strong class="text-success">+<?php echo number_format($hasil_optimasi['perbandingan']['persentase_kenaikan'], 2); ?>%</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <!-- Utilisasi Sumber Daya -->
                                        <h5 class="mt-4">Utilisasi Sumber Daya</h5>
                                        <div class="row">
                                            <?php foreach ($hasil_optimasi['slack_variables'] as $nama_kendala => $utilisasi): ?>
                                            <div class="col-md-4 mb-3">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <strong><?php echo $nama_kendala; ?></strong>
                                                    </div>
                                                    <div class="card-body">
                                                        <p>Kapasitas: <?php echo number_format($utilisasi['kapasitas'], 2); ?> <?php 
                                                            if ($nama_kendala == 'Bahan Baku') echo 'meter';
                                                            else echo 'menit';
                                                        ?></p>
                                                        <p>Digunakan: <?php echo number_format($utilisasi['digunakan'], 2); ?></p>
                                                        <p>Sisa: <?php echo number_format($utilisasi['sisa'], 2); ?></p>
                                                        <div class="progress">
                                                            <div class="progress-bar 
                                                                <?php 
                                                                if ($utilisasi['persentase'] > 90) echo 'bg-danger';
                                                                elseif ($utilisasi['persentase'] > 70) echo 'bg-warning';
                                                                else echo 'bg-success';
                                                                ?>" 
                                                                style="width: <?php echo $utilisasi['persentase']; ?>%">
                                                                <?php echo $utilisasi['persentase']; ?>%
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <!-- Tombol Aksi -->
                                        <div class="text-center mt-4">
                                            <button onclick="window.print()" class="btn btn-primary">
                                                <i class="fas fa-print"></i> Cetak Laporan
                                            </button>
                                            <a href="simpan_hasil.php?jenis=<?php echo $hasil_optimasi['jenis_optimasi']; ?>" class="btn btn-success">
                                                <i class="fas fa-save"></i> Simpan Hasil
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            <?php else: ?>
                                <div class="alert alert-danger mt-4">
                                    <h5>Optimasi Gagal</h5>
                                    <p>Error: <?php echo $hasil_optimasi['error']; ?></p>
                                    <p>Silakan periksa:</p>
                                    <ul>
                                        <li>Data kendala dan detail kendala sudah lengkap</li>
                                        <li>Flask API sedang berjalan di port 5000</li>
                                        <li>Koneksi database benar</li>
                                    </ul>
                                </div>
                            <?php endif; ?>
                            
                        <?php else: ?>
                            <div class="alert alert-info mt-4">
                                <h5>Silakan Pilih Jenis Optimasi</h5>
                                <p>Klik tombol "Optimasi Keuntungan" atau "Optimasi Omzet" untuk memulai perhitungan.</p>
                            </div>
                        <?php endif; ?>

                    </div>
                    <!-- List group -->
                </div>



              </div>
              <!-- Footer -->
            
          </div>
        </div>
    

  <?php include 'head.php'; ?>
  <?php include 'script.php'; ?>
    <script src="../../../assets/js/bootstrap.bundle.min.js"></script>
    <script>
        // Aktifkan tab bootstrap
        var triggerTabList = [].slice.call(document.querySelectorAll('#formulasiTab a'))
        triggerTabList.forEach(function (triggerEl) {
            var tabTrigger = new bootstrap.Tab(triggerEl)
            triggerEl.addEventListener('click', function (event) {
                event.preventDefault()
                tabTrigger.show()
            })
        });

        // Auto-scroll ke hasil setelah optimasi
        <?php if ($hasil_optimasi && $hasil_optimasi['success']): ?>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('hasil-container').scrollIntoView({ behavior: 'smooth' });
        });
        <?php endif; ?>
    </script>
  <noscript>
    <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=111649226022273&ev=PageView&noscript=1" />
  </noscript>
</body>
</html>