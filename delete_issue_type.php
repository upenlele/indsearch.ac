<?php
require_once('conn_common.php');
$sr_no = $_POST['sr_no'];
$issue_type= $_POST['issue_type'];
mysqli_query($conn_common,"DELETE FROM tbl_issue_types WHERE sr_no='$sr_no'");
header("location:manage_issue_types.php?action");
?>
