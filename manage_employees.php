<!DOCTYPE html>
<html>
<title>Add/Update Employees</title>
<h1>Add/Update Employees</h1>

<script type="text/javascript">
function validateForm()
{ var emp_initials=document.form1.emp_initials.value;
  if(emp_initials=="")
  { document.getElementById("errorMessage").innerHTML="Please enter employee initials";return false;	}
}
</script>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

<?PHP 
session_start();
   global $username;
   global $emp_initials;
if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_employee.php?emp_initials=<?PHP echo $_REQUEST['emp_initials']; ?>" onSubmit="return validateForm();">
  <p>
  Employee initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_initials" id="emp_initials" style="background-color:#C0C0C0;" readonly="readonly" size=6 value="<?PHP echo $_REQUEST['emp_initials']; ?>" >
  </p>
  <p>
  Employee type (faculty, staff, manager)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_type" id="emp_type" size=20 value="<?PHP echo $_REQUEST['emp_type']; ?>" >
  </p>
  <p>
  Title&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_title" id="emp_title" size=6 value="<?PHP echo $_REQUEST['emp_title']; ?>" >
  </p>
  <p>
  Employee name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_name" id="emp_name" size=50 value="<?PHP echo $_REQUEST['emp_name']; ?>" >
  </p>
  <p>
  Contact numbers&nbsp&nbsp&nbsp&nbsp: <input type="text" name="contact_numbers" id="contact_numbers" size=50 value="<?PHP echo $_REQUEST['contact_numbers']; ?>" >
  </p>
  <p>
  Email&nbsp&nbsp&nbsp&nbsp: <input type="text" name="email" id="email" size=50 value="<?PHP echo $_REQUEST['email']; ?>" >
  </p>
  <p>
  Employe Category (Full time, Visiting)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_category" id="emp_category" size=15 value="<?PHP echo $_REQUEST['emp_category']; ?>" >
  </p>
  <p>
  Designation&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_designation" id="emp_designation" size=70 value="<?PHP echo $_REQUEST['emp_designation']; ?>" >
  </p>
  <p>
  Rank&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_rank" id="emp_rank" size=30 value="<?PHP echo $_REQUEST['emp_rank']; ?>" >
  </p>
  <p>
  Department&nbsp&nbsp&nbsp&nbsp: <input type="text" name="department" id="department" size=20 value="<?PHP echo $_REQUEST['department']; ?>" >
  </p>
  <p>
  Qualifications&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_qual" id="emp_qual" size=20 value="<?PHP echo $_REQUEST['emp_qual']; ?>" >
  </p>
 <p class="formfield">
  <label for="emp_specialization">Specialization&nbsp:</label>
  <textarea name="emp_specialization" id="emp_specialization" rows="4" cols="50"><?PHP echo $_REQUEST['emp_specialization']; ?></textarea>
  </p>
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
  Joining date &nbsp&nbsp&nbsp&nbsp: <input type="date" name="joining_date" id="joining_date"  value="<?PHP echo $_REQUEST['joining_date']; ?>" >
  </p>
  <p>
  Campus&nbsp&nbsp&nbsp&nbsp: <input type="text" name="joining_campus" id="joining_campus" size=30 value="<?PHP echo $_REQUEST['joining_campus']; ?>" >
  </p>
  <p class="formfield">
  <label for="additional_responsibilities">Addional Responsibilities&nbsp:</label>
  <textarea name="additional_responsibilities" id="additional_responsibilities" rows="4" cols="50"><?PHP echo $_REQUEST['additional_responsibilities']; ?></textarea>
  </p>
  <p class="formfield">
  <label for="linkedin_profile">Copy the link to your Linked in profile here&nbsp:</label>
  <textarea name="linkedin_profile" id="linkedin_profile" rows="4" cols="50"><?PHP echo $_REQUEST['linkedin_profile']; ?></textarea>
  </p>
  <p class="formfield">
  <label for="remarks">Any other comments or remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="4" cols="50"><?PHP echo $_REQUEST['remarks']; ?></textarea>
  </p>
  <p>
  Employee Status (Active or Blank)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_status" id="emp_status" size=15 value="<?PHP echo $_REQUEST['emp_status']; ?>" >
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
    <input type="reset" name="Reset" id="Reset" value="Reset" >
  </p>
