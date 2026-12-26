<!DOCTYPE html>
<html>
<title>Add/Update Students</title>
<h1>Add/Update Students</h1>

<script type="text/javascript">
function validateForm()
{ var student_name=document.form1.student_name.value;
  if(student_name=="")
  { document.getElementById("errorMessage").innerHTML="Please enter student name";return false;	}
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
   global $student_name;
   $prog_name=$_SESSION['prog_name'];
   $attachment="";
if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_student.php?student_name=<?PHP echo $_REQUEST['student_name']; ?>" onSubmit="return validateForm();">
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=12 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['prn_no']; ?>" >
  </p>
  <p>
  Student Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_name" id="student_name" value="<?PHP echo $_REQUEST['student_name']; ?>" >
  </p>
  <p>
  Gender (Male,Female)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="gender" id="gender" size=7 value="<?PHP echo $_REQUEST['gender']; ?>" >
  </p>
  <p>
  Admission Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="admission_year" id="admission_year" size=4 value="<?PHP echo $_REQUEST['admission_year']; ?>" >
  </p>
  <p>
  Admission Campus&nbsp&nbsp&nbsp&nbsp: <input type="text" name="campus" id="campus" size=20 value="<?PHP echo $_REQUEST['campus']; ?>" >
  </p>
  <p>
  Program&nbsp&nbsp&nbsp&nbsp: <input type="text" name="program" id="program" size=15 value="<?PHP echo $_REQUEST['program']; ?>" >
  </p>
  <p>
  Stream/Specialization&nbsp&nbsp&nbsp&nbsp&nbsp: <input type="text" name="specialization" id="specialization" size=15 value="<?PHP echo $_REQUEST['specialization']; ?>" >
  </p>
  <p>
  Division&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division" id="division" size=5 value="<?PHP echo $_REQUEST['division']; ?>" >
  </p>
  <p>
  Student Status&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_status" id="student_status" size=20 value="<?PHP echo $_REQUEST['student_status']; ?>" >
  </p>
  <p>
  10th Passing Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_10th" id="year_10th" size=4 value="<?PHP echo $_REQUEST['year_10th']; ?>" >
  </p>
  <p>
  10th Percentage(Rounded)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="percentage_10th" id="percentage_10th" value="<?PHP echo $_REQUEST['percentage_10th']; ?>" >
  </p>
  <p>
  12th Passing Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_12th" id="year_12th" size=4 value="<?PHP echo $_REQUEST['year_12th']; ?>" >
  </p>
  <p>
  12th Percentage(Rounded)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="percentage_12th" id="percentage_12th" value="<?PHP echo $_REQUEST['percentage_12th']; ?>" >
  </p>
  <p>
  Graduation Degree&nbsp&nbsp&nbsp&nbsp: <input type="text" name="graduation_degree" id="graduation_degree" size=50 value="<?PHP echo $_REQUEST['graduation_degree']; ?>" >
  </p>
  <p>
  Graduation Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="graduation_year" id="graduation_year" size=4 value="<?PHP echo $_REQUEST['graduation_year']; ?>" >
  </p>
  <p>
  Graduation Percentage(Rounded)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="graduation_percentage" id="graduation_percentage" value="<?PHP echo $_REQUEST['graduation_percentage']; ?>" >
  </p>
  <p>
  Previous Company&nbsp&nbsp&nbsp&nbsp: <input type="text" name="previous_employer" id="previous_employer" size=20 value="<?PHP echo $_REQUEST['previous_employer']; ?>" >
  </p>
  <p>
  Previous Experience (months)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="previous_experience_months" id="previous_experience_months" size=3 value="<?PHP echo $_REQUEST['previous_experience_months']; ?>" >
  </p>
  <p>
  Passing Out Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="passing_out_year" id="passing_out_year" size=4 value="<?PHP echo $_REQUEST['passing_out_year']; ?>" >
  </p>
  <p>
  Passing Out Score&nbsp&nbsp&nbsp&nbsp: <input type="number" name="passing_out_score" id="passing_out_score" size=5 value="<?PHP echo $_REQUEST['passing_out_score']; ?>" >
  </p>
  <p class="formfield">
  <label for="address">Address&nbsp:</label>
  <textarea name="address" id="address" rows="4" cols="50"><?PHP echo $_REQUEST['address']; ?></textarea>
  </p>
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
  Mobile number&nbsp&nbsp&nbsp&nbsp: <input type="text" name="mobile" id="mobile" size=15 value="<?PHP echo $_REQUEST['mobile']; ?>" >
  </p>
  <p>
  Email ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="email" id="email" size=50 value="<?PHP echo $_REQUEST['email']; ?>" >
  </p>
  <p>
  Date of birth &nbsp&nbsp&nbsp&nbsp: <input type="date" name="date_of_birth" id="date_of_birth"  value="<?PHP echo $_REQUEST['date_of_birth']; ?>" >
  </p>
  <p>
  Blood Group&nbsp&nbsp&nbsp&nbsp: <input type="text" name="blood_group" id="blood_group" size=10 value="<?PHP echo $_REQUEST['blood_group']; ?>" >
  </p>
  <p>
  Employer Name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="employer_name" id="employer_name" size=50 value="<?PHP echo $_REQUEST['employer_name']; ?>" >
  </p>
  <p>
  Industry Sector&nbsp&nbsp&nbsp&nbsp: <input type="text" name="industry_sector" id="industry_sector" size=30 value="<?PHP echo $_REQUEST['industry_sector']; ?>" >
  </p>
  <p>
  Designation&nbsp&nbsp&nbsp&nbsp: <input type="text" name="designation" id="designation" size=30 value="<?PHP echo $_REQUEST['designation']; ?>" >
  </p>
  <p>
  Joining date &nbsp&nbsp&nbsp&nbsp: <input type="date" name="joining_date" id="joining_date"  value="<?PHP echo $_REQUEST['joining_date']; ?>" >
  </p>
   <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="4" cols="50"><?PHP echo $_REQUEST['remarks']; ?></textarea>
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
  </p>
</form>
<?PHP
}
else
if($_REQUEST['action']=='delete')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_student.php?student_name=<?PHP echo $_REQUEST['student_name']; ?>" onSubmit="return validateForm();">
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=12 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['prn_no']; ?>" >
  </p>
  <p>
  Student Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_name" id="student_name" size=50 value="<?PHP echo $_REQUEST['student_name']; ?>" >
  </p>
  <p>
  Gender (Male,Female)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="gender" id="gender" size=7 value="<?PHP echo $_REQUEST['gender']; ?>" >
  </p>
  <p>
  Admission Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="admission_year" id="admission_year" size=4 value="<?PHP echo $_REQUEST['admission_year']; ?>" >
  </p>
  <p>
  Admission Campus&nbsp&nbsp&nbsp&nbsp: <input type="text" name="campus" id="campus" size=20 value="<?PHP echo $_REQUEST['campus']; ?>" >
  </p>
  <p>
  Program&nbsp&nbsp&nbsp&nbsp: <input type="text" name="program" id="program" size=15 value="<?PHP echo $_REQUEST['program']; ?>" >
  </p>
  <p>
  Stream/Specialization&nbsp&nbsp&nbsp&nbsp: <input type="text" name="specialization" id="specialization" size=15 value="<?PHP echo $_REQUEST['specialization']; ?>" >
  </p>
  <p>
  Division&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division" id="division" size=5 value="<?PHP echo $_REQUEST['division']; ?>" >
  </p>
  <p>
  Student Status&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_status" id="student_status" size=20 value="<?PHP echo $_REQUEST['student_status']; ?>" >
  </p>
  <p>
  10th Passing Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_10th" id="year_10th" size=4 value="<?PHP echo $_REQUEST['year_10th']; ?>" >
  </p>
  <p>
  10th Percentage(Rounded)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="percentage_10th" id="percentage_10th" value="<?PHP echo $_REQUEST['percentage_10th']; ?>" >
  </p>
  <p>
  12th Passing Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_12th" id="year_12th" size=4 value="<?PHP echo $_REQUEST['year_12th']; ?>" >
  </p>
  <p>
  12th Percentage(Rounded)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="percentage_12th" id="percentage_12th" value="<?PHP echo $_REQUEST['percentage_12th']; ?>" >
  </p>
  <p>
  Graduation Degree&nbsp&nbsp&nbsp&nbsp: <input type="text" name="graduation_degree" id="graduation_degree" size=50 value="<?PHP echo $_REQUEST['graduation_degree']; ?>" >
  </p>
  <p>
  Graduation Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="graduation_year" id="graduation_year" size=4 value="<?PHP echo $_REQUEST['graduation_year']; ?>" >
  </p>
  <p>
  Graduation Percentage(Rounded)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="graduation_percentage" id="graduation_percentage" value="<?PHP echo $_REQUEST['graduation_percentage']; ?>" >
  </p>
  <p>
  Previous Company&nbsp&nbsp&nbsp&nbsp: <input type="text" name="previous_employer" id="previous_employer" size=20 value="<?PHP echo $_REQUEST['previous_employer']; ?>" >
  </p>
  <p>
  Previous Experience (months)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="previous_experience_months" id="previous_experience_months" size=3 value="<?PHP echo $_REQUEST['previous_experience_months']; ?>" >
  </p>
  <p>
  Passing Out Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="passing_out_year" id="passing_out_year" size=4 value="<?PHP echo $_REQUEST['passing_out_year']; ?>" >
  </p>
  <p>
  Passing Out Score&nbsp&nbsp&nbsp&nbsp: <input type="number" name="passing_out_score" id="passing_out_score" size=5 value="<?PHP echo $_REQUEST['passing_out_score']; ?>" >
  </p>
  <p class="formfield">
  <label for="address">Address&nbsp:</label>
  <textarea name="address" id="address" rows="4" cols="50"><?PHP echo $_REQUEST['address']; ?></textarea>
  </p>
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
  Mobile number&nbsp&nbsp&nbsp&nbsp: <input type="text" name="mobile" id="mobile" size=15 value="<?PHP echo $_REQUEST['mobile']; ?>" >
  </p>
  <p>
  Email ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="email" id="email" size=50 value="<?PHP echo $_REQUEST['email']; ?>" >
  </p>
  <p>
  Date of birth &nbsp&nbsp&nbsp&nbsp: <input type="date" name="date_of_birth" id="date_of_birth"  value="<?PHP echo $_REQUEST['date_of_birth']; ?>" >
  </p>
  <p>
  Blood Group&nbsp&nbsp&nbsp&nbsp: <input type="text" name="blood_group" id="blood_group" size=10 value="<?PHP echo $_REQUEST['blood_group']; ?>" >
  </p>
  <p>
  Employer Name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="employer_name" id="employer_name" size=50 value="<?PHP echo $_REQUEST['employer_name']; ?>" >
  </p>
  <p>
  Industry Sector&nbsp&nbsp&nbsp&nbsp: <input type="text" name="industry_sector" id="industry_sector" size=30 value="<?PHP echo $_REQUEST['industry_sector']; ?>" >
  </p>
  <p>
  Designation&nbsp&nbsp&nbsp&nbsp: <input type="text" name="designation" id="designation" size=30 value="<?PHP echo $_REQUEST['designation']; ?>" >
  </p>
  <p>
  Joining date &nbsp&nbsp&nbsp&nbsp: <input type="date" name="joining_date" id="joining_date"  value="<?PHP echo $_REQUEST['joining_date']; ?>" >
  </p>
   <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="4" cols="50"><?PHP echo $_REQUEST['remarks']; ?></textarea>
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
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_student_attachment.php?student_name=<?PHP echo $_REQUEST['student_name']; ?>" onSubmit="return validateForm();">
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=12 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['prn_no']; ?>" >
  </p>
  <p>
  Student Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_name" id="student_name" size=50 value="<?PHP echo $_REQUEST['student_name']; ?>" >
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
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="insert_student.php" >
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=12 >
  </p>
  <p>
  Student Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_name" id="student_name" size=50 >
  </p>
  <p>
  Gender (Male,Female)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="gender" id="gender" size=7  >
  </p>
  <p>
  Admission Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="admission_year" id="admission_year" size=4 >
  </p>
  <p>
  Admission Campus&nbsp&nbsp&nbsp&nbsp: <input type="text" name="campus" id="campus" size=20  >
  </p>
  <p>
  Program&nbsp&nbsp&nbsp&nbsp: <input type="text" name="program" id="program" size=15  >
  </p>
  <p>
  Stream/Specialization&nbsp&nbsp&nbsp&nbsp: <input type="text" name="specialization" id="specialization" size=15  >
  </p>
  <p>
  Division&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division" id="division" size=5  >
  </p>
  <p>
  Student Status&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_status" id="student_status" size=20 >
  </p>
  <p>
  10th Passing Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_10th" id="year_10th" size=4  >
  </p>
  <p>
  10th Percentage(Rounded)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="percentage_10th" id="percentage_10th" min=0 step=".01" >
  </p>
  <p>
  12th Passing Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_12th" id="year_12th" size=4  >
  </p>
  <p>
  12th Percentage(Rounded)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="percentage_12th" id="percentage_12th" min=0 step=".01" >
  </p>
  <p>
  Graduation Degree&nbsp&nbsp&nbsp&nbsp: <input type="text" name="graduation_degree" id="graduation_degree" size=50  >
  </p>
  <p>
  Graduation Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="graduation_year" id="graduation_year" size=4 >
  </p>
  <p>
  Graduation Percentage(Rounded)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="graduation_percentage" id="graduation_percentage" min=0 step=".01" >
  </p>
  <p>
  Previous Company&nbsp&nbsp&nbsp&nbsp: <input type="text" name="previous_employer" id="previous_employer" size=20 >
  </p>
  <p>
  Previous Experience (months)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="previous_experience_months" id="previous_experience_months" size=3  >
  </p>
  <p>
  Passing Out Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="passing_out_year" id="passing_out_year" size=4 >
  </p>
  <p>
  Passing Out Score&nbsp&nbsp&nbsp&nbsp: <input type="number" name="passing_out_score" id="passing_out_score" size=5 >
  </p>
  <p class="formfield">
  <label for="address">Address&nbsp:</label>
  <textarea name="address" id="address" rows="4" cols="50"></textarea>
  </p>
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
  Mobile number&nbsp&nbsp&nbsp&nbsp: <input type="text" name="mobile" id="mobile" size=15 >
  </p>
  <p>
  Email ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="email" id="email" size=50 >
  </p>
  <p>
  Date of birth &nbsp&nbsp&nbsp&nbsp: <input type="date" name="date_of_birth" id="date_of_birth" >
  </p>
  <p>
  Blood Group&nbsp&nbsp&nbsp&nbsp: <input type="text" name="blood_group" id="blood_group" size=10 >
  </p>
  <p>
  Employer Name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="employer_name" id="employer_name" size=50 >
  </p>
  <p>
  Industry Sector&nbsp&nbsp&nbsp&nbsp: <input type="text" name="industry_sector" id="industry_sector" size=30 >
  </p>
  <p>
  Designation&nbsp&nbsp&nbsp&nbsp: <input type="text" name="designation" id="designation" size=30 >
  </p>
  <p>
  Joining date &nbsp&nbsp&nbsp&nbsp: <input type="date" name="joining_date" id="joining_date" >
  </p>
   <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="4" cols="50"></textarea>
  </p>
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
   </p>
   </form>
