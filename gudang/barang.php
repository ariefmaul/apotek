<h3 class="mt-3"><i class="fa-solid fa-user-large"></i> Admin</h3>
  <!-- <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahbarang"><i class="fa-solid fa-plus"></i> Tambah Barang</button> -->
  <button class="btn btn-primary" data-bs-toggle="modal" onclick="$('#tambahbarang').modal('show')"><i class="fa-solid fa-plus"></i> Tambah Barang baru</button>
  <!-- alert -->
  <div class="alert alert-success alert-dismissible mt-2 fade show d-none" id="alertberhasil" role="alert">
  <strong>Berhasil</strong> Barang telah ditambahkan.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
  <div class="alert alert-success alert-dismissible mt-2 fade show d-none" id="editberhasil" role="alert">
  <strong>Berhasil</strong> Barang telah diperbarui.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
  <div class="alert alert-success alert-dismissible mt-2 fade show d-none" id="berhasilhapus" role="alert">
  <strong>Berhasil</strong> Barang telah dihapus.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<input type="search" id="cari" class="form-control mt-1" onkeyup="tampilbarang()" placeholder="Cari Nama Barang">
<div id="load">

</div>
<!-- modal hapus -->
<div class="d-none">
    <input type="text" id="idbarang">
    <input type="text" id="barang">
</div>

<!-- modal edit_barang -->
<div class="modal fade" id="mdl_editbarang" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Barang</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row form-group mb-1">
          <label for="nama" class="col-lg-3">Nama Barang</label>
          <div class="col-lg-9">
          <input type="text" name="nama" class=" form-control inputeditbarang" id="enama" placeholder="Nama Barang">
            <input type="text" id="eid" class="d-none">
          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="kode" class="col-lg-3">Kode Barang</label>
          <div class="col-lg-9">
          <input type="text" name="kode" class=" form-control inputeditbarang" id="ekode" placeholder="Kode Barang">

          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="satuan" class="col-lg-3">Satuan Barang</label>
          <div class="col-lg-9">
          <input type="text" name="satuan" class=" form-control inputeditbarang" id="esatuan" placeholder="Satuan Barang">

          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="expired" class="col-lg-3">Expired Date</label>
          <div class="col-lg-9">
          <input type="date" name="expired" class=" form-control inputeditbarang" id="eexpired" placeholder="expired Barang">

          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="harga" class="col-lg-3">Harga Barang</label>
          <div class="col-lg-9">
          <input type="number" name="harga" class=" form-control inputeditbarang" id="eharga" placeholder="harga Barang">

          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="jumlah" class="col-lg-3">jumlah Barang</label>
          <div class="col-lg-9">
          <input type="number" name="jumlah" class=" form-control inputeditbarang" id="ejumlah" placeholder="Jumlah Barang">

          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" onclick="kirim()">Save</button>
      </div>
    </div>
  <div id="aksi1" class="d-none"></div>

  </div>
  <input id="kondisi1" class="d-none">
</div>
<script>
    window.onload = () => {
    tampilbarang();
    }
    function tampilbarang() {
        $("#load").load("load/tbarang.php", {
            key: $("#cari").val()
        }, function () {});
    }
    function edit_barang(id, kode, nama, expired, stok, satuan, harga) {
        $("#mdl_editbarang").modal('show'); 
        $('#mdl_editbarang #eid').val(id);
        $('#mdl_editbarang #enama').val(nama);
        $('#mdl_editbarang #ekode').val(kode);
        $('#mdl_editbarang #eexpired').val(expired);
        $('#mdl_editbarang #esatuan').val(satuan);
        $('#mdl_editbarang #eharga').val(harga);
        $('#mdl_editbarang #ejumlah').val(stok);
       
    }
    function kirim() {
        $(".inputeditbarang").each(function() {
            if ($(this).val() == '') {
                $("inputeditbarang").addClass("border-danger")
                $("#kondisi1").val(0)
            } else {
                $("inputeditbarang").removeClass("border-danger")
                $("#kondisi1").val(1)
                insertdb1();
            }
        })
    }
    function insertdb1() {
        var data1 = {

            id: $("#eid").val(),
            nama: $("#enama").val(),
            kode: $("#ekode").val(),
            expired: $("#eexpired").val(),
            satuan: $("#esatuan").val(),
            harga: $("#eharga").val(),
            jumlah: $("#ejumlah").val()
        }
        $('#aksi1').load('../proses/editbarang.php', data1, function (hasil){
            // alert(hasil);
            if (hasil == 'berhasil') {
                tampilbarang();
                $("#editberhasil").removeClass('d-none');
            } else {
                alert("gagal memperbarui data")
            }
        });
        $("#mdl_editbarang").modal("hide");
    }
    function hapus_barang(id, kode) {
        alert("Yakin Mau hapus data?");
        $("#idbarang").val(id);
        $("#barang").val(kode);
        var data = {
            id: $("#idbarang").val()
        }
        $("#aksi1").load("../proses/hapusbarang.php", data, function(response){
            // alert(response);
            if (response == 'berhasil') {
                $("#berhasilhapus").removeClass('d-none');
                tampilbarang();
            } else {
                alert('gagal');
            }
        })
    }
</script>
<script src="../assets/js/jquery.js"></script>
