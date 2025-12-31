<?php
include('../../config/koneksi.php');
$key = $_POST['key'];
if($key == ''){
    $qBarang = $mysqli->query("SELECT * FROM tbl_barang");
}else{
    $qBarang = $mysqli->query("SELECT * FROM tbl_barang WHERE nama_barang  LIKE '%$key%'");
}

if ($qBarang->num_rows < 1) {
    echo "<tr><td colspan='4'>tidak ada data barang</td></tr>";
}else {
    while ($data = $qBarang->fetch_array()){
        $par = "'" .$data['id_barang']. "', '1'";
        echo '<tr>';
        echo '<td>'.$data['kode_barang'].'</td>';
        echo '<td>'.$data['nama_barang'].'</td>';
        echo '<td class="text-end">'.number_format($data['harga_satuan']).'</td>';
        echo '<td><button class="btn btn-success" onclick="beli('.$par.')"><i class="fa-solid fa-cart-plus"></i></button></td>';
        echo '<td><input type="number" class="form-control" id="bnyk"></td>';
        echo '<tr>';
    }

}