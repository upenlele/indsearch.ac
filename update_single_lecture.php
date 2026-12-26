<?php
session_start();
require_once('conn.php');
$faculty_initials= $_POST['faculty_initials'];
$course_code= $_POST['course_code'];
$division_code= $_POST['division_code'];
$year_code= $_POST['year_code'];
$session_date=$_POST['session_date'];
$from_time=$_POST['from_time'];
$to_time=$_POST['to_time'];
$session_hours=(strtotime($to_time) - strtotime($from_time))/3600;
$session_result=mysqli_query($conn,"SELECT session_no FROM tbl_lectures WHERE faculty_initials='$faculty_initials' AND year_code='$year_code'
                           AND course_code='$course_code' AND division_code='$division_code' ORDER BY session_no DESC LIMIT 1");
$last_session=mysqli_fetch_array($session_result,MYSQLI_NUM);
$session_no=$last_session[0];
    $regd_query=mysqli_query($conn,"SELECT registered_students FROM tbl_course_allocation WHERE course_code='$course_code' AND division_code='$division_code'");
    $regd_row=mysqli_fetch_array($regd_query,MYSQLI_NUM);
$registered_students=$regd_row[0];
$attended_students=$_POST['attended_students'];
$topics_covered=$_POST['topics_covered'];
$attendance_percentage=0;
if ($registered_students > 0) {
  $attendance_percentage=($attended_students/$registered_students);
}
$remarks=$_POST['remarks'];
$_SESSION['un']=$faculty_initials;
$_SESSION['action']="update";

mysqli_query($conn,"UPDATE tbl_lectures SET  session_no='$session_no', from_time='$from_time', to_time='$to_time',
                    session_hours='$session_hours',topics_covered='$topics_covered',registered_students='$registered_students',
					attended_students='$attended_students',attendance_percentage='$attendance_percentage',remarks='$remarks'  
					WHERE faculty_initials='$faculty_initials' AND year_code='$year_code' AND division_code='$division_code' AND
					course_code='$course_code' AND session_date='$session_date' AND from_time='$from_time'");
header("location:modify_lectures.php?action");
?>