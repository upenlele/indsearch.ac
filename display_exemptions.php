<html>
<title>Students' Exemptions List</title>
<h1>Students' Exemptions List</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
require_once('conn.php');
$query = mysqli_query($conn,"SELECT prn_no FROM tbl_student_attendance WHERE attendance_status='E' GROUP BY prn_no");
$sr_no = 0;
while($row=mysqli_fetch_array($query,MYSQLI_NUM))
{
	$prn_no=$row[0];
	$name_query=mysqli_query($conn,"SELECT student_name,specialization FROM tbl_students WHERE prn_no='$prn_no'");
	$name_row=mysqli_fetch_array($name_query,MYSQLI_NUM);
	$student_name=$name_row[0];
	$division_code=$name_row[1];
    echo "</br>";
    echo "PRN No. :".$prn_no."&nbsp&nbsp&nbsp".$student_name."&nbsp&nbsp&nbsp(".$division_code.")"."</br>";
    echo "<table border='2'>"; 
    echo "<th>Subject code</th><th>Subject Name</th><th>Exemption date</th><th>From time</th><th>To time</th>";
	$result = mysqli_query($conn,"SELECT course_code,session_date,from_time,to_time FROM tbl_student_attendance 
	           WHERE prn_no='$prn_no' AND attendance_status='E' ORDER BY course_code");
    while($row=mysqli_fetch_array($result,MYSQLI_NUM))
    { echo "<tr>";
      $course_code=$row[0];
      $session_date=$row[1];
      $from_time=$row[2];
      $to_time=$row[3];
	  $course_query=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
	  $course_row=mysqli_fetch_array($course_query,MYSQLI_NUM);
	  $course_name=$course_row[0];
      echo "<td align='center' style='width:40px'>".$course_code."</td>";
      echo "<td align='left' style='width:300px'>".$course_name."</td>";
      echo "<td align='center' style='width:60px'>".$session_date."</td>";   
      echo "<td align='center' style='width:50px'>".$from_time."</td>";   
      echo "<td align='center' style='width:50px'>".$to_time."</td>";   
 	}
    echo "</table>";
    echo "</br>";
}
?>

</body>
</html>