<h3 class="mt-3"><i class="fa-solid fa-user-large"></i> Admin</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahakun"><i class="fa-solid fa-plus"></i> Tambah Pengguna</button>
 
<!-- tambah akun -->
<div class="modal fade " width="20px" id="tambahakun" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
    <div class="modal-content ">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Pengguna</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row form-group mb-1">
          <label for="nama" class="col-lg-3">Nama Pengguna</label>
          <div class="col-lg-9">
          <input type="text" name="nama" class=" form-control inputpengguna" id="nama1" placeholder="Pengguna">

          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="kode" class="col-lg-3">Tipe Pengguna</label>
          <div class="col-lg-9">
          <select name="" id="tipe" class="form-control inputpengguna">
              <option value="">Pilih</option>
              <option value="Admin">Admin</option>
              <option value="Kasir">Kasir</option>
            <option value="Gudang">Gudang</option>
          </select>

          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="satuan" class="col-lg-3">Username</label>
          <div class="col-lg-9">
          <input type="text" name="satuan" class=" form-control inputpengguna" id="username" placeholder="Username">
          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="harga" class="col-lg-3">Nomor Telepon</label>
          <div class="col-lg-9">
          <input type="number" name="harga" class=" form-control inputpengguna" id="nomor" placeholder="Nomor Telepon">

          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="expired" class="col-lg-3">Password</label>
          <div class="col-lg-9">
          <div class="input-group mb-3">
  <input type="password" class="form-control" id="password" placeholder="Recipient's username" aria-label="Recipient's username" aria-describedby="basic-addon2">
  <span class="input-group-text" onclick="show()"><i class="fa-solid fa-eye-slash" id="iconpwd"></i></span>
</div>
          </div>
          
        </div>
        <div class="row form-group">
          <label for="harga" class="col-lg-3">Alamat Lengkap</label>
          <div class="col-lg-9">
          <input type="text" name="harga" class=" form-control inputpengguna" id="alamat" placeholder="Alamat Lengkap">

          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" onclick="validasi1()">Save</button>
      </div>
    </div>
  <div id="aksi" class=""></div>

  </div>
  <input id="kondisi1" class=" ">
</div>

<!-- edituser -->
<div class="modal fade " width="20px" id="editakun" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
    <div class="modal-content ">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Pengguna</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row form-group mb-1">
          <label for="nama" class="col-lg-3">Nama Pengguna</label>
          <div class="col-lg-9">
            <input type="text" id="eid">
          <input type="text" name="nama" class=" form-control editpengguna" id="enama" placeholder="Pengguna">

          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="kode" class="col-lg-3">Tipe Pengguna</label>
          <div class="col-lg-9">
          <select name="" id="etipe" class="form-control editpengguna">
              <option value="" class="editpengguna">Pilih</option>
              <option value="Admin" class="editpengguna">Admin</option>
              <option value="Kasir" class="editpengguna">Kasir</option>
            <option value="Gudang" class="editpengguna">Gudang</option>
          </select>

          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="satuan" class="col-lg-3">Username</label>
          <div class="col-lg-9">
          <input type="text" name="satuan" class=" form-control editpengguna" id="eusername" placeholder="Username">
          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="harga" class="col-lg-3">Nomor Telepon</label>
          <div class="col-lg-9">
          <input type="number" name="harga" class=" form-control editpengguna" id="enomor" placeholder="Nomor Telepon">

          </div>
        </div>
        <div class="row form-group mb-1">
          <label for="expired" class="col-lg-3">Password</label>
          <div class="col-lg-9">
          <div class="input-group mb-3">
  <input type="password" class="form-control" id="epassword1" placeholder="Recipient's username" aria-label="Recipient's username" aria-describedby="basic-addon2">
  <span class="input-group-text" onclick="show1()"><i class="fa-solid fa-eye-slash" id="iconpwd1"></i></span>
</div>
          </div>
          
        </div>
        <div class="row form-group">
          <label for="harga" class="col-lg-3">Alamat Lengkap</label>
          <div class="col-lg-9">
          <input type="text" name="harga" class=" form-control editpengguna" id="ealamat" placeholder="Alamat Lengkap">

          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" onclick="simpan()">Save</button>
      </div>
    </div>
  <div id="aksi" class=""></div>

  </div>
  <input id="kondisi2" class=" ">
