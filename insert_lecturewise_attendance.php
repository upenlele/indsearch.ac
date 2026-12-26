<?php
require_once('conn.php');
$year_code="MBA-I";
$attendance_status= "P";

// Check lecture record
$lecture_query = mysqli_query($conn,"SELECT * FROM tbl_lectures WHERE year_code='$year_code'");

while($lecture_record = mysqli_fetch_array($lecture_query,MYSQLI_NUM)){
	
// fetch all details
   $year_code="MBA-I";
   $division_code=$lecture_record[2];
   $course_code=$lecture_record[4];
   $faculty_initials=$lecture_record[3];
   $session_date=$lecture_record[7];
   $from_time=$lecture_record[8];
   $to_time=$lecture_record[9];
   $attendance_status="P";

// Add students attendance

$result = mysqli_query($conn,"SELECT prn_no FROM tbl_students_courses WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' ORDER BY prn_no ASC");

while($row=mysqli_fetch_array($result,MYSQLI_NUM))
  {
	$prn_no=$row[0];
	$atnd=mysqli_query($conn,"INSERT INTO tbl_student_attendance (prn_no,year_code,division_code,course_code,faculty_initials,
	                  session_date,from_time,to_time,attendance_status) 
	                  VALUES ('$prn_no','$year_code','$division_code','$course_code','$faculty_initials',
					  '$session_date','$from_time','$to_time','$attendance_status')");				  
  }
  
} 
header("location:menu.php");
?>