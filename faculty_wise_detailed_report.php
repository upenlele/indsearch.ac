<html>
<title>Detailed report for the Faculty</title>
<h1>Detailed report for the Faculty</h1>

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
<?php 
session_start();
$faculty_initials=$_SESSION['un'];
$prog_name=$_SESSION['prog_name'];
 ?>
   <tr>
   <td> </td>
   <p> </p>
   <td>Faculty : <select type="text" name="search_faculty" id="search_faculty" onchange="change_faculty()" ></td>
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
   <td><input type="submit" name="search" value="Show session wise report"></td>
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
$search_course= $_POST['search_course'];
$search_division= $_POST['search_division'];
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
echo "Faculty         :".$faculty_name."</br>";
echo "Year code       :".$year_code."</br>";
echo "Divn/Specialzn. :".$search_division."</br>";
echo "Subject         :".$search_course." - ".$course_name."</br>";
echo "Course credits:     ".$course_credits."</br>";
echo "         "."</br>";
$sr_no=0;
echo "<table border='2'>"; 
echo "<th>Session No.</th><th>Week No.</th><th>Date</th><th>From</th><th>To</th><th>Hours</th><th>Topics covered</th><th>Enroll. students</th>
                           <th>Atnd students</th><th>Atnd %</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no+1;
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
   echo "<td align='center' style='width:20px'>".$sr_no."</td>";
   echo "<td align='center' style='width:30px'>".$week_no."</td>";
   echo "<td align='left' style='width:80px'>".$session_date."</td>";   
   echo "<td align='center' style='width:30px'>".$from_time."</td>";   
   echo "<td align='center' style='width:30px'>".$to_time."</td>";   
   echo "<td align='center' style='width:50px'>".$session_hours."</td>";   
   echo "<td align='left' style='width:300px'>".$topics_covered."</td>";   
   echo "<td align='center' style='width:40px'>".$registered_students."</td>";   
   echo "<td align='center' style='width:40px'>".$attended_students."</td>";   
   echo "<td align='center' style='width:30px'>".$attendance."</td>";   
   echo "<td align='left' style='width:150px'>".$remarks."</td>";   
   echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>
