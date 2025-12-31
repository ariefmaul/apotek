<?php
include ('../../config/koneksi.php');
    //lampirkan koneksi
    // include('../config/koneksi.php');
    $tgl = date('dmy');
    $qCek = $mysqli->query("SELECT * FROM tbl_transaksi");
    // echo $qCek->num_rows;
    if($qCek->num_rows < 1){
        echo 1;
    }else{
        $query = $mysqli->query("SELECT MAX(no_transaksi) AS trs FROM tbl_transaksi");
        $data = $query->fetch_array();
        echo $data['trs']+1;
    }