<?PHP
}
?>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
	
	echo "Are you sure you want to do this?  Type 'yes' to continue: ";
$handle = fopen("php://stdin","r");
$line = fgets($handle);
if(trim($line) != 'yes'){
    echo "ABORTING!\n";
    exit;
}
	
	
$prn_no= $_POST['prn_no'];
$student_name= $_POST['student_name'];
$gender= $_POST['gender'];
$admission_year= $_POST['admission_year'];
$campus= $_POST['campus'];
$program= $_POST['program'];
$specialization= $_POST['specialization'];
$division= $_POST['division'];
$student_status= $_POST['student_status'];
$year_10th= $_POST['year_10th'];
$percentage_10th= $_POST['percentage_10th'];
$year_12th= $_POST['year_12th'];
$percentage_12th= $_POST['percentage_12th'];
$graduation_degree= $_POST['graduation_degree'];
$graduation_year= $_POST['graduation_year'];
$graduation_percentage= $_POST['graduation_percentage'];
$previous_employer= $_POST['previous_employer'];
$previous_experience_months= $_POST['previous_experience_months'];
$passing_out_year= $_POST['passing_out_year'];
$passing_out_score= $_POST['passing_out_score'];
$address=  htmlentities($_POST['address'],ENT_QUOTES);
$mobile= $_POST['mobile'];
$email= $_POST['email'];
$date_of_birth= $_POST['date_of_birth'];
$blood_group= $_POST['blood_group'];
$employer_name= $_POST['employer_name'];
$industry_sector= $_POST['industry_sector'];
$designation= $_POST['designation'];
$joining_date= $_POST['joining_date'];
$remarks= htmlentities($_POST['remarks'],ENT_QUOTES);
$attachment="";
if ($date_of_birth=="") {
	$date_of_birth="1901-01-01";
}
if ($joining_date=="") {
	$joining_date="1901-01-01";
}
}

