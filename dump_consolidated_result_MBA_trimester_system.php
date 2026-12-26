<html>
<title>Display Consolidated Result for all Subjects</title>
<h1>Display Consolidated Result for all Subjects</h1>

<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>
<body>

<?PHP 
session_start();
$prog_name=$_SESSION['prog_name'];
?>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<form id="form1" name="form1" method="post" >
   <tr>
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
   <tr>
   <td><input type="submit" name="next" id="next" value="Show Results"></td>
   </tr>
</form>

<?php
if(isset($_POST['next']))
{
$year_code=$_POST['year_code'];
require_once('conn.php');
		 
// Get course details from tbl_specialization_wise_courses			 
$course_result = mysqli_query($conn,"SELECT course_code,course_credits FROM tbl_specialization_wise_courses 
                              WHERE year_code='$year_code' AND course_code<>'DU' 
							  AND course_code<>'500' ORDER BY course_code ASC");
echo "<table border='2'>";
echo "<tr>";
echo "<th>Course Code</th><th>PRN No</th><th>Student Name</th><th>Total Weighted Marks</th>";
while($course_row=mysqli_fetch_array($course_result,MYSQLI_NUM)){
	$course_code=$course_row[0];
	$course_credits=$course_row[1];
	$students_query=mysqli_query($conn,"SELECT prn_no FROM tbl_students_courses 
	                WHERE year_code='$year_code' AND course_code='$course_code' ORDER BY prn_no");
	while($student_record=mysqli_fetch_array($students_query,MYSQLI_NUM)){
		$prn_no=$student_record[0];
		// Fetch student name
		$name_query=mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
		$name_record=mysqli_fetch_array($name_query,MYSQLI_NUM);
		$student_name=$name_record[0];
		// Fetch DU marks for the student
		$DU_query=mysqli_query($conn,"SELECT marks_obtained FROM tbl_students_marks WHERE prn_no='$prn_no'
		                       AND course_code='DU'");
		$DU_record=mysqli_fetch_array($DU_query,MYSQLI_NUM);
		$DU_marks_obtained=$DU_record[0];
		// Fetch DU max marks
		$DU_max_query=mysqli_query($conn,"SELECT max_marks FROM tbl_exams WHERE course_code='DU'");
		$DU_max_record=mysqli_fetch_array($DU_max_query,MYSQLI_NUM);
		$DU_max_marks=$DU_max_record[0];
		// DU marks are out of 5
		$DU_marks=($DU_marks_obtained)*5.0/$DU_max_marks;
		$DU_marks=round($DU_marks,0);

        // Initialize total marks with DU marks only for full credit subjects
        if($course_credits==3){
		   $total_marks=$DU_marks;
		}else{
		   $total_marks=0.0;
		}

		$test_marks=0.0;
		
        $marks_query = mysqli_query($conn,"SELECT test_type,sum(marks_obtained) FROM `tbl_students_marks` 
                       where course_code='$course_code' AND prn_no='$prn_no' group by test_type");
	    while($marks_record=mysqli_fetch_array($marks_query,MYSQLI_NUM)){
			$test_type=$marks_record[0];
			$marks_obtained=$marks_record[1];
			// Get maximum marks for the exam
			$max_query=mysqli_query($conn,"SELECT test_type,SUM(max_marks) FROM tbl_exams 
			           WHERE course_code='$course_code' AND test_type='$test_type' GROUP BY test_type"); 
			$max_record=mysqli_fetch_array($max_query,MYSQLI_NUM);
			$max_marks=$max_record[1];
			// Now calculate total marks as per course credits

			// Full credit courses		
			if($course_credits==3){
				if($test_type=='Tutorial'){
					$test_marks=($marks_obtained*20.0)/$max_marks;
				}
				if($test_type=='Mid Term Exam'){
					$test_marks=($marks_obtained*25.0)/$max_marks;
				}
			}

            // Half credit courses
			if($course_credits==2){
				if($test_type=='Tutorial'){
					$test_marks=($marks_obtained*10.0)/$max_marks;
				}
				if($test_type=='Mid Term Exam'){
					$test_marks=($marks_obtained*15.0)/$max_marks;
				}
			}

            // Quarter credit courses
			if($course_credits==1){
				if($test_type=='Evaluation 1'){
					$test_marks=($marks_obtained*12.0)/$max_marks;
				}
				if($test_type=='Evaluation 2'){
					$test_marks=($marks_obtained*13.0)/$max_marks;
				}
			}		
			$total_marks=$total_marks+round($test_marks,0);
			$test_marks=0;
		}
		echo "<tr>";
			echo "<td align='center'>".$course_code."</td>";
			echo "<td>".$prn_no."</td>";
			echo "<td>".$student_name."</td>";
			echo "<td align='center'>".round($total_marks,0)."</td>";
		echo "</tr>";		
	}
}
}							  
?>

</body>
</html>