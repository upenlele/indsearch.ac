<!DOCTYPE html>
<html>
<title>Modify Employee</title>
<h1>Modify Employee</h1>

<script type="text/javascript">
function validateForm()
{ var emp_initials=document.form1.username.value;
  if(emp_initials=="")
  { document.getElementById("errorMessage").innerHTML="Please enter employee initials";return false;	}
}
</script>

<body>

<form id="form2" name="form2" method="post" action="employee_menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Employee Sub Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

<?PHP 
session_start();
   global $username;
   global $emp_initials;
   include('check_user.php');
   include('check_user_inactive.php');
   $username= $_SESSION['un'];
   require_once('conn_common.php');
   $result = mysqli_query($conn_common,"SELECT * FROM tbl_employees WHERE emp_initials='$username' ");
   while($row=mysqli_fetch_array($result,MYSQLI_NUM))
   {
    $emp_initials =$row[0];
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
   }
?>

<?php
if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_single_employee.php?emp_initials=<?PHP echo $emp_initials; ?>" onSubmit="return validateForm();">
  <p>
  Employee initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_initials" id="emp_initials" style="background-color:#C0C0C0;" readonly="readonly" size=6 value="<?PHP echo $emp_initials; ?>" >
  </p>
  <p>
  Employee type (faculty, staff, manager)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_type" id="emp_type" style="background-color:#C0C0C0;" readonly="readonly" size=20 value="<?PHP echo $emp_type; ?>" >
  </p>
  <p>
  Title&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_title" id="emp_title" size=6 value="<?PHP echo $emp_title; ?>" >
  </p>
  <p>
  Employee name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_name" id="emp_name" size=50 value="<?PHP echo $emp_name; ?>" >
  </p>
  <p>
  Contact numbers&nbsp&nbsp&nbsp&nbsp: <input type="text" name="contact_numbers" id="contact_numbers" size=50 value="<?PHP echo $contact_numbers; ?>" >
  </p>
  <p>
  Email&nbsp&nbsp&nbsp&nbsp: <input type="text" name="email" id="email" size=50 value="<?PHP echo $email; ?>" >
  </p>
  <p>
  Employee category (full time, visiting)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_category" id="emp_category" style="background-color:#C0C0C0;" readonly="readonly" size=50 value="<?PHP echo $emp_category; ?>" >
  </p>
  <p>
  Designation&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_designation" id="emp_designation" style="background-color:#C0C0C0;" readonly="readonly" size=70 value="<?PHP echo $emp_designation; ?>" >
  </p>
  <p>
  Rank&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_rank" id="emp_rank" style="background-color:#C0C0C0;" readonly="readonly" size=30 value="<?PHP echo $emp_rank; ?>" >
  </p>
  <p>
  Department&nbsp&nbsp&nbsp&nbsp: <input type="text" name="department" id="department" size=20 value="<?PHP echo $department; ?>" >
  </p>
  <p>
  Qualifications&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_qual" id="emp_qual" size=20 value="<?PHP echo $emp_qual; ?>" >
  </p>
 <p class="formfield">
  <label for="emp_specialization">Specialization&nbsp:</label>
  <textarea name="emp_specialization" id="emp_specialization" rows="4" cols="50"><?PHP echo $emp_specialization; ?></textarea>
  </p>
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
  Joining date &nbsp&nbsp&nbsp&nbsp: <input type="date" name="joining_date" id="joining_date"  value="<?PHP echo $joining_date; ?>" >
  </p>
  <p>
  Campus&nbsp&nbsp&nbsp&nbsp: <input type="text" name="joining_campus" id="joining_campus" size=30 value="<?PHP echo $joining_campus; ?>" >
  </p>
  <p class="formfield">
  <label for="additional_responsibilities">Addional Responsibilities&nbsp:</label>
  <textarea name="additional_responsibilities" id="additional_responsibilities" rows="4" cols="50"><?PHP echo $additional_responsibilities; ?></textarea>
  </p>
  <p class="formfield">
  <label for="linkedin_profile">Copy the link to your Linked in profile here&nbsp:</label>
  <textarea name="linkedin_profile" id="linkedin_profile" rows="4" cols="50"><?PHP echo $linkedin_profile; ?></textarea>
  </p>
   <p class="formfield">
  <label for="remarks">Any other remarks or comments&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="4" cols="50"><?PHP echo $remarks; ?></textarea>
  </p>
 
   <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
  </p>
</form>

<?PHP
}
else
if($_REQUEST['action']=='attach')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_single_employee_attachment.php?emp_initials=<?PHP echo $_REQUEST['emp_initials']; ?>" onSubmit="return validateForm();">
  <p>
  Employee Initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_initials" id="emp_initials" size=12 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['emp_initials']; ?>" >
  </p>
  <p>
  Employee Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_name" id="emp_name" style="background-color:#C0C0C0;" readonly="readonly"  size=50 value="<?PHP echo $_REQUEST['emp_name']; ?>" >
  </p>
  <p>
    Attachment (CV)&nbsp&nbsp&nbsp : <input type="file" name="attachment" id="attachment" value="<?PHP echo $_REQUEST['attachment']; ?>" >
	<font color='red'>Must be in pdf format (Max file size 5 MB)
  </p> 
  <p>
	<font color='black'>    
    <input type="submit" name="submit" id="submit" value="Attach Files" >
  </p>
