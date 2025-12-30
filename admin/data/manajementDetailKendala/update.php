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

// Ambil parameter dari URL
$nama_item = isset($_GET['nama_item']) ? $_GET['nama_item'] : '';
$kendala_id = isset($_GET['kendala_id']) ? $_GET['kendala_id'] : '';

if (!$nama_item || !$kendala_id) {
  echo "<script>alert('Data tidak valid.'); window.location.href='detailKendala.php';</script>";
  exit;
}

// Ambil data kendala
$kendalaQuery = mysqli_query($koneksi, "SELECT * FROM kendala WHERE kendala_id='$kendala_id'");
$kendala = mysqli_fetch_assoc($kendalaQuery);

// Ambil semua hijab
$hijabList = [];
$hijabQuery = mysqli_query($koneksi, "SELECT hijab_id, nama_hijab FROM hijab");
while ($h = mysqli_fetch_assoc($hijabQuery)) {
  $hijabList[$h['hijab_id']] = $h['nama_hijab'];
}

// Ambil data detail kendala yang akan diedit
$detailData = [];
$detailQuery = mysqli_query($koneksi, "SELECT * FROM detail_kendala WHERE id_kendala='$kendala_id' AND nama_item='$nama_item'");
while ($d = mysqli_fetch_assoc($detailQuery)) {
  $detailData[$d['id_hijab']] = $d;
}

// Proses update data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['Update'])) {
  $new_nama_item = $_POST['nama_item'];
  
  // Update setiap record untuk setiap hijab
    foreach ($_POST['jumlah'] as $id_hijab => $jumlah) {
    if ($jumlah !== '' && $jumlah !== null) {
        // Cek apakah data sudah ada
        if (isset($detailData[$id_hijab])) {
        // Update data existing
        $detail_kendala_id = $detailData[$id_hijab]['detail_kendala_id'];
        mysqli_query($koneksi, "UPDATE detail_kendala SET nama_item='$new_nama_item', jumlah='$jumlah' WHERE detail_kendala_id='$detail_kendala_id'");
        } else {
        // Insert data baru jika hijab sebelumnya tidak ada
        mysqli_query($koneksi, "INSERT INTO detail_kendala (id_kendala, id_hijab, nama_item, jumlah, satuan) VALUES ('$kendala_id', '$id_hijab', '$new_nama_item', '$jumlah', '$kendala[satuan]')");
        }
    } else {
        // Hapus data jika jumlah kosong
        if (isset($detailData[$id_hijab])) {
        $detail_kendala_id = $detailData[$id_hijab]['detail_kendala_id'];
        mysqli_query($koneksi, "DELETE FROM detail_kendala WHERE detail_kendala_id='$detail_kendala_id'");
        }
    }
    }
  
  echo "<script>alert('Data berhasil diupdate!'); window.location.href='detailKendala.php?kendala_id=$kendala_id';</script>";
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
              <h6 class="h2 text-white d-inline-block mb-0">Edit Detail Kendala</h6>
            </div>
            <div class="col-lg-6 col-5 text-right">
              <a href="detailKendala.php?kendala_id=<?php echo $kendala_id; ?>" class="btn btn-sm btn-neutral">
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
              <h3 class="mb-0">Edit Data: <?php echo $nama_item; ?></h3>
              <p class="text-sm mb-0">Kendala: <?php echo $kendala['nama_kendala']; ?></p>
            </div>

            <!-- Card body -->
            <div class="card-body">
              <form method="POST" action="">
                <div class="form-group">
                  <label class="font-weight-bold">Nama Item</label>
                  <input type="text" name="nama_item" class="form-control" value="<?php echo $nama_item; ?>" required>
                </div>

                <div class="row">
                  <?php foreach ($hijabList as $id_hijab => $nama_hijab): 
                    $jumlah = isset($detailData[$id_hijab]) ? $detailData[$id_hijab]['jumlah'] : '';
                  ?>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="font-weight-bold">Kebutuhan untuk <?php echo $nama_hijab; ?></label>
                        <input type="number" name="jumlah[<?php echo $id_hijab; ?>]" class="form-control" 
                               value="<?php echo $jumlah; ?>" placeholder="Masukkan jumlah" min="0" step="0.01">
                        <small class="form-text text-muted">Kosongkan jika tidak ada kebutuhan untuk <?php echo $nama_hijab; ?></small>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>

                <div class="form-group">
                  <label class="font-weight-bold">Satuan</label>
                  <input type="text" class="form-control" value="<?php echo $kendala['satuan']; ?>" readonly>
                  <small class="form-text text-muted">Satuan dari kendala</small>
                </div>

                <div class="form-group mt-4">
                  <button type="submit" name="Update" class="btn btn-success">
                    <i class="fas fa-save"></i> Update Data
                  </button>
                  <a href="detailKendala.php?kendala_id=<?php echo $kendala_id; ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                  </a>
                  
                  <!-- Tombol Delete untuk menghapus seluruh item -->
                  <button type="button" class="btn btn-danger float-right" onclick="confirmDelete()">
                    <i class="fas fa-trash"></i> Hapus Item Ini
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Script untuk konfirmasi delete -->
  <script>
    function confirmDelete() {
      if (confirm('Apakah Anda yakin ingin menghapus seluruh data untuk item "<?php echo $nama_item; ?>"?')) {
        window.location.href = 'delete.php?nama_item=<?php echo urlencode($nama_item); ?>&kendala_id=<?php echo $kendala_id; ?>';
      }
    }
  </script>

  <!-- Scripts -->
  <?php include 'script.php'; ?>

  <noscript>
    <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=111649226022273&ev=PageView&noscript=1" />
  </noscript>
</body>
</html>