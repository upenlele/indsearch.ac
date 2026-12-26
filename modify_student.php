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
	// Check if user is inactive for more than 15 minutes. In that case log him out.
	if(isset($_SESSION["name"])){
		if((time()-$_SESSION['last_login_timestamp'])>900){
			header("location:user_logout.php");
		} else{
			$_SESSION['last_login_timestamp']=time();
		}
	}else{
		header("location:user_logout.php");
	}

require_once('conn.php');
   include('check_user.php');
   include('check_user_inactive.php');
   $prn_no=$_SESSION['un'];
   $result=mysqli_query($conn,"SELECT * FROM tbl_students WHERE prn_no='$prn_no'");
   $row=mysqli_fetch_array($result,MYSQLI_NUM);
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
    $address = $row[20];
    $mobile = $row[21];
    $email = $row[22];
    $date_of_birth = $row[23];
    $blood_group = $row[24];
    $remarks = $row[29];
    $attachment = $row[30];
	$file_link_address = $attachment;
?>

<?php
if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_single_student.php?student_name=<?PHP echo $_REQUEST['student_name']; ?>" onSubmit="return validateForm();">
  <?php
   $photo_dir = "data/students/photos/";
   $photo_file=$photo_dir.rtrim($student_name)."_".rtrim($prn_no).".jpg";
   echo "<td><img src='$photo_file' align='center' style='width:100px;height:100px;'></td>";
  ?>
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=12 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['prn_no']; ?>" >
  </p>
  <p>
  Student Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_name" id="student_name" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['student_name']; ?>" >
  </p>
  <p>
  Gender (Male,Female)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="gender" id="gender" size=7 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['gender']; ?>" >
  </p>
  <p>
  Admission Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="admission_year" id="admission_year" size=4 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['admission_year']; ?>" >
  </p>
  <p>
  Admission Campus&nbsp&nbsp&nbsp&nbsp: <input type="text" name="campus" id="campus" size=20 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['campus']; ?>" >
  </p>
  <p>
  Program&nbsp&nbsp&nbsp&nbsp: <input type="text" name="program" id="program" size=15 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['program']; ?>" >
  </p>
  <p>
  Stream/Specialization&nbsp&nbsp&nbsp&nbsp&nbsp: <input type="text" name="specialization" id="specialization" size=15 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['specialization']; ?>" >
  </p>
  <p>
  Division&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division" id="division" size=5 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['division']; ?>" >
  </p>
  <p>
  Student Status&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_status" id="student_status" size=20 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['student_status']; ?>" >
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
   <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="4" cols="50"><?PHP echo $_REQUEST['remarks']; ?></textarea>
  </p>
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
    <input type="submit" name="submit" id="submit" value="Update" >
  </p>
</form>
<?PHP
}
else
if($_REQUEST['action']=='attach_cv')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_single_student_cv.php?student_name=<?PHP echo $_REQUEST['student_name']; ?>" onSubmit="return validateForm();">
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=12 value="<?PHP echo $_REQUEST['prn_no']; ?>" >
  </p>
  <p>
  Student Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_name" id="student_name" style="background-color:#C0C0C0;" readonly="readonly"  size=50 value="<?PHP echo $_REQUEST['student_name']; ?>" >
  </p>
  <p>
    Attach CV&nbsp&nbsp&nbsp : <input type="file" name="attachment" id="attachment" value="<?PHP echo $_REQUEST['attachment']; ?>" >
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
if($_REQUEST['action']=='attach_photo')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_single_student_photo.php?student_name=<?PHP echo $_REQUEST['student_name']; ?>" onSubmit="return validateForm();">
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=12 value="<?PHP echo $_REQUEST['prn_no']; ?>" >
  </p>
  <p>
  Student Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_name" id="student_name" style="background-color:#C0C0C0;" readonly="readonly"  size=50 value="<?PHP echo $_REQUEST['student_name']; ?>" >
  </p>
  <p>
    Upload Photo&nbsp&nbsp&nbsp : <input type="file" name="attachment" id="attachment" value="<?PHP echo $_REQUEST['attachment']; ?>" >
	<font color='red'>Must be in jpg format (Max file size 500 KB)
  </p> 
  <p>
    <font color='black'>
    <input type="submit" name="submit" id="submit" value="Attach Files" >
  </p>
