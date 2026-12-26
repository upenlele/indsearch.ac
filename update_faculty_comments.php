<?php
session_start();
require_once('conn.php');
$faculty_initials= $_POST['faculty_initials'];
$course_code= $_POST['course_code'];
$division_code= $_POST['division_code'];
$week_no= $_POST['week_no'];
$faculty_comments= htmlentities($_POST['faculty_comments'],ENT_QUOTES);
mysqli_query($conn,"UPDATE tbl_faculty_comments SET faculty_initials='$faculty_initials', course_code='$course_code', division_code='$division_code', 
                   week_no='$week_no', faculty_comments='$faculty_comments' 
				   WHERE faculty_initials='$faculty_initials' AND
				         course_code='$course_code' AND
						 division_code='$division_code' AND
						 week_no='$week_no'");
header("location:faculty_wise_weekly_report.php?action");
?>