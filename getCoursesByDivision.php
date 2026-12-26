<?php
$year_code=$_GET['year_code'];
$division_code=$_GET['division_code'];
require_once('conn.php');

if ($division_code!="") {
$result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_specialization_wise_courses WHERE
                         year_code='$year_code' AND division_code='$division_code' ORDER BY course_name");
            echo "<option value=''>"; echo "Select"; echo "</option>";
            while($row = mysqli_fetch_array($result_list,MYSQLI_NUM)) {
            echo "<option value='$row[0]'>"; echo $row[1]; echo "</option>";
			}
}

?>
