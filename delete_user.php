<?php
require_once('conn_common.php');
$username= $_POST['username'];
$query_result=mysqli_query($conn_common,"DELETE FROM tbl_users WHERE username='$username'");
header("location:manage_users.php?action");
?>