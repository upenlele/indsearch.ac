<html>

<title>Reset Test Status for Student</title>
<h1>Reset Test Status for Student</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>


<form id="form1" name="form1" method="post">
   <tr>
   <p> </p>
   <td>PRN No : <input type="text" name="prn_no" id="prn_no" name="prn_no" size=10> </td>    
   <p> </p>
   <p> </p>
   <td>Tutorial code : <select name="test_code" id="test_code">
             <option value="">Select tutorial/exam     ...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT DISTINCT test_code FROM tbl_test_assignment WHERE assigned_status='Assigned'
                          ORDER BY test_code");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
         </select></td>     
   <p> </p>
   
   <td><input type="submit" name="submit" id="submit" value="Reset Test Status"></td>
   <p> </p>
   </tr>
</form>

<?php
if(isset($_POST['submit']))
{
require_once('conn.php');
$prn_no=$_POST['prn_no'];
$test_code=$_POST['test_code'];
// First delete the existing test data for the student
mysqli_query($conn,"DELETE FROM tbl_student_response WHERE prn_no='$prn_no' AND test_code='$test_code'");
// Get course code from tests data
$test_result=mysqli_query($conn,"SELECT DISTINCT course_code FROM tbl_tests_data WHERE test_code='$test_code'");
$test_row=mysqli_fetch_array($test_result,MYSQLI_NUM);
$course_code=$test_row[0];
// Now get year code and division code from students courses table
$course_result=mysqli_query($conn,"SELECT year_code,division_code FROM tbl_students_courses WHERE prn_no='$prn_no'
                          AND course_code='$course_code'");
$course_row=mysqli_fetch_array($course_result,MYSQLI_NUM);
        $year_code=$course_row[0];
        $division_code=$course_row[1];
// Get number of questions from test assignment data
$test_assignment=mysqli_query($conn,"SELECT no_of_questions FROM tbl_test_assignment WHERE year_code='$year_code' AND
                 division_code='$division_code' AND course_code='$course_code' AND test_code='$test_code'");
$test_questions=mysqli_fetch_array($test_assignment,MYSQLI_NUM);
        $no_of_questions = $test_questions[0];
		$student_answer="";
		$marks_obtained=0;
		$test_status="";
		$count_result=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_tests_data WHERE test_code='$test_code'");
		$count_row=mysqli_fetch_array($count_result,MYSQLI_NUM);
		$question_count=$count_row[0]-1;	
		$get_test=mysqli_query($conn,"SELECT question_id FROM tbl_tests_data WHERE test_code='$test_code'
		                        ORDER BY question_id ASC");
		$q_array=range(0,$question_count);
		$i=0;
		while($test_row=mysqli_fetch_array($get_test,MYSQLI_NUM))
		{
			$q_array[$i]=$test_row[0];
		}
		shuffle($q_array);
		$j=0;
		while($j<$no_of_questions)
		{
			$question_id=$q_array[$j];
			echo $question_id.",";
		    $insert_result=mysqli_query($conn,"INSERT INTO tbl_student_response (prn_no,year_code,division_code,course_code,test_code,question_id,
			       student_answer,marks_obtained,test_status) VALUES ('$prn_no','$year_code','$division_code','$course_code','$test_code','$question_id',
				   '$student_answer','$marks_obtained','$test_status')");
				   $j=$j+1;
		}
// Ensure that the test status is blank and marks_obtained = 0
$student_test=mysqli_query($conn,"UPDATE tbl_student_response SET test_status='', student_answer='', marks_obtained=0 
                           WHERE test_code='$test_code' AND prn_no='$prn_no'");
if($student_test)
{
	echo "</br>";
	echo $test_code." has been reset for ".$prn_no;
}else{
	echo "Error in re-setting the test";
}
}
?>
</body>
</html>