</div>
<div class="card mt-1">
    <div class="card-header">
        Master Akun
    </div>
    
    <div class="card-body">
        <div class="row">
            <?php 
            include('../../config/koneksi.php');
            $qtampil = $mysqli->query("SELECT * FROM `tbl_user`");
            while ($data = $qtampil->fetch_array()) {
                $par = "'".$data['id_user']."','".$data['tipe_user']."','".$data['nama']."','".$data['alamat']."','".$data['username']."','".$data['telepon']."','".$data['password']."'";
                echo'<div class="col-lg-3 mb-1">
                <div class="card">
                <div class="card-header">
                    '.$data['nama'].'
                </div>
                <div class="card-body">
                    Deskripsi <br>
                    '.$data['username'].' <br>
                    '.$data['tipe_user'].'<br>
                    '.$data['alamat'].'
                </div>
                <div class="card-footer">
                <button class="btn btn-warning" onclick="edituser('.$par.')"><i class="fa-solid fa-pen-to-square me-1"></i></button>
                <button class="btn btn-danger" onclick="hapususer('.$par.')"><i class="fa-solid fa-trash"></i></button>
                </div>
                </div>
            </div>';
            }
            ?>
            
        </div>
    </div>
</div>
<script>
    // show
    function show() {
    if ($("#password").attr('type') == 'password') {
        $("#password").attr('type', 'text');
        $("#iconpwd").removeClass("fa-eye-slash").addClass("fa-eye");
    } else {
        $("#password").attr('type', 'password');
        $("#iconpwd").removeClass("fa-eye").addClass("fa-eye-slash");
    }
    }
    function show1() {
    if ($("#epassword1").attr('type') == 'password') {
        $("#epassword1").attr('type', 'text');
        $("#iconpwd1").removeClass("fa-eye-slash").addClass("fa-eye");
    } else {
        $("#epassword1").attr('type', 'password');
        $("#iconpwd1").removeClass("fa-eye").addClass("fa-eye-slash");
    }
    }
    function validasi1() {
        $('.inputpengguna').each(function() {
          if ($(this).val() == '') {
            $(this).addClass('border-danger');
            $('#kondisi1').val(0)
          } else {
            $(this).removeClass('border-danger');
            $('#kondisi1').val(1)
          }
        });
        if ($('#kondisi1').val() == 1) {
        //   alert('berhasil')
          insertdb()
        } else {
          alert('isi data terlebih dahulu say')
        }
      }
      function insertdb() {
        var data = {
          nama: $('#nama1').val(),
          tipe: $('#tipe').find(':selected').val(),
          username: $('#username').val(),
          password: $('#password').val(),
          alamat: $('#alamat').val(),
          nomor: $('#nomor').val()
        }
        $('#aksi').load('../proses/tambah_akun.php', data, function(hasil){
        //   alert(hasil);
          if (hasil == 'berhasil') {
            // $(".modal").modal('hide');
            tampilakun();
          }
          $("#tambahakun").modal('hide');
          // $(".modal-backdrop").addClass('d-none');
          $("#alertberhasil").removeClass('d-none');
        })
      }
      function edituser(id, tipe_user, nama, alamat, username, telepon, password) {
        $("#editakun").modal('show'),
        $("#editakun #enama").val(nama),
        $("#editakun #etipe").val(),
        $("#editakun #ealamat").val(alamat),
        $("#editakun #eusername").val(username),
        $("#editakun #enomor").val(telepon),
        $("#editakun #epassword1").val(password),
        $("#editakun #eid").val(id)
        
      }
      function simpan() {
        $('.editpengguna').each(function() {
          if ($(this).val() == '') {
            $(this).addClass('border-danger');
            $('#kondisi2').val(0);
            alert("isi terlebih dahulu say")
          } else {
            $(this).removeClass('border-danger');
            $('#kondisi2').val(1);
            alert("berhasil")
            
          }
        });
        // if ($('#kondisi2').val() == 1) {
        //   alert('berhasil')
        // } else {
        //   alert('isi data terlebih dahulu say')
        }
      }
      
      function send() {
        var data = {
            nama: $('#enama').val(),
            tipe: $('#etipe').find(':selected').val(),
            alamat: $('#ealamat').val(),
            username: $('#eusername').val(),
            nomor: $('#enomor').val(),
            password: $('#epassword1').val(),
            id: $('#eid').val()
        }
        $("#aksi").load('../proses/editakun.php', data, function(response){
            if (response == 'berhasil') {
                tampiluser();
                $("#editakun").modal("hide");
                $("#editberhasil").removeClass('d-none')
            } else {
                alert('gagal');
            }
        })
      }
</script>
<script src="apotek/assets/js/jquery.js"></script>