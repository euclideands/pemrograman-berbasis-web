<?php
session_start();

//mengakhiri session dan menghapus seluruh isi variable session
session_destroy();

//kembali ke halaman login
header("location:login.php");
?>
