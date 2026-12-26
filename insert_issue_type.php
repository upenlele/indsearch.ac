<?php
require_once('conn_common.php');
$sr_no = $_POST['sr_no'];
$issue_type= $_POST['issue_type'];
mysqli_query($conn_common,"INSERT INTO tbl_issue_types (sr_no, issue_type) VALUES ('$sr_no', '$issue_type')");
header("location:manage_issue_types.php?action");
?>