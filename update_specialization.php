<?php
require_once('conn.php');
$prn_no= $_POST['prn_no'];
$student_name= $_POST['student_name'];
$admission_year= $_POST['admission_year'];
$specialization= $_POST['specialization'];
$division_code=$specialization;
if($admission_year=='2018') {
	$year_code='MBA-I';
} else {
	$year_code='MBA-II';
}
// Update specialization in Students Master table
mysqli_query($conn,"UPDATE tbl_students SET specialization='$specialization' WHERE prn_no='$prn_no'");

// Delete existing records from Students Course Allocation table for the selected PRN No.
mysqli_query($conn,"DELETE FROM tbl_students_courses WHERE prn_no='$prn_no'");
// Delete the existing attendance record for the student_name
mysqli_query($conn,"DELETE FROM tbl_student_attendance WHERE prn_no='$prn_no'");

// Now Add specialization wise courses to Students Course Allocation table for the selected PRN No.
	$course_result=mysqli_query($conn,"SELECT course_code FROM tbl_specialization_wise_courses WHERE year_code='$year_code' AND
	                            division_code='$division_code' ORDER BY course_code");
	while($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM))
	{
		$course_code=$course_row[0];
		mysqli_query($conn,"INSERT INTO tbl_students_courses (prn_no,year_code,division_code,course_code) VALUES
                            ('$prn_no','$year_code','$division_code','$course_code')");		
			$lectures_result=mysqli_query($conn,"SELECT faculty_initials,session_date,from_time,to_time,course_code FROM tbl_lectures
			                 WHERE course_code='$course_code' AND division_code='$division_code'");
			while($lecture_row=mysqli_fetch_array($lectures_result,MYSQLI_NUM))
			{
				$faculty_initials=$lecture_row[0];
				$session_date=$lecture_row[1];
				$from_time=$lecture_row[2];
				$to_time=$lecture_row[3];
				$attendance_status="A";
				mysqli_query($conn,"INSERT INTO tbl_student_attendance (prn_no,year_code,division_code,course_code,faculty_initials,
				             session_date,from_time,to_time,attendance_status) VALUES ('$prn_no','$year_code','$division_code',
							 '$course_code','$faculty_initials','$session_date','$from_time','$to_time','$attendance_status')");
			}
    }
					   
header("location:manage_specializations.php?action");
?>