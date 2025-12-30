<!DOCTYPE html>
<html>
<?php
session_start();
if (empty($_SESSION['role'])) {
  echo "<script>alert('Anda tidak memiliki hak akses fsdfsa.'); window.location.href = '../../../index.php'</script>";
  } 
  elseif ($_SESSION['role'] == 1) {
    if (empty($_SESSION['email'])) {
      header('location:../../../index.php');
    } 
    else {
      include "../../../koneksi.php";
    }
}else{
  echo "<script>alert('Anda tidak memiliki hak akses v  sfdaf.'); window.location.href = '../../../index.php'</script>";
}
?>

                                </a>

  <?php include 'head.php'; ?>
<body>
  <!-- Sidenav -->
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
          
                  <div class="media-body  ml-2  d-none d-lg-block">
                    <span class="mb-0 text-sm  font-weight-bold">
                      <?php
                      $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$_SESSION[email]'");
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
              <a href="/simplexPutri/admin/data/user/formUser.php?id_user=<?php echo $data['id']; ?>&id_jabatan=<?php echo $data['role']; ?>" class="dropdown-item">
                <i class="ni ni-single-02"></i>
                <span>Profil</span>
              </a>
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
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <h6 class="h2 text-white d-inline-block mb-0">Data User</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="./data_user.php"><i class="fas fa-home"></i></a></li>
                  <li class="breadcrumb-item"><a href="./data_user.php">Data User</a></li>
                </ol>
              </nav>
            </div>
            <div class="col-lg-6 col-5 text-right">
              <a href="./formUser.php" class="btn btn-sm btn-neutral">
                <span class="btn-inner--icon"><i class="fas fa-user-plus"></i></span>
                <span class="btn-inner--text">User</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Page content -->
    <div class="container-fluid mt--6">
      <!-- Table -->
      <div class="row">
        <div class="col">
          <div class="card">
            <!-- Card header -->
            <div class="card-header border-0">
              <h3 class="mb-0">Data User</h3>
            </div>
            <!-- Light table -->
            <div class="table-responsive">
              <table class="table align-items-center table-flush">
                <thead class="thead-light">
                  <tr>
                    <th scope="col">Nama User</th>
                    <th scope="col">Email</th>
                    <th scope="col">Jabatan</th>
                    <th scope="col"></th>
                  </tr>
                </thead>
                <tbody class="list">
                  <?php
                  $data = mysqli_query($koneksi, "SELECT * FROM users ORDER BY nama_lengkap");
                  $baris = mysqli_num_rows($data);
                  while ($user = mysqli_fetch_array($data)) {
                  ?>
                    <tr>
                      <th scope="row">
                        <div class="media align-items-center">
                          <div class="media-body">
                            <span class="nama_user mb-0 text-sm"><i class="fas fa-user text-primary"></i></span>
                            <span class="nama_user mb-0 text-sm"><?php echo $user['nama_lengkap'] ?></span>
                          </div>
                        </div>
                      </th>
                      <td class="email">
                        <?php echo $user['email'] ?>
                      </td>
                      <td class="posisi">
                        <?php echo $user['role'] ?>
                      </td>
                      <td class="text-right">
                        <a href="./formUser.php?id_user=<?php echo $user['id']?>&id_jabatan=<?php echo $user['role']?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                        <a href="./hapus_user.php?id_user=<?php echo $user['id']?>" class="btn btn-sm btn-warning" onclick="return confirm('Data user berhasil dihapus!');"><i class="fas fa-trash"></i></a>
                      </td>
                    </tr>
                  <?php }; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- Footer -->
    </div>
  </div>
  <?php include 'head.php'; ?>
  <?php include 'script.php'; ?>

  <noscript>
    <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=111649226022273&ev=PageView&noscript=1" />
  </noscript></body>

</html>