</form>
<?PHP
}
else
if($_REQUEST['action']=='attach')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_employee_attachment.php?emp_initials=<?PHP echo $_REQUEST['emp_initials']; ?>" onSubmit="return validateForm();">
  <p>
  Employee Initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_initials" id="emp_initials" size=12 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['emp_initials']; ?>" >
  </p>
  <p>
  Employee Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_name" id="emp_name" style="background-color:#C0C0C0;" readonly="readonly"  size=50 value="<?PHP echo $_REQUEST['emp_name']; ?>" >
  </p>
  <p>
    Attachment (CV or other documents)&nbsp&nbsp&nbsp : <input type="file" name="attachment" id="attachment" value="<?PHP echo $_REQUEST['attachment']; ?>" >
  </p> 
  <p>
    <input type="submit" name="submit" id="submit" value="Attach Files" >
  </p>
</form>
<?PHP
}
else
{
	$joining_date="0001-01-01";
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="insert_employee.php" onSubmit="return validateForm();">
  <p>
  Employee initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_initials" id="emp_initials" size=6 >
  </p>
  <p>
  Employee type (faculty, staff, manager)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_type" id="emp_type" size=20  >
  </p>
  <p>
  Title&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_title" id="emp_title" size=6  >
  </p>
  <p>
  Employee name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_name" id="emp_name" size=50  >
  </p>
  <p>
  Contact numbers&nbsp&nbsp&nbsp&nbsp: <input type="text" name="contact_numbers" id="contact_numbers" size=50  >
  </p>
  <p>
  Email&nbsp&nbsp&nbsp&nbsp: <input type="text" name="email" id="email" size=50 >
  </p>
  <p>
  Employee Category (full time, visiting)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_category" id="emp_category" size=15 >
  </p>
  <p>
  Designation&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_designation" id="emp_designation" size=70 >
  </p>
  <p>
  Rank&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_rank" id="emp_rank" size=30 >
  </p>
  <p>
  Department&nbsp&nbsp&nbsp&nbsp: <input type="text" name="department" id="department" size=20 >
  </p>
  <p>
  Qualifications&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_qual" id="emp_qual" size=20 >
  </p>
 <p class="formfield">
  <label for="emp_specialization">Specialization&nbsp:</label>
  <textarea name="emp_specialization" id="emp_specialization" rows="4" cols="50"></textarea>
  </p>
  <style>
   p.formfield * { vertical-align: top; }
  </style>

  <p>
  Joining date (mm-dd-yyyy)&nbsp&nbsp&nbsp&nbsp: <input type="date" name="joining_date" id="joining_date" value="<?PHP echo $joining_date; ?>" >
  </p>
  <p>
  Campus&nbsp&nbsp&nbsp&nbsp: <input type="text" name="joining_campus" id="joining_campus" size=30 >
  </p>

  <p class="formfield">
  <label for="addional_responsibilities">Addional Responsibilities&nbsp:</label>
  <textarea name="additional_responsibilities" id="additional_responsibilities" rows="4" cols="50"></textarea>
  </p>

  <p class="formfield">
  <label for="linkedin_profile">Copy the link to your Linked in profile here&nbsp:</label>
  <textarea name="linkedin_profile" id="linkedin_profile" rows="4" cols="50"></textarea>
  </p>
  <p class="formfield">
  <label for="remarks">Any other comments or remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="4" cols="50"></textarea>
  </p>
  <p>
  Employee Status (Active or Blank)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_status" id="emp_status" size=15 >
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
    <input type="reset" name="Reset" id="Reset" value="Reset" >

<?PHP
}
?>

