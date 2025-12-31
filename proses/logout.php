<?php
date_default_timezone_set('Asia/Jakarta');
session_start();
session_destroy();
unset($_session['ses_nama']);
unset($_session['ses_tipe']);
$id = $_SESSION['ses_id'];
$date = date('Y-m-d H-i-s');
include("../config/koneksi.php");
$kirim = $mysqli->query("INSERT INTO `tbl_log`(`id_log`, `waktu`, `aktivitas`, `id_user`) 
 VALUES ('','".date('Y-m-d H:i:s')."','Log Out','$id')");
?>
<script>
    window.location.href="../";
</script>