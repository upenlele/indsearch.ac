<html>
<title>Daily Lectures Report</title>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-43LFLPHKYM');
</script>

<h1>Daily Lectures Report</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<form action="" method="post" >
    <p>
     Lecture date :<input type="date" name="session_date" id="session_date">
   </p>
    <p> 
       <input type="submit" name="submit" value="Show Daily Lectures Report">
   </p>
</form>


<?php
if(isset($_POST['submit']))
{
session_start();
$original_prog_name=$_SESSION['prog_name'];
$session_date= $_POST['session_date'];
$day_of_the_week=date('l',strtotime($session_date));    // small L indicates the day of the week
$programs=array("MBA","BMS","MMS");
require_once('conn.php');
require_once('conn_common.php');
for($x=0;$x<3;$x++)
	{
		$_SESSION['prog_name']=$programs[$x];
		$prog_name=$_SESSION['prog_name'];

		  if ($prog_name=="MBA") 
		  {
			mysqli_select_db($conn, "indsearch_mba");
		  } 
		  else if ($prog_name=='BMS')
		  {
			mysqli_select_db($conn, "indsearch_bms");
		  }	
		  else 
		  {
			mysqli_select_db($conn, "indsearch_mms");
		  }
// Read the timetable for the day of the week
        
        $tt_query=mysqli_query($conn_common,"SELECT * FROM time_tables WHERE substring(year_code,1,3)='$prog_name'
		                        AND week_day='$day_of_the_week'
		                        ORDER BY SESSION_TIME ASC, faculty_initials ASC, course_code ASC");
		echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
		echo "         "."</br>";
		echo "Program Name :".$prog_name."</br>";
		echo "Report date :".$day_of_the_week.", ".date('d-M-Y',strtotime($session_date))."<br><br>";
		$sr_no=0;
		echo "<table border='2'>"; 
		echo "<th>Sr.No.</th><th>Faculty</th><th>Subject</th><th>Year code</th><th>From</th><th>To</th><th>Atnd students</th><th>Topics covered</th>";

		while ($tt_row=mysqli_fetch_array($tt_query,MYSQLI_NUM)) {
			$year_code=$tt_row[0];
			$week_day=$tt_row[1];
			$session_time=$tt_row[2];
			$course_short_form=$tt_row[3];
			$faculty_initials=substr($tt_row[4],0,3);
			// initialize lecture record fields
			$from_time="";
			$to_time="";
			$attended_students="";
			$topics_covered="";
			$course_name="";
		
			echo "<tr>";

    	    $lecture_query = mysqli_query($conn,"SELECT * FROM tbl_lectures WHERE session_date='$session_date' AND
			                 faculty_initials LIKE '%$faculty_initials%' AND year_code='$year_code' AND from_time='$session_time'");
							 

				if (mysqli_num_rows($lecture_query) != 0) {
					$row=mysqli_fetch_array($lecture_query,MYSQLI_NUM);
				   $faculty_initials=$row[3];
				   $year_code=$row[0];
				   $course_code=$row[4];
				   $session_no=$row[5];
				   $week_no=$row[6];
				   $session_date=$row[7];
				   $from_time=$row[8];
				   $to_time=$row[9];
				   $session_hours=$row[10];
				   $topics_covered=$row[11];
				   $registered_students=$row[12];
				   $attended_students= $row[13];
				   $attendance=number_format(($row[14]*100),2);
				   $remarks = $row[15];
				   $course_query = mysqli_query($conn,"SELECT * FROM tbl_courses  WHERE  course_code='$course_code'");
				   $course_row=mysqli_fetch_array($course_query,MYSQLI_NUM);
				   $course_name=$course_row[1];

				}
				   $faculty_query = mysqli_query($conn_common,"SELECT * FROM tbl_employees WHERE emp_initials='$faculty_initials'");
				   $faculty_row=mysqli_fetch_array($faculty_query,MYSQLI_NUM);
				   $faculty_name=$faculty_row[3]; 

				   $sr_no=$sr_no+1;
				
				   echo "<td align='center' style='width:20px'>".$sr_no."</td>";
				   echo "<td align='left'>".$faculty_name."</td>";
				   echo "<td align='left'>".$course_short_form."</td>";
				   echo "<td align='left'>".$year_code."</td>";
				   echo "<td align='center'>".$from_time."</td>";   
				   echo "<td align='center'>".$to_time."</td>";   
				   echo "<td align='center'>".$attended_students."</td>";   
				   echo "<td align='left' style='width:300px'>".$topics_covered."</td>";   
			echo "</tr>";
			}
		echo "</table>"."<BR>";
	}
	$_SESSION['prog_name']=$original_prog_name;
}
?>

</body>
</html>