<?php
require_once('conn_common.php');
if(isset($_POST['submit']))
{
$emp_initials = $_POST['emp_initials'];
$emp_type = $_POST['emp_type'];
$emp_title = $_POST['emp_title'];
$emp_name = $_POST['emp_name'];
$contact_numbers = $_POST['contact_numbers'];
$email = $_POST['email'];
$emp_category = $_POST['emp_category'];
$emp_designation = $_POST['emp_designation'];
$emp_rank = $_POST['emp_rank'];
$department = $_POST['department'];
$emp_qual = $_POST['emp_qual'];
$emp_specialization = $_POST['emp_specialization'];
$joining_date = $_POST['joining_date'];
$joining_campus = $_POST['joining_campus'];
$additional_responsibilities = $_POST['additional_responsibilities'];
$linkedin_profile = $_POST['linkedin_profile'];
$remarks = htmlentities($_POST['remarks'],ENT_QUOTES);
$emp_status = $_POST['emp_status'];
if (isset($_POST['attachment'])) {
    $attachment = $_POST['attachment'];
}
}
$result = mysqli_query($conn_common,"SELECT * FROM tbl_employees ORDER BY emp_initials ASC");
echo "<table border='2'>";
echo "<th style='width:10px'>Initials</th><th style='width:30px'>Emp type</th><th style='width:30px'>Title</th><th style='width:30px'>Employee name</th><th style='width:30px'>Contact numbers</th>
          <th style='width:30px'>Email</th><th style='width:30px'>Category</th><th style='width:30px'>Designation</th><th style='width:40px'>Rank</th><th style='width:30px'>Department</th>
          <th style='width:30px'>Qualifications</th><th style='width:15px'>Specialization</th><th style='width:10px'>Joining date</th><th style='width:10px'>Campus</th>
          <th style='width:10px'>Additional responsibilities</th><th style='width:12px'>LinkedIn profile</th><th>Remarks</th><th>Status</th><th>Attachment</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
    $emp_initials = $row[0];
    $emp_type = $row[1];
    $emp_title = $row[2];
    $emp_name = $row[3];
    $contact_numbers = $row[4];
    $email = $row[5];
    $emp_category = $row[6];
    $emp_designation = $row[7];
    $emp_rank = $row[8]; 
    $department = $row[9];
    $emp_qual = $row[10];
    $emp_specialization = $row[11];
    $joining_date = $row[12];
    $joining_campus = $row[13];     
    $additional_responsibilities = $row[14];
    $linkedin_profile = $row[15];
	$remarks = $row[16];
    $attachment = $row[17];
    $emp_status = $row[18];
//	$file_link_address = "data/faculty/".$attachment;
	$file_link_address = $attachment;
   echo "<td align='center'>".$emp_initials."</td>";
   echo "<td align='center'>".$emp_type."</td>";
   echo "<td align='center'>".$emp_title."</td>";   
   echo "<td align='left'>".$emp_name."</td>";   
   echo "<td align='center'>".$contact_numbers."</td>";   
   echo "<td align='left'>".$email."</td>";   
   echo "<td align='center'>".$emp_category."</td>";   
   echo "<td align='center'>".$emp_designation."</td>";   
   echo "<td align='center'>".$emp_rank."</td>";   
   echo "<td align='center'>".$department."</td>";   
   echo "<td align='center'>".$emp_qual."</td>";   
   echo "<td align='center'>".$emp_specialization."</td>";   
   echo "<td align='center'>".$joining_date."</td>";   
   echo "<td align='center'>".$joining_campus."</td>";   
   echo "<td align='left'>".$additional_responsibilities."</td>";   
   echo "<td align='left'>".$linkedin_profile."</td>";
   echo "<td align='left'>".$remarks."</td>";  
   echo "<td align='center'>".$emp_status."</td>";  
   if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>Download file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }   
   echo "<td style='width:15px'><a href='manage_employees.php?emp_initials=$emp_initials&action=update&emp_initials=$emp_initials&emp_type=$emp_type&emp_title=$emp_title
                                                &emp_name=$emp_name&contact_numbers=$contact_numbers&email=$email&emp_category=$emp_category&emp_designation=$emp_designation
                                                &emp_rank=$emp_rank&department=$department&emp_qual=$emp_qual&emp_specialization=$emp_specialization
                                                &joining_date=$joining_date&joining_campus=$joining_campus&additional_responsibilities=$additional_responsibilities
                                                &linkedin_profile=$linkedin_profile&remarks=$remarks&emp_status=$emp_status&attachment=$attachment'>update</a></td>";
   echo "<td style='width:15px'><a href='manage_employees.php?emp_initials=$emp_initials&action=attach&emp_initials=$emp_initials&emp_type=$emp_type&emp_title=$emp_title
                                                &emp_name=$emp_name&contact_numbers=$contact_numbers&email=$email&emp_category=$emp_category&emp_designation=$emp_designation
                                                &emp_rank=$emp_rank&department=$department&emp_qual=$emp_qual&emp_specialization=$emp_specialization
                                                &joining_date=$joining_date&joining_campus=$joining_campus&additional_responsibilities=$additional_responsibilities
                                                &linkedin_profile=$linkedin_profile&remarks=$remarks&emp_status=$emp_status&attachment=$attachment'>Attach Files</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>