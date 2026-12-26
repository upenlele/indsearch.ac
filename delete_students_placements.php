<?php
require_once('conn.php');
$prn_no= $_POST['prn_no'];
$company_id=$_POST['company_id'];
$job_name= $_POST['job_name'];
$budget_year= $_POST['budget_year'];
mysqli_query($conn,"DELETE FROM tbl_students_placements WHERE prn_no='$prn_no' AND company_id='$company_id' 
                    AND job_name='$job_name' AND budget_year='$budget_year'");
header("location:manage_students_placements.php?action");
?>