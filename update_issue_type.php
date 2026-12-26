<?php
require_once('conn_common.php');
$sr_no= $_POST['sr_no'];
$issue_type= $_POST['issue_type'];
mysqli_query($conn_common,"UPDATE tbl_issue_types SET issue_type='$issue_type' WHERE sr_no='$sr_no'");
header("location:manage_issue_types.php?action");
?>