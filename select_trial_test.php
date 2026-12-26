<!DOCTYPE html>
<html>
<title>Conduct trial tutorial</title>
<h1>Conduct trial tutorial</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<script type="text/javascript">

function validateForm()
{ var course_code=document.form1.course_code.value;
  var test_code=document.form1.test_code.value;
  if(course_code=="" || test_code=="")
  { document.getElementById("errorMessage").innerHTML="Please enter course code";return false;	}
}


function change_course()
{
	document.getElementById("test_code").innerHTML="";
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getTutorialsByCourse.php?course_code="+document.getElementById("course_code").value,false);
	xmlhttp.send(null);
	document.getElementById("test_code").innerHTML=xmlhttp.responseText;
}

</script>

<?PHP
session_start();
error_reporting(0);
$prn_no="dummy";
$year_code="dummy";
$division_code="dummy";
$_SESSION['prn_no']=$prn_no;
$_SESSION['year_code']=$year_code;
$_SESSION['division_code']=$division_code;
?>


<form id="form1" name="form1" method="post" onSubmit="return validateForm();" >
  <p>
   Course : <select name="course_code" id="course_code" onchange="change_course()">
             <option value="">Select...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_courses ORDER BY course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select>
  </p> 

   <p>
   Tutorial : 
    <select id="test_code" name="test_code" >
   <option>Select</option>
   </select>
    </p>     
   <p>
       <input type="hidden" name="a" value=0>
       <input type="hidden" name="question_id" value=0>
       <input type="hidden" name="correct_option" value="">
       <input type="hidden" name="max_marks" value=1 step="0.01">
	   
   <input type="submit" name="next" id="next" value="Start Tutorial">
   </p>

</form>

<?PHP
if(isset($_POST['next']))
{
$course_code=$_POST['course_code'];
$test_code=$_POST['test_code'];
$a=$_POST['a'];

// Populate session variables
$_SESSION['course_code']=$course_code;
$_SESSION['test_code']=$test_code;
$_SESSION['a']=$a;
$_SESSION['question_id']=$question_id;
$_SESSION['correct_option']=$correct_option;
$_SESSION['max_marks']=$max_marks; 
require_once('conn.php');

// Delete previous record
$result=mysqli_query($conn,"DELETE FROM tbl_student_response WHERE prn_no='$prn_no' AND test_code='$test_code' AND course_code='$course_code'");
// Add test to dummy student in tbl_student_response
// First get the count of questions
		$get_test_count=mysqli_query($conn,"SELECT count(*) FROM tbl_tests_data WHERE test_code='$test_code' AND course_code='$course_code'"); 
		$q_record=mysqli_fetch_array($get_test_count,MYSQLI_NUM);
		$max_questions=$q_record[0]-1;
		$_SESSION['max_questions']=$max_questions;
// First get the max marks
		$get_test_marks=mysqli_query($conn,"SELECT SUM(max_marks) FROM tbl_tests_data WHERE test_code='$test_code' AND course_code='$course_code'"); 
		$q_record=mysqli_fetch_array($get_test_marks,MYSQLI_NUM);
		$max_marks=$q_record[0];
        $_SESSION['max_marks']=$max_marks; 
// Now create test record for dummy student
		$student_answer="";
		$marks_obtained=0;
		$test_status="";
		$get_test=mysqli_query($conn,"SELECT question_id FROM tbl_tests_data WHERE test_code='$test_code' AND course_code='$course_code' 
		                      ORDER BY question_id ASC");
		$q_array=range(0,$max_questions);
		$i=0;
		while($test_row=mysqli_fetch_array($get_test,MYSQLI_NUM))
		{
			$q_array[$i]=$test_row[0];
			$i=$i+1;
		}
		shuffle($q_array);
		$j=0;
		while($j<=$max_questions)
		{
			$question_id=$q_array[$j];
		    $insert_result=mysqli_query($conn,"INSERT INTO tbl_student_response (prn_no,year_code,division_code,course_code,test_code,question_id,
			       student_answer,marks_obtained,test_status) VALUES ('$prn_no','$year_code','$division_code','$course_code','$test_code','$question_id',
				   '$student_answer','$marks_obtained','$test_status')");
				   $j=$j+1;

		}
		
		include("take_trial_test.php");
}
?>
</body>
</html>