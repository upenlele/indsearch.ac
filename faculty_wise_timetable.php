<html>
<title>Faculty wise time table</title>
<h1>Faculty wise time table</h1>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<form action="" method="post" >
   <tr>
   <td> </td>
   <p> </p>
   <td>Faculty : <select type="text" name="search_faculty" id="search_faculty" ></td>
             <option value="">Select</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT DISTINCT time_tables.faculty_initials, tbl_users.ename 
			                     FROM time_tables
			                     INNER JOIN tbl_users 
								 ON time_tables.faculty_initials=tbl_users.username
			                     ORDER BY tbl_users.ename");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
			</select>
	</p>
    <p> 
   <td><input type="submit" name="search" value="Show Time Table"></td>
   </p>
   </tr>
</form>

<?php
if(isset($_POST['search']))
{
$search_faculty= $_POST['search_faculty'];
require_once('conn_common.php');
$faculty_query_string = ("SELECT emp_name FROM tbl_employees WHERE emp_initials='$search_faculty'");
$faculty_result = mysqli_query($conn_common,$faculty_query_string);
$faculty_row=mysqli_fetch_array($faculty_result,MYSQLI_NUM);
$faculty_name=$faculty_row[0];
$dummy = " ";
$cnt=0;
$slot_cnt=0;
$week_array=array("","","","","","");
$time_slots_array=array("09:00:00","10:00:00","11:15:00","12:15:00","14:00:00","15:00:00","16:00:00",
						"18:00:00","19:30:00");


$no_of_ts=count($time_slots_array);
echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "Faculty         :".$faculty_name."</br>";
echo "         "."</br>";
// Now read the time table file and print TT
echo "<table border='2'>"; 
echo "<th>Time</th><th>Monday</th><th>Tuesday</th><th>Wednesday</th><th>Thursday</th>
      <th>Friday</th><th>Saturday</th>";
require_once('conn_common.php');

for ($ts_count=0;$ts_count<$no_of_ts;$ts_count++)    // ts_cnt = no. of time slots which are 9
{
	$time_slot=$time_slots_array[$ts_count];
// Print TT for one row for each time slot
     	echo "<tr>";
		$tt_query = mysqli_query($conn_common,"SELECT year_code,division_code,week_day,session_time,course_code,faculty_initials
		                                       FROM time_tables WHERE faculty_initials='$search_faculty' 
						                       AND session_time='$time_slot' ORDER BY week_day ASC");
	  if (mysqli_num_rows($tt_query) > 0){
 	    echo "<td>".$time_slot."</td>";
		while($row=mysqli_fetch_array($tt_query,MYSQLI_NUM))
		{  
		   $year_code=$row[0];
		   $division_code=$row[1];
		   $week_day=$row[2];
		   $session_time=$row[3];
		   $course_code=$row[4];
		   $output_field = $year_code." ".$course_code;
					if ($week_day=="Monday") {
						$week_array[0]=$output_field;
					}
					if ($week_day=="Tuesday") {
						$week_array[1]=$output_field;
					}
					if ($week_day=="Wednesday") {
						$week_array[2]=$output_field;
					}
					if ($week_day=="Thursday") {
						$week_array[3]=$output_field;
					}
					if ($week_day=="Friday") {
						$week_array[4]=$output_field;
					}
					if ($week_day=="Saturday") {
						$week_array[5]=$output_field;
					}
		  }
		// Print the time table for the time slot
		$arrlength=6;
		for($x=0;$x<$arrlength;$x++)
		 {
			echo "<td>".$week_array[$x]."</td>";
			$week_array[$x]=" ";
		 }			
		 echo "</tr>";
	  }
}
echo "</table>";
echo "<BR>";
}
?>

</body>
</html>
