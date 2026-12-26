<html>
<title>Display Students Attendance</title>
<h1>Display Students Attendance</h1>
<head>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-43LFLPHKYM');
</script>

<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>

<body>
<?PHP 
session_start();
$prog_name=$_SESSION['prog_name'];
$todays_date=date('Y-m-d');
$previous_date=date('Y-m-d',strtotime("-6 months"));
$mandatory_atnd_percentage=75.00;
?>

<script type="text/javascript">

function change_year()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getCoursesByYear.php?year_code="+document.getElementById("year_code").value,false);
	xmlhttp.send(null);
	document.getElementById("course_code").innerHTML=xmlhttp.responseText;
}

function change_course()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getDivisionByCourse.php?course_code="+document.getElementById("course_code").value,false);
	xmlhttp.send(null);
	document.getElementById("division_code").innerHTML=xmlhttp.responseText;
}
	
</script>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<form id="form1" name="form1" method="post" >
   <tr>
    <p>
   <td>Year code : <select name="year_code" id="year_code" onchange="change_year()">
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
   <td>Subject : 
   <select id="course_code" name="course_code" onchange="change_course()">
   <option>Select</option>
   </select>
   </td>
    </p>

   <p>
   <td>Division/Specialization: <select id="division_code" name="division_code"> 
   <option>Select</option>
   </select>
   </td>
    </p>

   <p>
      From date : <input type="date" name="from_date" id="from_date" value="<?PHP echo $previous_date; ?>"> Leave default selection if you wish to view all records
   </p>

   <p>
      To date : <input type="date" name="to_date" id="to_date" value="<?PHP echo $todays_date; ?>"> Leave default selection if you wish to view all records
   </p>

   <p>
      Mandatory attendance percentage : <input type="text" name="mandatory_atnd_percentage" id="mandatory_atnd_percentage" size="3"                                  value="<?PHP echo $mandatory_atnd_percentage; ?>"> Change if required, else leave default value
   </p>
   
   <td><input type="submit" name="next" id="next" value="Show attendance"></td>
   </tr>
</form>

