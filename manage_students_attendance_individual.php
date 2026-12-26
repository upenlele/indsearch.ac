<html>

<title>Update Students Attendance</title>
<h1>Update Students Attendance</h1>

<body>
<?php
session_start();
$faculty_initials=$_SESSION['un'];
$role=$_SESSION['role'];
?>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" >
  <p>
  Faculty initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="faculty_initials" id="faculty_initials" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['faculty_initials']; ?>" >
  </p>
   <p>
  Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_code" id="year_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['year_code']; ?>" >
  </p>
   <p>
  Course Code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_code" id="course_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['course_code']; ?>" >
  </p>
  <p>
  Division/Specialization&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division_code" id="division_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['division_code']; ?>" >
  </p>
  <p>
  Lecture Date (dd-mm-yyyy)&nbsp&nbsp&nbsp&nbsp: <input type="date" name="session_date" id="session_date" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['session_date']; ?>" >
  </p>
  <p>
  From (hh:mm)&nbsp&nbsp&nbsp&nbsp: <input type="time" name="from_time" id="from_time" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['from_time']; ?>" >
  </p>
  <p>
  To (hh:mm)&nbsp&nbsp&nbsp&nbsp: <input type="time" name="to_time" id="to_time" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['to_time']; ?>" >
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Go for Attendance Recording" >
  </p>
</form>
<?php }?>	

<?php
if(isset($_POST['submit']))
{
$year_code=$_POST['year_code'];
$division_code=$_POST['division_code'];
$course_code=$_POST['course_code'];
$faculty_initials=strtoupper($_POST['faculty_initials']);
$session_date=$_POST['session_date'];
$from_time=$_POST['from_time'];
$to_time=$_POST['to_time'];
//$attendance_status=$_POST['attendance_status'];

$_SESSION['year_code']=$year_code;
$_SESSION['division_code']=$division_code;
$_SESSION['faculty_initials']=$faculty_initials;
$_SESSION['course_code']=$course_code;
$_SESSION['session_date']=$session_date;
$_SESSION['from_time']=$from_time;
$_SESSION['to_time']=$to_time;

include("modify_students_attendance.php");
  }
?>

<?php
require_once('conn.php');
$result = mysqli_query($conn,"SELECT faculty_initials,year_code,course_code,division_code,
                      session_date,from_time,to_time FROM tbl_lectures 
					  WHERE faculty_initials='$faculty_initials'
					  ORDER BY session_date DESC, from_time DESC");
echo "<table border='2'>";
echo "<th>Faculty</th><th>Year</th><th>Subject code</th><th>Subject name</th><th>Div/Splzn</th><th>Lecture Date</th><th>From</th><th>To</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $faculty_initials=$row[0];
   $year_code=$row[1];
   $course_code=$row[2];
   $division_code=$row[3];
   $session_date=$row[4];
   $display_date=date("d-M-Y",strtotime($session_date));
   $from_time=$row[5];
   $to_time=$row[6];
   // Get course name
   $course_query=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
   $course_row=mysqli_fetch_array($course_query,MYSQLI_NUM);
   $course_name=$course_row[0];
   // Display all details
   echo "<td align='center'>".$faculty_initials."</td>";
   echo "<td align='center'>".$year_code."</td>";
   echo "<td align='center'>".$course_code."</td>";
   echo "<td align='left'>".$course_name."</td>";
   echo "<td align='center'>".$division_code."</td>";
   echo "<td align='center'>".$display_date."</td>";
   echo "<td align='center'>".$from_time."</td>";
   echo "<td align='center'>".$to_time."</td>";
   echo "<td style='width:15px'><a href='manage_students_attendance_individual.php?action=update&course_code=$course_code
                                 &faculty_initials=$faculty_initials&&year_code=$year_code&division_code=$division_code
								 &session_date=$session_date&from_time=$from_time&to_time=$to_time'>Select Lecture</a></td>";
}
?>
</body>
</html>