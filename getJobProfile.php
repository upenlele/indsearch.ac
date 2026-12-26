<?php
// This program is called by manage_students_placements.php
$company_id=$_GET['company_id'];
$budget_year=$_GET['budget_year'];
require_once('conn.php');

if ($company_id!="") {
$result_list = mysqli_query($conn,"SELECT job_name FROM tbl_jobs_offered WHERE company_id='$company_id' 
                            AND budget_year='$budget_year' ORDER BY job_name");
            echo "<option value=''>"; echo "Select"; echo "</option>";
            while($row = mysqli_fetch_array($result_list)) {
            echo "<option value='$row[0]'>"; echo $row[0]; echo "</option>";
			}
}

?>
