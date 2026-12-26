<?php
require_once('conn_common.php');
$issue_id= $_POST['issue_id'];
mysqli_query($conn_common,"DELETE FROM tbl_issuebase WHERE issue_id='$issue_id'");
header("location:list_all_issues.php?action");
?>
