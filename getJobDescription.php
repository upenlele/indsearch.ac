<?php
// This program is called by manage_students_placements.php
$company_id=$_GET['company_id'];
$job_name=$_GET['job_name'];
require_once('conn.php');

if ($company_id!="") {
$result_list = mysqli_query($conn,"SELECT job_description FROM tbl_jobs_offered WHERE company_id='$company_id'
                            AND job_name='$job_name'");
            while($row = mysqli_fetch_array($result_list)) {
            echo $row[0]; 
			}
}

?>
