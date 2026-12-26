<!DOCTYPE html>
<html>
<title>Add Exam for a student</title>
<h1>Add Exam for a student</h1>

<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>

<script type="text/javascript">

function change_course()
{
	document.getElementById("test_code").innerHTML="";
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getExamsByCourse.php?course_code="+document.getElementById("course_code").value,false);
	xmlhttp.send(null);
	document.getElementById("test_code").innerHTML=xmlhttp.responseText;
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

<form id="form1" name="form1" method="post" enctype="multipart/form-data" >
  <p>
  
  <td>Student : <select name="prn_no" id="prn_no">
              <option value="">Select Student ...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students WHERE student_status='Registered' ORDER BY student_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>

  </p>
  <p>
  <td>Select Subject : <select name="course_code" id="course_code" onchange="change_course()">
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_courses ORDER BY course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo ($row[0]." - ".$row[1]);?></option>
            <?php endwhile;?>
         </select></td>
   
   <p>
   <td>Exam : 
    <select id="test_code" name="test_code" >
   <option>Select</option>
   </select>
   </td>
    

  <p>
   <input type="submit" name="submit" id="submit" value="Add Exam for student">
  </p>
</form>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$prn_no = $_POST['prn_no'];
$course_code = $_POST['course_code'];
$test_code = $_POST['test_code'];
$div_result = mysqli_query($conn,"SELECT year_code,division_code,test_type FROM tbl_exams 
                            WHERE course_code='$course_code' AND test_code='$test_code'");
$record = mysqli_fetch_array($div_result,MYSQLI_NUM);
$year_code=$record[0];
$division_code=$record[1];
$test_type=$record[2];
$marks_obtained=0;

$result = mysqli_query($conn,"INSERT INTO tbl_students_marks (prn_no,year_code,division_code,course_code,
                              test_code,marks_obtained,test_type) VALUES ('$prn_no','$year_code','$division_code',
							  '$course_code','$test_code','$marks_obtained','$test_type')");
if($result){
	echo "Record added successfully.";
	$qry = mysqli_query($conn,"select * from tbl_students_marks where prn_no='$prn_no' and
	                     course_code='$course_code' AND test_code='$test_code'");
	$rec = mysqli_fetch_array($qry,MYSQLI_NUM);
	echo "<BR>**************<BR>";
	echo "PRN No. : ".$rec[0]."<BR>";
	echo "Year code : ".$rec[1]."<BR>";
	echo "Division code : ".$rec[2]."<BR>";
	echo "Course code : ".$rec[3]."<BR>";
	echo "Exam code : ".$rec[4]."<BR>";
	echo "Marks obtained : ".$rec[5]."<BR>";
	echo "Test type : ".$rec[6]."<BR>";
	echo "**************";
   }
}
?>

</body>
</html>