<?php
    //lampirkan koneksi
    include('../../config/koneksi.php');
    $qtampil = $mysqli->query("SELECT * FROM tbl_barang a LEFT JOIN tbl_transaksi b ON a.id_barang = b.id_barang WHERE no_transaksi = '".$_POST['id']."'");
$total = 0;
    while($data = $qtampil->fetch_array()){
        echo '<tr>';
        echo '<td>';
        echo $data['nama_barang']."<br>";
        echo $data['jumlah_beli']."x".$data['harga_satuan'];
        echo '</td>';
        echo '<td>';
        echo number_format($data['jumlah_beli'] * $data['harga_satuan']);
        echo '</td>';
   
        echo '</tr>';
        $total += $data['jumlah_beli'] * $data['harga_satuan'];
        
        
    }
    echo '<tr><td>Total</td>';
    echo '<td>'.number_format($total).'</td></tr>';
    echo'<td><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bayar">
    Bayar
  </button></td>';