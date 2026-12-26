<?php
require_once('conn_common.php');
$vendor_id = $_POST['vendor_id'];
$vendor_name = htmlentities($_POST['vendor_name'],ENT_QUOTES);
$vendor_type = $_POST['vendor_type'];
$vendor_services = htmlentities($_POST['vendor_services'],ENT_QUOTES);
$contract_id = $_POST['contract_id'];
$contract_from = $_POST['contract_from'];
$contract_to = $_POST['contract_to'];
$vendor_address = htmlentities($_POST['vendor_address'],ENT_QUOTES);
$vendor_contact_no = $_POST['vendor_contact_no'];
$vendor_email = $_POST['vendor_email'];
$remarks = htmlentities($_POST['remarks'],ENT_QUOTES);

// Check if record exists   
$check_existing=mysqli_query($conn_common,"SELECT COUNT(*) FROM tbl_vendors WHERE vendor_id='$vendor_id'");
$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

if($test_found[0]==0){
     $result=mysqli_query($conn_common,"INSERT INTO tbl_vendors (vendor_id,vendor_name,vendor_type,vendor_services,
	              contract_id,contract_from,contract_to,vendor_address,vendor_contact_no,vendor_email,remarks) 
	           VALUES ('$vendor_id','$vendor_name','$vendor_type','$vendor_services','$contract_id',
	              '$contract_from','$contract_to','$vendor_address','$vendor_contact_no','$vendor_email','$remarks')");	
   } else {
	$result1=mysqli_query($conn_common,"UPDATE tbl_vendors SET vendor_name='$vendor_name',vendor_type='$vendor_type',
	             vendor_services='$vendor_services',contract_id='$contract_id',contract_from='$contract_from',
				 contract_to='$contract_to',vendor_address='$vendor_address',vendor_contact_no='$vendor_contact_no',
				 vendor_email='$vendor_email',remarks='$remarks' 	
	             WHERE vendor_id='$vendor_id'");
    }
	
header("location:manage_vendors.php?action");
?>