<script src="../../../assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="../../../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../../assets/vendor/js-cookie/js.cookie.js"></script>
<script src="../../../assets/vendor/jquery.scrollbar/jquery.scrollbar.min.js"></script>
<script src="../../../assets/vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js"></script>

<script src="../../../assets/vendor/list.js/dist/list.min.js"></script>
<script src="../../../assets/vendor/select2/dist/js/select2.min.js"></script>
<script src="../../../assets/vendor/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<script src="../../../assets/vendor/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="../../../assets/vendor/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>

<script src="../../../assets/js/argon.min.js?v=1.2.0"></script>

<script type="text/javascript">
  $(document).ready(function() {
    // Inisialisasi Select2 agar responsif
    if($('.select2').length) {
        $('.select2').select2({
            width: '100%' 
        });
    }

    // Modern Form Validation
    var forms = document.getElementsByClassName('needs-validation');
    Array.prototype.filter.call(forms, function(form) {
      form.addEventListener('submit', function(event) {
        if (form.checkValidity() === false) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  });
</script>