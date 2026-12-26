<?php
require_once('conn.php');
$budget_year = $_POST['budget_year'];
$company_id = $_POST['company_id'];
$job_name = $_POST['job_name'];
$job_category = $_POST['job_category'];
$job_description = $_POST['job_description'];
$job_start_date = $_POST['job_start_date'];
$no_of_vacancies = $_POST['no_of_vacancies'];
$remarks = $_POST['remarks'];

$check_existing=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_jobs_offered WHERE budget_year='$budget_year' AND company_id='$company_id'
                                    AND job_name='$job_name'");
$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

if($test_found[0]==0){
	mysqli_query($conn,"INSERT INTO tbl_jobs_offered (budget_year,company_id,job_name,job_category,
	           job_description,job_start_date,no_of_vacancies,remarks) 
	           VALUES ('$budget_year','$company_id','$job_name',
	           '$job_category','$job_description','$job_start_date','$no_of_vacancies','$remarks')");
} else {
	mysqli_query($conn,"UPDATE tbl_jobs_offered SET job_category='$job_category',job_description='$job_description',
               job_start_date='$job_start_date',no_of_vacancies='$no_of_vacancies',remarks='$remarks' 	
	           WHERE budget_year='$budget_year' AND company_id='$company_id' AND job_name='$job_name'");
}
header("location:manage_jobs_offered.php?action");
?>