<html>
<title>Display Students below threshold Attendance - Consolidated</title>
<h1>Display Students below threshold Attendance - Consolidated</h1>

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
    Admission year : <select name="admission_year" id="admission_year"> 
	                 <option value="">Select...</option>
	                 <option value="2017">2017</option>
	                 <option value="2018">2018</option>
	                 <option value="2019">2019</option>
	                 <option value="2020">2020</option>
	                 <option value="2021">2021</option>
	                 <option value="2022">2022</option>
	                 <option value="2023">2023</option>
	                 <option value="2024">2024</option>
	                 <option value="2025">2025</option>
					 </select>
   <p> </p>
   <p> </p>
    Threshold level : <input type="number" name="threshold_level" id="threshold_level" size=3 value=20>% 
   <p> </p>
   <td><input type="submit" name="submit" id="submit" value="Show students list"></td>
   </tr>
</form>

<?php
if(isset($_POST['submit']))
{
$threshold_level=$_POST['threshold_level'];
$admission_year=$_POST['admission_year'];
$sr_no=0;
require_once('conn.php');

echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "List of students below threshold attendance level : ".$threshold_level."%"."</br>";
echo "         "."</br>";

$result=mysqli_query($conn,"SELECT prn_no FROM tbl_students WHERE admission_year='$admission_year' AND student_status='REGISTERED' ORDER BY prn_no");

echo "<table border='2'>";
echo "<th>Sr.No.</th><th style='width:70px'>PRN</th><th>Student Name</th><th>Attendance %</th><th>Mobile</th><th>Email</th>";

while($prn_row=mysqli_fetch_array($result,MYSQLI_NUM))
{
    $prn_no=$prn_row[0];
	$name_result = mysqli_query($conn,"SELECT student_name,mobile,email FROM tbl_students WHERE prn_no='$prn_no'");
   	$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
	$student_name=$name_row[0];
	$mobile_no=$name_row[1];
	$email_id=$name_row[2];
	
	$atnd_count=mysqli_query($conn,"SELECT COUNT(attendance_status) FROM tbl_student_attendance 
                 WHERE attendance_status!='A' AND prn_no='$prn_no'");
	$atnd_row=mysqli_fetch_array($atnd_count,MYSQLI_NUM);
	$prn_present_count=$atnd_row[0];

    $atnd_percent=0;
	$session_result=mysqli_query($conn,"SELECT COUNT(attendance_status) FROM tbl_student_attendance 
                 WHERE prn_no='$prn_no'");
	$sessions_row=mysqli_fetch_array($session_result,MYSQLI_NUM);
	$total_sessions=$sessions_row[0];

	if ($total_sessions>0) {
		$atnd_percent=number_format((($prn_present_count*100)/$total_sessions),2);
	} else {
		$atnd_percent=0;
	}
		if ($atnd_percent<$threshold_level) {
            echo "<tr>";
			$sr_no=$sr_no+1;
            echo "<td align='center'>$sr_no</td>";
            echo "<td align='center'>$prn_no</td>";
            echo "<td align='left'>$student_name</td>";
            echo "<td align='center'>$atnd_percent</td>";
            echo "<td align='center'>$mobile_no</td>";
            echo "<td align='left'>$email_id</td>";
		echo "</tr>";
		}
	}
echo "</table>";
}
?>

</body>
</html>