</form>

<?php
} 
else 
{
?>	
<form id="form3" name="form3" method="post" enctype="multipart/form-data" >
  <?php
   $photo_dir = "data/students/photos/";
   $photo_file=$photo_dir.rtrim($student_name)."_".rtrim($prn_no).".jpg";
   echo "<td><img src='$photo_file' align='center' style='width:100px;height:100px;'></td>";
  ?>
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=12 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $prn_no; ?>" >
  </p>
  <p>
  Student Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_name" id="student_name" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $student_name; ?>" >
  </p>
  <p>
  Gender (Male,Female)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="gender" id="gender" size=7 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $gender; ?>" >
  </p>
  <p>
  Admission Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="admission_year" id="admission_year" size=4 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $admission_year; ?>" >
  </p>
  <p>
  Admission Campus&nbsp&nbsp&nbsp&nbsp: <input type="text" name="campus" id="campus" size=20 style="background-color:#C0C0C0;" readonly="readonly" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $campus; ?>" >
  </p>
  <p>
  Program&nbsp&nbsp&nbsp&nbsp: <input type="text" name="program" id="program" size=15 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $program; ?>" >
  </p>
  <p>
  Stream/Specialization&nbsp&nbsp&nbsp&nbsp&nbsp: <input type="text" name="specialization" id="specialization" size=15 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $specialization; ?>" >
  </p>
  <p>
  Division&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division" id="division" size=5 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $division; ?>" >
  </p>
  <p>
  Student Status&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_status" id="student_status" size=20 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $student_status; ?>" >
  </p>
  <p>
  10th Passing Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_10th" id="year_10th" size=4 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $year_10th; ?>" >
  </p>
  <p>
  10th Percentage(Rounded)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="percentage_10th" id="percentage_10th" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $percentage_10th; ?>" >
  </p>
  <p>
  12th Passing Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_12th" id="year_12th" size=4 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $year_12th; ?>" >
  </p>
  <p>
  12th Percentage(Rounded)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="percentage_12th" id="percentage_12th" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $percentage_12th; ?>" >
  </p>
  <p>
  Graduation Degree&nbsp&nbsp&nbsp&nbsp: <input type="text" name="graduation_degree" id="graduation_degree" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $graduation_degree; ?>" >
  </p>
  <p>
  Graduation Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="graduation_year" id="graduation_year" size=4 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $graduation_year; ?>" >
  </p>
  <p>
  Graduation Percentage(Rounded)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="graduation_percentage" id="graduation_percentage" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $graduation_percentage; ?>" >
  </p>
  <p>
  Previous Company&nbsp&nbsp&nbsp&nbsp: <input type="text" name="previous_employer" id="previous_employer" size=20 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $previous_employer; ?>" >
  </p>
  <p>
  Previous Experience (months)&nbsp&nbsp&nbsp&nbsp: <input type="number" name="previous_experience_months" id="previous_experience_months" size=3 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $previous_experience_months; ?>" >
  </p>
  <p class="formfield">
  <label for="address">Address&nbsp:</label>
  <textarea name="address" id="address" rows="4" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $address; ?></textarea>
  </p>
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
  Mobile number&nbsp&nbsp&nbsp&nbsp: <input type="text" name="mobile" id="mobile" size=15 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $mobile; ?>" >
  </p>
  <p>
  Email ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="email" id="email" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $email; ?>" >
  </p>
  <p>
  Date of birth &nbsp&nbsp&nbsp&nbsp: <input type="date" name="date_of_birth" id="date_of_birth" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $date_of_birth; ?>" >
  </p>
  <p>
  Blood Group&nbsp&nbsp&nbsp&nbsp: <input type="text" name="blood_group" id="blood_group" size=10 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $blood_group; ?>" >
  </p>
   <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="4" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $remarks; ?></textarea>
  </p>
  <style>
   p.formfield * { vertical-align: top; }
  </style>
 <p> </p>
</form>

<?php
}
?>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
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
$previous_experience_months= $_POST['prev_experience_months'];
$passing_out_year= $_POST['passing_out_year'];
$passing_out_score= $_POST['passing_out_score'];
$address=  htmlentities($_POST['address'],ENT_QUOTES);
$mobile= $_POST['mobile'];
$email= $_POST['email'];
$date_of_birth= $_POST['date_of_birth'];
$blood_group= $_POST['blood_group'];
$remarks= htmlentities($_POST['remarks'],ENT_QUOTES);
if ($date_of_birth="") {
	$date_of_birth="1901-01-01";
}
if (isset($_POST['attachment'])) {
    $attachment = $_POST['attachment'];
}
}

