<!DOCTYPE html>
<html>
<?php 
session_start();

// Cek Session & Role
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

// -- PENTING: Perbaiki path include sesuai lokasi file --
// Asumsi file ini ada di: pegawai/data/managementKendala/file.php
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
    
    
    <div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <h6 class="h2 text-white d-inline-block mb-0">Management Kendala</h6>
            </div>
            <div class="col-lg-6 col-5 text-right">
              <a href="create.php" class="btn btn-sm btn-neutral">
                <i class="fas fa-plus"></i> Tambah Data
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col">
          <div class="card shadow">
            <div class="card-header border-0">
              <h3 class="mb-0">Daftar Kendala</h3>
            </div>
            
            <div class="table-responsive">
              <table class="table align-items-center table-flush table-hover" id="datatable-basic">
                <thead class="thead-light">
                  <tr>
                    <th>Kode</th>
                    <th>Nama Kendala</th>
                    <th>Kapasitas Max</th>
                    <th>Satuan</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sql = mysqli_query($koneksi, "SELECT kendala_id, kode_kendala, nama_kendala, kapasitas_max, satuan FROM kendala ORDER BY kode_kendala ASC");
                  while($kendala = mysqli_fetch_array($sql)){
                  ?>
                  <tr>
                    <td class="font-weight-bold"><?php echo $kendala['kode_kendala']; ?></td>
                    <td><?php echo $kendala['nama_kendala']; ?></td>
                    <td><?php echo number_format($kendala['kapasitas_max']); ?></td>
                    <td><?php echo $kendala['satuan']; ?></td>
                    <td class="text-center">
                      <a href="update.php?kendala_id=<?php echo $kendala['kendala_id']; ?>" class="btn btn-sm btn-info" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <a href="delete.php?kendala_id=<?php echo $kendala['kendala_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?');" title="Hapus">
                        <i class="fas fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div> <div class="card-footer py-4"></div>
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