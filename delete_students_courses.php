<?php
require_once('conn.php');
$prn_no= $_POST['prn_no'];
$year_code= $_POST['year_code'];
$division_code= $_POST['division_code'];
$course_code= $_POST['course_code'];
mysqli_query($conn,"DELETE FROM tbl_students_courses WHERE prn_no='$prn_no' AND year_code='$year_code' 
                    AND division_code='$division_code' AND course_code='$course_code'");
header("location:manage_students_courses.php?action");
?>