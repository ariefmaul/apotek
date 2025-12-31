
  
  <div class="card mt-2">    
    <div class="card-header" >
        Master Barang
    </div>
    <div class="card-body" >
        
        <table id="isibarang" class="table table-hover">
            <thead>
            <tr class="table-header">
                <th>No</th>
                <th>Waktu</th>
                <th>Aktivitas</th>
                <th>id user</th>
            </tr>
        </thead>
           <tbody>
               <?php
            include('../../config/koneksi.php');
            $key = $_POST['key'];
            if ($key == '') {
                $qlog = $mysqli->query('SELECT * FROM tbl_log');
            }else {
                $qlog = $mysqli->query("SELECT * FROM tbl_log WHERE id_user LIKE '%$key%'");

            }
            if ($qlog->num_rows < 1) {
                echo"<td colspan='8'>data tidak di temukan</td>";
            } else {
                $no = 1;
                while ($data = $qlog->fetch_array()) {
                    echo "<td>".$no."</td>";
                    echo "<td>".$data['waktu']."</td>";
                    echo "<td>".$data['aktivitas']."</td>";
                    echo "<td>".$data['id_user']."</td>";
                    echo '</tr>';
                    $no++;
                }
            }
            
            

?>
                
           </tbody>
            
        </table>
        </div>
</div>