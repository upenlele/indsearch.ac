<html>
<title>Display Individual Attendance</title>
<h1>Display Individual Attendance</h1>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RDBVCCPFVB"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RDBVCCPFVB');
</script>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
session_start();
	// Check if user is inactive for more than 15 minutes. In that case log him out.
	if(isset($_SESSION["name"])){
		if((time()-$_SESSION['last_login_timestamp'])>900){
			header("location:user_logout.php");
		} else{
			$_SESSION['last_login_timestamp']=time();
		}
	}else{
		header("location:user_logout.php");
	}

$prn_no="";
$role= $_SESSION['role'];
if ($role=='student' OR $role=='placement_officer')
{
  $prn_no= $_SESSION['un'];
}
?>
<form id="form1" name="form1" method="post" >
   <tr>
   <p> </p>
   <?php
  if ($role=='student' OR $role=='placement_officer') { ?>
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

   <td><input type="submit" name="next" id="next" value="Show attendance"></td>
   </tr>
</form>

<?php
if(isset($_POST['next']))
{
$prn_no=$_POST['prn_no'];
require_once('conn.php');

$course_result=mysqli_query($conn,"SELECT DISTINCT course_code FROM tbl_student_attendance WHERE prn_no='$prn_no'  
                  GROUP BY course_code ORDER BY course_code ASC");

$name_result = mysqli_query($conn,"SELECT student_name,division,specialization FROM tbl_students WHERE prn_no='$prn_no'");
$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
$student_name = $name_row[0];
$division_code = $name_row[1];
$specialization = $name_row[2];

echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "PRN:     ".$prn_no."</br>";
echo "Student name:     ".$student_name."</br>";
if ($division_code!="NA"){
echo "Division:     ".$division_code."</br>";
} else {
echo "Specialization:     ".$specialization."</br>";
}
				  
while ($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM))
{
	 $course_code=$course_row[0];
	 $name_result=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
	 $name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
	 $course_name=$name_row[0];
				  
$dates_result = mysqli_query($conn,"SELECT session_date,from_time FROM tbl_student_attendance WHERE prn_no='$prn_no'  
                 AND course_code='$course_code' GROUP BY session_date,from_time ORDER BY session_date ASC");
				 
$attendance_count = mysqli_query($conn,"SELECT COUNT(attendance_status) FROM tbl_student_attendance WHERE prn_no='$prn_no' 
                         AND course_code='$course_code' AND attendance_status='P' 
						 GROUP BY session_date,from_time ORDER BY session_date ASC,from_time ASC");
$day_count[0]=0;
$j=0;

while($daily_present_count=mysqli_fetch_array($attendance_count,MYSQLI_NUM))
{
	$day_count[$j]=$daily_present_count[0];
	$j = $j + 1;
}
				 
$prn_result = mysqli_query($conn,"SELECT prn_no FROM tbl_student_attendance WHERE prn_no='$prn_no' 
                 AND course_code='$course_code' GROUP BY prn_no ORDER BY prn_no ASC");
				 

echo "<table border='2'>";

$date_count=2;
$lecture_date[$date_count]="2018-01-01";
$attendance_array[0][0]="Course code";
$attendance_array[0][1]="Course Name";
echo "<td align='center'>{$attendance_array[0][0]}</td>";
echo "<td align='center'>{$attendance_array[0][1]}</td>";

$dummy="";
$dummy1="Lecture time ==>";

while($row=mysqli_fetch_array($dates_result,MYSQLI_NUM))
{ 
    $lecture_date[$date_count]=$row[0];
    $attendance_array[0][$date_count]=$row[0];
    echo "<td>{$attendance_array[0][$date_count]}</td>";
	$date_count = $date_count + 1;
}

echo "<tr>";
    echo "<td>$dummy</td>";
    echo "<td align='right'>$dummy1</td>";
$time_result = mysqli_query($conn,"SELECT session_date,from_time FROM tbl_student_attendance WHERE prn_no='$prn_no'  
                 AND course_code='$course_code' GROUP BY session_date,from_time ORDER BY session_date ASC");
while($trow=mysqli_fetch_array($time_result,MYSQLI_NUM))
{ 
 	echo "<td align='center'>$trow[1]</td>";
	
}
    echo "<td>Present Count</td>";
    echo "<td>Absent Count</td>";
	echo "<td>Atnd Percent</td>";

$i = 1;
$present_days=0;
$absent_days=0;
$attendance_percentage=0.0;
$tot_present_count=0;
$tot_absent_count=0;
$tot_count=0;
$tot_attendance_percentage=0;

while ($prn_row=mysqli_fetch_array($prn_result,MYSQLI_NUM))
  { 	echo "<tr>";
	$attendance_array[$i][0] = $prn_row[0];
	$prn_no = $prn_row[0];
	echo "<td align='center'>$course_code</td>";
   	echo "<td>$course_name</td>";
	$attendance_query=mysqli_query($conn,"SELECT attendance_status FROM tbl_student_attendance WHERE course_code='$course_code' 
	                        AND prn_no='$prn_no' ORDER BY session_date ASC");
	$j=2;
	while ($attendance_row = mysqli_fetch_array($attendance_query,MYSQLI_NUM))
	{
	    $attendance_array[$i][$j]=$attendance_row[0];
	    $attendance_status=$attendance_row[0];
        echo "<td align='center'>$attendance_status</td>";
		if ($attendance_status!=="A") {
			$present_days = $present_days + 1;
			$tot_present_count = $tot_present_count + 1;
		} else {
			$absent_days = $absent_days + 1;
			$tot_absent_count = $tot_absent_count + 1;		
		}
		$j = $j + 1;
	}
	$atnd=($present_days*100)/($present_days + $absent_days);
	$attendance_percentage = number_format($atnd,2);
	echo "<td align='center'>$present_days</td>";
	echo "<td align='center'>$absent_days</td>";
	echo "<td align='center'>$attendance_percentage</td>";	
    $present_days=0;
    $absent_days=0;
    $student_attendance_percentage=0.0;
	$i = $i + 1;
    echo "</tr>";
	}
echo "         "."</br>";
echo "         "."</br>";
	
 }
echo "</table>";
}

?>

</body>
</html>