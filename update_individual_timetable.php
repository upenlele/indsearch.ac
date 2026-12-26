<?php
require_once('conn_common.php');
        $id=$_POST['id'];
		$year_code=$_POST['year_code'];
		$division_code=$_POST['division_code'];
		$week_day=$_POST['week_day'];
		$session_time=$_POST['session_time'];
		$course_code=$_POST['course_code'];
		$faculty_initials=$_POST['faculty_initials'];

if ($_POST['action'] == 'edit') {	
		$sqlQuery = "UPDATE time_tables SET 
		            year_code='$year_code',division_code='$division_code',week_day='$week_day',
		            session_time='$session_time',course_code='$course_code',
					faculty_initials='$faculty_initials' WHERE id='$id'";	
		mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));	
		$data = array(
			"message"	=> "Record Updated".$sqlQuery,
			"status" => 1
		);
		echo json_encode($data);		
}

if ($_POST['action'] == 'delete') {
	$sqlQuery = "DELETE FROM time_tables WHERE id='$id'";	
	
	mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));	
	$data = array(
		"message"	=> "Record Deleted",	
		"status" => 1
	);
	echo json_encode($data);	
}


if ($_POST['action'] == 'add') {
	    $id_query=mysqli_query($conn_common,"SELECT MAX(id) FROM time_tables");
		$id_record=mysqli_fetch_array($id_query,MYSQLI_NUM);
		$next_id=$id_record[0]+1;
	
		$sqlQuery = "INSERT INTO time_tables (id,year_code,division_code,week_day,
		             session_time,course_code,faculty_initials) VALUES ('$next_id',
					 '$year_code','$division_code','$week_day','$session_time','$course_code',
					 '$faculty_initials')";	
		mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));	
		$data = array(
			"message"	=> "Record Updated".$sqlQuery,
			"status" => 1
		);
		mysqli_query($conn_common,"DELETE FROM time_tables WHERE faculty_initials=''");
		echo json_encode($data);
}
?>
