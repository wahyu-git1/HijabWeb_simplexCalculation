<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <h6 class="h2 text-white d-inline-block mb-0">
            <?php echo isset($page_title) ? $page_title : 'Dashboard'; ?>
          </h6>
          
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
              <li class="breadcrumb-item"><a href="../../../index.php"><i class="fas fa-home"></i></a></li>
              <li class="breadcrumb-item active" aria-current="page">
                <?php echo isset($page_title) ? $page_title : 'Data'; ?>
              </li>
            </ol>
          </nav>
        </div>
        
        <?php if(isset($show_add_button) && $show_add_button): ?>
        <div class="col-lg-6 col-5 text-right">
          <a href="./create.php" class="btn btn-sm btn-neutral shadow-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Data
          </a>
        </div>
        <?php endif; ?>
        
      </div>
    </div>
  </div>
</div>