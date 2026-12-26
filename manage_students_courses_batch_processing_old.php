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
									<option value="2025">2025</option>
 									<option value="2026">2026</option>
 									<option value="2027">2027</option>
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
   <td>Semester/Trimester&nbsp&nbsp&nbsp&nbsp: <select name="trimester" id="trimester" >
									<option value="Select..">Select</option>
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3">3</option>
									<option value="4">4</option>
									<option value="5">5</option>
									<option value="6">6</option>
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
$trimester = $_POST['trimester'];
$tri_string_1 = rtrim($trimester)."0";
$tri_string_2 = "0".ltrim($trimester);

require_once('conn.php');
$student_count=0;

if ($year_code=='MBA-I' || $year_code=='MBA-II') 
	{
	mysqli_query($conn,"DELETE FROM tbl_students_courses 
	             WHERE year_code='$year_code' AND (substring(course_code,1,2)='$tri_string_1'
				 OR substring(course_code,1,2)='$tri_string_2'
				 OR course_code='DU')");

	$result = mysqli_query($conn,"SELECT prn_no,specialization,division FROM tbl_students WHERE student_status='Registered'
						   AND admission_year='$admission_year' ORDER BY prn_no ASC");
	while($row=mysqli_fetch_array($result,MYSQLI_NUM))
	  {
		$student_count=$student_count+1;
		$prn_no=$row[0];
		$specialization=$row[1];
		$division_code=$row[2];

		if ($specialization=="Common")
		{
		$course_result=mysqli_query($conn,"SELECT course_code FROM tbl_specialization_wise_courses WHERE year_code='$year_code' AND
									division_code='$division_code' AND
											   (substring(course_code,1,2)='$tri_string_1' OR 
											    substring(course_code,1,2)='$tri_string_2' OR
												substring(course_code,1,2)='DU')												
									ORDER BY course_code");
		while($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM))
			{
			$course_code=$course_row[0];
			$division_code=$specialization;
			mysqli_query($conn,"INSERT INTO tbl_students_courses (prn_no,year_code,division_code,course_code) VALUES
								('$prn_no','$year_code','$division_code','$course_code')");
			}
		}	
		else
		{
		// Set division code for major and minor specialization
			if ($specialization=="MKTG_FIN") {
				$major="MKTG";
				$minor1="MKTG_Common";
				$minor2="FIN_Common";
			} else if ($specialization=="MKTG_HR") {
				$major="MKTG";
				$minor1="MKTG_Common";
				$minor2="HR_Common";
			} else if ($specialization=="MKTG_IT") {
				$major="MKTG";
				$minor1="MKTG_Common";
				$minor2="IT_Common";
			} else if ($specialization=="MKTG_OMSCM") {
				$major="MKTG";
				$minor1="MKTG_Common";
				$minor2="OMSCM_Common";
			} else if ($specialization=="MKTG_BA") {
				$major="MKTG";
				$minor1="MKTG_Common";
				$minor2="BA_Common";
			} else if ($specialization=="FIN_MKTG") {
				$major="FIN";
				$minor1="FIN_Common";
				$minor2="MKTG_Common";
			} else if ($specialization=="FIN_HR") {
				$major="FIN";
				$minor1="FIN_Common";
				$minor2="HR_Common";
			} else if ($specialization=="FIN_IT") {
				$major="FIN";
				$minor1="FIN_Common";
				$minor2="IT_Common";
			} else if ($specialization=="FIN_OMSCM") {
				$major="FIN";
				$minor1="FIN_Common";
				$minor2="OMSCM_Common";
			} else if ($specialization=="FIN_BA") {
				$major="FIN";
				$minor1="FIN_Common";
				$minor2="BA_Common";
			} else if ($specialization=="HR_MKTG") {
				$major="HR";
				$minor1="HR_Common";
				$minor2="MKTG_Common";
			} else if ($specialization=="HR_FIN") {
				$major="HR";
				$minor1="HR_Common";
				$minor2="FIN_Common";
			} else if ($specialization=="HR_IT") {
				$major="HR";
				$minor1="HR_Common";
				$minor2="IT_Common";
			} else if ($specialization=="HR_OMSCM") {
				$major="HR";
				$minor1="HR_Common";
				$minor2="OMSCM_Common";			
			} else if ($specialization=="HR_BA") {
				$major="HR";
				$minor1="HR_Common";
				$minor2="BA_Common";
			} else if ($specialization=="IT_MKTG") {
				$major="IT";
				$minor1="IT_Common";
				$minor2="MKTG_Common";
			} else if ($specialization=="IT_FIN") {
				$major="IT";
				$minor1="IT_Common";
				$minor2="FIN_Common";
			} else if ($specialization=="IT_HR") {
				$major="IT";
				$minor1="IT_Common";
				$minor2="HR_Common";
			} else if ($specialization=="IT_OMSCM") {
				$major="IT";
				$minor1="IT_Common";
				$minor2="OMSCM_Common";
			} else if ($specialization=="IT_BA") {
				$major="IT";
				$minor1="IT_Common";
				$minor2="BA_Common";
			} else if ($specialization=="OMSCM_MKTG") {
				$major="OMSCM";
				$minor1="OMSCM_Common";
				$minor2="MKTG_Common";
			} else if ($specialization=="OMSCM_FIN") {
				$major="OMSCM";
				$minor1="OMSCM_Common";
				$minor2="FIN_Common";
			} else if ($specialization=="OMSCM_HR") {
				$major="OMSCM";
				$minor1="OMSCM_Common";
				$minor2="HR_Common";
			} else if ($specialization=="OMSCM_IT") {
				$major="OMSCM";
				$minor1="OMSCM_Common";
				$minor2="IT_Common";
			} else if ($specialization=="OMSCM_BA") {
				$major="OMSCM";
				$minor1="OMSCM_Common";
				$minor2="BA_Common";
			} else if ($specialization=="BA_MKTG") {
				$major="BA";
				$minor1="BA_Common";
				$minor2="MKTG_Common";
			} else if ($specialization=="BA_FIN") {
				$major="BA";
				$minor1="BA_Common";
				$minor2="FIN_Common";
			} else if ($specialization=="BA_HR") {
				$major="BA";
				$minor1="BA_Common";
				$minor2="HR_Common";
			} else if ($specialization=="BA_IT") {
				$major="BA";
				$minor1="BA_Common";
				$minor2="IT_Common";
			} else {                                //if ($specialization="BA_OMSCM")
				$major="BA";
				$minor1="BA_Common";
				$minor2="OMSCM_Common";
			}
			// First select and add the common courses
			$division_code="Common";
			$course_result=mysqli_query($conn,"SELECT course_code FROM tbl_specialization_wise_courses WHERE year_code='$year_code' AND 
			                                   division_code='$division_code' AND
											   (substring(course_code,1,2)='$tri_string_1' OR 
											    substring(course_code,1,2)='$tri_string_2' OR
												substring(course_code,1,2)='DU'
											   )
											   
											   ORDER BY course_code"); 
			while($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM))
				{
				$course_code=$course_row[0];
				mysqli_query($conn,"INSERT INTO tbl_students_courses (prn_no,year_code,division_code,course_code) VALUES
									('$prn_no','$year_code','$division_code','$course_code')");		
				}
			//Now select and add Major courses
			$division_code=$major;
			$course_result=mysqli_query($conn,"SELECT course_code FROM tbl_specialization_wise_courses WHERE year_code='$year_code' AND
										division_code='$division_code' AND
											   (substring(course_code,1,2)='$tri_string_1' OR 
											    substring(course_code,1,2)='$tri_string_2')
												ORDER BY course_code");
			while($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM))
				{
				$course_code=$course_row[0];
				mysqli_query($conn,"INSERT INTO tbl_students_courses (prn_no,year_code,division_code,course_code) VALUES
									('$prn_no','$year_code','$division_code','$course_code')");		
				}
			//Now select and add Minor1 courses
			$division_code=$minor1;
			$course_result=mysqli_query($conn,"SELECT course_code FROM tbl_specialization_wise_courses WHERE year_code='$year_code' AND
										division_code='$division_code' AND
											   (substring(course_code,1,2)='$tri_string_1' OR 
											    substring(course_code,1,2)='$tri_string_2')
										ORDER BY course_code");
			while($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM))
				{
				$course_code=$course_row[0];
				mysqli_query($conn,"INSERT INTO tbl_students_courses (prn_no,year_code,division_code,course_code) VALUES
									('$prn_no','$year_code','$division_code','$course_code')");		
				}
			//Now select and add Minor2 courses
			$division_code=$minor2;
			$course_result=mysqli_query($conn,"SELECT course_code FROM tbl_specialization_wise_courses WHERE year_code='$year_code' AND
										division_code='$division_code' AND
											   (substring(course_code,1,2)='$tri_string_1' OR 
											    substring(course_code,1,2)='$tri_string_2')
										ORDER BY course_code");
			while($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM))
				{
				$course_code=$course_row[0];
				mysqli_query($conn,"INSERT INTO tbl_students_courses (prn_no,year_code,division_code,course_code) VALUES
									('$prn_no','$year_code','$division_code','$course_code')");		
				}
		}	
	  }
       echo "Courses registered for ".$student_count." students"."<BR>";
	}
}
?>

</body>
</html>
