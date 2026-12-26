<?php
require_once('conn_common.php');

		$prn_no=rtrim($_POST['prn_no']);
		$student_name=rtrim($_POST['student_name']);
		$specialization=rtrim($_POST['specialization']);
		$company_name=rtrim($_POST['company_name']);
		$office_location=rtrim($_POST['office_location']);
		$designation=rtrim($_POST['designation']);
		$joining_date=rtrim($_POST['joining_date']);
		$ctc=rtrim($_POST['ctc']);
		$company_email=rtrim($_POST['company_email']);
		$personal_email=rtrim($_POST['personal_email']);
		$mobile_no=rtrim($_POST['mobile_no']);
		$source=rtrim($_POST['source']);
		$remarks=rtrim($_POST['remarks']);


if ($_POST['action'] == 'edit' && $_POST['prn_no']) {	
		$sqlQuery = "UPDATE tbl_internship_data_students SET student_name='$student_name',
		            specialization='$specialization', 
					company_name='$company_name', office_location='$office_location', designation='$designation',
					joining_date='$joining_date', ctc='$ctc', company_email='$company_email', personal_email='$personal_email',
					mobile_no='$mobile_no', source='$source', remarks='$remarks'
            		WHERE prn_no='$prn_no'";	
		mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));	
		$data = array(
			"message"	=> "Record Updated".$sqlQuery,
			"status" => 1
		);
		echo json_encode($data);		
}
if ($_POST['action'] == 'delete' && $_POST['prn_no']) {
	// $sqlQuery = "DELETE FROM tbl_internship_data_students WHERE prn_no='" . $_POST['prn_no'] . "'";	
	// mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));	
	$data = array(
		"message"	=> "Record Deleted",	
		"status" => 1
	);
	echo json_encode($data);	
}
?>