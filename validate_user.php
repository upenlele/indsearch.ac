<?php  
	session_start();
    require_once('conn_common.php');
	$username = $_POST['username'];
	$psd = $_POST['psd'];

    // parameter based sql query introduced to prevent hacking
    //$user_query =  "SELECT * FROM tbl_users WHERE username=? AND psd=?";
    //$stmt = mysqli_prepare($conn_common, $user_query);
    //mysqli_stmt_bind_param($stmt,"ss", $username, $psd);
    //mysqli_stmt_execute($stmt);
    //$result = mysqli_stmt_get_result($stmt);
    $result = mysqli_query($conn_common,"SELECT * FROM tbl_users WHERE username='$username' AND psd='$psd'");
	$row = mysqli_fetch_array($result);

    if(count($row) > 0)
     {
       $_SESSION['un'] = $_POST['username'];
	   $_SESSION['ename'] = $row['ename'];
	   $_SESSION['role'] = $row['role'];
	   $_SESSION['prog_name'] = $row['prog_name'];
	   $prog_name = $row['prog_name'];
	   $role = $_SESSION['role'];
	   $batch_code='';
	   $_SESSION['batch_code']=$batch_code;
	   
	   switch ($role) {
		   case "admin":
		    $_SESSION["name"]=$username;
		    $_SESSION['last_login_timestamp']=time();
		    header("location:select_program.php");
		    break; 
		   case "director":
		    $_SESSION["name"]=$username;
		    $_SESSION['last_login_timestamp']=time();
		    header("location:select_program.php");
		    break; 
		   case "coordinator":
		    $_SESSION["name"]=$username;
		    $_SESSION['last_login_timestamp']=time();
		    header("location:select_program.php");
		    break; 
		   case "faculty":
		    $_SESSION["name"]=$username;
		    $_SESSION['last_login_timestamp']=time();
		    header("location:select_program.php");
		    break; 
		   case "placement_coordinator":
		    $_SESSION["name"]=$username;
		    $_SESSION['last_login_timestamp']=time();
		    header("location:select_program.php");
		    break; 
		   case "staff":
		    $_SESSION["name"]=$username;
		    $_SESSION['last_login_timestamp']=time();
		    header("location:select_program.php");
		    break; 
		   case "guest":
		    $_SESSION["name"]=$username;
		    $_SESSION['last_login_timestamp']=time();
		    header("location:select_program.php");
		    break; 
		   default:
		    $_SESSION["name"]=$username;
		    $_SESSION['last_login_timestamp']=time();
			$batch_code=substr($username,0,4);
			$_SESSION['batch_code']=$batch_code;
		    header("location:menu.php");
	   }
	 } else {
		 header("location:user_login.php");
	 }		 
?>