<?php
if(isset($_POST['next']))
{
$year_code=$_POST['year_code'];
$division_code=$_POST['division_code'];
$course_code=$_POST['course_code'];
$from_date=$_POST['from_date'];
$to_date=$_POST['to_date'];
$mandatory_atnd_percentage=$_POST['mandatory_atnd_percentage'];

require_once('conn.php');
$dates_result = mysqli_query($conn,"SELECT session_date,from_time FROM tbl_lectures WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND session_date>='$from_date' AND session_date<='$to_date' 
                 ORDER BY session_date ASC, from_time ASC");
		 
$prn_result = mysqli_query($conn,"SELECT prn_no FROM tbl_students_courses WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' ORDER BY prn_no ASC");
				 
$name_result = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students ORDER BY prn_no ASC");

$result_list = mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
$course_name_row = mysqli_fetch_array($result_list,MYSQLI_NUM);
$course_name = $course_name_row[0];


echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "Year:     ".$year_code."</br>";
echo "Subject:     ".$course_code."  ".$course_name."</br>";
echo "Divn/Specialzn. : ".$division_code."</br>";
echo "         "."</br>";

echo "<table border='2'>";

$date_count=2;
$lecture_date[$date_count]="2018-01-01";
$lecture_time[$date_count]="09:00";
$attendance_array[0][0]="PRN";
$attendance_array[0][1]="Student Name/Lecture Date";
echo "<td align='center'>{$attendance_array[0][0]}</td>";
echo "<td align='center'>{$attendance_array[0][1]}</td>";

$dummy="";
$dummy1="Lecture time ==>";
$dummy2="Faculty initials ==>";

while($row=mysqli_fetch_array($dates_result,MYSQLI_NUM))
{ 
    $lecture_date[$date_count]=$row[0];
    $attendance_array[0][$date_count]=$row[0];
    echo "<td>".date('d-M-Y',strtotime($row[0]))."</td>"; 
	$date_count = $date_count + 1;
	
}
	
echo "<tr>";
    echo "<td>$dummy</td>";
    echo "<td align='right'>$dummy1</td>";
$time_result = mysqli_query($conn,"SELECT from_time FROM tbl_student_attendance WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND session_date>='$from_date' AND session_date<='$to_date'
                 GROUP BY session_date,from_time ORDER BY session_date ASC, from_time ASC");
while($trow=mysqli_fetch_array($time_result,MYSQLI_NUM))
{ 
 	echo "<td align='center'>$trow[0]</td>";
	
}

echo "</tr>";

echo "<tr>";
    echo "<td>$dummy</td>";
    echo "<td align='right'>$dummy2</td>";
$faculty_result = mysqli_query($conn,"SELECT faculty_initials,session_date,from_time FROM tbl_student_attendance WHERE year_code='$year_code' AND 
                 division_code='$division_code' AND course_code='$course_code' AND session_date>='$from_date' AND session_date<='$to_date'
                 GROUP BY faculty_initials,session_date,from_time ORDER BY session_date ASC, from_time ASC");
while($frow=mysqli_fetch_array($faculty_result,MYSQLI_NUM))
{ 
 	echo "<td align='center'>$frow[0]</td>";
	
}

    echo "<td align='center'>Present Count</td>";
    echo "<td align='center'>Absent Count</td>";
	echo "<td align='center'>Atnd Percent</td>";
	echo "<td align='center'>Additional sessions required to reach mandatory attendance of $mandatory_atnd_percentage %</td>";

echo "</tr>";


$i = 2;
$present_days=0;
$absent_days=0;
$attendance_percentage=0.0;
$additional_sessions=0;
$tot_present_count=0;
$tot_absent_count=0;
$tot_count=0;
$tot_attendance_percentage=0;

while ($prn_row=mysqli_fetch_array($prn_result,MYSQLI_NUM))
  { 	echo "<tr>";
	$attendance_array[$i][0] = $prn_row[0];
	$prn_no = $prn_row[0];
	echo "<td align='center'>$prn_row[0]</td>";
    $name_result = mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
	$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
    $student_name = $name_row[0];
   	echo "<td>$student_name</td>";
	$attendance_query=mysqli_query($conn,"SELECT attendance_status,session_date,from_time FROM tbl_student_attendance WHERE course_code='$course_code' 
	                        AND prn_no='$prn_no' AND session_date>='$from_date' AND session_date<='$to_date'
                            ORDER BY session_date ASC, from_time ASC");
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
	$total_days=$present_days + $absent_days;
	if ($total_days>0)
	{
	$atnd=($present_days*100)/($present_days + $absent_days);
	} else {
	$atnd=0;
	}
	$attendance_percentage = number_format($atnd,2);
    // Calculate additional sessions required for reaching mandatory attendance percentage
    $additional_sessions = ($mandatory_atnd_percentage*$total_days-100*$present_days)/(100-$mandatory_atnd_percentage);
    $additional_sessions = round($additional_sessions,0);
    if ($additional_sessions<=0) {
      $additional_sessions="None";
    }	
	echo "<td align='center'>$present_days</td>";
	echo "<td align='center'>$absent_days</td>";
	echo "<td align='center'>$attendance_percentage</td>";
	echo "<td align='center'>$additional_sessions</td>";
    $present_days=0;
    $absent_days=0;
    $student_attendance_percentage=0.0;
    $additional_sessions=0;
	$i = $i + 1;
    echo "</tr>";
	}

	$j=0;
    echo "<tr>";
	echo "<td align='center'>$dummy</td>";
	echo "<td align='left'>Daily present counts and summary</td>";
	$tot_count = $tot_present_count + $tot_absent_count;
	if($tot_count>0)
	{
	  $atnd=($tot_present_count*100)/($tot_count);
	}else{
	  $atnd=0;
	}
	$tot_attendance_percentage = number_format((float)$atnd,2);

    $dates_list = mysqli_query($conn,"SELECT session_date,from_time FROM tbl_student_attendance WHERE year_code='$year_code' 
                         AND division_code='$division_code' AND course_code='$course_code' AND session_date>='$from_date' AND session_date<='$to_date'
						 GROUP BY session_date,from_time ORDER BY session_date ASC,from_time ASC");
     while($session_row=mysqli_fetch_array($dates_list,MYSQLI_NUM))
     {
         $s_date=$session_row[0];
	     $s_time=$session_row[1];
	     $present_result=mysqli_query($conn,"SELECT COUNT(attendance_status) FROM tbl_student_attendance WHERE year_code='$year_code' 
                         AND division_code='$division_code' AND course_code='$course_code' AND session_date='$s_date' 
						 AND attendance_status!='A' AND from_time='$s_time'");
		 $present_row=mysqli_fetch_array($present_result,MYSQLI_NUM);
		 $daily_present_count=$present_row[0];
		 echo "<td align='center'>$daily_present_count</td>";
     }
	 
	echo "<td align='center'>$tot_present_count</td>";
	echo "<td align='center'>$tot_absent_count</td>";
	echo "<td align='center'>$tot_attendance_percentage</td>";
    echo "</tr>";

}
echo "</table>";


?>

</body>
</html>
