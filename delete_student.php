<?php
require_once('conn.php');
$prn_no = $_POST['prn_no'];
$student_name= $_POST['student_name'];
mysqli_query($conn,"DELETE FROM tbl_students WHERE prn_no='$prn_no'");
header("location:manage_students.php?action");
?>
