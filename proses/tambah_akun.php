<?php
include('../config/koneksi.php');

$nama = $_POST['nama'];
$tipe = $_POST['tipe'];
$username = $_POST['username'];
$password = $_POST['password'];
$alamat = $_POST['alamat'];

$qTambah = $mysqli->query("INSERT INTO `tbl_user`(`id_user`, `tipe_user`, `nama`, `alamat`, `username`, `telepon`, `password`) 
VALUES ('','$tipe','$nama','$alamat','$username','$telepon','$password')");

if ($qTambah) {
    echo"berhasil";
}else {
    echo"gagal";
}