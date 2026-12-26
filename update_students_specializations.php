<?php
require_once('conn.php');
		$prn_no=rtrim($_POST['prn_no']);
		$specialization=rtrim($_POST['specialization']);

if ($_POST['action'] == 'edit' && $_POST['prn_no']) {	
		$sqlQuery = "UPDATE tbl_students SET specialization='$specialization'
            		WHERE prn_no='$prn_no'";	
		mysqli_query($conn, $sqlQuery) or die("database error:". mysqli_error($conn));	
		$data = array(
			"message"	=> "Record Updated".$sqlQuery,
			"status" => 1
		);
		echo json_encode($data);		
}

?>