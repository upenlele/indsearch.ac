<?php
require_once('conn.php');
$year_code= $_POST['year_code'];
$division_code= $_POST['division_code'];
$course_code= $_POST['course_code'];
mysqli_query($conn,"DELETE FROM tbl_specialization_wise_courses WHERE year_code='$year_code' AND division_code='$division_code' AND course_code='$course_code'");
header("location:manage_specialization_wise_courses.php?action");
?>
