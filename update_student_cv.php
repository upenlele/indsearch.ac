<?php
require_once('conn.php');
$prn_no= $_POST['prn_no'];
$student_name= $_POST['student_name'];
$attachment= $_POST['attachment'];
// upload selected file to specified directory
$target_dir = "data/students/cvs/";
$timestamp = date('d-m-Y');
$target_file = $target_dir.rtrim($student_name)."_".rtrim($prn_no).".pdf";
//$target_file = $target_dir.$student_name."_".$_FILES['attachment']['name']."_".$timestamp;
if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file)) {
        echo ("The file ".$_FILES["attachment"]["name"]." has been uploaded.");
    } else {
        echo "No file was uploaded.";
    }
$attachment = $_FILES['attachment']['name'];

$result=mysqli_query($conn,"UPDATE tbl_students SET attachment='$target_file' WHERE prn_no='$prn_no'");
header("location:manage_students.php?action");
?>
