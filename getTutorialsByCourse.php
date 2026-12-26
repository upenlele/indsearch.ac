<?php
// This program is called by manage_tests.php - which is used for assigning tutorials
$course_code=$_GET['course_code'];
require_once('conn.php');

if ($course_code!="") {
$result_list = mysqli_query($conn,"SELECT DISTINCT test_code FROM tbl_tests_data WHERE course_code='$course_code'");
            echo "<option value=''>"; echo "Select"; echo "</option>";
            while($row = mysqli_fetch_array($result_list,MYSQLI_NUM)) {
            echo "<option value='$row[0]'>"; echo $row[0]; echo "</option>";
			}
}

?>
