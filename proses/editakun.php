<?php
include("../config/koneksi.php");
            $nama = $_POST['nama'];
            $tipe = $_POST['tipe'];
            $alamat = $_POST['alamat'];
            $username = $_POST['username'];
            $nomor = $_POST['nomor'];
            $password = $_POST['password'];
            $id = $_POST['id'];
$tambah = $mysqli->query("UPDATE `tbl_user` SET `tipe_user`='$tipe',`nama`='$nama',
`alamat`='$alamat',`username`='$username',`telepon`='$nomor',`password`='$password' WHERE `id_user`='$id'");
if ($tambah) {
    echo'berhasil';
} else {
    echo"gagal";
}
