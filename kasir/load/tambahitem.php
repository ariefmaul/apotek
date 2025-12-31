<?php
include("../../config/koneksi.php");
date_default_timezone_set('Asia/Jakarta');
$notransaksi= $_POST ['no_transaksi'];
    $tgl = date('Y-m-d');
    // $total = $_POST['total'];
    $jumlah = $_POST['jumlah_beli'];
    $idbarang = $_POST['id_barang'];

    // cek dobble item
    $qCek = $mysqli->query("SELECT * FROM tbl_transaksi WHERE no_transaksi = '$notransaksi' ");
    if ($qCek->num_rows > 0) {
        $data = $qCek->fetch_array();
        $jml = $data['jumlah_beli'] + $jumlah;
        $mysqli->query("UPDATE `tbl_transaksi` SET id_transaksi`='',`no_transaksi`='$notransaksi',`id_barang`='$idbarang',`tgl_transaksi`='$tgl',`jumlah_beli`='$tgl',`total_bayar`='$otal' WHERE no_transaksi = '$notransaksi' AND jumlah_beli='$jumlah'");
    } else {
        $mysqli->query("INSERT INTO `tbl_transaksi`(`id_transaksi`, `no_transaksi`, `id_barang`, `tgl_transaksi`, `jumlah_beli`, `total_bayar`) 
        VALUES ('','$notransaksi','$idbarang','$tgl','$jumlah','')");
    }
    
