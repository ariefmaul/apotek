<?php
include("../config/koneksi.php");
$id = $_POST['id'];
$hapus = $mysqli->query("DELETE FROM `tbl_barang` WHERE id_barang='$id'");
if ($hapus) {
    echo"berhasil";
} else {
    echo"gagal";
}
