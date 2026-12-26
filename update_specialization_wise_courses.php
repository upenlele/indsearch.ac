<?php
require_once('conn.php');
$year_code = $_POST['year_code'];
$division_code = $_POST['division_code'];
$course_code = $_POST['course_code'];
$course_name = htmlentities($_POST['course_name'],ENT_QUOTES);
$course_credits = $_POST['course_credits'];
$check_existing=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_specialization_wise_courses WHERE year_code='$year_code' AND 
                                    division_code='$division_code' AND course_code='$course_code'");
$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

if($test_found[0]==0){
	mysqli_query($conn,"INSERT INTO tbl_specialization_wise_courses (year_code,division_code,course_code,course_name,course_credits) 
	           VALUES ('$year_code','$division_code','$course_code','$course_name','$course_credits')");
} else {
	mysqli_query($conn,"UPDATE tbl_specialization_wise_courses SET course_name='$course_name',course_credits='$course_credits'
	                   WHERE year_code='$year_code' AND division_code='$division_code' AND course_code='$course_code'");
}

header("location:manage_specialization_wise_courses.php?action");
?>
