<?php
include('../config/koneksi.php');

$nama = $_POST['nama'];
$kode = $_POST['kode'];
$expired = $_POST['expired'];
$jumlah = $_POST['jumlah'];
$satuan = $_POST['satuan'];
$harga = $_POST['harga'];

$qTambah = $mysqli->query("INSERT INTO `tbl_barang`(`id_barang`, `kode_barang`, `nama_barang`, `expired_date`, `jumlah_barang`, `satuan`, `harga_satuan`) 
VALUES ('', '$kode', '$nama', '$expired', '$jumlah', '$satuan', '$harga')");

if ($qTambah) {
    echo"berhasil";
}else {
    echo"gagal";
}
