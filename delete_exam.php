<?php
require_once('conn.php');
$year_code= $_POST['year_code'];
$division_code= $_POST['division_code'];
$course_code= $_POST['course_code'];
$test_code= $_POST['test_code'];
mysqli_query($conn,"DELETE FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_code='$test_code'");
mysqli_query($conn,"DELETE FROM tbl_students_marks WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_code='$test_code'");
					
header("location:manage_exams.php?action");
?>