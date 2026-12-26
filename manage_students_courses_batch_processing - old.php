<!DOCTYPE html>
<html>
<title>Registration of Subjects</title>
<h1>Registration of Subjects</h1>

<body>

<?PHP 
session_start();
$prog_name=$_SESSION['prog_name'];
?>

<form id="form3" name="form3" method="post" action="menu.php" >
<tr>
    <p> 
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
	</p>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

<form action="" method="post" >
   <tr>
   <p>
   <td>Admission Year&nbsp&nbsp&nbsp&nbsp: <select name="admission_year" id="admission_year" >
									<option value="Select..">Select</option>
									<option value="2017">2017</option>
									<option value="2018">2018</option>
									<option value="2019">2019</option>
									<option value="2020">2020</option>
									<option value="2021">2021</option>
									<option value="2022">2022</option>
									<option value="2023">2023</option>
									<option value="2024">2024</option>
                            </select></td>
  </p>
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
   <td><input type="submit" name="update" id="update" value="Register students subjects"></td>
    </p>
   </tr>
</form>

<?php
if(isset($_POST['update']))
{
$admission_year = $_POST['admission_year'];
$year_code = $_POST['year_code'];
require_once('conn.php');
$student_count=0;
mysqli_query($conn,"DELETE FROM tbl_students_courses WHERE year_code='$year_code'");
$result = mysqli_query($conn,"SELECT prn_no,specialization FROM tbl_students WHERE student_status='Registered'
                       AND admission_year='$admission_year' ORDER BY prn_no ASC");
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{
	$student_count=$student_count+1;
	$prn_no=$row[0];
	$division_code=$row[1];
	$course_result=mysqli_query($conn,"SELECT course_code FROM tbl_specialization_wise_courses WHERE year_code='$year_code' AND
	                            division_code='$division_code' ORDER BY course_code");
	while($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM))
	{
		$course_code=$course_row[0];
		mysqli_query($conn,"INSERT INTO tbl_students_courses (prn_no,year_code,division_code,course_code) VALUES
                            ('$prn_no','$year_code','$division_code','$course_code')");		
    }
}	
echo "Courses registered for ".$student_count." students";
}
?>

</body>
</html>