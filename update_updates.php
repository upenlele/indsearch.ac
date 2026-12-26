<?php
require_once('conn_common.php');
$issue_id= $_POST['issue_id'];
$issue_type= $_POST['issue_type'];
$descr= htmlentities($_POST['descr'],ENT_QUOTES);
$closure_comments= htmlentities($_POST['closure_comments'],ENT_QUOTES);
$issue_status= "Updated";
$status_date = date('Y-m-d');
mysqli_query($conn_common,"UPDATE tbl_issuebase SET closure_comments='$closure_comments',issue_status='$issue_status',status_date='$status_date' WHERE issue_id='$issue_id'");
header("location:update_issue.php?action");
?>