$result = mysqli_query($conn,"SELECT * FROM tbl_students ORDER BY prn_no, student_name ASC");
echo "<table border='2'>";
echo "<th style='width:10px'>PRN</th><th>Student Name</th><th>Gender</th><th>Admission Year</th><th>Campus</th><th>Program</th>
           <th>Specialization</th><th>Attachment</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
    $prn_no = $row[0];
    $student_name = $row[1];
    $gender = $row[2];
    $admission_year = $row[3];
    $campus = $row[4];
    $program = $row[5];
    $specialization = $row[6];
    $division = $row[7];
    $student_status = $row[8];
	$year_10th=$row[9];
	$percentage_10th=$row[10];
	$year_12th=$row[11];
	$percentage_12th=$row[12];
	$graduation_degree=$row[13];
	$graduation_year=$row[14];
	$graduation_percentage=$row[15];
    $previous_employer = $row[16];
    $previous_experience_months = $row[17];
    $passing_out_year = $row[18];
    $passing_out_score = $row[19];     
    $address = $row[20];
    $mobile = $row[21];
    $email = $row[22];
    $date_of_birth = $row[23];
    $blood_group = $row[24];
    $employer_name = $row[25];
    $industry_sector = $row[26];
    $designation = $row[27];
    $joining_date = $row[28];
    $remarks = $row[29];
    $attachment = $row[30];
