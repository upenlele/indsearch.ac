<?php
require_once('conn_common.php');
$issue_id= $_POST['issue_id'];
$issue_status= "Closed";
$status_date = date('Y-m-d');
mysqli_query($conn_common,"UPDATE tbl_issuebase SET issue_status='$issue_status',status_date='$status_date' WHERE issue_id='$issue_id'");
header("location:list_all_issues.php?action");
?>