<?php
require_once('conn.php');
$year_code = $_POST['year_code'];
$division_code = $_POST['division_code'];
$course_code = $_POST['course_code'];
$test_code = $_POST['test_code'];
$max_marks = $_POST['max_marks'];
$test_type = $_POST['test_type'];
$check_existing=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                        AND course_code='$course_code' AND test_code='$test_code'");
$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

if($test_found[0]==0){
	mysqli_query($conn,"INSERT INTO tbl_exams (year_code,division_code,course_code,test_code,max_marks,test_type) 
	           VALUES ('$year_code','$division_code','$course_code','$test_code','$max_marks','$test_type')");
// Add exam to students data
    $student_query=mysqli_query($conn,"SELECT prn_no FROM tbl_students_courses WHERE year_code='$year_code' AND division_code='$division_code'
	             AND course_code='$course_code'");
	while($student_row=mysqli_fetch_array($student_query,MYSQLI_NUM))
	{
		$prn_no=$student_row[0];
		$marks_obtained=0;
		mysqli_query($conn,"INSERT INTO tbl_students_marks (prn_no,year_code,division_code,course_code,test_code,marks_obtained,test_type)
		             VALUES ('$prn_no','$year_code','$division_code','$course_code','$test_code','$marks_obtained','$test_type')");
	}   
} 
header("location:manage_exams.php?action");
?>