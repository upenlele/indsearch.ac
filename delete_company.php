<?php
require_once('conn_common.php');
$company_id= $_POST['company_id'];
mysqli_query($conn_common,"DELETE FROM tbl_companies WHERE company_id='$company_id'");
header("location:manage_companies.php?action");
?>