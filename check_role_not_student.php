<?php  
	session_start();
    //Check if role is admin.
	$role = $_SESSION['role'];
	if($role == 'student' OR $role==''){
			header("location:user_logout.php");
	} 
?>