</form>
<?PHP
}
else
{
	$joining_date="1901-01-01";
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" >
  <p>
  Employee initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_initials" id="emp_initials" style="background-color:#C0C0C0;" readonly="readonly" size=6 value="<?PHP echo $emp_initials; ?>" >
  </p>
  <p>
  Employee type (faculty, staff, manager)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_type" id="emp_type" size=20 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $emp_type; ?>" >
  </p>
  <p>
  Title&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_title" id="emp_title" size=6 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $emp_title; ?>" >
  </p>
  <p>
  Employee name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_name" id="emp_name" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $emp_name; ?>" >
  </p>
  <p>
  Contact numbers&nbsp&nbsp&nbsp&nbsp: <input type="text" name="contact_numbers" id="contact_numbers" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $contact_numbers; ?>" >
  </p>
  <p>
  Email&nbsp&nbsp&nbsp&nbsp: <input type="text" name="email" id="email" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $email; ?>" >
  </p>
  <p>
  Employe Category (Full time, Visiting)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_category" id="emp_category" size=15 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $emp_category; ?>" >
  </p>
  <p>
  Designation&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_designation" id="emp_designation" size=70 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $emp_designation; ?>" >
  </p>
  <p>
  Rank&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_rank" id="emp_rank" size=30 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $emp_rank; ?>" >
  </p>
  <p>
  Department&nbsp&nbsp&nbsp&nbsp: <input type="text" name="department" id="department" size=20 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $department; ?>" >
  </p>
  <p>
  Qualifications&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_qual" id="emp_qual" size=20 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $emp_qual; ?>" >
  </p>
 <p class="formfield">
  <label for="emp_specialization">Specialization&nbsp:</label>
  <textarea name="emp_specialization" id="emp_specialization" rows="4" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $emp_specialization; ?></textarea>
  </p>
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
  Joining date &nbsp&nbsp&nbsp&nbsp: <input type="date" name="joining_date" id="joining_date" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $joining_date; ?>" >
  </p>
  <p>
  Campus&nbsp&nbsp&nbsp&nbsp: <input type="text" name="joining_campus" id="joining_campus" size=30 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $joining_campus; ?>" >
  </p>
  <p class="formfield">
  <label for="additional_responsibilities">Addional Responsibilities&nbsp:</label>
  <textarea name="additional_responsibilities" id="additional_responsibilities" rows="4" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $additional_responsibilities; ?></textarea>
  </p>
  <p class="formfield">
  <label for="linkedin_profile">Copy the link to your Linked in profile here&nbsp:</label>
  <textarea name="linkedin_profile" id="linkedin_profile" rows="4" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $linkedin_profile; ?></textarea>
  </p>
  <p class="formfield">
  <label for="remarks">Any other comments or remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="4" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $remarks; ?></textarea>
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
  </p>
</form>
<?php } ?>

<?php
require_once('conn.php');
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
if ($joining_date="") {
	$joining_date="1901-01-01";
}
if (isset($_POST['attachment'])) {
    $attachment = $_POST['attachment'];
}
}
$result = mysqli_query($conn_common,"SELECT * FROM tbl_employees WHERE emp_initials='$emp_initials'");
echo "<table border='2'>";
echo "<th>Initials</th><th>Employee name</th><th>Contact numbers</th><th>Email</th>";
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
	$file_link_address = $attachment;
   echo "<td align='center'>".$emp_initials."</td>";
   echo "<td align='left'>".$emp_name."</td>";   
   echo "<td align='center'>".$contact_numbers."</td>";   
   echo "<td align='left'>".$email."</td>";   
   if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>Download file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }   
   echo "<td style='width:15px'><a href='modify_employee.php?emp_initials=$emp_initials&action=update&emp_initials=$emp_initials
                                &emp_type=$emp_type&emp_title=$emp_title&emp_name=$emp_name&contact_numbers=$contact_numbers
								&email=$email&emp_category=$emp_category&emp_designation=$emp_designation
                                &emp_rank=$emp_rank&department=$department&emp_qual=$emp_qual&emp_specialization=$emp_specialization
                                &joining_date=$joining_date&joining_campus=$joining_campus&additional_responsibilities=$additional_responsibilities
                                &linkedin_profile=$linkedin_profile&remarks=$remarks&attachment=$attachment'>update</a></td>";
   echo "<td style='width:15px'><a href='modify_employee.php?emp_initials=$emp_initials&action=attach&emp_initials=$emp_initials&emp_type=$emp_type&emp_title=$emp_title
                                                &emp_name=$emp_name&contact_numbers=$contact_numbers&email=$email&emp_category=$emp_category&emp_designation=$emp_designation
                                                &emp_rank=$emp_rank&department=$department&emp_qual=$emp_qual&emp_specialization=$emp_specialization
                                                &joining_date=$joining_date&joining_campus=$joining_campus&additional_responsibilities=$additional_responsibilities
                                                &linkedin_profile=$linkedin_profile&remarks=$remarks&attachment=$attachment'>Attach Files</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>