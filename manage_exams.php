<!DOCTYPE html>
<html>
<title>Add/Update Exams for the Subject</title>
<h1>Add/Update Exams for the Subject</h1>
<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>

<script type="text/javascript">

function change_course()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getDivisionByCourse.php?course_code="+document.getElementById("course_code").value,false);
	xmlhttp.send(null);
	document.getElementById("division_code").innerHTML=xmlhttp.responseText;
}

function validateForm()
{ var course_code=document.form1.ann_id.value;
  if(course_code=="")
  { document.getElementById("errorMessage").innerHTML="Please enter Course code";return false;	}
}
</script>

<body>

<?PHP 
session_start();
$prog_name=$_SESSION['prog_name'];
?>

<script type="text/javascript">

 function change_division()
{
	document.getElementById("course_code").innerHTML="";
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getCoursesByDivision.php?year_code="+document.getElementById("year_code").value+
	            "&division_code="+document.getElementById("division_code").value,false);
	xmlhttp.send(null);
	document.getElementById("course_code").innerHTML=xmlhttp.responseText;
}

</script>

<form id="form3" name="form3" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>


<?PHP 
session_start();
if($_REQUEST['action']=='delete')
{
        global $year_code;
		global $division_code;
		global $course_code;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_exam.php?course_code=<?PHP echo $_REQUEST['course_code']; ?>"" onSubmit="return validateForm();">
  <p>
    Year :&nbsp&nbsp<input type="text" name="year_code" id="year_code" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['year_code']; ?>" >
  </p>
  <p>
    Division/Specialization :&nbsp&nbsp<input type="text" name="division_code" id="division_code" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['division_code']; ?>" >
  </p>
  <p>
    Course : &nbsp&nbsp<input type="text" name="course_code" id="course_code" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['course_code']; ?>" >
  </p>
  <p>
   Exam Name :&nbsp&nbsp<input type="text" name="test_code" id="test_code" size=50 style="background-color:#C0C0C0;" readonly="readonly"value="<?PHP echo $_REQUEST['test_code']; ?>" >
  </p>
  <p>
   Maximum Marks : &nbsp&nbsp<input type="number" name="max_marks" id="max_marks" size=4 style="background-color:#C0C0C0;" readonly="readonly"value="<?PHP echo $_REQUEST['max_marks']; ?>">
  </p>
  <p>
   Exam Type :&nbsp&nbsp<input type="text" name="test_type" id="test_type" size=50 style="background-color:#C0C0C0;" readonly="readonly"value="<?PHP echo $_REQUEST['test_type']; ?>" >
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
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_exam.php" onSubmit="return validateForm();">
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
  <td>Subject : <select name="course_code" id="course_code" onchange="change_course()">
                <option value="Select...">Select...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT DISTINCT(tbl_specialization_wise_courses.course_code),tbl_courses.course_name 
			                FROM tbl_specialization_wise_courses 
							INNER JOIN tbl_courses ON tbl_specialization_wise_courses.course_code=tbl_courses.course_code 
							ORDER BY tbl_courses.course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  </p>
  
   <p>
   <td>Division/Specialization : 
   <select id="division_code" name="division_code">
   <option>Select</option>
   </select>
   </td>
    </p>  
	
	<p>
   Exam Name :<input type="text" name="test_code" id="test_code" size=50 required="required">
  </p>
  <p>
   Maximum Marks :<input type="number" name="max_marks" id="max_marks" min="0" step="0.01" required="required">
  </p>
  <p>
   <td>Exam type : <select name="test_type" id="test_type" >
               <option value="">Select</option>
               <option value="Tutorial">Tutorial</option>
               <option value="Mid Term Exam">Mid Term Exam</option>
               <option value="DU">DU</option>
               <option value="Evaluation 1">Evaluation 1</option>
               <option value="Evaluation 2">Evaluation 2</option>
			   </select></td>
  </p>
  <p>
   <input type="submit" name="submit" id="submit" value="Add Exam">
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
$test_code = $_POST['test_code'];
$max_marks = $_POST['max_marks'];
$test_type = $_POST['test_type'];
}
$result = mysqli_query($conn,"SELECT * FROM tbl_exams ORDER BY year_code ASC, division_code ASC, course_code ASC, test_code ASC");
echo "<table border='2'>";
echo "<th style='width:70px'>Year Code</th><th>Div. or Spln</th><th>Course code</th><th>Course name</th>
      <th>Exam</th><th>Max Marks</th><th>Exam Type</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $year_code =$row[0];
   $division_code =$row[1];
   $course_code =$row[2];
   $test_code =$row[3];
   $max_marks =$row[4];
   $test_type = $row[5];
   $name_result=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
   $name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
   $course_name=$name_row[0];
   echo "<td align='center'>".$year_code."</td>";
   echo "<td align='center'>".$division_code."</td>";
   echo "<td align='center'>".$course_code."</td>";
   echo "<td align='left'>".$course_name."</td>";
   echo "<td align='center'>".$test_code."</td>";
   echo "<td align='center'>".number_format((float)$max_marks, 2, '.', '')."</td>";
   echo "<td align='center'>".$test_type."</td>";
   echo "<td style='width:15px'><a href='manage_exams.php?action=delete&year_code=$year_code&division_code=$division_code
                             &course_code=$course_code&test_code=$test_code&max_marks=$max_marks&test_type=$test_type'>delete</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>