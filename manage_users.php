<!DOCTYPE html>
<html>
<title>Add/Update Users</title>
<h1>Add/Update Users</h1>

<script type="text/javascript">
function validateForm()
{ var username=document.form1.username.value;
  if(username=="")
  { document.getElementById("errorMessage").innerHTML="Please enter user name";return false;	}
}
</script>

<body>
<?PHP 
session_start();
   global $username;
   global $ename;
   global $psd;
   global $role;
   include('check_user.php');
   include('check_role_admin.php');
if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_user.php?username=<?PHP echo $_REQUEST['username']; ?>" onSubmit="return validateForm();">
  <p>
  User ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="username" id="username" style="background-color:#C0C0C0;" readonly="readonly" size=25 value="<?PHP echo $_REQUEST['username']; ?>" >
  </p>
  <p>
  User name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ename" id="ename" size=50 value="<?PHP echo $_REQUEST['ename']; ?>" >
  </p>
  <p>
  Password&nbsp&nbsp&nbsp&nbsp: <input type="password" name="psd" id="psd" size=10 value="<?PHP echo $_REQUEST['psd']; ?>" >
  </p>
  <p>
  Role&nbsp&nbsp&nbsp&nbsp: <select name="role" id="role" >
                               <option value="">Select</option>
                               <option value="admin">Administrator</option>
                               <option value="director">Director</option>
                               <option value="coordinator">Coordinator</option>
                               <option value="placement_coordinator">Placement Coordinator</option>
                               <option value="faculty">Faculty</option>
                               <option value="staff">Staff</option>
                               <option value="sysadmin">System Administrator</option>
                               <option value="student">Student</option>
                               <option value="placement_officer">Placement Officer - Student</option>
                               <option value="guest">Guest</option>
							   </select>
  </p>
   <p>
   <td>Program : <select name="prog_name" id="prog_name">
                <option value="Select...">Select Program...</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT DISTINCT(prog_name) FROM tbl_programs ORDER BY prog_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
         </select></td>
   </p>

  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
    <input type="reset" name="Reset" id="Reset" value="Reset" >
  </p>
</form>

<?PHP
}
else 
if($_REQUEST['action']=='delete')
{
?>
<form id="form1" name="form1" method="post" action="delete_user.php?username=<?PHP echo $_REQUEST['username']; ?>" onSubmit="return validateForm();">
  <p>
   User ID:&nbsp&nbsp&nbsp<input type="text" size="25" style="background-color:#C0C0C0;" readonly="readonly" name="username" value="<?PHP echo $_REQUEST['username']; ?>" >
  </p>
  <p>
   User name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ename" id="ename" style="background-color:#C0C0C0;" readonly="readonly" size=50 value="<?PHP echo $_REQUEST['ename']; ?>" >
  </p>
  <p>
   Password:&nbsp&nbsp<input type="text" size="10" style="background-color:#C0C0C0;" readonly="readonly" name="psd" value='<?PHP echo $_REQUEST['psd']; ?>'>
  </p>
  <p>
   Role:&nbsp&nbsp<input type="text" size="25" style="background-color:#C0C0C0;" readonly="readonly" name="role" value='<?PHP echo $_REQUEST['role']; ?>'>
  </p>
  <p>
   Program:&nbsp&nbsp<input type="text" size="5" style="background-color:#C0C0C0;" readonly="readonly" name="prog_name" value='<?PHP echo $_REQUEST['prog_name']; ?>'>
  </p>
  <p>
   Confirm deletion? <input type="submit" name="submit" id="submit" value="submit" >
  </p>
</form>
<?PHP
}
else
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="insert_user.php" onSubmit="return validateForm();">
  <p>
    User ID&nbsp&nbsp: <input type="text" name="username" id="username" size=25 value="" >
  </p>
    <p>
    User name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ename" id="ename" size=50 value="" >
  </p>  
  <p>
    Password&nbsp&nbsp: <input type="text" name="psd" id="psd" size=10 value="">
  </p>
  <p>
  Role&nbsp&nbsp&nbsp&nbsp: <select name="role" id="role" >
                               <option value="">Select...</option>
                               <option value="admin">Administrator</option>
                               <option value="director">Director</option>
                               <option value="coordinator">Coordinator</option>
                               <option value="placement_coordinator">Placement Coordinator</option>
                               <option value="faculty">Faculty</option>
                               <option value="staff">Staff</option>
                               <option value="student">Student</option>
                               <option value="placement_officer">Placement Officer - Student</option>
                               <option value="guest">Guest</option>
							   </select>
  </p>
  
   <p>
   <td>Program : <select name="prog_name" id="prog_name">
                <option value="Select...">Select Program...</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT DISTINCT(prog_name) FROM tbl_programs ORDER BY prog_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
         </select></td>
   </p>
   
  <p>
   <input type="submit" name="submit" id="submit" value="Submit">
   <input type="reset" name="Reset" id="Reset" value="Reset">
  </p>
</form>
<?PHP } ?>

<form id="form2" name="form2" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

<?php
require_once('conn_common.php');
if(isset($_POST['submit']))
{
$username = $_POST['username'];
$ename = $_POST['ename'];
$psd = $_POST['psd'];
$role = $_POST['role'];
$prog_name = $_POST['prog_name'];
}
$result = mysqli_query($conn_common,"SELECT * FROM tbl_users ORDER BY username ASC");
echo "<table border='2'>";
echo "<th style='width:30px'>User ID</th><th style='width:100px'>Name</th><th>Password</th><th style='width:50px'>Role</th><th style='width:50px'>Program</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $username =$row[0];
   $ename =$row[1];
   $psd=$row[2];
   $role=$row[3];
   $prog_name=$row[4];
   echo "<td align='center'>".$username."</td>";
   echo "<td align='left'>".$ename."</td>";
   echo "<td align='center'>".$psd."</td>";
   echo "<td align='center'>".$role."</td>";   
   echo "<td align='center'>".$prog_name."</td>";   
   echo "<td style='width:15px'><a href='manage_users.php?username=$username&action=update&username=$username&ename=$ename
                      &psd=$psd&role=$role&prog_name=$prog_name'>update</a></td>";
   echo "<td style='width:15px'><a href='manage_users.php?username=$username&action=delete&username=$username&ename=$ename
                      &psd=$psd&role=$role&prog_name=$prog_name'>delete</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>
