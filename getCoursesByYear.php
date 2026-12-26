<?php
session_start();
$year_code=$_GET['year_code'];
require_once('conn.php');

if ($year_code!="") {
             $result_list = mysqli_query($conn,"SELECT DISTINCT(course_code),course_name 
			                FROM tbl_specialization_wise_courses 
							WHERE year_code='$year_code'
							ORDER BY course_name");
            echo "<option value=''>"; echo "Select"; echo "</option>";
            while($row = mysqli_fetch_array($result_list,MYSQLI_NUM)) {
            echo "<option value='$row[0]'>"; echo $row[1]; echo "</option>";
			}
}

?>
