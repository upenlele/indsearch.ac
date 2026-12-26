<!DOCTYPE html>
<html>
<title>Add/Update Comments</title>
<h1>Add/Update Comments</h1>

<script type="text/javascript">
function validateForm()
{ var faculty_initials=document.form1.ann_id.value;
  if(faculty_initials=="")
  { document.getElementById("errorMessage").innerHTML="Please enter faculty code";return false;	}
}
</script>

<body>
<?PHP 
session_start();
$faculty_initials=$_SESSION['faculty_initials'];
$course_code=$_SESSION['course_code'];
$division_code=$_SESSION['division_code'];
$week_no=$_REQUEST['week_no'];
$faculty_comments=$_REQUEST['faculty_comments'];
require_once('conn.php');
$result=mysqli_query($conn,"SELECT * FROM tbl_faculty_comments WHERE faculty_initials='$faculty_initials' AND course_code='$course_code'
                            AND division_code='$division_code' AND week_no='$week_no'");
$row=mysqli_fetch_array($result,MYSQLI_NUM);

if(mysqli_num_rows($result) > 0)
{
        $faculty_initials=$row[0];
		$course_code=$row[1];
		$division_code=$row[2];
		$week_no=$row[3];
		$faculty_comments=$row[4];
		
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_faculty_comments.php" onSubmit="return validateForm();">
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
  Week No.&nbsp&nbsp&nbsp&nbsp: <input type="number" name="week_no" id="week_no" style="background-color:#C0C0C0;" readonly="readonly" size=3 value="<?PHP echo $_REQUEST['week_no']; ?>" >
  </p>
  <p class="formfield">
  <label for="faculty_comments">Faculty comments&nbsp:</label>
  <textarea name="faculty_comments" id="faculty_comments" rows="8" cols="50" ><?PHP echo $_REQUEST['faculty_comments']; ?></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
    <input type="reset" name="Reset" id="Reset" value="Reset" >
  </p>
</form>

<?PHP
}
else
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="insert_faculty_comments.php" onSubmit="return validateForm();">
  <p>
  Faculty initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="faculty_initials" id="faculty_initials" size=5 value="<?PHP echo $_REQUEST['faculty_initials']; ?>" >
  </p>
  <p>
  Course code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_code" id="course_code" size=10 value="<?PHP echo $_REQUEST['course_code']; ?>" >
  </p>
  <p>
  Division code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division_code" id="division_code" size=10 value="<?PHP echo $_REQUEST['division_code']; ?>" >
  </p>
  <p>
  Week No.&nbsp&nbsp&nbsp&nbsp: <input type="number" name="week_no" id="week_no" size=3 value="<?PHP echo $_REQUEST['week_no']; ?>" >
  </p>
  <p class="formfield">
  <label for="faculty_comments">Faculty comments&nbsp:</label>
  <textarea name="faculty_comments" id="faculty_comments" rows="8" cols="50" ></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
   <input type="submit" name="submit" id="submit" value="Submit">
   <input type="reset" name="Reset" id="Reset" value="Reset">
  </p>
</form>
<?PHP } ?>

<form id="form3" name="form3" method="post" action="faculty_wise_weekly_report.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Faculty wise Weekly Report" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$faculty_initials = $_POST['faculty_initials'];
$course_code = $_POST['course_code'];
$division_code = $_POST['division_code'];
$week_no = $_POST['week_no'];
$faculty_comments = $POST['faculty_comments'];
}
?>

</body>
</html>