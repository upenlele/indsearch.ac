<?php
require_once('conn_common.php');
$next_issue_id = 1;
$last_record = mysqli_query($conn_common,"SELECT MAX(issue_id) FROM tbl_issuebase");
$last_row = mysqli_fetch_array($last_record,MYSQLI_NUM);
$next_issue_id = $last_row[0] + 1;
$issue_id= $next_issue_id;
$issue_date = date('Y-m-d');
$reported_by = $_POST['reported_by'];
$issue_type= $_POST['issue_type'];
$descr= htmlentities($_POST['descr'],ENT_QUOTES);
$assign_comments= "";
$assigned_to = "";
$closure_comments = "";
$attachment = $_POST['attachment'];
$issue_status= $_POST['issue_status'];
$status_date = date('Y-m-d');
// upload selected file to specified directory
$target_dir = "data/";
$target_file = $target_dir.$_FILES['attachment']['name'];
if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file)) {
        echo ("The file ".$_FILES["attachment"]["name"]." has been uploaded.");
    } else {
        echo "No file was uploaded.";
    }
$attachment = $_FILES['attachment']['name'];

try {
mysqli_query($conn_common,"INSERT INTO tbl_issuebase (issue_id, issue_date, reported_by, issue_type, descr, assign_comments, assigned_to, closure_comments, attachment, issue_status, status_date) VALUES ('$issue_id', '$issue_date', '$reported_by', '$issue_type', '$descr', '$assign_comments', '$assigned_to', '$closure_comments', '$attachment', '$issue_status', '$status_date')");
}
catch (Exception $e){
    $error = $e->getMessage();
    echo $error;
}

header("location:report_issue.php?action");
?>