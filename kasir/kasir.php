<div class="row mt-3 bg-body-tertiary">
      <div class="col-lg-6">
      <div class="row">
      <div class="col-lg-5">
      <button class="btn btn-primary" onclick="tambahTransaksi()">
        <i class="fa-solid fa-cart-plus"></i> Transaksi
        </button>
      </div>
        <div class="col-lg-6">
        <label for="">Id Transaksi</label>
        <input type="text" readonly class=""  id="tIdTransaksi" >
        </div>
      </div>

      <div class="input-group mb-3 mt-2 form-group">
  
  <input type="text" class="form-control" onkeyup="loadBarang()" id="caribrng" placeholder="Search" aria-label="search" aria-describedby="basic-addon1">
  <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
</div>
<div class="row link-body-emphasis">
                    <div class="col-lg-12 table-responsive">
                        <table class="table table-hover table-bordered bg-white">
                            <thead>
                                <tr>
                                    <th class="text-center">KODE BARANG</th>
                                    <th class="text-center">NAMA BARANG</th>
                                    <th class="text-center">HARGA</th>
                                    <th class="text-center">KRANJANG</th>
                                </tr>
                            </thead>
                            <tbody id="data-barang-trs">

                            </tbody>
                        </table>
                    </div>
                </div>
      </div>
      <div class="col-lg-6">
      <div class="card">
                    <div class="card-header">Data transaksi</div>
                    <div class="card-body table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th width="75%">ITEM</th>
                                    <th>SUB TOTAL</th>
                                </tr>
                            </thead>
                            <tbody id="listTransaksi">
                              </tbody>
            
                                
                            
                        </table>
                        
                    </div>
                </div>
      </div>
    </div>
  </div>
      <div id="aksi" class=""></div>

<script>
  window.onload = () => {
    loadBarang();
  }
  function loadBarang() {
    $('#data-barang-trs').load('load/tkasir.php', { key : $('#caribrng').val() }, function () { });
  }
  function tambahTransaksi() {
    $('#aksi').load('load/tambahtransaksi.php', {}, function(res){
      $('#tIdTransaksi').val(res)
    });
  }
  function beli(id, jml) {
        var data = {
            no_transaksi: $('#tIdTransaksi').val(),
            id_user: '<?php echo $_SESSION['ses_id']; ?>',
            id_barang: id,
            jumlah_beli: $("#bnyk").val()
        }
        if ($('#tIdTransaksi').val() == '') {
            alert('Transaksi baru belum dibuat')
        } else {
            $('#aksi').load('load/tambahitem.php', data, function() {
                tampilItem();
                loadBarang()
            });
        }

    }
  function tampilItem(){
    $('#listTransaksi').load('load/tampilbarang.php', {id: $('#tIdTransaksi').val()}, function() {
      $('#total').val()
    })
    // alert('halo')
  }
  </script>