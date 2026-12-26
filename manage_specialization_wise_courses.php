<!DOCTYPE html>
<html>
<title>Add/Update Specialization Wise Courses</title>
<h1>Add/Update Specialization Wise Courses</h1>

<script type="text/javascript">
function validateForm()
{ var course_code=document.form1.course_code.value;
  if(course_code=="")
  { document.getElementById("errorMessage").innerHTML="Please enter Course Code";return false;	}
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

<?php
session_start();
if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_specialization_wise_courses.php?course_code=<?PHP echo $_REQUEST['course_code']; ?>"" onSubmit="return validateForm();">
  <p>
  Year code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_code" id="year_code" size=10 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['year_code']; ?>" >
  </p>
  <p>
  Division code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division_code" id="division_code" size=10 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['division_code']; ?>" >
  </p>
  <p>
  Course code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_code" id="course_code" size=10 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['course_code']; ?>" >
  </p>
  <p>
  Course Name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_name" id="course_name" size=50 value="<?PHP echo $_REQUEST['course_name']; ?>" >
  </p>
  <p>
  Credit hours&nbsp&nbsp&nbsp&nbsp: <input type="number" name="course_credits" id="course_credits" size=4 value="<?PHP echo $_REQUEST['course_credits']; ?>" >
  </p>
  <p>
  <p>
    <input type="submit" name="submit" id="submit" value="Update" >
  </p>

</form>

<?PHP
}
else if($_REQUEST['action']=='delete')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_specialization_wise_courses.php?course_code=<?PHP echo $_REQUEST['course_code']; ?>"" onSubmit="return validateForm();">
  <p>
  Year code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_code" id="year_code" size=10 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['year_code']; ?>" >
  </p>
  <p>
  Division code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division_code" id="division_code" size=10 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['division_code']; ?>" >
  </p>
  <p>
  Course code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_code" id="course_code" size=10 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['course_code']; ?>" >
  </p>
  <p>
  Course Name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_name" id="course_name" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['course_name']; ?>" >
  </p>
  <p>
  Credit hours&nbsp&nbsp&nbsp&nbsp: <input type="number" name="course_credits" id="course_credits" size=4 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['course_credits']; ?>" >
  </p>
  <p>
  <p>
    <input type="submit" name="submit" id="submit" value="Delete" >
  </p>
</form>
<?PHP
}
else
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_specialization_wise_courses.php?course_code=<?PHP echo $_REQUEST['course_code']; ?>"" onSubmit="return validateForm();">
  <p>
  Year code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_code" id="year_code" size=10 >
  </p>
  <p>
  Division code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division_code" id="division_code" size=10 >
  </p>
  <p>
  Course code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_code" id="course_code" size=10  >
  </p>
  <p>
  Course Name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_name" id="course_name" size=50 >
  </p>
  <p>
  Credit hours&nbsp&nbsp&nbsp&nbsp: <input type="number" name="course_credits" id="course_credits" size=4 >
  </p>
  <p>
  <p>
    <input type="submit" name="submit" id="submit" value="Add Record" >
  </p>

</form>

<?PHP } ?>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$year_code = $_POST['year_code'];
$division_code = $_POST['division_code'];
$course_code = $_POST['course_code'];
$course_name = $_POST['course_name'];
$course_credits = $_POST['course_credits'];
}
$result = mysqli_query($conn,"SELECT * FROM tbl_specialization_wise_courses ORDER BY year_code,division_code,course_code ASC");
echo "<table border='2'>";
echo "<th>Year Code</th><th>Division Code</th><th>Course Code</th><th>Course name</th><th>Credits</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $year_code =$row[0];
   $division_code =$row[1];
   $course_code =$row[2];
   $course_name =$row[3];
   $course_credits =$row[4];
   echo "<td align='center'>".$year_code."</td>";
   echo "<td align='center'>".$division_code."</td>";
   echo "<td align='center'>".$course_code."</td>";
   echo "<td align='left'>".$course_name."</td>";
   echo "<td align='center'>".$course_credits."</td>";
   echo "<td style='width:15px'><a href='manage_specialization_wise_courses.php?action=update&year_code=$year_code&division_code=$division_code
         &course_code=$course_code&course_name=$course_name&course_credits=$course_credits&sessions_per_week=$sessions_per_week'>update</a></td>";
   echo "<td style='width:15px'><a href='manage_specialization_wise_courses.php?action=delete&year_code=$year_code&division_code=$division_code
         &course_code=$course_code&course_name=$course_name&course_credits=$course_credits&sessions_per_week=$sessions_per_week'>delete</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>
