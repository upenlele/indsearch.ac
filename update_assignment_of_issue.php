<?php
require_once('conn_common.php');
$issue_id= $_POST['issue_id'];
$issue_type= $_POST['issue_type'];
$descr= htmlentities($_POST['descr'],ENT_QUOTES);
$assign_comments= htmlentities($_POST['assign_comments'],ENT_QUOTES);
$assigned_to= $_POST['assigned_to'];
$issue_status= "Assigned";
$status_date = date('Y-m-d');
mysqli_query($conn_common,"UPDATE tbl_issuebase SET assign_comments='$assign_comments',assigned_to='$assigned_to',issue_status='$issue_status',status_date='$status_date' WHERE issue_id='$issue_id'");
header("location:assign_issue.php?action");
?>