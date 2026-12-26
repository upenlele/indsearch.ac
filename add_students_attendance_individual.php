<html>

<title>Update Single Student's Attendance</title>
<h1>Update Single Student's Attendance</h1>

<body>
<?php
session_start();
$faculty_initials=$_SESSION['un'];
$role=$_SESSION['role'];
$prog_name=$_SESSION['prog_name'];
?>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<form id="form1" name="form1" method="post" enctype="multipart/form-data" >
  <p>
 <td>Student : <select name="prn_no" id="prn_no">
              <option value="">Select Student ...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students WHERE student_status='Registered' ORDER BY student_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  </p>
  <p>
   <td>Faculty : <select type="text" name="faculty_initials" id="faculty_initials" ></td>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT * FROM tbl_employees ORDER BY emp_initials");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[3];?></option>
            <?php endwhile;?>
			</select></td>
  </p>
 <p>
  <td>Year&nbsp&nbsp&nbsp&nbsp: <select name="year_code" id="year_code" >
                                 <?php
								 if ($prog_name=="MBA") {
									echo "<option value='MBA-I'>MBA-I</option>";
									echo "<option value='MBA-II'>MBA-II</option>";
								 } else if ($prog_name=="BMS"){
									echo "<option value='Select..'>Select</option>";
									echo "<option value='BMS-I'>BMS-I</option>";
									echo "<option value='BMS-II'>BMS-II</option>";
									echo "<option value='BMS-II'>BMS-III</option>";
								 } else {
									echo "<option value='Select..'>Select</option>";
									echo "<option value='MMS-I'>MMS-I</option>";
									echo "<option value='MMS-II'>MMS-II</option>";
									echo "<option value='MMS-III'>MMS-III</option>";						 
								 }
									?>
                            </select></td>
  </p>
   <p>
     <td>Course : <select name="course_code" id="course_code">
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT * FROM tbl_courses ORDER BY course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  </p>
  <p>
   <td>Division/Specialization: <select type="text" name="division_code" id="division_code" ></td>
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
  From (hh:mm)&nbsp&nbsp&nbsp&nbsp: <input type="time" name="from_time" id="from_time" >
  </p>
  <p>
  To (hh:mm)&nbsp&nbsp&nbsp&nbsp: <input type="time" name="to_time" id="to_time" >
  </p>
   <p>
  Attendance status(P/A)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="attendance_status" id="attendance_status" size=2 >
  </p>  
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
  </p>
</form>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$prn_no=$_POST['prn_no'];
$year_code=$_POST['year_code'];
$division_code=$_POST['division_code'];
$course_code=$_POST['course_code'];
$faculty_initials=strtoupper($_POST['faculty_initials']);
$session_date=$_POST['session_date'];
$from_time=$_POST['from_time'];
$to_time=$_POST['to_time'];
$attendance_status=$_POST['attendance_status'];

$check_existing=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_student_attendance WHERE prn_no='$prn_no' AND faculty_initials='$faculty_initials'
                             AND course_code='$course_code' AND session_date='$session_date' AND from_time='$from_time'");
$record=mysqli_fetch_array($check_existing,MYSQLI_NUM);
if($record[0]==0) {
	$query_result=mysqli_query($conn,"INSERT INTO tbl_student_attendance (prn_no,year_code,division_code,
	                    course_code,faculty_initials,session_date,from_time,to_time,attendance_status) 
						VALUES ('$prn_no','$year_code','$division_code','$course_code',
						'$faculty_initials','$session_date','$from_time','$to_time','$attendance_status')");
}

$result = mysqli_query($conn,"SELECT faculty_initials,year_code,course_code,division_code,
                      session_date,from_time,to_time,attendance_status FROM tbl_student_attendance 
					  WHERE prn_no='$prn_no' AND course_code='$course_code'
					  ORDER BY session_date DESC, from_time DESC");
echo "<table border='2'>";
echo "<th>PRN</th><th>Faculty</th><th>Year</th><th>Course</th><th>Div/Splzn</th><th>Lect.Date</th><th>From</th><th>To</th><th>Atnd Status</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $faculty_initials=$row[0];
   $year_code=$row[1];
   $course_code=$row[2];
   $division_code=$row[3];
   $session_date=$row[4];
   $from_time=$row[5];
   $to_time=$row[6];
   $attendance_status=$row[7];
   echo "<td align='center'>".$prn_no."</td>";
   echo "<td align='center'>".$faculty_initials."</td>";
   echo "<td align='center'>".$year_code."</td>";
   echo "<td align='center'>".$course_code."</td>";
   echo "<td align='center'>".$division_code."</td>";
   echo "<td align='center'>".$session_date."</td>";
   echo "<td align='center'>".$from_time."</td>";
   echo "<td align='center'>".$to_time."</td>";
   echo "<td align='center'>".$attendance_status."</td>";
}
   echo "</tr>";
}
?>
</body>
</html>