<html>

<title>Manage Students Attendance</title>
<h1>Manage Students Attendance</h1>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RDBVCCPFVB"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RDBVCCPFVB');
</script>



<body>
<?PHP 
session_start();
$prog_name=$_SESSION['prog_name'];
?>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<form id="form1" name="form1" method="post" >
   <tr>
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
   <td>Lecture date :<input type="date" name="session_date" id="session_date" ></td>   
   </p>
   <p>
   <td>From (hh:mm) :<input type="time" name="from_time" id="from_time" ></td>   
   </p>
   <p>
   <td>To (hh:mm) :<input type="time" name="to_time" id="to_time" ></td>   
   </p>
   <td><input type="submit" name="next" id="next" value="Update students attendance"></td>
   <p> </p>
   </tr>
</form>


<?php
if(isset($_POST['next']))
{
$year_code=$_POST['year_code'];
$division_code=$_POST['division_code'];
$course_code=$_POST['course_code'];
$faculty_initials=strtoupper($_POST['faculty_initials']);
$session_date=$_POST['session_date'];
$from_time=$_POST['from_time'];
$to_time=$_POST['to_time'];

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
</body>
</html>