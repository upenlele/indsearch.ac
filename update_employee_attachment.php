<?php
require_once('conn_common.php');
$emp_initials= $_POST['emp_initials'];
$emp_name= $_POST['emp_name'];
$attachment= $_POST['attachment'];
// upload selected file to specified directory
$target_dir = "data/faculty/";
$timestamp = date('d-m-Y');
//$target_file = $target_dir.$emp_name."_".$_FILES['attachment']['name']."_".$timestamp;
$target_file = $target_dir.rtrim($emp_name).".pdf";
if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file)) {
        echo ("The file ".$_FILES["attachment"]["name"]." has been uploaded.");
    } else {
        echo "No file was uploaded.";
    }
$attachment = $_FILES['attachment']['name'];

$result=mysqli_query($conn_common,"UPDATE tbl_employees SET attachment='$target_file' WHERE emp_initials='$emp_initials'");
header("location:manage_employees.php?action");
?>