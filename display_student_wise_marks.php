<html>
<title>Student Wise Marks Scored</title>
<h1>Student Wise Marks Scored</h1>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RDBVCCPFVB"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RDBVCCPFVB');
</script>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?PHP
session_start();
	// Check if user is inactive for more than 15 minutes. In that case log him out.
	if(isset($_SESSION["name"])){
		if((time()-$_SESSION['last_login_timestamp'])>900){
			header("location:user_logout.php");
		} else{
			$_SESSION['last_login_timestamp']=time();
		}
	}else{
		header("location:user_logout.php");
	}

$prn_no="";
$role = $_SESSION['role'];
if ($role=='student' OR $role=='placement_officer')  {
	$prn_no=$_SESSION['un'];
}
?>

<form id="form1" name="form1" method="post" >
   <tr>
   <p> </p>
   <?PHP
     if ($role=='student' OR $role=='placement_officer') {
   ?>
          PRN No. : <input type="text" name="prn_no" id="prn_no" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $prn_no; ?>"> 
	<?PHP } else { ?>
      <td>Student : <select type="text" name="prn_no" id="prn_no" ></td>
             <?php 
             require_once('conn.php');
             $prn_list = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students WHERE student_status='Registered' ORDER BY student_name ASC");
             while($prn_row = mysqli_fetch_array($prn_list)):;?>
            <option value="<?php echo $prn_row[0];?>"><?php echo $prn_row[1];?></option>
            <?php endwhile;?>
			</select></td>
	<?PHP } ?>
   <p> </p>
   <td><input type="submit" name="next" id="next" value="Show Results"></td>
   </tr>
</form>

<?php
if(isset($_POST['next']))
{
$prn_no=$_POST['prn_no'];
require_once('conn.php');
$name_result = mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
$student_name=$name_row[0];
echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "PRN No.:&nbsp".$prn_no."</br>";
echo "Name &nbsp&nbsp&nbsp&nbsp:&nbsp".$student_name."</br>";
echo "         "."</br>";
$course_result = mysqli_query($conn,"SELECT year_code,division_code,course_code FROM tbl_students_courses WHERE prn_no='$prn_no' 
                              ORDER BY course_code ASC");
while($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM))
{
	$year_code=$course_row[0];
	$division_code=$course_row[1];
	$course_code=$course_row[2];
    $course_name_result = mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
    $course_name_row = mysqli_fetch_array($course_name_result,MYSQLI_NUM);
    $course_name = $course_name_row[0];	
	echo "Subject :".$course_name."</br>";
	$exams_list = mysqli_query($conn,"SELECT test_code FROM tbl_exams WHERE course_code='$course_code' AND year_code='$year_code'
	                           AND division_code='$division_code' ORDER BY test_code ASC");
	echo "<table border='2'>";
    echo "<tr>";
    echo "<td>"."Exams ==>"."</td>";
	while($exam_row=mysqli_fetch_array($exams_list,MYSQLI_NUM))
	{
		$test_code=$exam_row[0];
        echo "<td align='center'>".$test_code."</td>";
	}
	echo "<td align='center'>"."Total marks"."</td>";
    echo "</tr>";	
	echo "<tr>";
	echo "<td>"."Marks ==>"."</td>";
	$test_result = mysqli_query($conn,"SELECT course_code,test_code,marks_obtained FROM tbl_students_marks WHERE prn_no='$prn_no' 
                                AND course_code='$course_code' ORDER BY course_code ASC, test_code ASC");
	$total_marks=0;
	while($test_row=mysqli_fetch_array($test_result,MYSQLI_NUM))
	{
		$marks_obtained=$test_row[2];
		$total_marks=$total_marks + $marks_obtained;
        echo "<td align='center'>".$marks_obtained."</td>";
	}
        echo "<td align='center'>".number_format((float)$total_marks, 2, '.', '')."</td>";
    echo "</tr>";	
	echo "</table>";
    echo "</br>";		
}
}

?>

</body>
</html>