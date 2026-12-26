<html>
<title>Post Exam Results</title>
<h1>Post Exam Results</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
error_reporting(0);
$year_code=$_POST['year_code'];
$division_code=$_POST['division_code'];
$course_code=$_POST['course_code'];
$test_code=$_POST['test_code'];
// Get course name
$course_result=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
$course_row=mysqli_fetch_array($course_result,MYSQLI_NUM);
$course_name=$course_row[0];
?>

<?php
if($_REQUEST['action']=='update')
{ ?>
<form id="form1" name="form1" method="post" >
   <tr>
   <p> </p>
   <td>Year code : <input type="text" name="year_code" id="year_code" readonly="readonly" value="<?PHP echo $_REQUEST['year_code']; ?>" ></td>
   <p> </p>
   <td>Division/Splzn : <input type="text" name="division_code" id="division_code" readonly="readonly" value="<?PHP echo $_REQUEST['division_code']; ?>" ></td>
   <p> </p>
   <td>Subject code : <input type="text" name="course_code" id="course_code" readonly="readonly" value="<?PHP echo $_REQUEST['course_code']; ?>" ></td>
   <p> </p>
   <td>Exam code : <input type="text" name="test_code" id="test_code" readonly="readonly" value="<?PHP echo $_REQUEST['test_code']; ?>" ></td>
   <p> </p>
   <td>PRN No. : <input type="text" name="prn_no" id="prn_no" readonly="readonly" value="<?PHP echo $_REQUEST['prn_no']; ?>" ></td>
   <p> </p>
   <td>Marks   : <input type="number" name="marks_obtained" id="marks_obtained" value="<?PHP echo $_REQUEST['marks_obtained']; ?>" step="0.01" ></td>
   <p> </p>
   <td><input type="submit" name="submit" id="submit" value="Post Results"></td>
   </tr>
</form>
<?php
} ?>

<?php
if(isset($_POST['submit']))
{
$prn_no=$_POST['prn_no'];
$year_code=$_POST['year_code'];
$division_code=$_POST['division_code'];
$course_code=$_POST['course_code'];
$test_code=$_POST['test_code'];
$marks_obtained=$_POST['marks_obtained'];
require_once('conn.php');

// Now fetch student record and update it.
$query_result=mysqli_query($conn,"UPDATE tbl_students_marks SET marks_obtained='$marks_obtained' WHERE prn_no='$prn_no' 
              AND year_code='$year_code' AND division_code='$division_code' AND course_code='$course_code' AND test_code='$test_code'");
//Display message
   if ($query_result)
    {
	echo "Record updated Successfully";
    } else {
	echo "Operation failed";
	echo mysqli_error($conn);
    }
}
?>

<?php			 
require_once('conn.php');
// Get course name
$course_result=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
$course_row=mysqli_fetch_array($course_result,MYSQLI_NUM);
$course_name=$course_row[0];
echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "Year code       : ".$year_code."</br>";
echo "Divn/Specialzn. : ".$division_code."</br>";
echo "Subject         : ".$course_code." - ".$course_name."</br>";  
echo "Exam code       : ".$test_code."</br>";
echo "         "."</br>";

$dummy="";
echo "<table border='2'>";
echo "<tr>";
	echo "<td align='center'>"."PRN No"."</td>";
	echo "<td align='left'>"."Student Name"."</td>";
	echo "<td align='center'>"."Marks"."</td>";

$student_result=mysqli_query($conn,"SELECT * FROM tbl_students_marks WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_code='$test_code' ORDER BY prn_no ASC");
while($result_row=mysqli_fetch_array($student_result,MYSQLI_NUM))
{
    echo "<tr>";
	$prn_no=$result_row[0];
	$year_code=$result_row[1];
	$division_code=$result_row[2];
	$course_code=$result_row[3];
	$test_code=$result_row[4];
	$marks_obtained=$result_row[5];

    $name_result = mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");	
	$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
	$student_name=$name_row[0];
	echo "<td align='center'>".$prn_no."</td>";
	echo "<td align='left'>".$student_name."</td>";
	echo "<td align='center'>".$marks_obtained."</td>";
	echo "<td style='width:15px'><a href='post_exam_results.php?action=update&prn_no=$prn_no&year_code=$year_code
	               &division_code=$division_code&course_code=$course_code&test_code=$test_code&marks_obtained=$marks_obtained'>update</a></td>";
	echo "</tr>";
}
echo "</table>";

?>

</body>
</html>