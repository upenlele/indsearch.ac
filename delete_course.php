<?php
require_once('conn.php');
$course_code= $_POST['course_code'];
mysqli_query($conn,"DELETE FROM tbl_courses WHERE course_code='$course_code'");
header("location:manage_courses.php?action");
?>