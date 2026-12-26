<!DOCTYPE html>
<html>
<title>Update Daily Faculty Lectures</title>
<h1>Update Daily Faculty Lectures</h1>

<!-- Google Analytics code below  -->
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RDBVCCPFVB');
</script>



<script type="text/javascript">
function validateForm()
{ var faculty_initials=document.form1.faculty_initials.value;
  if(faculty_initials=="")
  { document.getElementById("errorMessage").innerHTML="Please enter Faculty initials";return false;	}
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
   global $faculty_initials;
   global $year_code;
   global $course_code;
   global $division_code;
   $prog_name=$_SESSION['prog_name'];

if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_lecture.php" onSubmit="return validateForm();">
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
  From (hh:mm)&nbsp&nbsp&nbsp&nbsp: <input type="time" name="from_time" id="from_time" value="<?PHP echo $_REQUEST['from_time']; ?>" >
  </p>
  <p>
  To (hh:mm)&nbsp&nbsp&nbsp&nbsp: <input type="time" name="to_time" id="to_time" value="<?PHP echo $_REQUEST['to_time']; ?>" >
  </p>
  <p class="formfield">
  <label for="topics_covered">Topics covered&nbsp:</label>
  <textarea name="topics_covered" id="topics_covered" rows="8" cols="50" ><?PHP echo $_REQUEST['topics_covered']; ?></textarea>
  </p> 
  <p>
  Attended students&nbsp&nbsp&nbsp&nbsp: <input type="number" name="attended_students" id="attended_students" value="<?PHP echo $_REQUEST['attended_students']; ?>" >
  </p>
  <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" ><?PHP echo $_REQUEST['remarks']; ?></textarea>
  </p> 

  <style>
   p.formfield * { vertical-align: top; }
  </style>
  
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
    <input type="reset" name="Reset" id="Reset" value="Reset" >
  </p>
</form>

<?PHP
}
else 
if($_REQUEST['action']=='delete')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_lecture.php" onSubmit="return validateForm();">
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
  <p class="formfield">
  <label for="topics_covered">Topics covered&nbsp:</label>
  <textarea name="topics_covered" id="topics_covered" rows="8" cols="50" ><?PHP echo $_REQUEST['topics_covered']; ?></textarea>
  </p> 
  <p>
  Attended students&nbsp&nbsp&nbsp&nbsp: <input type="number" name="attended_students" id="attended_students" value="<?PHP echo $_REQUEST['attended_students']; ?>" >
  </p>
  <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" ><?PHP echo $_REQUEST['remarks']; ?></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p> Students attendance record for this lecture will also be deleted. </p>
  
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
    <input type="reset" name="Reset" id="Reset" value="Reset" >
  </p>
</form>

<?PHP
}
else
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="insert_lecture.php?" onSubmit="return validateForm();">
   <p> 
   <td>Faculty : <select type="text" name="faculty_initials" id="faculty_initials" ></td>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT * FROM tbl_employees ORDER BY emp_initials");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[3];?></option>
            <?php endwhile;?>
			</select></td>
   </p>
   <p>
   <td>Year code : <select name="year_code" id="year_code">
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
  <td>Course : <select name="course_code" id="course_code">
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_courses ORDER BY course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  </p>
  <p>
  <td>Division/Specialization: <select name="division_code" id="division_code"> 
             <option value="">Select</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT * FROM tbl_specializations ORDER BY div_specialization");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
			</select></td>
  </p>
  <p>
  Lecture Date (dd-mm-yyyy)&nbsp&nbsp&nbsp&nbsp: <input type="date" name="session_date" id="session_date"  >
  </p>
  <p>
  From (hh:mm)&nbsp&nbsp&nbsp&nbsp: <input type="time" name="from_time" id="from_time"  >
  </p>
  <p>
  To (hh:mm)&nbsp&nbsp&nbsp&nbsp: <input type="time" name="to_time" id="to_time" >
  </p>
  <p class="formfield">
  <label for="topics_covered">Topics covered&nbsp:</label>
  <textarea name="topics_covered" id="topics_covered" rows="8" cols="50" ></textarea>
  </p> 
  <p>
  Attended students&nbsp&nbsp&nbsp&nbsp: <input type="number" name="attended_students" id="attended_students" >
  </p>
  <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" ></textarea>
  </p> 

  <style>
   p.formfield * { vertical-align: top; }
  </style>
  
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
    <input type="reset" name="Reset" id="Reset" value="Reset" >
  </p>
