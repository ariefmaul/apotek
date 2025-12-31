<?php
date_default_timezone_set('Asia/Jakarta');
session_start();
if (isset($_SESSION['ses_nama'])) {
    header("location:../admin/index.php");
}
include("../config/koneksi.php");

$username = $_POST["username"];
$password = $_POST["password"];
$date = $_POST["date"];

$qlogin = $mysqli->query("SELECT * FROM `tbl_user`");
$login = $mysqli->query("SELECT * FROM `tbl_user` WHERE username = '$username' AND password = '$password'");
// $waktu = date('Y-M-D H:I:S');

if ($login-> num_rows>0) {
    $data = $login->fetch_array();
    $id = $data['id_user'];
    $kirim = $mysqli->query("INSERT INTO `tbl_log`(`id_log`, `waktu`, `aktivitas`, `id_user`) 
 VALUES ('','".date('Y-m-d H:i:s')."','Login','$id')");
    echo"berhasil";
    $_SESSION['ses_nama'] = $data['username'];
    $_SESSION['ses_tipe'] = $data['tipe_user'];
    $_SESSION['ses_id'] = $data['id_user'];
    switch ($data['tipe_user']) {
        case 'Admin':
            ?>
            <script>
            window.location.href = "admin/index.php?ket=barang"
            </script>
            <?php
            break;
        case 'Gudang':
            ?>
            <script>
            window.location.href = "gudang/index.php?ket=barang"
            </script>
            <?php
            break;
        case 'Kasir':
            ?>
            <script>
            window.location.href = "kasir"
            </script>
            <?php
            break;
        
    }
} else {
    echo"gagal";
}
