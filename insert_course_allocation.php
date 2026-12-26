<?php
require_once('conn.php');
$faculty_initials= strtoupper($_POST['faculty_initials']);
$course_code= $_POST['course_code'];
$division_code= $_POST['division_code'];
$registered_students= $_POST['registered_students'];
// Add course to faculty
$check_if_existing = mysqli_query($conn,"SELECT * FROM tbl_course_allocation WHERE faculty_initials='$faculty_initials' 
                           AND division_code='$division_code' AND course_code='$course_code'");

if(mysqli_num_rows($check_if_existing)>0) {
echo "Course already allocated to faculty";
} 
else 
{
$query_result=mysqli_query($conn,"INSERT INTO tbl_course_allocation (faculty_initials, division_code, course_code, registered_students)
                          VALUES ('$faculty_initials', '$division_code', '$course_code', '$registered_students')");
					  
}
 
header("location:manage_course_allocation.php?action");
?>