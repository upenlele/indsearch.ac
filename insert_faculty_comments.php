<?php
require_once('conn.php');
$faculty_initials= $_POST['faculty_initials'];
$course_code= $_POST['course_code'];
$division_code= $_POST['division_code'];
$week_no= $_POST['week_no'];
$faculty_comments= htmlentities($_POST['faculty_comments'],ENT_QUOTES);
mysqli_query($conn,"INSERT INTO tbl_faculty_comments (faculty_initials, course_code, division_code, week_no, faculty_comments) 
                    VALUES ('$faculty_initials', '$course_code', '$division_code', '$week_no', '$faculty_comments')");
header("location:faculty_wise_weekly_report.php?action");
?>