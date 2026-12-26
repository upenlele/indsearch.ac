<!DOCTYPE html>
<html>
<title>Faculty Course Allocation</title>
<h1>Faculty Course Allocation</h1>

<script type="text/javascript">
function validateForm()
{ var faculty_initials=document.form1.ann_id.value;
  if(faculty_initials=="")
  { document.getElementById("errorMessage").innerHTML="Please enter faculty code";return false;	}
}
</script>

<body>

<form id="form3" name="form3" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

<?PHP 

session_start();
   global $faculty_initials;
   global $year_code;
   global $course_code;
   global $division_code;
   $prog_name=$_SESSION['prog_name'];

if($_REQUEST['action']=='delete')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_course_allocation.php" onSubmit="return validateForm();">
  <p>
  Faculty initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="faculty_initials" id="faculty_initials" style="background-color:#C0C0C0;" readonly="readonly" size=5 value="<?PHP echo $_REQUEST['faculty_initials']; ?>" >
  </p>
  <p>
  Course code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_code" id="course_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['course_code']; ?>" >
  </p>
  <p>
  Division code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division_code" id="division_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['division_code']; ?>" >
  </p>
  <p>
  No. of students&nbsp&nbsp&nbsp&nbsp: <input type="number" name="registered_students" id="registered_students" style="background-color:#C0C0C0;" readonly="readonly" size=3 value="<?PHP echo $_REQUEST['registered_students']; ?>" >
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Delete" >
  </p>
</form>

<?PHP
}
else
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="insert_course_allocation.php" onSubmit="return validateForm();">
  <p>
    <td>Faculty : <select type="text" name="faculty_initials" id="faculty_initials" ></td>
            <option value="">Select...</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT * FROM tbl_employees WHERE emp_type='faculty' 
			                             AND emp_status='Active' ORDER BY emp_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[3];?></option>
            <?php endwhile;?>
			</select></td>
  </p>
  <p>
   <td>Course : <select name="course_code" id="course_code">
            <option value="">Select...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_courses ORDER BY course_code");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0].'-'.$row[1];?></option>
            <?php endwhile;?>
         </select></td>  </p>
  <p>
  <td>Division/Specialization: <select name="division_code" id="division_code"> 
             <option value="">Select...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT * FROM tbl_specializations ORDER BY div_specialization");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
			</select></td>  </p>
  <p>
  No. of students&nbsp&nbsp&nbsp&nbsp: <input type="number" name="registered_students" id="registered_students" size=3 >
  </p>
  <p>
   <input type="submit" name="submit" id="submit" value="Submit">
   <input type="reset" name="Reset" id="Reset" value="Reset">
  </p>
</form>
<?PHP } ?>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$faculty_initials = $_POST['faculty_initials'];
$course_code = $_POST['course_code'];
$division_code = $_POST['division_code'];
$registered_students = $_POST['registered_students'];
}

echo "-------------------------------------------------------------------------------------"."</br>";
echo "      "."</br>";

require_once('conn.php');
require_once('conn_common.php');
$result = mysqli_query($conn,"SELECT faculty_initials,course_code,division_code,registered_students FROM tbl_course_allocation 
                     ORDER BY faculty_initials ASC,division_code ASC,course_code ASC");
echo "<table border='2'>";
echo "<th>Faculty initials</th><th>Faculty Name</th><th>Course code</th><th>Course name</th><th>Div/Splzn</th><th>Registered Students</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $faculty_initials=$row[0];
   $name_query=mysqli_query($conn_common,"SELECT emp_name FROM tbl_employees WHERE emp_initials='$faculty_initials'");
   $name_row=mysqli_fetch_array($name_query,MYSQLI_NUM);
   $faculty_name=$name_row[0];
   $course_code=$row[1];
   $course_query=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
   $course_row=mysqli_fetch_array($course_query,MYSQLI_NUM);
   $course_name=$course_row[0];
   $division_code=$row[2];
   $registered_students=$row[3];
   echo "<td align='center'>".$faculty_initials."</td>";
   echo "<td align='left'>".$faculty_name."</td>";
   echo "<td align='center'>".$course_code."</td>";
   echo "<td align='left'>".$course_name."</td>";
   echo "<td align='center'>".$division_code."</td>";
   echo "<td align='center'>".$registered_students."</td>";
   echo "<td style='width:15px'><a href='manage_course_allocation.php?faculty_initials=$faculty_initials&action=delete&course_code=$course_code
                                 &division_code=$division_code&registered_students=$registered_students'>delete</a></td>";
   echo "</tr>";
	}
echo "</table>";

?>

</body>
</html>
