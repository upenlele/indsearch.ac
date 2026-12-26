<html>
<title>Monthly report for the Faculty</title>
<h1>Monthly report for the Faculty</h1>

<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>

<body>

<?PHP 
session_start();
   $prog_name=$_SESSION['prog_name'];
?>

<form action="" method="post" >
   <p>
   Faculty : <select type="text" name="search_faculty" id="search_faculty">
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
    From date : <input type="date" id="from_date" name="from_date">
    </p>

    <p>
    To date : <input type="date" id="to_date" name="to_date">
    </p>

    <p> 
   <td><input type="submit" name="search" value="Show monthly report"></td>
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
$from_date= $_POST['from_date'];
$to_date= $_POST['to_date'];
$faculty_name = "";
$course_name = "";
require_once('conn.php');
require_once('conn_common.php');
$query_string = ("SELECT * FROM tbl_lectures WHERE faculty_initials='$search_faculty' AND session_date>='$from_date' AND session_date<='$to_date'
                            ORDER BY session_date ASC");
$result = mysqli_query($conn,$query_string);
       $faculty_query_string = ("SELECT * FROM tbl_employees WHERE emp_initials='$search_faculty'");
       $faculty_result = mysqli_query($conn_common,$faculty_query_string);
      while($faculty_row=mysqli_fetch_array($faculty_result,MYSQLI_NUM))
        {
           $faculty_name=$faculty_row[3];
        }

$year_result=mysqli_query($conn,"SELECT * FROM tbl_specialization_wise_courses WHERE course_code='$search_course'");
$year_row=mysqli_fetch_array($year_result,MYSQLI_NUM);
$year_code=$year_row[0];

echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "Faculty         :".$faculty_name."</br>";
echo "Program         :".$prog_name."</br>";
echo "From date       :".$from_date."</br>";
echo "To date         :".$to_date."</br>";
echo "         "."</br>";
$sr_no=0;
$total_hours=0;
$dummy=" ";
echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th>Course code</th><th>Course name</th><th>Date</th><th>From</th><th>To</th><th>Hours</th><th>Topics covered</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no+1;
   $course_code=$row[4];
   $session_date=$row[7];
   $from_time=$row[8];
   $to_time=$row[9];
   $session_hours=$row[10];
   $topics_covered=$row[11];
   $total_hours=$total_hours+$session_hours;
   # get course name from course code
   $course_query = mysqli_query($conn,"SELECT * FROM tbl_courses  WHERE course_code='$course_code'");
   $course_row=mysqli_fetch_array($course_query,MYSQLI_NUM);
   $course_name=$course_row[1];
   # print table row
   echo "<td align='center' style='width:20px'>".$sr_no."</td>";
   echo "<td align='center'>".$course_code."</td>";
   echo "<td align='center'style='width:150px'>".$course_name."</td>";
   echo "<td align='left' style='width:80px'>".$session_date."</td>";   
   echo "<td align='center' style='width:30px'>".$from_time."</td>";   
   echo "<td align='center' style='width:30px'>".$to_time."</td>";   
   echo "<td align='center' style='width:50px'>".$session_hours."</td>";   
   echo "<td align='left' style='width:350px'>".$topics_covered."</td>";   
   echo "</tr>";
	}
	// print total hours in the last line
	echo "<tr>";
   echo "<td align='center' style='width:20px'>".$dummy."</td>";
   echo "<td align='center'>".$dummy."</td>";
   echo "<td align='center'>".$dummy."</td>";
   echo "<td align='left' style='width:80px'>".$dummy."</td>";   
   echo "<td align='center' style='width:30px'>".$dummy."</td>";   
   echo "<td align='center' style='width:30px'>"."Total"."</td>";   
   echo "<td align='center' style='width:50px'>".$total_hours."</td>";   
   echo "</tr>";
echo "</table>";
}
?>

</body>
</html>
