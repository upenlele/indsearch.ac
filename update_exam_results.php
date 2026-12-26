<?php
session_start();
require_once('conn.php');
$year_code = $_SESSION['year_code'];
$division_code = $_SESSION['division_code'];
$course_code = $_SESSION['course_code'];
$test_code = $_SESSION['test_code'];
$student_records= $_POST['arr_student_records'];
$prn_array=json_decode($student_records,true);
//var_dump($prn_array);

foreach($prn_array as $key => $value){
	$prn_no = $value['key'];
    $marks_obtained = $value['value'];

$result=mysqli_query($conn,"UPDATE tbl_students_marks SET marks_obtained='$marks_obtained' WHERE
             prn_no='$prn_no' AND year_code='$year_code' AND division_code='$division_code' AND course_code='$course_code'
			 AND test_code='$test_code'");
}

header("location:manage_exam_results.php?action");
?>