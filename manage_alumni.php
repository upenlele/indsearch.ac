<!DOCTYPE html>
<html>
<title>Add/Update Alumni</title>
<h1>Add/Update Alumni</h1>

<script type="text/javascript">
function validateForm()
{ var student_name=document.form1.student_name.value;
  if(student_name=="")
  { document.getElementById("errorMessage").innerHTML="Please enter student name";return false;	}
}
</script>

<body>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>
	
<?PHP 
session_start();
global $student_name;
require_once('conn_common.php');

if($_REQUEST['action']=='update')
{
?>
	<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_alumni.php?record_id=<?PHP echo $_REQUEST['record_id']; ?>" onSubmit="return validateForm();">
	  <p>
	  Record ID&nbsp&nbsp&nbsp&nbsp : <input type="text" name="record_id" id="record_id" style="background-color:#C0C0C0;" readonly="readonly" size=5 value="<?PHP echo $_REQUEST['record_id']; ?>" >
	  </p>

	  <p>
	  Alumnus name&nbsp&nbsp&nbsp&nbsp : <input type="text" name="student_name" id="student_name" size=50 value="<?PHP echo $_REQUEST['student_name']; ?>" >
	  </p>

	  <p>
	  Gender&nbsp&nbsp&nbsp&nbsp : <select name="gender" id="gender">
									 <option value="<?PHP echo $_REQUEST['gender']; ?>" selected><?PHP echo $_REQUEST['gender']; ?></option>
									 <option value="Male">Male</option>
									 <option value="Female">Female</option>
									 <option value="Prefer no to say">Prefer not to say</option>
								  </select>
	  </p>

	  <p>
	  Program (MBA,BMS,MMS,PGDM etc.)&nbsp&nbsp&nbsp&nbsp : <input type="text" name="prog_name" id="prog_name" value="<?PHP echo $_REQUEST['prog_name']; ?>">
	  </p>

	  <p>
	  Major Specialization&nbsp&nbsp&nbsp&nbsp : <select name="specialization" id="specialization" >
								   <option value="<?PHP echo $_REQUEST['specialization']; ?>"><?PHP echo $_REQUEST['specialization']; ?></option>
								   <option value="Marketing">Marketing</option>
								   <option value="Finance">Finance</option>
								   <option value="HR">HR</option>
								   <option value="IT">IT</option>
								   <option value="Operations and Supply Chain">Operations and Supply Chain</option>
								   <option value="Production and Materials">Production and Materials</option>
								   <option value="Business Analytics">Business Analytics</option>
								   <option value="Electronic Commerce and Supply Chain">Electronic Commerce and Supply Chain</option>
								   </select>
	  </p>

	  <p>
	  Passing out year&nbsp&nbsp&nbsp&nbsp : <input type="text" name="passing_year" id="passing_year" size=4 value="<?PHP echo $_REQUEST['passing_year']; ?>" >
	  </p>

	  <p>
	  Address&nbsp&nbsp&nbsp&nbsp : <input type="text" name="address" id="address" size=100 value="<?PHP echo $_REQUEST['address']; ?>" >
	  </p>

	  <p>
	  Mobile number&nbsp&nbsp&nbsp&nbsp : <input type="text" name="mobile" id="mobile" size=30 value="<?PHP echo $_REQUEST['mobile']; ?>" >
	  </p>

	  <p>
	  Email&nbsp&nbsp&nbsp&nbsp: <input type="text" name="email" id="email" size=50 value="<?PHP echo $_REQUEST['email']; ?>" >
	  </p> 

	  <p>
	  Company name&nbsp&nbsp&nbsp&nbsp : <input type="text" name="company_name" id="company_name" size=100 value="<?PHP echo $_REQUEST['company_name']; ?>" >
	  </p>

	  <p>
	  Location&nbsp&nbsp&nbsp&nbsp : <input type="text" name="location" id="location" size=70 value="<?PHP echo $_REQUEST['location']; ?>" >
	  </p>

	  <p>
	  Designation&nbsp&nbsp&nbsp&nbsp : <input type="text" name="designation" id="designation" size=50 value="<?PHP echo $_REQUEST['designation']; ?>" >
	  </p>

	  <p>
	  Areas in which you could contribute&nbsp&nbsp&nbsp&nbsp : <input type="text" name="contribution_areas" id="email" size=50 value="<?PHP echo $_REQUEST['contribution_areas']; ?>" >
	  </p>

	  <p>
	  Record updated on&nbsp&nbsp&nbsp&nbsp : <input type="text" name="updated_on" id="updated_on" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo date("Y-m-d"); ?>" >
	  </p>

	  <p>
		Update Record&nbsp&nbsp&nbsp&nbsp <input type="submit" name="submit" id="submit" value="Submit" >
		<input type="reset" name="Reset" id="Reset" value="Reset" >
	  </p>
	</form>

<?PHP
}
else if($_REQUEST['action']=='delete')
{
?>
	<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_alumni.php?record_id=<?PHP echo $_REQUEST['record_id']; ?>" onSubmit="return validateForm();">
	  <p>
	  Record ID&nbsp&nbsp&nbsp&nbsp : <input type="text" name="record_id" id="record_id" style="background-color:#C0C0C0;" readonly="readonly" size=5 value="<?PHP echo $_REQUEST['record_id']; ?>" >
	  </p>

	  <p>
	  Alumnus name&nbsp&nbsp&nbsp&nbsp : <input type="text" name="student_name" id="student_name" size=50 value="<?PHP echo $_REQUEST['student_name']; ?>" >
	  </p>

	  <p>
	  Gender&nbsp&nbsp&nbsp&nbsp : <select name="gender" id="gender">
									 <option value="">Select..</option>
									 <option value="Male">Male</option>
									 <option value="Female">Female</option>
									 <option value="Prefer no to say">Prefer not to say</option>
								  </select>
	  </p>

	  <p>
	  Program (MBA,BMS,MMS,PGDM etc.)&nbsp&nbsp&nbsp&nbsp : <input type="text" name="prog_name" id="prog_name" value="<?PHP echo $_REQUEST['prog_name']; ?>">
	  </p>

	  <p>
	  Major Specialization&nbsp&nbsp&nbsp&nbsp : <select name="specialization" id="specialization" >
								   <option value="">Select...</option>
								   <option value="Marketing">Marketing</option>
								   <option value="Finance">Finance</option>
								   <option value="HR">HR</option>
								   <option value="IT">IT</option>
								   <option value="Operations and Supply Chain">Operations and Supply Chain</option>
								   <option value="Production and Materials">Production and Materials</option>
								   <option value="Business Analytics">Business Analytics</option>
								   <option value="Electronic Commerce and Supply Chain">Electronic Commerce and Supply Chain</option>
								   </select>
	  </p>

	  <p>
	  Passing out year&nbsp&nbsp&nbsp&nbsp : <input type="text" name="passing_year" id="passing_year" size=4 value="<?PHP echo $_REQUEST['passing_year']; ?>" >
	  </p>

	  <p>
	  Address&nbsp&nbsp&nbsp&nbsp : <input type="text" name="address" id="address" size=100 value="<?PHP echo $_REQUEST['address']; ?>" >
	  </p>

	  <p>
	  Mobile number&nbsp&nbsp&nbsp&nbsp : <input type="text" name="mobile" id="mobile" size=30 value="<?PHP echo $_REQUEST['mobile']; ?>" >
	  </p>

	  <p>
	  Email&nbsp&nbsp&nbsp&nbsp: <input type="text" name="email" id="email" size=50 value="<?PHP echo $_REQUEST['email']; ?>" >
	  </p>

	  <p>
	  Company name&nbsp&nbsp&nbsp&nbsp : <input type="text" name="company_name" id="company_name" size=100 value="<?PHP echo $_REQUEST['company_name']; ?>" >
	  </p>

	  <p>
	  Location&nbsp&nbsp&nbsp&nbsp : <input type="text" name="location" id="location" size=70 value="<?PHP echo $_REQUEST['location']; ?>" >
	  </p>

	  <p>
	  Designation&nbsp&nbsp&nbsp&nbsp : <input type="text" name="designation" id="designation" size=50 value="<?PHP echo $_REQUEST['designation']; ?>" >
	  </p>

	  <p>
	  Areas in which you could contribute&nbsp&nbsp&nbsp&nbsp : <input type="text" name="contribution_areas" id="email" size=50 value="<?PHP echo $_REQUEST['contribution_areas']; ?>" >
	  </p>

	  <p>
	  Record updated on&nbsp&nbsp&nbsp&nbsp : <input type="text" name="updated_on" id="updated_on" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo date("Y-m-d"); ?>" >
	  </p>
	  <p>
	   Confirm deletion?&nbsp&nbsp&nbsp&nbsp <input type="submit" name="submit" id="submit" value="submit" >
	  </p>
	</form>
<?PHP
}
else
{
// Get next record id
$record_query=mysqli_query($conn_common,"SELECT max(record_id) FROM tbl_alumni");
$record_row=mysqli_fetch_array($record_query,MYSQLI_NUM);
$record_id=$record_row[0]+1;
?>
	<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_alumni.php?record_id=<?PHP echo $_REQUEST['record_id']; ?>" onSubmit="return validateForm();">
	  <p>
	  Record ID&nbsp&nbsp&nbsp&nbsp : <input type="text" name="record_id" id="record_id" style="background-color:#C0C0C0;" readonly="readonly" size=5 value="<?PHP echo $record_id; ?>" >
	  </p>

	  <p>
	  Alumnus name&nbsp&nbsp&nbsp&nbsp : <input type="text" name="student_name" id="student_name" size=50>
	  </p>

	  <p>
	  Gender&nbsp&nbsp&nbsp&nbsp : <select name="gender" id="gender">
									 <option value="">Select..</option>
									 <option value="Male">Male</option>
									 <option value="Female">Female</option>
									 <option value="Prefer no to say">Prefer not to say</option>
								  </select>
	  </p>

	  <p>
	  Program (MBA,BMS,MMS,PGDM etc.)&nbsp&nbsp&nbsp&nbsp : <input type="text" name="prog_name" id="prog_name">
	  </p>

	  <p>
	  Major Specialization&nbsp&nbsp&nbsp&nbsp : <select name="specialization" id="specialization" >
								   <option value="">Select...</option>
								   <option value="Marketing">Marketing</option>
								   <option value="Finance">Finance</option>
								   <option value="HR">HR</option>
								   <option value="IT">IT</option>
								   <option value="Operations and Supply Chain">Operations and Supply Chain</option>
								   <option value="Production and Materials">Production and Materials</option>
								   <option value="Business Analytics">Business Analytics</option>
								   <option value="Electronic Commerce and Supply Chain">Electronic Commerce and Supply Chain</option>
								   </select>
	  </p>

	  <p>
	  Passing out year&nbsp&nbsp&nbsp&nbsp : <input type="text" name="passing_year" id="passing_year" size=4>
	  </p>

	  <p>
	  Address&nbsp&nbsp&nbsp&nbsp : <input type="text" name="address" id="address" size=100>
	  </p>

	  <p>
	  Mobile number&nbsp&nbsp&nbsp&nbsp : <input type="text" name="mobile" id="mobile" size=30>
	  </p>

	  <p>
	  Email&nbsp&nbsp&nbsp&nbsp : <input type="text" name="email" id="email" size=50>
	  </p>

	  <p>
	  Company name&nbsp&nbsp&nbsp&nbsp : <input type="text" name="company_name" id="company_name" size=100>
	  </p>

	  <p>
	  Location&nbsp&nbsp&nbsp&nbsp : <input type="text" name="location" id="location" size=50>
	  </p>

	  <p>
	  Designation&nbsp&nbsp&nbsp&nbsp : <input type="text" name="designation" id="designation" size=50>
	  </p>

	  <p>
	  Areas in which you could contribute&nbsp&nbsp&nbsp&nbsp : <input type="text" name="contribution_areas" id="email" size=50 >
	  </p>

	  <p>
	  Record updated on&nbsp&nbsp&nbsp&nbsp : <input type="text" name="updated_on" id="updated_on" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo date("Y-m-d"); ?>" >
	  </p>
	  <p>
	   Add record&nbsp&nbsp&nbsp&nbsp <input type="submit" name="submit" id="submit" value="Submit">
	   <input type="reset" name="Reset" id="Reset" value="Reset">
	  </p>
	</form>
<?PHP 
} 
?>

