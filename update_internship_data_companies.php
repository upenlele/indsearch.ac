<?php
require_once('conn_common.php');
    
	$id=$_POST['id'];
	$prog_name=$_POST['prog_name'];
	$batch_code=$_POST['batch_code'];
	$company_name=$_POST['company_name'];
	$offer_date=$_POST['offer_date'];
	$designation=$_POST['designation'];
	$no_of_jobs=$_POST['no_of_jobs'];
	$no_of_applications=$_POST['no_of_applications'];
	$student_name=$_POST['student_name'];
	$current_status=$_POST['current_status'];
	$status_date=$_POST['status_date'];
	$students_selected=$_POST['students_selected'];
	$remarks=$_POST['remarks'];

if ($_POST['action'] == 'edit') {	
		$sqlQuery = "UPDATE tbl_internship_data_companies SET 
		            prog_name='$prog_name', batch_code='$batch_code',
					company_name='$company_name',offer_date='$offer_date',
					designation='$designation', no_of_jobs='$no_of_jobs', no_of_applications='$no_of_applications', 
					student_name='$student_name', current_status='$current_status', status_date='$status_date',
					students_selected='$students_selected', remarks='$remarks'
                    WHERE id='$id'";	
		mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));	
		$data = array(
			"message"	=> "Record Updated".$sqlQuery,
			"status" => 1
		);
		echo json_encode($data);		
}

if ($_POST['action'] == 'add') {
	    $id_query=mysqli_query($conn_common,"SELECT MAX(id) FROM tbl_internship_data_companies");
		$id_record=mysqli_fetch_array($id_query,MYSQLI_NUM);
		$next_id=$id_record[0]+1;			
		
		$sqlQuery = "INSERT INTO tbl_internship_data_companies (id,prog_name,batch_code,company_name,
		             offer_date,designation,no_of_jobs,no_of_applications,student_name, 
					current_status,status_date,students_selected,remarks) VALUES ('$next_id','$prog_name','$batch_code',
					'$company_name','$offer_date','$designation','$no_of_jobs','$no_of_applications','$student_name', 
					'$current_status','$status_date','$students_selected','$remarks')";	
		mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));	
		$data = array(
			"message"	=> "Record Updated".$sqlQuery,
			"status" => 1
		);
		mysqli_query($conn_common,"DELETE FROM tbl_placement_data_companies WHERE batch_code=''");
		echo json_encode($data);		
}


if ($_POST['action'] == 'delete') {
	$sqlQuery = "DELETE FROM tbl_internship_data_companies WHERE id='$id'";	
	
	mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));	
	$data = array(
		"message"	=> "Record Deleted",	
		"status" => 1
	);
	echo json_encode($data);	
}
?>