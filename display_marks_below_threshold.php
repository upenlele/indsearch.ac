<html>
<title>Display Students below threshold Marks</title>
<h1>Display Students below threshold Marks</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<form id="form1" name="form1" method="post" >
   <tr>
   <p> </p>
   <td>Threshold Marks : <input type="number" name="threshold_level" id="threshold_level" size=3 value=10></td> 
   <p> </p>
   <td><input type="submit" name="submit" id="submit" value="Show students list"></td>
   </tr>
</form>

<?php
if(isset($_POST['submit']))
{
$threshold_level=$_POST['threshold_level'];
require_once('conn.php');

echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "List of students below threshold Marks : ".$threshold_level."</br>";
echo "         "."</br>";

$result=mysqli_query($conn,"SELECT prn_no,course_code,SUM(marks_obtained) FROM tbl_students_marks 
                    GROUP BY prn_no,course_code ORDER BY prn_no ASC, course_code ASC");

echo "<table border='2'>";
echo "<th style='width:70px'>PRN</th><th>Student Name</th><th>Subject Code</th><th>Subject Name</th><th>Total Marks</th><th>Mobile</th><th>Email</th>";

while($prn_row=mysqli_fetch_array($result,MYSQLI_NUM))
{
    $prn_no=$prn_row[0];
	$course_code=$prn_row[1];
	$marks_obtained=$prn_row[2];
	$name_result = mysqli_query($conn,"SELECT student_name,mobile,email FROM tbl_students WHERE prn_no='$prn_no'");
   	$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
	$student_name=$name_row[0];
	$mobile_no=$name_row[1];
	$email_id=$name_row[2];
	$course_result = mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
   	$course_row=mysqli_fetch_array($course_result,MYSQLI_NUM);
	$course_name=$course_row[0];
	
		if ($marks_obtained<=$threshold_level) {
            echo "<tr>";
            echo "<td align='center'>$prn_no</td>";
            echo "<td align='left'>$student_name</td>";
            echo "<td align='center'>$course_code</td>";
            echo "<td align='left'>$course_name</td>";
            echo "<td align='center'>$marks_obtained</td>";
            echo "<td align='center'>$mobile_no</td>";
            echo "<td align='center'>$email_id</td>";
		echo "</tr>";
		}
	}
echo "</table>";
}
?>

</body>
</html>