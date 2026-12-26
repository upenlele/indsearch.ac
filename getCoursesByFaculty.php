<?php
$faculty_initials=$_GET['faculty_initials'];
require_once('conn.php');

if ($faculty_initials!="") {
             $result_list = mysqli_query($conn,"SELECT DISTINCT(tbl_course_allocation.course_code),tbl_courses.course_name FROM tbl_course_allocation 
							INNER JOIN tbl_courses ON tbl_course_allocation.course_code=tbl_courses.course_code 
							WHERE tbl_course_allocation.faculty_initials='$faculty_initials' ORDER BY tbl_courses.course_name");
             echo "<option value=''>"; echo "Select"; echo "</option>";
		     while($row = mysqli_fetch_array($result_list)) {
             echo "<option value='$row[0]'>";echo $row[1]; echo "</option>";
			}
}
?>
