<?php
require_once('conn.php');
$faculty_initials= strtoupper($_POST['faculty_initials']);
$semester="";
$course_code= $_POST['course_code'];
$division_code= $_POST['division_code'];
$year_code= $_POST['year_code'];
$session_date=$_POST['session_date'];
$week_query=mysqli_query($conn,"SELECT start_date FROM semester_start_date WHERE year_code='$year_code'");
$week_row=mysqli_fetch_array($week_query,MYSQLI_NUM);
$start_date=$week_row[0];
$week_no=(floor((strtotime($session_date)-strtotime($start_date))/(7*60*60*24)))+1;
$from_time=$_POST['from_time'];
$to_time=$_POST['to_time'];
$attendance_percentage=0;
    $regd_query=mysqli_query($conn,"SELECT registered_students FROM tbl_course_allocation WHERE course_code='$course_code' AND division_code='$division_code'");
    $regd_row=mysqli_fetch_array($regd_query,MYSQLI_NUM);
$registered_students=$regd_row[0];
$attended_students=$_POST['attended_students'];
$topics_covered=htmlentities($_POST['topics_covered'],ENT_QUOTES);
if ($registered_students > 0) {
   $attendance_percentage=($attended_students/$registered_students);
}
$remarks=htmlentities($_POST['remarks'],ENT_QUOTES);
$attendance_status=$_POST['attendance_status'];

// Convert the time to 24 hours format

if($from_time=="02:00") {
	$from_time="14:00";
}
if($from_time=="03:00") {
	$from_time="15:00";
}
if($from_time=="04:00") {
	$from_time="16:00";
}
if($from_time=="06:00") {
	$from_time="18:00";
}
if($from_time=="07:30") {
	$from_time="19:30";
}
if($to_time=="01:15") {
	$to_time="13:15";
}
if($to_time=="03:00") {
	$to_time="15:00";
}
if($to_time=="04:00") {
	$to_time="16:00";
}
if($to_time=="05:00") {
	$to_time="17:00";
}
if($to_time=="07:30") {
	$from_time="19:30";
}
if($to_time=="08:30") {
	$from_time="20:30";
}

$session_hours=(strtotime($to_time) - strtotime($from_time))/3600;

// Add lecture record
$check_if_existing = mysqli_query($conn,"SELECT * FROM tbl_lectures WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND faculty_initials='$faculty_initials' AND session_date='$session_date' AND from_time='$from_time'");

if(mysqli_num_rows($check_if_existing)>0) {
echo "Lcture Record already exists";
} 
else 
{
$session_result=mysqli_query($conn,"SELECT session_no FROM tbl_lectures WHERE faculty_initials='$faculty_initials' AND year_code='$year_code'
                           AND course_code='$course_code' AND division_code='$division_code' ORDER BY session_no DESC LIMIT 1");
$last_session=mysqli_fetch_array($session_result,MYSQLI_NUM);
$session_no=$last_session[0]+1;

$query_result=mysqli_query($conn,"INSERT INTO tbl_lectures (faculty_initials, year_code, division_code, course_code, week_no, semester,
                    session_no, session_date, from_time, to_time,session_hours,topics_covered,registered_students,
					attended_students,attendance_percentage,remarks) VALUES 
					('$faculty_initials', '$year_code', '$division_code', '$course_code', '$week_no', '$semester',
					'$session_no','$session_date', '$from_time', '$to_time','$session_hours','$topics_covered',
					'$registered_students','$attended_students','$attendance_percentage','$remarks')");

// Add students attendance

$check_existing = mysqli_query($conn,"SELECT * FROM tbl_student_attendance WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND faculty_initials='$faculty_initials' AND session_date='$session_date' AND from_time='$from_time'");

				 
if(mysqli_num_rows($check_existing)>0) {
echo "Attendance Record already exists";
} 
else 
{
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
   echo "Attendance Record was added";

  }

}

header("location:modify_lectures.php?action");
?>