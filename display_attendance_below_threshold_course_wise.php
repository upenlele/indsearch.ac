<html>
<title>Display Students below threshold Attendance</title>
<h1>Display Students below threshold Attendance</h1>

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
   <td>Threshold level : <input type="number" name="threshold_level" id="threshold_level" size=3 value=20>%</td> 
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
echo "List of students below threshold attendance level : ".$threshold_level."%"."</br>";
echo "         "."</br>";

$atnd_count=mysqli_query($conn,"SELECT prn_no,division_code,course_code,COUNT(attendance_status) FROM tbl_student_attendance 
                 WHERE attendance_status!='A' GROUP BY prn_no,course_code ORDER BY prn_no ASC, course_code ASC");

$atnd_percent=0;
				 
echo "<table border='2'>";

echo "<th style='width:70px'>PRN</th><th>Student Name</th><th>Course code</th><th>Attendance %</th>";

while($prn_present_count=mysqli_fetch_array($atnd_count,MYSQLI_NUM))
{
    echo "<tr>";
    $prn_no=$prn_present_count[0];
    $division_code=$prn_present_count[1];
    $course_code=$prn_present_count[2];
	$present_count=$prn_present_count[3];
	
	$name_result = mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
	$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
	$student_name=$name_row[0];
	
    $sessions_result=mysqli_query($conn,"SELECT COUNT(session_date) FROM tbl_student_attendance WHERE division_code='$division_code'
	                   AND course_code='$course_code'");
	$sessions_row=mysqli_fetch_array($sessions_result,MYSQLI_NUM);
	$total_sessions=$sessions_row[0];
	if ($total_sessions>0) {
		$atnd_percent=number_format((($present_count*100)/$total_sessions),2);
		if ($atnd_percent<$threshold_level) {
            echo "<td align='center'>$prn_no</td>";
            echo "<td align='center'>$student_name</td>";
            echo "<td align='center'>$course_code</td>";
            echo "<td align='center'>$atnd_percent</td>";
		}
	}
	echo "</tr>";
}
echo "</table>";
}
?>

</body>
</html>