<?php
require_once('conn.php');
$faculty_initials= $_POST['faculty_initials'];
$course_code= $_POST['course_code'];
$division_code= $_POST['division_code'];

mysqli_query($conn,"DELETE FROM tbl_course_allocation WHERE faculty_initials='$faculty_initials' AND course_code='$course_code'
                    AND division_code='$division_code'");
					
header("location:manage_course_allocation.php?action");
?>