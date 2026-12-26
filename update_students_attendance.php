<?php
session_start();
$role=$_SESSION['role'];
require_once('conn.php');
$prn_no= $_POST['arr_prn_no'];
$prn_array=explode(',',$prn_no);


$attendance_status= $_POST['attendance_status'];
$year_code = $_SESSION['year_code'];
$division_code = $_SESSION['division_code'];
$course_code = $_SESSION['course_code'];
$faculty_initials = $_SESSION['faculty_initials'];
$session_date = $_SESSION['session_date'];
$from_time = $_SESSION['from_time'];
$present_count=0;

foreach($prn_array as $value){
$result=mysqli_query($conn,"UPDATE tbl_student_attendance SET attendance_status='$attendance_status' WHERE
             prn_no='$value' AND year_code='$year_code' AND division_code='$division_code' AND course_code='$course_code'
			 AND faculty_initials='$faculty_initials' AND session_date='$session_date' AND from_time='$from_time'");
}
$attendance_query=mysqli_query($conn,"SELECT attendance_status FROM tbl_student_attendance WHERE year_code='$year_code' AND
                               division_code='$division_code' AND course_code='$course_code' AND faculty_initials='$faculty_initials'
                               AND session_date='$session_date' AND from_time='$from_time'");
while($row=mysqli_fetch_array($attendance_query,MYSQLI_NUM)){
$atnd_status=$row[0];
if($atnd_status=="P"){
	$present_count=$present_count+1;
   }
}
$attendance_query=mysqli_query($conn,"SELECT registered_students, attended_students FROM tbl_lectures WHERE year_code='$year_code' AND
                               division_code='$division_code' AND course_code='$course_code' AND faculty_initials='$faculty_initials'
                               AND session_date='$session_date' AND from_time='$from_time'");
$attendance_row=mysqli_fetch_array($attendance_query,MYSQLI_NUM);
$registered_students=$attendance_row[0];
$percent_attendance=$present_count/$registered_students;
$update_attendance=mysqli_query($conn,"UPDATE tbl_lectures SET attended_students='$present_count', attendance_percentage='$percent_attendance'
                               WHERE year_code='$year_code' AND
                               division_code='$division_code' AND course_code='$course_code' AND faculty_initials='$faculty_initials'
                               AND session_date='$session_date' AND from_time='$from_time'");

header("location:modify_students_attendance.php?action");		
?>