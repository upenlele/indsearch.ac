<?php
require_once('conn_common.php');
$username= $_POST['username'];
$ename= $_POST['ename'];
$role= $_POST['role'];
$psd= $_POST['psd'];
$prog_name = $_POST['prog_name'];
mysqli_query($conn_common,"UPDATE tbl_users SET ename='$ename', role='$role', psd='$psd', prog_name='$prog_name' WHERE username='$username'");
header("location:manage_users.php?action");
?>