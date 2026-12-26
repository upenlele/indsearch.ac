<html>
<title>Faculty wise Weekly Report</title>
<h1>Faculty wise Weekly Report</h1>

<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>

<body>

<script type="text/javascript">

function change_faculty()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getCoursesByFaculty.php?faculty_initials="+document.getElementById("search_faculty").value,false);
	xmlhttp.send(null);
	document.getElementById("search_course").innerHTML=xmlhttp.responseText;
}

function change_course()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getDivisionByCourse.php?course_code="+document.getElementById("search_course").value,false);
	xmlhttp.send(null);
	document.getElementById("search_division").innerHTML=xmlhttp.responseText;
}

	
</script>

<form action="" method="post" >
<?php session_start(); ?>
   <p> 
   Faculty : <select type="text" name="search_faculty" id="search_faculty" onchange="change_faculty()" ></td>
             <option value="">Select</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT emp_initials,emp_name FROM tbl_employees WHERE emp_status='Active' 
			                    AND emp_type='faculty' ORDER BY emp_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
			</select>
    </p>
	
    <p>
   <td>Subject : 
   <select id="search_course" name="search_course" onchange="change_course()">
   <option>Select</option>
   </select>
   </td>
    </p>

   <p>
   <td>Division/Specialization: <select id="search_division" name="search_division"> 
   <option>Select</option>
   </select>
   </td>
    </p>
   
   <p> 
     <input type="submit" name="search" value="Show weekly report">
   </p>
</form>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
if(isset($_POST['search']))
{
$search_faculty= $_POST['search_faculty'];
$search_course= $_POST['search_course'];
$search_division= $_POST['search_division'];
$_SESSION['faculty_initials']=$search_faculty;
$_SESSION['course_code']=$search_course;
$_SESSION['division_code']=$search_division;
$atnd=0.0;
$attendance = 0.0;
$planned_hours=0.0;
$tot_registered_students=0;
$tot_attended_students=0;
$tot_planned_hours=0.0;
$tot_actual_hours=0.0;
$tot_attendance=0.0;
$tot_atnd=0.0;
$dummy= " ";
require_once('conn.php');
require_once('conn_common.php');
$query_string = ("SELECT week_no,SUM(session_hours),SUM(attended_students),SUM(registered_students) FROM tbl_lectures  
                           WHERE faculty_initials='$search_faculty' AND course_code='$search_course' AND division_code='$search_division'
                            GROUP BY week_no ORDER BY week_no ASC");
$result = mysqli_query($conn,$query_string);
       $faculty_query_string = ("SELECT * FROM tbl_employees WHERE emp_initials='$search_faculty'");
       $faculty_result = mysqli_query($conn_common,$faculty_query_string);
      while($faculty_row=mysqli_fetch_array($faculty_result,MYSQLI_NUM))
        {
           $faculty_name=$faculty_row[3];
        }
      $course_query_string = ("SELECT * FROM tbl_courses  WHERE  course_code='$search_course'");
      $course_result = mysqli_query($conn,$course_query_string);
      while($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM)) 
      {
          $course_name=$course_row[1];
		  $course_credits=$course_row[2];
      }
echo "-----------------------------------------------------------------------------------------------------------------------------------         "."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "Faculty:     ".$faculty_name."</br>";
echo "Course code:     ".$search_course." - ".$course_name."</br>";
echo "Course credits:     ".$course_credits."</br>";
echo "Divn/Specialzn. : ".$search_division."</br>";
echo "         "."</br>";
echo "<table border='2'>"; 
echo "<th>Week No.</th><th>Planned hrs</th><th>Actual hrs</th><th>Atnd %</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $week_no=$row[0];
   $session_hours=$row[1];
   $attended_students= $row[2];
   $registered_students=$row[3];
   $remarks="";
   $tot_actual_hours = $tot_actual_hours + $session_hours;
   $tot_registered_students = $tot_registered_students + $registered_students;
   $tot_attended_students = $tot_attended_students + $attended_students;
   $atnd=($attended_students/$registered_students)*100;
   $attendance=number_format($atnd,2);
      $course_query_string = ("SELECT * FROM tbl_weekly_sessions  WHERE  course_code='$search_course'");
      $course_result = mysqli_query($conn,$course_query_string);
      while($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM)) 
      {
          $sr_no=$week_no+1;
		  $planned_hours=$course_row[$sr_no];
      }
	  $comment_query_string = ("SELECT * FROM tbl_faculty_comments  WHERE faculty_initials='$search_faculty' AND
                               course_code='$search_course' AND division_code='$search_division' AND week_no='$week_no'");
      $comment_result = mysqli_query($conn,$comment_query_string);
      while($comment_row=mysqli_fetch_array($comment_result,MYSQLI_NUM)) 
      {
          $remarks=$comment_row[4];
      }
   $tot_planned_hours = $tot_planned_hours + $planned_hours;
   echo "<td align='center' style='width:30px'>".$week_no."</td>";
   echo "<td align='center' style='width:50px'>".$planned_hours."</td>";   
   echo "<td align='center' style='width:50px'>".$session_hours."</td>";   
   echo "<td align='center' style='width:50px'>".$attendance."</td>";   
   echo "<td align='left' style='width:250px'>".$remarks."</td>";
   $_SESSION['week_no']=$week_no;
   $_SESSION['faculty_comments']=$remarks;
   echo "<td style='width:30px'><a href='manage_faculty_comments.php?week_no=$week_no&faculty_initials=$search_faculty
                                &course_code=$search_course&division_code=$search_division&faculty_comments=$remarks&action=update'>Add/Update Comment</a></td>";
    echo "</tr>";
   }
   if ($tot_registered_students > 0)
   {
      $tot_atnd = ($tot_attended_students/$tot_registered_students)*100;
   } else {
	   $tot_atnd = 0.0;
   }
   $tot_attendance=number_format($tot_atnd,2);   
   echo "<tr>";
     echo "<td align='center' style='width:30px'>".$dummy."</td>";
     echo "<td align='center' style='width:50px'>".$tot_planned_hours."</td>";   
     echo "<td align='center' style='width:50px'>".$tot_actual_hours."</td>";   
     echo "<td align='center' style='width:50px'>".$tot_attendance."</td>";    
   echo "</tr>";
echo "</table>";
}
?>

</body>
</html>