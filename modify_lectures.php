<!DOCTYPE html>
<html>
<title>Update Daily Faculty Lectures</title>
<h1>Update Daily Faculty Lectures</h1>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-43LFLPHKYM');
</script>


<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>

<script type="text/javascript">

function change_year()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getCoursesByYearAndFaculty.php?year_code="+document.getElementById("year_code").value,false);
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
   include('check_user.php');
   include('check_user_inactive.php');
   include('check_role_not_student.php');
   $faculty_initials=$_SESSION['un'];
   $prog_name=$_SESSION['prog_name'];

if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_single_lecture.php" onSubmit="return validateForm();">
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
  Lecture Date &nbsp&nbsp&nbsp&nbsp: <input type="date" name="session_date" id="session_date" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['session_date']; ?>" >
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
  
  <p>
    <input type="submit" name="submit" id="submit" value="Update" >
   </p>
</form>

<?PHP
}
else 
if($_REQUEST['action']=='delete')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_single_lecture.php" onSubmit="return validateForm();">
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
  Lecture Date &nbsp&nbsp&nbsp&nbsp: <input type="date" name="session_date" id="session_date" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['session_date']; ?>" >
  </p>
  <p>
  From (hh:mm)&nbsp&nbsp&nbsp&nbsp: <input type="time" name="from_time" id="from_time" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['from_time']; ?>" >
  </p>
  <p>
  To (hh:mm)&nbsp&nbsp&nbsp&nbsp: <input type="time" name="to_time" id="to_time" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['to_time']; ?>" >
  </p>
  <p class="formfield">
  <label for="topics_covered">Topics covered&nbsp:</label>
  <textarea name="topics_covered" id="topics_covered" rows="8" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $_REQUEST['topics_covered']; ?></textarea>
  </p> 
  <p>
  Attended students&nbsp&nbsp&nbsp&nbsp: <input type="number" name="attended_students" id="attended_students" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['attended_students']; ?>" >
  </p>
  <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" style="background-color:#C0C0C0;" readonly="readonly" ><?PHP echo $_REQUEST['remarks']; ?></textarea>
  </p> 

  <style>
   p.formfield * { vertical-align: top; }
  </style>
   <p> Corresponding Attendance Record for this lecture will also be deleted. Confirm deletion? </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Delete" >
  </p>
</form>

<?PHP
}
else
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="insert_single_lecture.php?" onSubmit="return validateForm();">
  <p>
  Faculty initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="faculty_initials" id="faculty_initials" size=10 style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $faculty_initials; ?>" >
  </p>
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
   <select id="course_code" name="course_code" onchange="change_course()" >
   <option>Select</option>
   </select>
   </td>
   </p>
  
   <p>
   <td>Division/Specialization : 
   <select id="division_code" name="division_code">
   <option>Select</option>
   </select>
   </td>
    </p>  
  
   <p>
  Lecture Date &nbsp&nbsp&nbsp&nbsp: <input type="date" name="session_date" id="session_date"  >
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
   <p>
   <td>Default Attendance Status : <select name="attendance_status" id="attendance_status"> 
                                     <option value="P">P</option>
                                     <option value="A">A</option>
                                   </select></td>    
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
$attedance_status = $_POST['attedance_status'];
}
echo "-------------------------------------------------------------------------------------"."</br>";
echo "      "."</br>";

require_once('conn.php');
$result = mysqli_query($conn,"SELECT faculty_initials,year_code,course_code,division_code,session_no,week_no,session_date,from_time,to_time,
                     session_hours,topics_covered,registered_students,attended_students,attendance_percentage,remarks FROM tbl_lectures 
					 WHERE faculty_initials='$faculty_initials' 
                     ORDER BY session_date DESC,from_time DESC,faculty_initials ASC,course_code ASC,division_code ASC");
echo "<table border='2'>";
echo "<th>Faculty</th><th>Year</th><th>Course</th><th>Div/Splzn</th><th>Sr.</th><th>Week No.</th><th>Lecture Date</th>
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
   $display_date=date("d-M-Y",strtotime($session_date));
   $from_time=$row[7];
   $to_time=$row[8];
   $session_hours=$row[9];
   $topics_covered=$row[10];
   $registered_students=$row[11];
   $attended_students=$row[12];
   $atnd_perc=($row[13])*100;
   $attendance_percentage=number_format((float)$atnd_perc, 2, '.', '');
   $remarks=$row[14];
   echo "<td align='center'>".$faculty_initials."</td>";
   echo "<td align='center'>".$year_code."</td>";
   echo "<td align='center'>".$course_code."</td>";
   echo "<td align='center'>".$division_code."</td>";
   echo "<td align='center'>".$session_no."</td>";
   echo "<td align='center'>".$week_no."</td>";
   echo "<td align='center'>".$display_date."</td>";
   echo "<td align='center'>".$from_time."</td>";
   echo "<td align='center'>".$to_time."</td>";
   echo "<td align='center'>".$session_hours."</td>";
   echo "<td align='left'>".$topics_covered."</td>";
   echo "<td align='center'>".$registered_students."</td>";
   echo "<td align='center'>".$attended_students."</td>";
   echo "<td align='center'>".$attendance_percentage."</td>";
   echo "<td align='left'>".$remarks."</td>";   
   echo "<td style='width:15px'><a href='modify_lectures.php?faculty_initials=$faculty_initials&action=update&course_code=$course_code
                                 &year_code=$year_code&division_code=$division_code&session_no=$session_no&week_no=$week_no
								 &session_date=$session_date&from_time=$from_time&to_time=$to_time&session_hours=$session_hours
								 &topics_covered=$topics_covered&registered_students=$registered_students
								 &attended_students=$attended_students&attendance_percentage=$attendance_percentage&remarks=$remarks'>update</a></td>";
   echo "<td style='width:15px'><a href='modify_lectures.php?faculty_initials=$faculty_initials&action=delete&course_code=$course_code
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
