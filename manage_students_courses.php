<!DOCTYPE html>
<html>
<title>Registration of Subjects</title>
<h1>Registration of Subjects</h1>

<script type="text/javascript">
function validateForm()
{ var ann_id=document.form1.ann_id.value;
  if(ann_id=="")
  { document.getElementById("errorMessage").innerHTML="Please enter Announcement id";return false;	}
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
$prog_name=$_SESSION['prog_name'];
$prn_no="";
$role= $_SESSION['role'];
if ($role=='student')
{
  $prn_no= $_SESSION['un'];
}
?>

<?PHP
if($_REQUEST['action']=='delete')
{
        global $year_code;
		global $division_code;
		global $course_code;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_students_courses.php?prn_no=<?PHP echo $_REQUEST['prn_no']; ?>"" onSubmit="return validateForm();">
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=10 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['prn_no']; ?>" >
  </p>
  <p>
   Year code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_code" id="year_code" size=10 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['year_code']; ?>" >
   </p>
  <p>
  Subject code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_code" id="course_code" size=10 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['course_code']; ?>" >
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
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_students_courses.php" onSubmit="return validateForm();">
  <p>
  <?php
  if ($role=='student') { ?>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=10 style="background-color:#C0C0C0;" readonly="readonly" value=<?php echo $prn_no ?>>
  <?php 
  } else { ?>  
  <td>Student : <select name="prn_no" id="prn_no">
              <option value="">Select Student ...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students WHERE student_status='Registered' ORDER BY student_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  <?php } ?>
  </p>
    <p>
   <td>Year code : <select name="year_code" id="year_code">
                <option value="Select Year code...">Select Year code...</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT year_code FROM tbl_programs 
			                                  WHERE prog_name='$prog_name' ORDER BY year_code");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
         </select></td>
   </p>
  <p>
  <td>Subject : <select name="course_code" id="course_code">
              <option value="">Select Course ...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_courses ORDER BY course_code");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0]." ".$row[1];?></option>
            <?php endwhile;?>
         </select></td>
  </p>
  <p>
   <input type="submit" name="submit" id="submit" value="Add Subject">
  </p>
</form>
<?PHP } ?>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$prn_no = $_POST['prn_no'];
$year_code = $_POST['year_code'];
$course_code = $_POST['course_code'];
}
if ($role=='student') {
   $result = mysqli_query($conn,"SELECT * FROM tbl_students_courses WHERE prn_no='$prn_no' ORDER BY course_code ASC");
} else {
   $result = mysqli_query($conn,"SELECT * FROM tbl_students_courses ORDER BY prn_no ASC, course_code ASC");
}
echo "<table border='2'>";
echo "<th>PRN No.</th><th>Name</th><th>Year code</th><th>Div/Splzn</th><th style='width:40px'>Subject Code</th><th>Subject name</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $prn_no =$row[0];
   $student_result=mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
   $student_row=mysqli_fetch_array($student_result,MYSQLI_NUM);
   $student_name=$student_row[0];
   $year_code =$row[1];
   $division_code =$row[2];
   $course_code =$row[3];
   $name_result=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
   $name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
   $course_name=$name_row[0];
   echo "<td align='center'>".$prn_no."</td>";
   echo "<td align='left'>".$student_name."</td>";
   echo "<td align='center'>".$year_code."</td>";
   echo "<td align='center'>".$division_code."</td>";
   echo "<td align='center'>".$course_code."</td>";
   echo "<td align='left'>".$course_name."</td>";
//   if ($role!=='student') {
   echo "<td style='width:15px'><a href='manage_students_courses.php?action=delete&year_code=$year_code&division_code=$division_code
                             &prn_no=$prn_no&course_code=$course_code'>delete</a></td>";
//   }
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>