<?php
session_start();
$year_code=$_GET['year_code'];
$faculty_initials=$_SESSION['un'];
require_once('conn.php');

if ($faculty_initials!="") {
             $result_list = mysqli_query($conn,"SELECT DISTINCT(tbl_course_allocation.course_code),tbl_courses.course_name 
			                FROM tbl_course_allocation 
							INNER JOIN tbl_courses ON tbl_course_allocation.course_code=tbl_courses.course_code 
							INNER JOIN tbl_specialization_wise_courses ON tbl_course_allocation.course_code=tbl_specialization_wise_courses.course_code
							WHERE tbl_course_allocation.faculty_initials='$faculty_initials' AND tbl_specialization_wise_courses.year_code='$year_code'
							ORDER BY tbl_courses.course_name");
            echo "<option value=''>"; echo "Select"; echo "</option>";
            while($row = mysqli_fetch_array($result_list,MYSQLI_NUM)) {
            echo "<option value='$row[0]'>"; echo $row[1]; echo "</option>";
			}
}

?>
