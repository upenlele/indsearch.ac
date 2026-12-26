<?php
require_once('conn_common.php');
$company_id = $_POST['company_id'];
$company_name = $_POST['company_name'];
$company_sector = $_POST['company_sector'];
$company_location = $_POST['company_location'];
$company_address = htmlentities($_POST['company_address'],ENT_QUOTES);
$company_contact_person = htmlentities($_POST['company_contact_person'],ENT_QUOTES);
$company_contact_no = $_POST['company_contact_no'];
$company_email_id = $_POST['company_email_id'];
$company_website = htmlentities($_POST['company_website'],ENT_QUOTES);
$company_engagement_date = $_POST['company_engagement_date'];
$company_info = htmlentities($_POST['company_info'],ENT_QUOTES);
   
$check_existing=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_companies WHERE company_id='$company_id'");
$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

if($test_found[0]==0){
	mysqli_query($conn_common,"INSERT INTO tbl_companies (company_id,company_name,company_sector,company_location,
	           company_address,company_contact_person,company_contact_no,company_email_id,company_website,
			   company_engagement_date,company_info) 
	           VALUES ('$company_id','$company_name','$company_sector','$company_location',
	           '$company_address','$company_contact_person','$company_contact_no','$company_email_id',
			   '$company_website','$company_engagement_date','$company_info')");
	} 			
 else {
	mysqli_query($conn_common,"UPDATE tbl_companies SET company_name='$company_name',company_sector='$company_sector',
	            company_location='$company_location',company_address='$company_address',company_contact_person='$company_contact_person',
				company_contact_no='$company_contact_no',company_email_id='$company_email_id',company_website='$company_website',
				company_engagement_date='$company_engagement_date',company_info='$company_info' WHERE company_id='$company_id'");
}
header("location:manage_companies.php?action");
?>