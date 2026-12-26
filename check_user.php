<?php  
	session_start();
    require_once('conn_common.php');
	$username = $_SESSION['un'];
    $result = mysqli_query($conn_common,"SELECT COUNT(*) FROM tbl_users WHERE username='$username'");
	$row = mysqli_fetch_array($result);
    if($row[0] == 0)
     {
	  session_destroy();
 	  header("location:user_logout.php");
     }
?>