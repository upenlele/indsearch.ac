<html>
<title>Program wise time table</title>
<h1>Program wise time table</h1>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
// If role = student then pick year code and division code from tables, else offer selection of year code and specialization
error_reporting(0);
session_start();
$role=$_SESSION['role'];
require_once('conn_common.php');
require_once('conn.php');

if ($role =="student") {
  $prn_no = $_SESSION['un'];
  $year_query = mysqli_query($conn,"SELECT year_code FROM tbl_students_courses WHERE prn_no='$prn_no'");
  $row = mysqli_fetch_array($year_query,MYSQLI_NUM);
  $year_code = $row[0];
  $division_query = mysqli_query($conn,"SELECT specialization FROM tbl_students WHERE prn_no='$prn_no'");
  $row = mysqli_fetch_array($division_query,MYSQLI_NUM);
  $division_code = $row[0];
}
else
{
?>

<form action="" method="post" >
   
   <p>Program and Year : <select type="text" name="year_code" id="year_code" ></td>
             <option value="">Select</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT DISTINCT year_code FROM time_tables ORDER BY year_code");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
			</select>
	</p>
	
   <p>Division/Specialization : <select type="text" name="division_code" id="division_code" >
             <option value="">Select</option>
            <option value="Common">Common</option>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="MKTG">MKTG</option>
            <option value="FIN">FIN</option>
            <option value="HR">HR</option>
            <option value="OMSCM">OMSCM</option>
            <option value="BA">BA</option>
			</select>
	</p>
	
    <p> 
   <td><input type="submit" name="search" value="Show Time Table"></td>
   </p>
   </tr>
</form>
<?php
}
?>


<?php
if ($role<>'student') {
    if(isset($_POST['search']))
    {
    $year_code= $_POST['year_code'];
    $division_code = $_POST['division_code'];
    }
}

require_once('conn_common.php');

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
echo "Program                 :".$year_code."</br>";
echo "Division/Specialization :".$division_code."</br>";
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
		                                       FROM time_tables WHERE year_code='$year_code' AND session_time='$time_slot'
		                                       AND division_code='$division_code' ORDER BY week_day ASC");
		                                       	  	  
	  if (mysqli_num_rows($tt_query) > 0){
 	    echo "<td>".$time_slot."</td>";
		while($row=mysqli_fetch_array($tt_query,MYSQLI_NUM))
		{  
		   $year_code=$row[0];
		   $division_code=$row[1];
		   $week_day=$row[2];
		   $session_time=$row[3];
		   $course_code=$row[4];
		   $faculty_initials=$row[5];
		   $output_field = $course_code." (".$faculty_initials.")";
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

?>

</body>
</html>
