<html>
<title>Copy Tutorial Results to Exams</title>
<h1>Copy Tutorial Results to Exams</h1>

<?php
error_reporting(~E_NOTICE);
session_start();
$test_code=$_SESSION['test_code'];
$prog_name=$_SESSION['prog_name'];

?>
<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>

<body>

<script type="text/javascript">

 function change_division()
{
	document.getElementById("course_code").innerHTML="";
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getCoursesByDivision.php?year_code="+document.getElementById("year_code").value+
	            "&division_code="+document.getElementById("division_code").value,false);
	xmlhttp.send(null);
	document.getElementById("course_code").innerHTML=xmlhttp.responseText;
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



<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<form action="" method="post" >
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
   
   <p>
   <td>Division/Specialization: <select type="text" name="division_code" id="division_code" onchange="change_division()"></td>
             <option value="">Select</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT * FROM tbl_specializations ORDER BY div_specialization");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
			</select></td>
  </p>
  
   <p>
   <td>Subject : 
   <select id="course_code" name="course_code" onchange="change_course()">
   <option>Select</option>
   </select>
   </td>
    </p>   

   <p>
   <td>Tutorial : 
    <select id="test_code" name="test_code" >
   <option>Select</option>
   </select>
   </td>
    </p> 

  <td>Exam type&nbsp&nbsp&nbsp&nbsp: <select name="test_type" id="test_type" >
                                 <option value="">Select</option>
 									echo "<option value='Tutorial'>Tutorial</option>";
									echo "<option value='Evaluation 1'>Evaluation 1</option>";
									echo "<option value='Evaluation 2'>Evaluation 2</option>";
                           </select></td>
  </p>
	
   <p>
   <td><input type="submit" name="search" value="Copy Tutorial Results to Exams"></td>
   </p>
   </tr>
</form>

<?php
session_start();
if(isset($_POST['search']))
{
$year_code= $_POST['year_code'];
$division_code= $_POST['division_code'];
$course_code= $_POST['course_code'];
$test_code= $_POST['test_code'];
$test_type= $_POST['test_type'];
$max_marks = 0.00;
require_once('conn.php');
// Get number of questions for the test from test assignment table and maximum marks from test data table
$test_result = mysqli_query($conn,"SELECT no_of_questions FROM tbl_test_assignment WHERE year_code='$year_code' 
                            AND division_code='$division_code' AND course_code='$course_code'
                            AND test_code='$test_code'");
$test_row=mysqli_fetch_array($test_result,MYSQLI_NUM);
$no_of_questions=$test_row[0];

// Now calculate the max marks from tbl test data
$test_data = mysqli_query($conn,"SELECT max_marks FROM tbl_tests_data WHERE course_code='$course_code' AND test_code='$test_code'");
    $test_data_row=mysqli_fetch_array($test_data,MYSQLI_NUM);
	$max_marks=$no_of_questions*$test_data_row[0];

// Get students marks for the tutorial
$result = mysqli_query($conn,"SELECT prn_no,SUM(marks_obtained) FROM tbl_student_response WHERE year_code='$year_code' 
                            AND division_code='$division_code' AND course_code='$course_code'
                            AND test_code='$test_code' GROUP BY prn_no ORDER BY prn_no");

// Check if exam has been added to tbl_exams
$result1=mysqli_query($conn,"SELECT COUNT(test_code) FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                            AND course_code='$course_code' AND test_code='$test_code' AND test_type='$test_type'");
$row1=mysqli_fetch_array($result1,MYSQLI_NUM);	
// Insert or update Exams table. Add test_type as Tutorial
if ($row1[0]==0) {
    	mysqli_query($conn,"INSERT INTO tbl_exams (year_code,division_code,course_code,test_code,max_marks,test_type)
	               VALUES ('$year_code','$division_code','$course_code','$test_code','$max_marks','$test_type')");
  } else {
        mysqli_query($conn,"UPDATE tbl_exams SET max_marks='$max_marks',test_type='$test_type' WHERE year_code='$year_code' AND 
		           division_code='$division_code' AND course_code='$course_code' AND test_code='$test_code'");
}	
							
// Check if exam file is already updated in tbl_students_marks
$exam_result=mysqli_query($conn,"SELECT COUNT(*) FROM tbl_students_marks WHERE year_code='$year_code' AND division_code='$division_code' 
                            AND course_code='$course_code' AND test_code='$test_code'");
$exam_row=mysqli_fetch_array($exam_result,MYSQLI_NUM);


// Add or Update records in tbl_students_marks
if ($exam_row[0]==0){
   while($row=mysqli_fetch_array($result,MYSQLI_NUM))
   {
	   $prn_no=$row[0];
	   $marks_obtained=$row[1];
	   $insert_record=mysqli_query($conn,"INSERT INTO tbl_students_marks (prn_no,year_code,division_code,course_code,test_code,marks_obtained,test_type)
	               VALUES ('$prn_no','$year_code','$division_code','$course_code','$test_code','$marks_obtained','$test_type')");	   
   }
   } else {
   while($row=mysqli_fetch_array($result,MYSQLI_NUM))
   {
	   $prn_no=$row[0];
	   $marks_obtained=$row[1];
	   mysqli_query($conn,"UPDATE tbl_students_marks SET marks_obtained='$marks_obtained', test_type='$test_type'
               	   WHERE prn_no='$prn_no' AND year_code='$year_code' AND division_code='$division_code' 
				   AND course_code='$course_code' AND test_code='$test_code'");
   }	  
   }
echo "--------------------------------------------"."</br>";
echo "Tutorial results copied to Exams successfully"."</br>";
   }	

?>

</body>
</html>