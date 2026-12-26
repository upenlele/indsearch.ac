<html>
<title>Change password</title>
<h1>Change password</h1>

<script type="text/javascript">
function validateForm()
{ var old_pd=document.form1.old_psd.value;
  var new_pd=document.form1.new_psd.value;
  var new1_pd=document.form1.new1_psd.value;
  if(old_pd=="" || new_pd=="" || new1_pd=="")
  {	  
  document.getElementById("errorMessage").innerHTML="Passwords cannot be blank";return false;	}
  if(old_pd!="" && new_pd==old_pd)
  {	   document.getElementById("errorMessage").innerHTML="New password cannot be same as old password"; return false;	}
  if(old_pd!="" && new1_pd!=new_pd)
	  {	 document.getElementById("errorMessage").innerHTML="Enter same new password twice";return false;	}
  return true;
}
</script>

<body>
   <?php
    if(isset($_POST['submit']))
    {
     $username = $_POST['username'];
    }
        require_once('conn_common.php');
        session_start();
        include('check_user.php');
        global $username;
        global $ename;
        global $old_psd;
        global $new_psd;
        $username= $_SESSION['un'];
		$user_query=mysqli_query($conn_common,"SELECT ename FROM tbl_users WHERE username='$username'");
		$user_record=mysqli_fetch_array($user_query,MYSQLI_NUM);
		$ename= $user_record[0];
   ?>

<form id="form1" name="form1" method="post" action="update_password.php" onSubmit="return validateForm();" >
  <p>
    Login ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="username" id="username" size=15 style="background-color:#C0C0C0;" readonly="readonly" value=<?PHP echo "$username" ?>>
  </p>
  <p>
    User name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ename" id="ename" size=50 style="background-color:#C0C0C0;" readonly="readonly" value=<?PHP echo "$ename" ?>>
  </p>
  <p>
    Enter existing password&nbsp&nbsp: <input type="password" name="old_psd" id="old_psd" size=20 value="">
  </p>
  <p>
    Enter new Password&nbsp&nbsp&nbsp&nbsp: <input type="password" name="new_psd" id="new_psd" size=20 value="">
  </p>
  <p>
    Again enter new Password&nbsp: <input type="password" name="new1_psd" id="new1_psd" size=20 value="">
  </p>
  <p>
   <input type="submit" name="submit" id="submit" value="Submit">
   <input type="reset" name="reset" id="reset" value="Reset">
  </p>
</form>

<form id="form2" name="form2" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

</body>
</html>