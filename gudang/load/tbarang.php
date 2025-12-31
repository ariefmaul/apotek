
  
  <div class="card mt-2">    
    <div class="card-header" >
        Master Barang
    </div>
    <div class="card-body" >
        
        <table id="isibarang" class="table table-hover">
            <thead>
            <tr class="table-header">
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Tanggal Kadaluarsa</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Harga Barang</th>
                <th>Aksi</th>
            </tr>
        </thead>
           <tbody>
               <?php
            include('../../config/koneksi.php');
            $key = $_POST['key'];
            if ($key == '') {
                $qBarang = $mysqli->query('SELECT * FROM tbl_barang');
            }else {
                $qBarang = $mysqli->query("SELECT * FROM tbl_barang WHERE nama_barang LIKE '%$key%'");

            }
            if ($qBarang->num_rows < 1) {
                echo"<td colspan='8'>data tidak di temukan</td>";
            } else {
                $no = 1;
                while ($data = $qBarang->fetch_array()) {
                    $par = "'".$data['id_barang']."','".$data['kode_barang']."','".$data['nama_barang']."','".$data['expired_date']."','".$data['jumlah_barang']."','".$data['satuan']."','".$data['harga_satuan']."'";                    echo '<tr class="" id="isibarang">';
                    echo "<td>".$no."</td>";
                    echo "<td>".$data['kode_barang']."</td>";
                    echo "<td>".$data['nama_barang']."</td>";
                    echo "<td>".$data['expired_date']."</td>";
                    echo "<td>".$data['jumlah_barang']."</td>";
                    echo "<td>".$data['satuan']."</td>";
                    echo "<td>".$data['harga_satuan']."</td>";
                    echo '<td><button onclick="edit_barang('.$par.')" class="btn btn-primary me-1"><i class="fa-solid fa-pen-to-square"></i></button>';
                    echo '<button onclick="hapus_barang('.$par.')" class="btn btn-danger"><i class="fa-solid fa-trash"></i></button></td>';
                    echo '</tr>';
                    $no++;
                }
            }
            
            

?>
                
           </tbody>
            
        </table>
        </div>
</div>