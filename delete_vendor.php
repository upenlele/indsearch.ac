<?php
require_once('conn_common.php');
$vendor_id= $_POST['vendor_id'];
mysqli_query($conn_common,"DELETE FROM tbl_vendors WHERE vendor_id='$vendor_id'");
header("location:manage_vendors.php?action");
?>