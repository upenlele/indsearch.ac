<?php
require_once('conn.php');
$company_id=$_POST['company_id'];
$job_name= $_POST['job_name'];
$budget_year= $_POST['budget_year'];
mysqli_query($conn,"DELETE FROM tbl_jobs_offered WHERE company_id='$company_id' 
                    AND job_name='$job_name' AND budget_year='$budget_year'");
header("location:manage_jobs_offered.php?action");
?>