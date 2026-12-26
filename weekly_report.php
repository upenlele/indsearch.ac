<html>
<title>Weekly Report for courses</title>
<h1>Weekly Report for courses</h1>

<body>

<form action="" method="post" >
   <tr>
   <td> </td>
   <p> </p>
   <td>Week Number: <input type="number" name="search_week" id="search_week"></td>
   <p> </p>
   <td>Division/Specialization: <select name="search_division"> 
             <option value="">Select</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT * FROM tbl_specializations ORDER BY div_specialization");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
			</select></td>
  <p> </p>
    <p> </p>
   <td><input type="submit" name="search" value="Show weekly report"></td>
   </tr>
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
$search_week= $_POST['search_week'];
$search_division= $_POST['search_division'];
$atnd=0.0;
$attendance = 0.0;
$planned_hours=0.0;
$tot_registered_students=0;
$tot_attended_students=0;
$tot_planned_hours=0.0;
$tot_actual_hours=0.0;
$tot_attendance=0.0;
$tot_atnd=0.0;
$dummy= "Total";
$dummy1= " ";
require_once('conn.php');
require_once('conn_common.php');
$query_string = ("SELECT faculty_initials,course_code,SUM(session_hours),SUM(attended_students),SUM(registered_students) FROM tbl_lectures  
                           WHERE week_no='$search_week' AND  division_code='$search_division'
                            GROUP BY course_code,faculty_initials ORDER BY course_code ASC");
$result = mysqli_query($conn,$query_string);
echo "         "."</br>";
echo "Divn/Specialzn. : ".$search_division."</br>";
echo "Week No. : ".$search_week."</br>";
echo "         "."</br>";
echo "<table border='2'>"; 
echo "<th>Faculty Intls</th><th>Faculty Name</th><th>Course Code</th><th>Course Name</th><th>Planned hrs</th><th>Actual hrs</th><th>Atnd %</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $faculty_initials=$row[0];
   $course_code=$row[1];
   $session_hours=$row[2];
   $attended_students= $row[3];
   $registered_students=$row[4];
   $remarks=$row[5];
       $faculty_query_string = ("SELECT * FROM tbl_employees WHERE emp_initials='$faculty_initials'");
       $faculty_result = mysqli_query($conn_common,$faculty_query_string);
      while($faculty_row=mysqli_fetch_array($faculty_result,MYSQLI_NUM))
        {
           $faculty_name=$faculty_row[3];
        }
      $course_query_string = ("SELECT * FROM tbl_courses  WHERE  course_code='$course_code'");
      $course_result = mysqli_query($conn,$course_query_string);
      while($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM)) 
      {
          $course_name=$course_row[1];
          $planned_hours=$course_row[3];
      }
      $comment_query_string = ("SELECT * FROM tbl_faculty_comments  WHERE  faculty_initials='$faculty_initials' 
	                           AND course_code='$course_code'
							   AND division_code='$search_division'
							   AND week_no='$search_week'");
      $comment_result = mysqli_query($conn,$comment_query_string);
      while($comment_row=mysqli_fetch_array($comment_result,MYSQLI_NUM)) 
      {
          $remarks=$comment_row[4];
      }
      $tot_actual_hours = $tot_actual_hours + $session_hours;
      $tot_registered_students = $tot_registered_students + $registered_students;
      $tot_attended_students = $tot_attended_students + $attended_students;
      $atnd=($attended_students/$registered_students)*100;
      $attendance=number_format($atnd,2);
      $tot_planned_hours = $tot_planned_hours + $planned_hours;
   echo "<td align='center' style='width:30px'>".$faculty_initials."</td>";
   echo "<td align='left' style='width:150px'>".$faculty_name."</td>";
   echo "<td align='center' style='width:30px'>".$course_code."</td>";
   echo "<td align='left' style='width:200px'>".$course_name."</td>";
   echo "<td align='center' style='width:50px'>".$planned_hours."</td>";   
   echo "<td align='center' style='width:50px'>".$session_hours."</td>";   
   echo "<td align='center' style='width:50px'>".$attendance."</td>";   
   echo "<td align='left' style='width:300px'>".$remarks."</td>";   
    echo "</tr>";
   }
   $tot_atnd = ($tot_attended_students/$tot_registered_students)*100;
   $tot_attendance=number_format($tot_atnd,2);   
   echo "<tr>";
     echo "<td align='center' style='width:30px'>".$dummy1."</td>";
     echo "<td align='center' style='width:30px'>".$dummy1."</td>";
     echo "<td align='center' style='width:30px'>".$dummy1."</td>";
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