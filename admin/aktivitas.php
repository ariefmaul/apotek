<h3>Aktivitas User</h3>
<input type="search" id="cari" class="form-control mt-1" onkeyup="aktivitas()" placeholder="Cari Id User">

<div id="load3">

</div>
<script>
    window.onload = () => {
        aktivitas();
    }
    function aktivitas() {
        $("#load3").load("load/taktivitas.php", {
            key: $("#cari").val()
        }, function () {});
    }
</script>