$result = mysqli_query($conn,"SELECT prn_no,student_name,gender,program,specialization,student_status,attachment FROM tbl_students WHERE prn_no='$prn_no'");
echo "<table border='2'>";
echo "<th style='width:10px'>PRN</th><th>Student Name</th><th>Gender</th><th>Program</th><th>Specialization</th>
           <th>Status</th><th>Attachment</th>";
$row=mysqli_fetch_array($result,MYSQLI_NUM);
 echo "<tr>";
    $prn_no = $row[0];
    $student_name = $row[1];
    $gender = $row[2];
    $program = $row[3];
    $specialization = $row[4];
    $student_status = $row[5];
    $attachment = $row[6];
	$file_link_address = $attachment;
//    $file_link_address = "data/students/".rtrim($student_name)."_".rtrim($prn_no).".pdf";
   echo "<td align='center'>".$prn_no."</td>";
   echo "<td align='left'>".$student_name."</td>";
   echo "<td align='center'>".$gender."</td>";   
   echo "<td align='center'>".$program."</td>";   
   echo "<td align='center'>".$specialization."</td>";   
   echo "<td align='center'>".$student_status."</td>";   
   if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>Download file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }
   
   echo "<td style='width:15px'><a href='modify_student.php?student_name=$student_name&action=update&prn_no=$prn_no&student_name=$student_name
                                                &gender=$gender&admission_year=$admission_year&campus=$campus&program=$program
												&specialization=$specialization&division=$division&student_status=$student_status												
												&year_10th=$year_10th&percentage_10th=$percentage_10th&year_12th=$year_12th
												&percentage_12th=$percentage_12th&graduation_degree=$graduation_degree&graduation_year=$graduation_year
												&graduation_percentage=$graduation_percentage&previous_employer=$previous_employer
												&previous_experience_months=$previous_experience_months&address=$address&mobile=$mobile
												&email=$email&date_of_birth=$date_of_birth&blood_group=$blood_group&remarks=$remarks
												&attachment=$attachment'>update</a></td>";
   echo "<td style='width:15px'><a href='modify_student.php?student_name=$student_name&action=attach_cv&prn_no=$prn_no&student_name=$student_name
                                                &gender=$gender&admission_year=$admission_year&campus=$campus&program=$program
												&specialization=$specialization&division=$division&student_status=$student_status												
												&year_10th=$year_10th&percentage_10th=$percentage_10th&year_12th=$year_12th
												&percentage_12th=$percentage_12th&graduation_degree=$graduation_degree&graduation_year=$graduation_year
												&graduation_percentage=$graduation_percentage&previous_employer=$previous_employer
												&previous_experience_months=$previous_experience_months&address=$address&mobile=$mobile
												&email=$email&date_of_birth=$date_of_birth&blood_group=$blood_group&remarks=$remarks
												&attachment=$attachment'>attach CV</a></td>";
   echo "<td style='width:15px'><a href='modify_student.php?student_name=$student_name&action=attach_photo&prn_no=$prn_no&student_name=$student_name
                                                &gender=$gender&admission_year=$admission_year&campus=$campus&program=$program
												&specialization=$specialization&division=$division&student_status=$student_status												
												&year_10th=$year_10th&percentage_10th=$percentage_10th&year_12th=$year_12th
												&percentage_12th=$percentage_12th&graduation_degree=$graduation_degree&graduation_year=$graduation_year
												&graduation_percentage=$graduation_percentage&previous_employer=$previous_employer
												&previous_experience_months=$previous_experience_months&address=$address&mobile=$mobile
												&email=$email&date_of_birth=$date_of_birth&blood_group=$blood_group&remarks=$remarks
												&attachment=$attachment'>Upload Photo</a></td>";
    
?>

</body>
</html>