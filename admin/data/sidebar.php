<div class="navbar-inner">
  <div class="collapse navbar-collapse" id="sidenav-collapse-main">
    <ul class="navbar-nav">
      <?php 
        // Mendapatkan nama file saat ini untuk penanda aktif
        $page = basename($_SERVER['PHP_SELF']); 
      ?>
      
      <li class="nav-item">
        <a class="nav-link <?php if($page == 'manajementHijab.php') echo 'active'; ?>" href="/simplexPutri/admin/data/manajementHijab/manajementHijab.php">
          <i class="ni ni-shop text-primary"></i>
          <span class="nav-link-text">Management Hijab</span>
        </a>
      </li>
      
      <li class="nav-item">
        <a class="nav-link <?php if($page == 'manajementKendala.php') echo 'active'; ?>" href="/simplexPutri/admin/data/manajementKendala/manajementKendala.php">
          <i class="ni ni-chart-pie-35 text-info"></i>
          <span class="nav-link-text">Management Kendala</span>
        </a>
      </li>
      
      <li class="nav-item">
        <a class="nav-link <?php if($page == 'DetailKendala.php') echo 'active'; ?>" href="/simplexPutri/admin/data/manajementDetailKendala/DetailKendala.php">
          <i class="ni ni-bullet-list-67 text-orange"></i>
          <span class="nav-link-text">Detail Kendala</span>
        </a>
      </li>
      
      <li class="nav-item">
        <a class="nav-link <?php if($page == 'fungsiTujuanDanKendala.php') echo 'active'; ?>" href="/simplexPutri/admin/data/fungsiTujuanDanKendala/fungsiTujuanDanKendala.php">
          <i class="ni ni-settings-gear-65 text-default"></i>
          <span class="nav-link-text">Fungsi Tujuan & Kendala</span>
        </a>
      </li>
      
      <li class="nav-item">
        <a class="nav-link <?php if($page == 'hasilSimplex.php') echo 'active'; ?>" href="/simplexPutri/admin/data/hasilSimplex/hasilSimplex.php">
          <i class="ni ni-chart-bar-32 text-green"></i>
          <span class="nav-link-text">Hasil Optimasi</span>
        </a>
      </li>
      <?php if (!isset($_SESSION['role']) || $_SESSION['role'] != 2): ?>
      <li class="nav-item">
        <a class="nav-link <?php if($page == 'data_user.php') echo 'active'; ?>" href="/simplexPutri/admin/data/user/data_user.php">
          <i class="ni ni-circle-08 text-pink"></i>
          <span class="nav-link-text">Management User</span>
        </a>
      </li>
      <?php endif; ?>


    </ul>
    <hr class="my-3">
  </div>
</div>