</form>

<?PHP 
} 
?>


<?php
if(isset($_POST['submit']))
{
$faculty_initials = $_POST['faculty_initials'];
$course_code = $_POST['course_code'];
$year_code = $_POST['year_code'];
$division_code = $_POST['division_code'];
$session_date = $_POST['session_date'];
$from_time = $_POST['from_time'];
$to_time = $_POST['to_time'];
$topics_covered = $_POST['topics_covered'];
$attended_students = $_POST['attended_students'];
$remaks = $_POST['remarks'];
$date_result=mysqli_query($conn,"SELECT semester_start_date FROM semester_start_date");
$start_date_row=mysqli_fetch_array($date_result,MYSQLI_NUM);
$start_date=$start_date_row[0];
$week_no=intval((strtotime($session_date) - strtotime($start_date))/(3600*24*7));
}
echo "-------------------------------------------------------------------------------------"."</br>";
echo "      "."</br>";

require_once('conn.php');
$result = mysqli_query($conn,"SELECT faculty_initials,year_code,course_code,division_code,session_no,week_no,session_date,from_time,to_time,
                     session_hours,topics_covered,registered_students,attended_students,attendance_percentage,remarks FROM tbl_lectures 
                     ORDER BY session_date DESC,faculty_initials ASC,course_code ASC,division_code ASC,from_time ASC");
echo "<table border='2'>";
echo "<th>Faculty</th><th>Year</th><th>Course</th><th>Div/Splzn</th><th>Sr.</th><th>Week No.</th><th>Lect.Date</th>
         <th>From</th><th>To</th><th>Hours</th><th>Topics covered</th><th>Regd. Students</th>
      <th>Atnd. Students</th><th>Atnd. %</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $faculty_initials=$row[0];
   $year_code=$row[1];
   $course_code=$row[2];
   $division_code=$row[3];
   $session_no=$row[4];
   $week_no=$row[5];
   $session_date=$row[6];
   $from_time=$row[7];
   $to_time=$row[8];
   $session_hours=$row[9];
   $topics_covered=$row[10];
   $registered_students=$row[11];
   $attended_students=$row[12];
   $atnd_perc=($row[13])*100;
   $attendance_percentage=number_format((float)$atnd_perc, 2, '.', '');
   $remarks=$row[14];
   $display_date=date("d-M-Y",strtotime($session_date));
   echo "<td align='center'>".$faculty_initials."</td>";
   echo "<td align='center'>".$year_code."</td>";
   echo "<td align='center'>".$course_code."</td>";
   echo "<td align='center'>".$division_code."</td>";
   echo "<td align='center'>".$session_no."</td>";
   echo "<td align='center'>".$week_no."</td>";
   echo "<td align='left'>".$display_date."</td>";
   echo "<td align='center'>".$from_time."</td>";
   echo "<td align='center'>".$to_time."</td>";
   echo "<td align='center'>".$session_hours."</td>";
   echo "<td align='left'>".$topics_covered."</td>";
   echo "<td align='center'>".$registered_students."</td>";
   echo "<td align='center'>".$attended_students."</td>";
   echo "<td align='center'>".$attendance_percentage."</td>";
   echo "<td align='left'>".$remarks."</td>";   
   echo "<td style='width:15px'><a href='manage_lectures.php?faculty_initials=$faculty_initials&action=update&course_code=$course_code
                                 &year_code=$year_code&division_code=$division_code&session_no=$session_no&week_no=$week_no
								 &session_date=$session_date&from_time=$from_time&to_time=$to_time&session_hours=$session_hours
								 &topics_covered=$topics_covered&registered_students=$registered_students
								 &attended_students=$attended_students&attendance_percentage=$attendance_percentage&remarks=$remarks'>update</a></td>";
   echo "<td style='width:15px'><a href='manage_lectures.php?faculty_initials=$faculty_initials&action=delete&course_code=$course_code
                                 &year_code=$year_code&division_code=$division_code&session_no=$session_no&week_no=$week_no
								 &session_date=$session_date&from_time=$from_time&to_time=$to_time&session_hours=$session_hours
								 &topics_covered=$topics_covered&registered_students=$registered_students
								 &attended_students=$attended_students&attendance_percentage=$attendance_percentage&remarks=$remarks'>delete</a></td>";
   echo "</tr>";
	}
echo "</table>";

?>

</body>
</html>