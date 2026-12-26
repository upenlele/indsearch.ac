<?php
require_once('conn_common.php');
$username= $_POST['username'];
$ename= $_POST['ename'];
$psd= $_POST['psd'];
$role= $_POST['role'];
$prog_name = $_POST['prog_name'];
$status_date = date('Y-m-d');
mysqli_query($conn_common,"INSERT INTO tbl_users (username, ename, psd, role, prog_name) VALUES ('$username', '$ename', '$psd', '$role', '$prog_name')");
header("location:manage_users.php?action");
?>