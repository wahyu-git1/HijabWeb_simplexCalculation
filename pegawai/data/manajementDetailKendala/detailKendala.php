<!DOCTYPE html>
<html>
<?php 
session_start();

// 1. Cek Hak Akses & Session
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

// 2. Logika Data
// Ambil semua kendala untuk dropdown
$kendalaList = mysqli_query($koneksi, "SELECT kendala_id, nama_kendala FROM kendala");
$selectedKendala = isset($_GET['kendala_id']) ? $_GET['kendala_id'] : '';

// Ambil semua hijab untuk header kolom
$hijabList = [];
$hijabQuery = mysqli_query($koneksi, "SELECT hijab_id, nama_hijab FROM hijab");
while ($h = mysqli_fetch_assoc($hijabQuery)) {
  $hijabList[$h['hijab_id']] = $h['nama_hijab'];
}

// Include Head (Perhatikan Path)
include 'head.php'; 
?>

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

        <?php include '../header.php'; // Menggunakan file header.php yang sudah diperbaiki ?>

    
    <div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
               <h6 class="h2 text-white d-inline-block mb-0">Detail Kendala</h6>
            </div>
            <div class="col-lg-6 col-5 text-right">
              <a href="./create.php" class="btn btn-sm btn-neutral">
                <i class="fas fa-plus"></i> Tambah Detail
              </a>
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
               <form method="GET" action="">
                 <div class="form-group mb-0">
                   <label class="form-control-label">Pilih Kendala:</label>
                   <select name="kendala_id" class="form-control select2" onchange="this.form.submit()">
                     <option value="">-- Pilih Kendala --</option>
                     <?php 
                     mysqli_data_seek($kendalaList, 0); 
                     while($kendala = mysqli_fetch_assoc($kendalaList)): 
                     ?>
                       <option value="<?php echo $kendala['kendala_id']; ?>" <?php if($selectedKendala == $kendala['kendala_id']) echo 'selected'; ?>>
                         <?php echo $kendala['nama_kendala']; ?>
                       </option>
                     <?php endwhile; ?>
                   </select>
                 </div>
               </form>
            </div>

            <?php if ($selectedKendala): ?>
              <?php
                // --- LOGIKA PERHITUNGAN START ---
                // 1. Ambil nama items (Distinct)
                $itemList = [];
                $itemQuery = mysqli_query($koneksi, "SELECT DISTINCT nama_item FROM detail_kendala WHERE id_kendala='$selectedKendala'");
                while ($i = mysqli_fetch_assoc($itemQuery)) {
                  $itemList[] = $i['nama_item'];
                }

                // 2. Ambil detail values (Pivot)
                $detail = [];
                $detailQuery = mysqli_query($koneksi, "SELECT * FROM detail_kendala WHERE id_kendala='$selectedKendala'");
                while ($d = mysqli_fetch_assoc($detailQuery)) {
                  $detail[$d['nama_item']][$d['id_hijab']] = $d['jumlah'];
                }

                // 3. Ambil Info Satuan Kendala
                $satuanQuery = mysqli_query($koneksi, "SELECT satuan FROM kendala WHERE kendala_id='$selectedKendala'");
                $satuan = mysqli_fetch_assoc($satuanQuery)['satuan'];
                
                // 4. Inisialisasi Total per Hijab
                $totalPerHijab = [];
                foreach ($hijabList as $hijab_id => $nama_hijab) {
                  $totalPerHijab[$hijab_id] = 0;
                }
                
                // 5. Hitung Sum Total per Kolom
                foreach ($itemList as $nama_item) {
                  foreach ($hijabList as $hijab_id => $nama_hijab) {
                    if (isset($detail[$nama_item][$hijab_id])) {
                      $totalPerHijab[$hijab_id] += $detail[$nama_item][$hijab_id];
                    }
                  }
                }

                // 6. Logika Konversi Satuan (Meter ke Kodi)
                $satuanTotal = $satuan;
                $konversiDibutuhkan = false;
                
                if ($satuan == 'meter') {
                  $satuanTotal = 'meter/kodi';
                  $konversiDibutuhkan = true;
                  
                  // Ubah nilai total (dikali 20)
                  foreach ($totalPerHijab as $hijab_id => $totalVal) {
                    $totalPerHijab[$hijab_id] = $totalVal * 20;
                  }
                }
                // --- LOGIKA PERHITUNGAN END ---
              ?>

              <div class="table-responsive py-4">
                <table class="table align-items-center table-flush table-hover table-striped">
                  <thead class="thead-light">
                    <tr>
                      <th>Nama Item</th>
                      <?php foreach ($hijabList as $hijab_id => $nama_hijab): ?>
                        <th class="text-center"><?php echo $nama_hijab; ?></th>
                      <?php endforeach; ?>
                      <th class="text-center">Satuan</th>
                      <th class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($itemList as $nama_item): ?>
                    <tr>
                      <td class="font-weight-bold text-primary"><?php echo $nama_item; ?></td>
                      <?php foreach ($hijabList as $hijab_id => $nama_hijab): ?>
                        <td class="text-center">
                          <?php 
                          if (isset($detail[$nama_item][$hijab_id])) {
                            echo number_format($detail[$nama_item][$hijab_id], 2);
                          } else {
                            echo '<span class="text-muted">-</span>';
                          }
                          ?>
                        </td>
                      <?php endforeach; ?>
                      <td class="text-center"><?php echo $satuan; ?></td>
                      <td class="text-center">
                        <a href="update.php?nama_item=<?php echo urlencode($nama_item); ?>&kendala_id=<?php echo $selectedKendala; ?>" class="btn btn-sm btn-info" title="Edit">
                          <i class="fas fa-edit"></i>
                        </a>
                        <a href="delete.php?nama_item=<?php echo urlencode($nama_item); ?>&kendala_id=<?php echo $selectedKendala; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?');" title="Hapus">
                          <i class="fas fa-trash"></i>
                        </a>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <tr class="bg-default text-white font-weight-bold">
                      <td>TOTAL</td>
                      <?php foreach ($hijabList as $hijab_id => $nama_hijab): ?>
                        <td class="text-center">
                          <?php echo number_format($totalPerHijab[$hijab_id], 2); ?>
                        </td>
                      <?php endforeach; ?>
                      <td class="text-center"><?php echo $satuanTotal; ?></td>
                      <td></td>
                    </tr>
                  </tbody>
                </table>
              </div>
              
              <div class="card-footer py-4">
                 <?php if($konversiDibutuhkan): ?>
                 <div class="alert alert-secondary fade show" role="alert">
                    <span class="alert-icon"><i class="fas fa-info-circle"></i></span>
                    <span class="alert-text"><strong>Info Konversi:</strong> Karena satuan awal adalah <b>Meter</b>, maka kolom TOTAL dikonversi menjadi <b>Meter/Kodi</b> (Nilai Total x 20).</span>
                 </div>
                 <?php endif; ?>
              </div>
            
            <?php else: ?>
              <div class="card-body text-center py-5">
                 <div class="text-muted">
                    <i class="fas fa-hand-pointer fa-3x mb-3"></i> <br>
                    Silakan pilih kendala terlebih dahulu untuk melihat detail.
                 </div>
              </div>
            <?php endif; ?>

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