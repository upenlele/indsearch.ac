<?php
$course_code=$_GET['course_code'];
require_once('conn.php');

if ($course_code!="") {
$result_list = mysqli_query($conn,"SELECT division_code FROM tbl_specialization_wise_courses WHERE
                            course_code='$course_code' ORDER BY division_code");
            echo "<option value=''>"; echo "Select"; echo "</option>";
            while($row = mysqli_fetch_array($result_list,MYSQLI_NUM)) {
            echo "<option value='$row[0]'>"; echo $row[0]; echo "</option>";
			}
}

?>
