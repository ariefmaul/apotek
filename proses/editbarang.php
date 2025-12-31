<?php 
include('../config/koneksi.php');

$id = $_POST['id'];
$nama = $_POST['nama'];
$kode = $_POST['kode'];
$expired = $_POST['expired'] ;
$satuan = $_POST['satuan'];
$harga = $_POST['harga'];
$jumlah = $_POST['jumlah'];

$qTambah = $mysqli->query("UPDATE `tbl_barang` SET `kode_barang`='$kode',
`nama_barang`='$nama',`expired_date`='$expired',`jumlah_barang`='$jumlah',`satuan`='$satuan',`harga_satuan`='$harga' WHERE `id_barang`='$id'");
if ($qTambah) {
    echo"berhasil";
} else {
    echo"gagal";
}
