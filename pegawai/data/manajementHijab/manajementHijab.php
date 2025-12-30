<!DOCTYPE html>
<html>
<?php 
session_start();
// Security Check
if (empty($_SESSION['role'])) {
    echo "<script>alert('Akses Ditolak. Silakan login terlebih dahulu.'); window.location.href = '../../../index.php'</script>";
    exit;
} elseif ($_SESSION['role'] == 2) {
    if (empty($_SESSION['email'])) {
        header('location:../../../index.php');
        exit;
    } else {
        include "../../../koneksi.php";
    }
} else {
    echo "<script>alert('Anda tidak memiliki hak akses halaman ini.'); window.location.href = '../../../index.php'</script>";
    exit;
}

// Set Judul Halaman untuk Header
$page_title = "Management Hijab";
$show_add_button = true; // Untuk memicu tombol di header (opsional)
?>

<?php include 'head.php'; ?>

<body>
  <nav class="sidenav navbar navbar-vertical fixed-left navbar-expand-xs navbar-light" id="sidenav-main">
    <div class="scrollbar-inner">
      <?php include 'brand.php'; ?>
      <?php include '../sidebar.php'; ?>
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
    
    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col">
          <div class="card shadow">
            
            <div class="card-header border-0 d-flex justify-content-between align-items-center">
              <h3 class="mb-0">Daftar Produk Hijab</h3>
              <a href="./create.php" class="btn btn-sm btn-primary rounded-pill px-4">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Baru
              </a>
            </div>

            <div class="table-responsive">
              <table class="table align-items-center table-flush table-hover">
                <thead class="thead-light">
                  <tr>
                    <th scope="col" class="sort" data-sort="kode">Kode</th>
                    <th scope="col" class="sort" data-sort="nama">Nama Hijab</th>
                    <th scope="col" class="sort" data-sort="harga">Harga Jual</th>
                    <th scope="col">Keuntungan</th>
                    <th scope="col" class="text-center">Produksi</th>
                    <th scope="col" class="text-center">Tenaga Kerja</th>
                    <th scope="col" class="text-right">Aksi</th>
                  </tr>
                </thead>
                <tbody class="list">
                  <?php
                  $query = mysqli_query($koneksi, "SELECT * FROM hijab ORDER BY hijab_id DESC");
                  
                  if(mysqli_num_rows($query) > 0){
                    while($hijab = mysqli_fetch_array($query)){
                  ?>
                  <tr>
                    <td class="font-weight-bold">
                      <span class="badge badge-dot mr-4">
                        <i class="bg-primary"></i> 
                        <?php echo $hijab['kode_hijab']; ?>
                      </span>
                    </td>
                    <td>
                      <?php echo $hijab['nama_hijab']; ?>
                    </td>
                    <td>
                      Rp <?php echo number_format($hijab['harga_jual'], 0, ',', '.'); ?>
                    </td>
                    <td class="text-success">
                      + Rp <?php echo number_format($hijab['keuntungan'], 0, ',', '.'); ?>
                    </td>
                    <td class="text-center">
                      <span class="badge badge-pill badge-info"><?php echo $hijab['total_produksi']; ?> pcs</span>
                    </td>
                    <td class="text-center">
                      <span class="text-muted"><i class="fas fa-users mr-1"></i> <?php echo $hijab['tenaga_kerja']; ?></span>
                    </td>
                    <td class="text-right">
                      <div class="dropdown">
                        <a class="btn btn-sm btn-icon-only text-light" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i class="fas fa-ellipsis-v"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                          <a class="dropdown-item" href="./update.php?hijab_id=<?php echo $hijab['hijab_id']; ?>">
                            <i class="fas fa-edit text-info"></i> Edit Data
                          </a>
                          <a class="dropdown-item text-danger" href="./delete.php?hijab_id=<?php echo $hijab['hijab_id']; ?>" onclick="return confirm('Yakin ingin menghapus <?php echo $hijab['nama_hijab']; ?>?');">
                            <i class="fas fa-trash"></i> Hapus
                          </a>
                        </div>
                      </div>
                    </td>
                  </tr>
                  <?php 
                    } 
                  } else {
                    echo '<tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data hijab tersedia.</td></tr>';
                  }
                  ?>
                </tbody>
              </table>
            </div>
            
            <div class="card-footer py-4">
              </div>

          </div>
        </div>
      </div>
      
      <footer class="footer pt-0">
        <div class="row align-items-center justify-content-lg-between">
          <div class="col-lg-6">
            <div class="copyright text-center text-lg-left text-muted">
              &copy; <?php echo date('Y'); ?> <a href="#" class="font-weight-bold ml-1" target="_blank">Simplex Putri</a>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </div>

  <?php include 'script.php'; ?>

</body>
</html>