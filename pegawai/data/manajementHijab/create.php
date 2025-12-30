<!DOCTYPE html>
<html>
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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $kode_hijab    = $_POST['kode_hijab'];
  $nama_hijab    = $_POST['nama_hijab'];
  $harga_jual    = $_POST['harga_jual'];
  $keuntungan    = $_POST['keuntungan'];
  $total_produksi= $_POST['total_produksi'];
  $tenaga_kerja  = $_POST['tenaga_kerja'];

  $query = mysqli_query($koneksi, "INSERT INTO hijab (kode_hijab, nama_hijab, harga_jual, keuntungan, total_produksi,tenaga_kerja) VALUES ('$kode_hijab', '$nama_hijab', '$harga_jual', '$keuntungan', '$total_produksi','$tenaga_kerja')");
  if ($query) {
    echo "<script>alert('Data hijab berhasil ditambahkan!'); window.location.href='manajementHijab.php';</script>";
    exit;
  } else {
    echo "<script>alert('Gagal menambah data hijab!');</script>";
  }
}
?>

<!-- style -->
  <?php include 'head.php'; ?>


<body>
  <nav class="sidenav navbar navbar-vertical  fixed-left  navbar-expand-xs navbar-light bg-white" id="sidenav-main">
    <div class="scrollbar-inner">
      <!-- Brand -->
      <?php include 'brand.php'; ?>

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
                                <a href="/simplexPutri/pegawai/data/user/formUser.php?id=<?php echo $data['id']?>&role=<?php echo $data['role']?>" class="dropdown-item">
                                    <i class="ni ni-single-02"></i>
                                    <span>Profil</span>
                                <div class="dropdown-divider"></div>
                                <a href="../../logout.php" onclick="return confirm('Apakah anda akan keluar?');" class="dropdown-item">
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
        <!-- Header -->
        <div class="header bg-primary pb-6">
            <div class="container-fluid">
                <div class="header-body">

                </div>
            </div>
        </div>
        <!-- Page content -->
        <div class="container-fluid mt--6">
            <div class="card mb-4">
                <!-- Card header -->
                <div class="card-header">
                    <h3 class="mb-0">Tambah Management Jenis Hijab</h3>
                </div>
                <!-- Card body -->
            <div class="card-body">
                <form method="POST" action="">
                    <div class="col">
                    <div class="form-group">
                        <div class="input-group input-group-merge">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                        </div>
                        <input name="kode_hijab" id="kode_hijab" class="form-control" placeholder="Kode Hijab" type="text" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group input-group-merge">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-tag"></i></span>
                        </div>
                        <input name="nama_hijab" id="nama_hijab" class="form-control" placeholder="Nama Hijab" type="text" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group input-group-merge">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                        </div>
                        <input name="harga_jual" id="harga_jual" class="form-control" placeholder="Harga Jual" type="number" min="0" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group input-group-merge">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-coins"></i></span>
                        </div>
                        <input name="keuntungan" id="keuntungan" class="form-control" placeholder="Keuntungan" type="number" min="0" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group input-group-merge">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-boxes"></i></span>
                        </div>
                        <input name="total_produksi" id="total_produksi" class="form-control" placeholder="Total Produksi" type="number" min="0" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-group input-group-merge">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-boxes"></i></span>
                        </div>
                        <input name="tenaga_kerja" id="tenaga_kerja" class="form-control" placeholder="Jumlah Tenaga Kerja" type="number" min="0" required>
                        </div>
                    </div>

                    <input name="Simpan" type="submit" value="Simpan" class="btn btn-primary" />
                    <a href="manajementHijab.php" onclick="return confirm('Apakah anda akan kembali?');" class="btn btn-danger">Kembali</a>
                    </div>
                </form>
                </div>
            </div>
            <!-- Footer -->
        </div>
    </div>

  <?php include 'head.php'; ?>
  <?php include 'script.php'; ?>

  <noscript>
    <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=111649226022273&ev=PageView&noscript=1" />
  </noscript>
</body>
</html>