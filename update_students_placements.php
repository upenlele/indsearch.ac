<?php
require_once('conn.php');
$prn_no = $_POST['prn_no'];
$company_id = $_POST['company_id'];
$job_name = $_POST['job_name'];
$budget_year = $_POST['budget_year'];
$placement_status = $_POST['placement_status'];
$remarks = htmlentities($_POST['remarks'],ENT_QUOTES);
// update students placement status
$company_query=mysqli_query($conn,"SELECT company_name FROM tbl_companies WHERE company_id='$company_id'");
$company_row=mysqli_fetch_array($company_query,MYSQLI_NUM);
$company_name=$company_row[0];
   
$check_existing=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_students_placements WHERE prn_no='$prn_no' AND company_id='$company_id' 
                             AND job_name='$job_name' AND budget_year='$budget_year'");
$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

if($test_found[0]==0){
	$check_job_profile=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_jobs_offered WHERE company_id='$company_id' AND job_name='$job_name'");
	$test_job=mysqli_fetch_array($check_job_profile,MYSQLI_NUM);
	
	echo $test_job[0];
	
	if ($test_job[0]==0)
	{
		echo "No such job offered by the company".$company_name."</br>";
		echo "Please select correct job profile for the company."."</br>";	
    } else {		
	   mysqli_query($conn,"INSERT INTO tbl_students_placements (prn_no,company_id,job_name,budget_year,placement_status,remarks) 
	           VALUES ('$prn_no','$company_id','$job_name','$budget_year','$placement_status','$remarks')");
	} 	
			
} else {
	mysqli_query($conn,"UPDATE tbl_students_placements SET placement_status='$placement_status',remarks='$remarks' 	
	           WHERE prn_no='$prn_no' AND company_id='$company_id' AND job_name='$job_name' AND budget_year='$budget_year'");
}

header("location:manage_students_placements.php?action");
?>