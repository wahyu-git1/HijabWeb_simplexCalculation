<!DOCTYPE html>
<html>
<?php 
session_start();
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
} else {
  echo "<script>alert('Anda tidak memiliki hak akses.'); window.location.href = '../../../index.php'</script>";
}

// Ambil semua kendala untuk dropdown
$kendalaList = mysqli_query($koneksi, "SELECT kendala_id, nama_kendala, satuan FROM kendala");
$selectedKendala = isset($_GET['kendala_id']) ? $_GET['kendala_id'] : '';

// Ambil semua hijab untuk input jumlah
$hijabList = [];
$hijabQuery = mysqli_query($koneksi, "SELECT hijab_id, nama_hijab FROM hijab");
while ($h = mysqli_fetch_assoc($hijabQuery)) {
  $hijabList[$h['hijab_id']] = $h['nama_hijab'];
}

// Ambil satuan kendala
$satuan = '';
if ($selectedKendala) {
  $satuanQuery = mysqli_query($koneksi, "SELECT satuan FROM kendala WHERE kendala_id='$selectedKendala'");
  $satuan = mysqli_fetch_assoc($satuanQuery)['satuan'];
}

// Proses simpan data (multi hijab)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['Simpan'])) {
  $id_kendala = $_POST['id_kendala'];
  $nama_item  = $_POST['nama_item'];
  $satuan     = $_POST['satuan'];
  
  foreach ($_POST['jumlah'] as $id_hijab => $jumlah) {
    // Simpan hanya jika jumlah diisi
    if ($jumlah !== '' && $jumlah !== null) {
      mysqli_query($koneksi, "INSERT INTO detail_kendala (id_kendala, id_hijab, nama_item, jumlah, satuan) VALUES ('$id_kendala', '$id_hijab', '$nama_item', '$jumlah', '$satuan')");
    }
  }
  echo "<script>alert('Data berhasil disimpan!'); window.location.href='detailKendala.php?kendala_id=$id_kendala';</script>";
  exit;
}
?>
<!-- style -->
<?php include 'head.php'; ?>

<body>
  <nav class="sidenav navbar navbar-vertical fixed-left navbar-expand-xs navbar-light bg-white" id="sidenav-main">
    <div class="scrollbar-inner">
      <!-- Brand -->
      <?php include 'brand.php'; ?>
      <!-- Sidebar -->
      <?php include '../sidebar.php'; ?>
    </div>
  </nav>

  <!-- Main content -->
  <div class="main-content" id="panel">
    <!-- Topnav -->
    <nav class="navbar navbar-top navbar-expand navbar-dark bg-primary border-bottom">
      <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <!-- Navbar links -->
          <ul class="navbar-nav align-items-center ml-md-auto">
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
                      $query = mysqli_query($koneksi, "SELECT id, email, nama_lengkap FROM users WHERE email='$_SESSION[email]'");
                      $data  = mysqli_fetch_array($query);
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

    <!-- Header -->
    <div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <h6 class="h2 text-white d-inline-block mb-0">Tambah Detail Kendala</h6>
            </div>
            <div class="col-lg-6 col-5 text-right">
              <a href="detailKendala.php" class="btn btn-sm btn-neutral">
                <span class="btn-inner--icon"><i class="fas fa-arrow-left"></i></span>
                <span class="btn-inner--text">Kembali</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Page content -->
    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <!-- Card header -->
            <div class="card-header border-0">
              <h3 class="mb-0">Form Tambah Detail Kendala</h3>
            </div>

            <!-- Card body -->
            <div class="card-body">
              <!-- Form Pilih Kendala -->
              <form method="GET" action="" class="mb-4">
                <div class="form-group">
                  <label class="font-weight-bold">Pilih Kendala</label>
                  <select name="kendala_id" class="form-control" onchange="this.form.submit()">
                    <option value="">-- Pilih Kendala --</option>
                    <?php 
                    // Reset pointer kendalaList
                    mysqli_data_seek($kendalaList, 0);
                    while($kendala = mysqli_fetch_assoc($kendalaList)): 
                    ?>
                      <option value="<?php echo $kendala['kendala_id']; ?>" 
                        <?php if($selectedKendala == $kendala['kendala_id']) echo 'selected'; ?>>
                        <?php echo $kendala['nama_kendala']; ?>
                      </option>
                    <?php endwhile; ?>
                  </select>
                </div>
              </form>

              <?php if ($selectedKendala): ?>
              <!-- Form Input Data -->
              <form method="POST" action="">
                <input type="hidden" name="id_kendala" value="<?php echo $selectedKendala; ?>">
                
                <div class="form-group">
                  <label class="font-weight-bold">Nama Item</label>
                  <input type="text" name="nama_item" class="form-control" placeholder="Masukkan nama item" required>
                </div>

                <div class="row">
                  <?php foreach ($hijabList as $id_hijab => $nama_hijab): ?>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="font-weight-bold">Kebutuhan untuk <?php echo $nama_hijab; ?></label>
                        <input type="number" name="jumlah[<?php echo $id_hijab; ?>]" class="form-control" 
                               placeholder="Masukkan jumlah" min="0" step="0.01" >
                        <small class="form-text text-muted">Jumlah kebutuhan untuk satu set <?php echo $nama_hijab; ?></small>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>

                <div class="form-group">
                  <label class="font-weight-bold">Satuan</label>
                  <input type="text" name="satuan" class="form-control" required>
                  <small class="form-text text-muted">Satuan dari kendala yang dipilih</small>
                </div>

                <div class="form-group mt-4">
                  <button type="submit" name="Simpan" class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan Data
                  </button>
                  <a href="detailKendala.php?kendala_id=<?php echo $selectedKendala; ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                  </a>
                </div>
              </form>
              <?php else: ?>
                <div class="alert alert-info" role="alert">
                  Silakan pilih kendala terlebih dahulu untuk menambahkan detail kendala.
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <?php include 'script.php'; ?>

  <noscript>
    <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=111649226022273&ev=PageView&noscript=1" />
  </noscript>
</body>
</html>