<!DOCTYPE html>
<html>
<body>

<?PHP
session_start();
error_reporting(0);
$prn_no="dummy";
$start_time=$_SESSION['last_login_timestamp'];
$test_code=$_POST['test_code'];
$course_code=$_POST['course_code'];
$year_code="dummy";
$division_code="dummy";
$prog_name=$_SESSION['prog_name'];
$max_questions=$_SESSION['max_questions'];
$max_marks=$_SESSION['max_marks'];

$total_marks=0;
$total_marks_obtained=0;
$last_question=0;
$question_count=0;
require_once('conn.php');
$a=0;

if(isset($_POST['next'])){
	    $elapsed_time=(time()-$start_time)/60;
		$remaining_time=60.00-$elapsed_time;
		echo "<font color='red'>".round($remaining_time,0)." minutes remaining";
		echo "<font color='black'>";
		if($remaining_time<=0){
			header("location:user_logout.php");
		}
		$a=$_POST['a'];
		if (isset($_POST['answer'])){
		     $student_answer=trim($_POST['answer']);
		} else {
			$student_answer="";
		}
		$prn_no="dummy";
		$test_code=$_POST['test_code'];
		$question_id=$_POST['question_id'];
		$correct_option=trim($_POST['correct_option']);
		$max_marks=$_POST['max_marks'];
		$total_marks=$total_marks+$max_marks;
		if ($student_answer==$correct_option)
		{
			$marks_obtained = $max_marks;
			$total_marks_obtained=$total_marks_obtained+$marks_obtained;
		} else {
			$marks_obtained = 0;
		}
		$test_status="Completed";
		$total_marks=$total_marks+$marks_obtained;
        $result=mysqli_query($conn,"UPDATE tbl_student_response SET student_answer='$student_answer',marks_obtained='$marks_obtained',test_status='$test_status' 
		     WHERE prn_no='$prn_no' AND test_code='$test_code' AND question_id='$question_id'");
	}
	if(!isset($a)){
		$a=0;
	}
 	$student_test=mysqli_query($conn,"SELECT question_id,test_status FROM tbl_student_response WHERE test_code='$test_code' AND prn_no='$prn_no' LIMIT 1 OFFSET $a");
    $student_test_row=mysqli_fetch_array($student_test,MYSQLI_NUM);
	$question_id=$student_test_row[0];
	$completion_status=trim($student_test_row[1]);
    if ($completion_status=="Completed") {
		echo "</br>";
		echo "You have already completed this tutorial.";
		echo "</br>";
		echo "Please contact your instructor.";
		echo "</br>";
		echo "<form id='form' name='form2' method='post' action='menu.php' >";
        echo "<tr>";
        echo "<p>";
        echo "<td><input type='submit' name='exit' id='exit' value='Back to Main Menu'></td>";
        echo "</tr>";
        echo "</form>";
	} else {	
 	$test_data=mysqli_query($conn,"SELECT test_code,question_id,question_type,question_description,option_1,option_2,option_3,option_4,correct_option,max_marks 
                    	FROM tbl_tests_data WHERE test_code='$test_code' AND question_id='$question_id'");
	$max_questions_result=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_student_response WHERE test_code='$test_code' AND prn_no='$prn_no'");
	$max_questions_row=mysqli_fetch_array($max_questions_result,MYSQLI_NUM);
	$max_questions=$max_questions_row[0];
    $question_count=$question_count+1;
	echo "<form method='post' action=''>";
	while ($row = mysqli_fetch_array($test_data,MYSQLI_NUM))
	{
        $option_1=htmlentities($row[4],ENT_QUOTES);
		$option_2=htmlentities($row[5],ENT_QUOTES);
		$option_3=htmlentities($row[6],ENT_QUOTES);
		$option_4=htmlentities($row[7],ENT_QUOTES);
		$correct_option=htmlentities($row[8],ENT_QUOTES);
		$question_count=$question_count+1;
		$max_marks=$row[9];
		$question_type=$row[2];
		$question_count=$a+1;
		echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp"."<h2>".$row['0']."</h3>";
		echo "</br>";
		echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspQuestion No. :&nbsp&nbsp".$question_count."<br/>";
		
		echo "<p class='formfield'>";
        echo "<label for='question_description'></label>";
        echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<textarea name='question_description' id='question_description' rows='8' cols='50' >".$row['3']."</textarea>";
        echo "</p>"; 
        echo "<style>";
        echo "p.formfield * { vertical-align: top; }";
		echo "p.formfield * {font-size: 15px;}";
        echo "</style>";
		
		if ($question_type=="MCQ") {
		echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type='radio' id='answer' name='answer' value='$option_1' >" .$row['4']."<br/>";
		echo "</br>";
		echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type='radio' id='answer' name='answer' value='$option_2'>" .$row['5']."<br/>";
		echo "</br>";
		echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type='radio' id='answer' name='answer' value='$option_3'>" .$row['6']."<br/>";
		echo "</br>";
		echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type='radio' id='answer' name='answer' value='$option_4'>" .$row['7']."<br/>";
		echo "<br/>";
		} else {
		echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type='radio' id='answer' name='answer' value='$option_1'>" .$row['4']."<br/>";
		echo "</br>";
		echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type='radio' id='answer' name='answer' value='$option_2'>" .$row['5']."<br/>";
		echo "</br>";
		echo "</br>";
		echo "</br>";
		echo "</br>";
		echo "</br>";
		}
		if ($question_count==$max_questions) {
			$last_question=1;
			echo "<font color='red'>"."&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspThis is the last question. Press next button to submit your answers."."</br>";
		}
		
		echo "<br/>";
		
	$b=$a+1;
	echo "<input type='hidden' value='$b' name='a'>";
	
	echo "<input type='hidden' value='$prn_no' name='prn_no'>";
	echo "<input type='hidden' value='$test_code' name='test_code'>";
	echo "<input type='hidden' value='$question_id' name='question_id'>";
	echo "<input type='hidden' value='$correct_option' name='correct_option'>";
	echo "<input type='hidden' value='$max_marks' name='max_marks' step='0.01'>";
	echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type='submit' name='next' value='next'>";
	echo "<style>";
    echo "input[type='submit'] { font-size: 18px; }";
    echo "</style>";
	}
	echo "</form>";
	$qs=$a+1;
    if ($qs > $max_questions) {
		$marks_result=mysqli_query($conn,"SELECT SUM(marks_obtained) FROM tbl_student_response WHERE prn_no='$prn_no' AND test_code='$test_code'");
		$result_row=mysqli_fetch_array($marks_result,MYSQLI_NUM);
		$total_marks_obtained=$result_row[0];
		echo "</br>";
		echo $test_code."<BR>";
		echo "Exam is completed.<BR>";
  	    echo "Marks scored = ".$total_marks_obtained;
		// Delete previous record
        $result=mysqli_query($conn,"DELETE FROM tbl_student_response WHERE prn_no='$prn_no' AND test_code='$test_code'");
		echo "</br>";
		echo "<form id='form' name='form2' method='post' action='menu.php' >";
        echo "<tr>";
        echo "<p>";
        echo "<td><input type='submit' name='exit' id='exit' value='Back to Main Menu'></td>";
        echo "</tr>";
        echo "</form>";
	}
	}	
?>
</body>
</html>