//	$file_link_address = "data/students/".$attachment;
	$file_link_address = $attachment;
   echo "<td align='center'>".$prn_no."</td>";
   echo "<td align='left'>".$student_name."</td>";
   echo "<td align='center'>".$gender."</td>";   
   echo "<td align='center'>".$admission_year."</td>";   
   echo "<td align='center'>".$campus."</td>";   
   echo "<td align='center'>".$program."</td>";   
   echo "<td align='center'>".$specialization."</td>";   
   //echo "<td align='center'>".$division."</td>";   
   //echo "<td align='center'>".$student_status."</td>";   
   //echo "<td align='center'>".$year_10th."</td>";   
   //echo "<td align='center'>".$percentage_10th."</td>";   
   //echo "<td align='center'>".$year_12th."</td>";   
   //echo "<td align='center'>".$percentage_12th."</td>";   
   //echo "<td align='center'>".$graduation_degree."</td>";   
   //echo "<td align='center'>".$graduation_year."</td>";   
   //echo "<td align='center'>".$graduation_percentage."</td>";   
   //echo "<td align='center'>".$previous_employer."</td>";   
   //echo "<td align='center'>".$previous_experience_months."</td>";   
   //echo "<td align='center'>".$passing_out_year."</td>";   
   //echo "<td align='center'>".$passing_out_score."</td>";   
   //echo "<td align='left'>".$address."</td>";   
   //echo "<td align='center'>".$mobile."</td>";   
   //echo "<td align='left'>".$email."</td>";   
   //echo "<td align='center'>".$date_of_birth."</td>";   
   //echo "<td align='center'>".$blood_group."</td>";   
   //echo "<td align='left'>".$employer_name."</td>";   
   //echo "<td align='center'>".$industry_sector."</td>";   
   //echo "<td align='center'>".$designation."</td>";   
   //echo "<td align='center'>".$joining_date."</td>";   
   //echo "<td align='left'>".$remarks."</td>";   
   if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>Download file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }
   echo "<td style='width:15px'><a href='manage_students.php?student_name=$student_name&action=update&prn_no=$prn_no&student_name=$student_name
                                                &gender=$gender&admission_year=$admission_year&campus=$campus&program=$program
												&specialization=$specialization&division=$division&student_status=$student_status												
												&year_10th=$year_10th&percentage_10th=$percentage_10th&year_12th=$year_12th
												&percentage_12th=$percentage_12th&graduation_degree=$graduation_degree&graduation_year=$graduation_year
												&graduation_percentage=$graduation_percentage&previous_employer=$previous_employer
												&previous_experience_months=$previous_experience_months&passing_out_year=$passing_out_year
												&passing_out_score=$passing_out_score&address=$address&mobile=$mobile
												&email=$email&date_of_birth=$date_of_birth&blood_group=$blood_group&employer_name=$employer_name
												&industry_sector=$industry_sector&designation=$designation&joining_date=$joining_date&remarks=$remarks
												&attachment=$attachment'>update</a></td>";
   echo "<td style='width:15px'><a href='manage_students.php?student_name=$student_name&action=delete&prn_no=$prn_no&student_name=$student_name
                                                &gender=$gender&admission_year=$admission_year&campus=$campus&program=$program
												&specialization=$specialization&division=$division&student_status=$student_status												
												&year_10th=$year_10th&percentage_10th=$percentage_10th&year_12th=$year_12th
												&percentage_12th=$percentage_12th&graduation_degree=$graduation_degree&graduation_year=$graduation_year
												&graduation_percentage=$graduation_percentage&previous_employer=$previous_employer
												&previous_experience_months=$previous_experience_months&passing_out_year=$passing_out_year
												&passing_out_score=$passing_out_score&address=$address&mobile=$mobile
												&email=$email&date_of_birth=$date_of_birth&blood_group=$blood_group&employer_name=$employer_name
												&industry_sector=$industry_sector&designation=$designation&joining_date=$joining_date&remarks=$remarks
												&attachment=$attachment'>delete</a></td>";
   echo "<td style='width:15px'><a href='manage_students.php?student_name=$student_name&action=attach&prn_no=$prn_no&student_name=$student_name
                                                &gender=$gender&admission_year=$admission_year&campus=$campus&program=$program
												&specialization=$specialization&division=$division&student_status=$student_status												
												&year_10th=$year_10th&percentage_10th=$percentage_10th&year_12th=$year_12th
												&percentage_12th=$percentage_12th&graduation_degree=$graduation_degree&graduation_year=$graduation_year
												&graduation_percentage=$graduation_percentage&previous_employer=$previous_employer
												&previous_experience_months=$previous_experience_months&passing_out_year=$passing_out_year
												&passing_out_score=$passing_out_score&address=$address&mobile=$mobile
												&email=$email&date_of_birth=$date_of_birth&blood_group=$blood_group&employer_name=$employer_name
												&industry_sector=$industry_sector&designation=$designation&joining_date=$joining_date&remarks=$remarks
												&attachment=$attachment'>attach files</a></td>";
    
echo "</tr>";
}
echo "</table>";
?>

</body>
</html>
