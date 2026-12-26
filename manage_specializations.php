<!DOCTYPE html>
<html>
<title>Update Specialization of Students</title>
<h1>Update Specialization of Students</h1>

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
   global $prn_no;
if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_specialization.php?prn_no=<?PHP echo $_REQUEST['prn_no']; ?>" onSubmit="return validateForm();">
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=12 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['prn_no']; ?>" >
  </p>
  <p>
  Student Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_name" id="student_name" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['student_name']; ?>" >
  </p>
  <p>
  Admission Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="admission_year" id="admission_year" size=4 value="<?PHP echo $_REQUEST['admission_year']; ?>" >
  </p>
  <p>
  <td>Specialization&nbsp&nbsp&nbsp: <select name="specialization" id="specialization"> 
             <option value="">Select</option>
             <option value="Common">Common</option>
			 <option value="FIN_MKTG">FIN_MKTG</option>
			 <option value="FIN_IT">FIN_IT</option>
			 <option value="FIN_HR">FIN_HR</option>
			 <option value="FIN_OMSCM">FIN_OMSCM</option>
			 <option value="MKTG_FIN">MKTG_FIN</option>
			 <option value="MKTG_IT">MKTG_IT</option>
			 <option value="MKTG_HR">MKTG_HR</option>
			 <option value="MKTG_OMSCM">MKTG_OMSCM</option>
			 <option value="IT_FIN">IT_FIN</option>
			 <option value="IT_MKTG">IT_MKTG</option>
			 <option value="IT_HR">IT_HR</option>
			 <option value="IT_OMSCM">IT_OMSCM</option>
			 <option value="HR_FIN">HR_FIN</option>
			 <option value="HR_MKTG">HR_MKTG</option>
			 <option value="HR_IT">HR_IT</option>
			 <option value="HR_OMSCM">HR_OMSCM</option>		 
			 <option value="OMSCM_FIN">OMSCM_FIN</option>
			 <option value="OMSCM_MKTG">OMSCM_MKTG</option>
			 <option value="OMSCM_HR">OMSCM_HR</option>
			 <option value="OMSCM_IT">OMSCM_IT</option>
			</select></td>
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Update" >
  </p>
</form>
<?PHP 
}
else
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" >
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=12 >
  </p>
  <p>
  Student Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_name" id="student_name" >
  </p>
  <p>
  Admission Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="admission_year" id="admission_year" size=4 >
  </p>
  <p>
  Stream/Specialization&nbsp&nbsp&nbsp&nbsp&nbsp: <input type="text" name="specialization" id="specialization" size=15 >
  </p>
</form>
<?PHP
}
?>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$prn_no= $_POST['prn_no'];
$student_name= $_POST['student_name'];
$admission_year= $_POST['admission_year'];
$specialization= $_POST['specialization'];
}
$result = mysqli_query($conn,"SELECT prn_no,student_name,admission_year,specialization FROM tbl_students
                       WHERE student_status='Registered' ORDER BY student_name ASC");
echo "<table border='2'>";
echo "<th style='width:10px'>PRN</th><th>Student Name</th><th>Admission Year</th><th>Specialization</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
    $prn_no = $row[0];
    $student_name = $row[1];
    $admission_year = $row[2];
    $specialization = $row[3];
   echo "<td align='center'>".$prn_no."</td>";
   echo "<td align='left'>".$student_name."</td>";
   echo "<td align='center'>".$admission_year."</td>";   
   echo "<td align='center'>".$specialization."</td>";   
   echo "<td style='width:15px'><a href='manage_specializations.php?action=update&prn_no=$prn_no&student_name=$student_name
                                                &admission_year=$admission_year&specialization=$specialization'>update</a></td>";
echo "</tr>";
}
echo "</table>";
?>

</body>
</html>