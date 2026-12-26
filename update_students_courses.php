<?php
require_once('conn.php');
$prn_no = $_POST['prn_no'];
$year_code = $_POST['year_code'];
$course_code = $_POST['course_code'];
// Find division code from course code
$division_query=mysqli_query($conn,"SELECT division_code FROM tbl_specialization_wise_courses WHERE course_code='$course_code'");
$division_record=mysqli_fetch_array($division_query,MYSQLI_NUM);
$division_code=$division_record[0];

$check_existing=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_students_courses WHERE prn_no='$prn_no' AND year_code='$year_code'
                             AND division_code='$division_code' AND course_code='$course_code'");
$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

if($test_found[0]==0){
	mysqli_query($conn,"INSERT INTO tbl_students_courses (prn_no,year_code,division_code,course_code) 
	           VALUES ('$prn_no','$year_code','$division_code','$course_code')");
} 
header("location:manage_students_courses.php?action");
?>