<?php
require_once('conn.php');
$test_code= $_POST['test_code'];
$course_code= $_POST['course_code'];
$division_code= $_POST['division_code'];
$year_code= $_POST['year_code'];
$assigned_status=$_POST['assigned_status'];
$no_of_questions=$_POST['no_of_questions'];
$show_results=$_POST['show_results'];

mysqli_query($conn,"DELETE FROM tbl_test_assignment WHERE test_code='$test_code' AND year_code='$year_code'
                           AND course_code='$course_code' AND division_code='$division_code'");

mysqli_query($conn,"DELETE FROM tbl_student_response WHERE test_code='$test_code' AND year_code='$year_code'
                           AND course_code='$course_code' AND division_code='$division_code'");
						   
header("location:manage_tests.php?action");
?>
