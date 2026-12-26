<?php
require_once('conn.php');
$faculty_initials= $_POST['faculty_initials'];
$year_code= $_POST['year_code'];
$course_code= $_POST['course_code'];
$division_code= $_POST['division_code'];
$session_date= $_POST['session_date'];
$from_time= $_POST['from_time'];

mysqli_query($conn,"DELETE FROM tbl_lectures WHERE faculty_initials='$faculty_initials' AND year_code='$year_code' AND course_code='$course_code'
                    AND division_code='$division_code' AND session_date='$session_date' AND from_time='$from_time'");
					
// Delete attendance record

mysqli_query($conn,"DELETE FROM tbl_student_attendance WHERE faculty_initials='$faculty_initials' AND year_code='$year_code' AND course_code='$course_code'
                    AND division_code='$division_code' AND session_date='$session_date' AND from_time='$from_time'");
					

header("location:manage_lectures.php?action");
?>