<form id="form2" name="form2" method="post" action="menu.php" >
<p>
    <input type="submit" name="exit" id="exit" value="Back to Main Menu">
</p>
</form>

<?php
require_once('conn_common.php');
if(isset($_POST['submit']))
{
	$student_name = $_POST['student_name'];
	$gender = $_POST['gender'];
	$prog_name = $_POST['prog_name'];
	$specialization = $_POST['specialization'];
	$passing_year = $_POST['passing_year'];
	$address = $_POST['address'];
	$mobile = $_POST['mobile'];
	$email = $_POST['email'];
	$company_name = $_POST['company_name'];
	$location = $_POST['location'];
	$designation = $_POST['designation'];
	$contribution_areas = $_POST['contribution_areas'];
	$updated_on = $_POST['updated_on'];
}
	// Fetch alumni list;
	$result = mysqli_query($conn_common,"SELECT * FROM tbl_alumni ORDER BY record_id ASC");
	echo "<table border='2' style='width:100%';>"; 
	echo "<th>Rec.No.</th><th>Student Name</th><th>Gender</th><th>Program</th><th>Specialization</th><th>Passing Year</th><th>Address</th>
		  <th>Mobile No.</th><th>Email</th><th>Company</th><th>Location</th><th>Designation</th><th>Type of help</th><th>Updated on</th>";
	while($row=mysqli_fetch_array($result,MYSQLI_NUM))
	{ echo "<tr>";
	   $record_id=$row[0];
	   $student_name=$row[1];
	   $gender=$row[2];
	   $prog_name=$row[3];
	   $specialization=$row[4];
	   $passing_year=$row[5];
	   $address=$row[6];
	   $mobile=$row[7];
	   $email=$row[8];
	   $company_name=$row[9];
	   $location=$row[10];
	   $designation=$row[11];
	   $contribution_areas=$row[12];
	   $updated_on=$row[13];
	   echo "<td align='center'>".$record_id."</td>";
	   echo "<td align='left'>".$student_name."</td>";   
	   echo "<td align='center'>".$gender."</td>";   
	   echo "<td align='center'>".$prog_name."</td>";   
	   echo "<td align='center'>".$specialization."</td>";   
	   echo "<td align='center'>".$passing_year."</td>";   
	   echo "<td align='center'>".$address."</td>";   
	   echo "<td align='center'>".$mobile."</td>";   
	   echo "<td align='center'>".$email."</td>";  
	   echo "<td align='center'>".$company_name."</td>";   
	   echo "<td align='center'>".$location."</td>";  
	   echo "<td align='center'>".$designation."</td>";  
	   echo "<td align='center'>".$contribution_areas."</td>";  
	   echo "<td align='center'>".$updated_on."</td>";  
	   echo "<td style='width:15px'><a href='manage_alumni.php?action=update&record_id=$record_id&student_name=$student_name&gender=$gender&prog_name=$prog_name
						  &specialization=$specialization&passing_year=$passing_year&address=$address&mobile=$mobile&email=$email&company_name=$company_name
						  &location=$location&designation=$designation&contribution_areas=$contribution_areas&updated_on=$updated_on'>update</a></td>";
	   echo "<td style='width:15px'><a href='manage_alumni.php?action=delete&record_id=$record_id&student_name=$student_name&gender=$gender&prog_name=$prog_name
						  &specialization=$specialization&passing_year=$passing_year&address=$address&mobile=$mobile&email=$email&company_name=$company_name
						  &location=$location&designation=$designation&contribution_areas=$contribution_areas&updated_on=$updated_on'>delete</a></td>";

	   echo "</tr>";
		}
	echo "</table>";

?>

</body>
</html>
