<!DOCTYPE html>
<html>
<?php
session_start();
if (empty($_SESSION['role']) || $_SESSION['role'] != 2) {
    echo "<script>alert('Anda tidak memiliki hak akses.'); window.location.href = '../../../index.php'</script>";
    exit;
}

include "../../../koneksi.php";

// Inisialisasi variabel
$id_user = '';
$nama_lengkap = '';
$email = '';
$role = '';
$password = '';
$action = 'Tambah';
$title = 'Tambah User';

// Jika ada ID user, maka mode edit
if (isset($_GET['id_user'])) {
    $id_user = $_GET['id_user'];
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$id_user'");
    
    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_array($query);
        $nama_lengkap = $user['nama_lengkap'];
        $email = $user['email'];
        $role = $user['role'];
        $action = 'Edit';
        $title = 'Edit User';
    }
}

// Proses form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $role = mysqli_real_escape_string($koneksi, $_POST['role']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    
    if ($id_user) {
        // Update user
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "UPDATE users SET nama_lengkap='$nama_lengkap', email='$email', role='$role', password='$hashed_password' WHERE id='$id_user'";
        } else {
            $query = "UPDATE users SET nama_lengkap='$nama_lengkap', email='$email', role='$role' WHERE id='$id_user'";
        }
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Data user berhasil diupdate!'); window.location.href = 'data_user.php'</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
        }
    } else {
        // Tambah user baru
        if (empty($password)) {
            echo "<script>alert('Password harus diisi!');</script>";
        } else {
            // Cek apakah email sudah ada
            $cek_email = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
            if (mysqli_num_rows($cek_email) > 0) {
                echo "<script>alert('Email sudah terdaftar!');</script>";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $query = "INSERT INTO users (nama_lengkap, email, role, password) VALUES ('$nama_lengkap', '$email', '$role', '$hashed_password')";
                
                if (mysqli_query($koneksi, $query)) {
                    echo "<script>alert('Data user berhasil ditambahkan!'); window.location.href = 'data_user.php'</script>";
                } else {
                    echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
                }
            }
        }
    }
}
?>

<?php include 'head.php'; ?>
<body>
  <!-- Sidenav -->
  <nav class="sidenav navbar navbar-vertical fixed-left navbar-expand-xs navbar-light bg-white" id="sidenav-main">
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
          <ul class="navbar-nav align-items-center ml-auto ml-md-0">
            <li class="nav-item dropdown">
              <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="media align-items-center">
                  <div class="media-body ml-2 d-none d-lg-block">
                    <span class="mb-0 text-sm font-weight-bold">
                      <?php
                      $query_user = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$_SESSION[email]'");
                      $data_user = mysqli_fetch_array($query_user);
                      echo $data_user['nama_lengkap'];
                      ?>
                    </span>
                  </div>
                </div>
              </a>
              <div class="dropdown-menu dropdown-menu-right">
                <div class="dropdown-header noti-title">
                  <h6 class="text-overflow m-0">Selamat datang!</h6>
                </div>
                <a href="./form_user.php?id_user=<?php echo $data_user['id']?>" class="dropdown-item">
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
    <div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <h6 class="h2 text-white d-inline-block mb-0"><?php echo $title; ?></h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="./data_user.php"><i class="fas fa-home"></i></a></li>
                  <li class="breadcrumb-item"><a href="./data_user.php">Data User</a></li>
                  <li class="breadcrumb-item active"><?php echo $title; ?></li>
                </ol>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Page content -->
    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-header border-0">
              <h3 class="mb-0">Form <?php echo $title; ?></h3>
            </div>
            <div class="card-body">
              <form method="POST" action="">
                <div class="form-group">
                  <label for="nama_lengkap">Nama Lengkap</label>
                  <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo $nama_lengkap; ?>" required>
                </div>
                <div class="form-group">
                  <label for="email">Email</label>
                  <input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" required>
                </div>
                <div class="form-group">
                  <label for="role">Jabatan</label>
                  <select class="form-control" id="role" name="role" required>
                    <option value="">Pilih Jabatan</option>
                    <option value="1" <?php echo ($role == '1') ? 'selected' : ''; ?>>pegawai</option>
                    <option value="2" <?php echo ($role == '2') ? 'selected' : ''; ?>>User</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="password">Password <?php echo $id_user ? '(Kosongkan jika tidak ingin mengubah)' : ''; ?></label>
                  <input type="password" class="form-control" id="password" name="password" <?php echo $id_user ? '' : 'required'; ?>>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo $action; ?> User</button>
                <a href="data_user.php" class="btn btn-secondary">Kembali</a>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Argon Scripts -->
  <script src="../../assets/vendor/jquery/dist/jquery.min.js"></script>
  <script src="../../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../../assets/vendor/js-cookie/js.cookie.js"></script>
  <script src="../../assets/vendor/jquery.scrollbar/jquery.scrollbar.min.js"></script>
  <script src="../../assets/vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js"></script>
  <script src="../../assets/js/argon.min.js?v=1.2.0"></script>
</body>
</html>