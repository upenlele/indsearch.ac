<html>
<title>Detailed report for the Faculty</title>
<h1>Detailed report for the Faculty</h1>
<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>

<script type="text/javascript">

function change_course()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getDivisionByCourse.php?course_code="+document.getElementById("course_code").value,false);
	xmlhttp.send(null);
	document.getElementById("division_code").innerHTML=xmlhttp.responseText;
}

</script>

<body>

<form action="" method="post" >
<?php 
session_start();
$faculty_initials=$_SESSION['un'];
 ?>
   <tr>
   <td> </td>
    <p>
   <td>Faculty initials: <input type="text" name="search_faculty" id="search_faculty" size=5 style="background-color:#C0C0C0;" readonly="readonly" value="<?php echo $faculty_initials ?>"></td>
    </p>
	<p>
   <td>Subject : <select name="course_code" id="course_code" onchange="change_course()">
             <option value="">Select...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT DISTINCT(tbl_course_allocation.course_code),tbl_courses.course_name FROM tbl_course_allocation 
							INNER JOIN tbl_courses ON tbl_course_allocation.course_code=tbl_courses.course_code 
							WHERE tbl_course_allocation.faculty_initials='$faculty_initials' ORDER BY tbl_courses.course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>

   </p>
   
   <p>
   <td>Division/Specialization : 
   <select id="division_code" name="division_code">
   <option>Select</option>
   </select>
   </td>
    </p>  
	
	<p>
   <td><input type="submit" name="search" value="Show detailed report"></td>
    </p>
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
$search_faculty= $_POST['search_faculty'];
$search_course= $_POST['course_code'];
$search_division= $_POST['division_code'];
$faculty_name = "";
$course_name = "";
require_once('conn.php');
require_once('conn_common.php');
$query_string = ("SELECT * FROM tbl_lectures WHERE faculty_initials='$search_faculty' AND course_code='$search_course' AND division_code='$search_division'
                            ORDER BY session_no ASC");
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

$year_result=mysqli_query($conn,"SELECT * FROM tbl_specialization_wise_courses WHERE course_code='$search_course'");
$year_row=mysqli_fetch_array($year_result,MYSQLI_NUM);
$year_code=$year_row[0];
	 
echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "Faculty         : ".$faculty_name."</br>";
echo "Year/Semester   : ".$year_code."</br>";
echo "Divn/Specialzn. : ".$search_division."</br>";
echo "Subject         : ".$search_course." : ".$course_name."</br>";
echo "Course credits:     ".$course_credits."</br>";
echo "         "."</br>";
echo "<table border='2'>"; 
//echo "<th>Session No.</th><th>Week No.</th><th>Date</th><th>From</th><th>To</th><th>Hours</th><th>Topics covered</th><th>Enroll. students</th>
//                           <th>Atnd students</th><th>Atnd %</th><th>Remarks</th>";
echo "<th>Session No.</th><th>Date</th><th>From</th><th>To</th><th>Hours</th>
      <th>Topics covered</th>";
$sr_no=0;
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no+1;
   $session_no=$row[5];
   $week_no=$row[6];
   $session_date=$row[7];
   $display_date=date("d-M-Y",strtotime($session_date));
   $from_time=$row[8];
   $to_time=$row[9];
   $session_hours=$row[10];
   $topics_covered=$row[11];
   $registered_students=$row[12];
   $attended_students= $row[13];
   $attendance=number_format(($row[14]*100),2);
   $remarks = $row[15];
//   echo "<td align='center' style='width:20px'>".$session_no."</td>";
   echo "<td align='center' style='width:20px'>".$sr_no."</td>";
//   echo "<td align='center' style='width:30px'>".$week_no."</td>";
   echo "<td align='center' style='width:100px'>".$display_date."</td>";   
   echo "<td align='center' style='width:100px'>".$from_time."</td>";   
   echo "<td align='center' style='width:100px'>".$to_time."</td>";   
   echo "<td align='center' style='width:50px'>".$session_hours."</td>";   
   echo "<td align='left' style='width:400px'>".$topics_covered."</td>";   
//   echo "<td align='center' style='width:40px'>".$registered_students."</td>";   
//   echo "<td align='center' style='width:40px'>".$attended_students."</td>";   
//   echo "<td align='center' style='width:30px'>".$attendance."</td>";   
//   echo "<td align='left' style='width:150px'>".$remarks."</td>";   
   echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>
