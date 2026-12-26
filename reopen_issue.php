<?php
require_once('conn_common.php');
$issue_id= $_POST['issue_id'];
$descr= htmlentities($_POST['descr'],ENT_QUOTES);
$assign_comments= $_POST['assign_comments'];
$status_date = date('Y-m-d');
$issue_status= "Reopened";
mysqli_query($conn_common,"UPDATE tbl_issuebase SET descr='$descr',assign_comments='$assign_comments',issue_status='$issue_status',status_date='$status_date' WHERE issue_id='$issue_id'");
header("location:report_issue.php?action");
?>