<?php
require_once('conn.php');
$course_code = $_POST['course_code'];
$course_name = htmlentities($_POST['course_name'],ENT_QUOTES);
$course_credits = $_POST['course_credits'];
$sessions_per_week = $_POST['sessions_per_week'];
$check_existing=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_courses WHERE course_code='$course_code'");
$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

if($test_found[0]==0){
	mysqli_query($conn,"INSERT INTO tbl_courses (course_code,course_name,course_credits,sessions_per_week) 
	           VALUES ('$course_code','$course_name','$course_credits','$sessions_per_week')");
} else {
	mysqli_query($conn,"UPDATE tbl_courses SET course_name='$course_name',course_credits='$course_credits',
	                   sessions_per_week='$sessions_per_week' WHERE course_code='$course_code'");
}

header("location:manage_courses.php?action");
?>