<?php  
    require_once('conn_common.php');
	$un = $_POST['username']; 
	$old_pd = $_POST['old_psd'];
	$new_pd = $_POST['new_psd'];
        $result = mysqli_query($conn_common,"UPDATE tbl_users SET psd='$new_pd' WHERE username='$un'");
        header("location:user_login.php?action");	 
?>