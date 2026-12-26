<?php
require_once('conn.php');
$test_code= $_POST['test_code'];
$course_code= $_POST['course_code'];
$division_code= $_POST['division_code'];
$year_code= $_POST['year_code'];
$assigned_status=$_POST['assigned_status'];
$no_of_questions=$_POST['no_of_questions'];
$show_results=$_POST['show_results'];

$check_existing=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_test_assignment WHERE test_code='$test_code' AND year_code='$year_code'
                           AND course_code='$course_code' AND division_code='$division_code'");
$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

if($test_found[0]==0){
	mysqli_query($conn,"INSERT INTO tbl_test_assignment (course_code,test_code,year_code,division_code,assigned_status,no_of_questions,show_results) 
	           VALUES ('$course_code','$test_code','$year_code','$division_code','$assigned_status','$no_of_questions','$show_results')");
	$get_students=mysqli_query($conn,"SELECT prn_no FROM tbl_students_courses WHERE course_code='$course_code' AND year_code='$year_code' AND
	                           division_code='$division_code'");
	while($student_row=mysqli_fetch_array($get_students,MYSQLI_NUM))
	{
		$prn_no=$student_row[0];
		$student_answer="";
		$marks_obtained=0;
		$test_status="";
		$count_result=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_tests_data WHERE test_code='$test_code'");
		$count_row=mysqli_fetch_array($count_result,MYSQLI_NUM);
		$question_count=$count_row[0]-1;	
		$get_test=mysqli_query($conn,"SELECT question_id FROM tbl_tests_data WHERE test_code='$test_code' 
		                      ORDER BY question_id ASC");
		$q_array=range(0,$question_count);
		$i=0;
		while($test_row=mysqli_fetch_array($get_test,MYSQLI_NUM))
		{
			$q_array[$i]=$test_row[0];
			$i=$i+1;
		}
		shuffle($q_array);
		$j=0;
		while($j<$no_of_questions)
		{
			$question_id=$q_array[$j];
		    $insert_result=mysqli_query($conn,"INSERT INTO tbl_student_response (prn_no,year_code,division_code,course_code,test_code,question_id,
			       student_answer,marks_obtained,test_status) VALUES ('$prn_no','$year_code','$division_code','$course_code','$test_code','$question_id',
				   '$student_answer','$marks_obtained','$test_status')");
				   $j=$j+1;
		}
	}
} else {
	mysqli_query($conn,"UPDATE tbl_test_assignment SET assigned_status='$assigned_status',show_results='$show_results' WHERE course_code='$course_code' AND
	             test_code='$test_code' AND year_code='$year_code' AND division_code='$division_code'");
}
header("location:manage_tests.php?action");
?>
