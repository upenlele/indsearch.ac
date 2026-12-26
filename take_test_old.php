<!DOCTYPE html>
<html>
<body>

<?PHP
session_start();
error_reporting(0);
$start_time=$_SESSION['last_login_timestamp'];
$prn_no=$_SESSION['prn_no'];
$test_code=$_POST['test_code'];
$year_code=$_SESSION['year_code'];
$division_code=$_SESSION['division_code'];
$prog_name=$_SESSION['prog_name'];

require_once('conn.php');

// Get seat number if it is Final examination
$seat_no="";
$result=mysqli_query($conn,"SELECT seat_no,student_name FROM tbl_exam_seat_numbers WHERE prn_no='$prn_no'");
if (mysqli_num_rows($result)<>0) {
   $seat_row=mysqli_fetch_array($result,MYSQLI_NUM);
   $seat_no=$seat_row[0];
   $student_name=$seat_row[1];
}

// Get course name for the tutorials table and courses table
$course_query=mysqli_query($conn,"SELECT tbl_courses.course_name FROM tbl_courses
                                INNER JOIN tbl_tests_data 
								ON tbl_courses.course_code=tbl_tests_data.course_code
								WHERE tbl_tests_data.test_code='$test_code'");
$course_record=mysqli_fetch_array($course_query,MYSQLI_NUM);
$course_name=$course_record[0];

$total_marks=0;
$total_marks_obtained=0;
$last_question=0;
$question_count=0;

// Find the number of questions in the test_code
$test_query=mysqli_query($conn,"SELECT no_of_questions FROM tbl_test_assignment WHERE test_code='$test_code'");
$test_record=mysqli_fetch_array($test_query,MYSQLI_NUM);
$total_questions=$test_record[0];

$a=0;

if(isset($_POST['next'])){
	    // display remaining time
	    $elapsed_time=(time()-$start_time)/60;
		if($total_questions<50){
		  $remaining_time=40.00-$elapsed_time;
		}else{
		  $remaining_time=60.00-$elapsed_time;
		}
		echo "<font color='red'>".round($remaining_time,0)." minutes remaining";
		echo "<font color='black'>";
		// logout the user if remaining time is <= 0
		if($remaining_time<=0){
			header("location:user_logout.php");
		}
        // attempt next question
		$a=$_POST['a'];
		if (isset($_POST['answer'])){
		     $student_answer=trim($_POST['answer']);
		} else {
			$student_answer="";
		}
		$prn_no=$_POST['prn_no'];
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
	$max_questions_result=mysqli_query($conn,"SELECT COUNT(question_id) FROM tbl_student_response WHERE test_code='$test_code' AND prn_no='$prn_no'");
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
		if ($seat_no <> "") {
		   echo "Seat Number : ".$seat_no."<BR>";
		   echo "Student Name: ".$student_name."<BR>";  
		}
 	    echo "Course Name : ".$course_name."<BR>";  
 	    echo "Exam name   : ".$test_code."<BR>";  
		echo "Exam date   : ".date("d/M/Y")."<BR>";  
		echo "You have successfully completed the examination."."<BR>";
		/* Comment out the if clause if marks are to be displayed to the student.
		if ($prog_name=='MBA') {
		  echo "</br>";
		  echo "Marks scored = ".$total_marks_obtained;
	     }             */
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