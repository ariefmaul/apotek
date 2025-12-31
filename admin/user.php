<div class="alert alert-success alert-dismissible mt-2 fade show d-none" id="alertberhasil" role="alert">
  <strong>BERHASIL!</strong> Akun berhasil di tambahkan.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
  <div class="alert alert-success alert-dismissible mt-2 fade show d-none" id="editberhasil" role="alert">
  <strong>BERHASIL!</strong> Akun berhasil di diedit.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<div id="load1">

</div>

<script>
    function tampiluser() {
    $("#load1").load("load/tuser.php", {}, function() {})
  }
    window.onload = () => {
    tampiluser();
    }
</script>