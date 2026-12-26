<!DOCTYPE html>
<html>
<title>Delete Old Trimester Data</title>
<h1>Delete Old Trimester Data</h1>
<!--  This program deletes the data from specific tables of the current semester    -->

<body>

<form id="form3" name="form3" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>


<?PHP 
session_start();
    $prog_name=$_SESSION['prog_name'];
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" >
  <p>
  Select semester/trimester&nbsp&nbsp&nbsp:&nbsp <select id="semester_id" name="semester_id">
                                       <option value="">Select</option>
                                       <option value="1">1</option>
                                       <option value="2">2</option>
                                       <option value="3">3</option>
                                       <option value="4">4</option>
                                       <option value="5">5</option>
                                       <option value="6">6</option>
									   </select>
  </p>

  <p>
  Reset Semester?&nbsp&nbsp&nbsp&nbsp: <select id="user_response" name="user_response">
                                       <option value="">Select</option>
                                       <option value="Yes">Yes</option>
                                       <option value="No">No</option>
									   </select>
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
  </p>
</form>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$semester_id=$_POST['semester_id'];
$user_response = $_POST['user_response'];
if($user_response=="Yes"){
	$clear_courses=mysqli_query($conn,"DELETE FROM tbl_courses WHERE SUBSTRING(course_code,1,1)='$semester_id'");
	$clear_course_allocation=mysqli_query($conn,"DELETE FROM tbl_course_allocation WHERE SUBSTRING(course_code,1,1)='$semester_id'");
	$clear_weekly_sessions=mysqli_query($conn,"DELETE FROM tbl_weekly_sessions WHERE SUBSTRING(course_code,1,1)='$semester_id'");
	$clear_specialization_wise_courses=mysqli_query($conn,"DELETE FROM tbl_specialization_wise_courses WHERE SUBSTRING(course_code,1,1)='$semester_id'");
	$clear_students_courses=mysqli_query($conn,"DELETE FROM tbl_students_courses WHERE SUBSTRING(course_code,1,1)='$semester_id'");
	$clear_lectures=mysqli_query($conn,"DELETE FROM tbl_lectures WHERE SUBSTRING(course_code,1,1)='$semester_id'"); 
	$clear_faculty_comments=mysqli_query($conn,"DELETE FROM tbl_faculty_comments WHERE SUBSTRING(course_code,1,1)='$semester_id'"); 
	$clear_exams=mysqli_query($conn,"DELETE FROM tbl_exams WHERE SUBSTRING(course_code,1,1)='$semester_id'"); 
	$clear_tests_data=mysqli_query($conn,"DELETE FROM tbl_tests_data WHERE SUBSTRING(course_code,1,1)='$semester_id'"); 
	$clear_test_assignment=mysqli_query($conn,"DELETE FROM tbl_test_assignment WHERE SUBSTRING(course_code,1,1)='$semester_id'"); 
	$clear_students_marks=mysqli_query($conn,"DELETE FROM tbl_students_marks WHERE SUBSTRING(course_code,1,1)='$semester_id'");
	$clear_assignments=mysqli_query($conn,"DELETE FROM tbl_assignments WHERE SUBSTRING(course_code,1,1)='$semester_id'");
	$clear_student_attendance=mysqli_query($conn,"DELETE FROM tbl_student_attendance WHERE SUBSTRING(course_code,1,1)='$semester_id'");
	$clear_student_response=mysqli_query($conn,"DELETE FROM tbl_student_response WHERE SUBSTRING(course_code,1,1)='$semester_id'"); 

    echo "---------------------------------------------------------------<br>";
    echo "Following files are being deleted from the website<br>";
    echo "---------------------------------------------------------------<br>";
    $folder="data/students/assignments/".$prog_name."/";
    $files = glob($folder.$semester_id."*");
    foreach ($files as $file) {
            echo $file . "<br>";
            unlink($file);
    }
    // also delete files if they have leading zero in semester id
    $files = glob($folder."0".$semester_id."*");
    foreach ($files as $file) {
            echo $file . "<br>";
            unlink($file);
    }

   }
}
?>

</body>
</html>
