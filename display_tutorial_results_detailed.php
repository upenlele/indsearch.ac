<html>
<title>Display detailed tutorial result for the group</title>
<h1>Display detailed tutorial result for the group</h1>

<head>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-43LFLPHKYM');
</script>

<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>

<body>
<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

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
<?PHP 
session_start();
$prog_name=$_SESSION['prog_name'];
?>

<body>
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
  <td>Division/Specialization: <select name="division_code" id="division_code" onchange="change_division()"> 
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
   <p> </p>
   <td><input type="submit" name="search" value="Display Results"></td>
   </tr>
</form>

<?php
require_once('conn.php');
if(isset($_POST['search']))
{
$year_code= $_POST['year_code'];
$division_code= $_POST['division_code'];
$course_code=$_POST['course_code'];
$test_code= $_POST['test_code'];

$course_result=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
$course_row=mysqli_fetch_array($course_result,MYSQLI_NUM);
$course_name = $course_row[0];

echo "--------------------------------------------"."<br>";
echo "Year code     :".$year_code."<br>";
echo "Division code :".$division_code."<br>";
echo "Subject       :".$course_code." - ".$course_name."<br>";
echo "Tutorial code :".$test_code."<br>";
echo "</br>";
$student_result = mysqli_query($conn,"SELECT DISTINCT prn_no FROM tbl_student_response WHERE year_code='$year_code' AND division_code='$division_code' 
                            AND course_code='$course_code' AND test_code='$test_code' ORDER BY prn_no ASC");
while ($student_row=mysqli_fetch_array($student_result,MYSQLI_NUM))
  {
   $prn_no = $student_row[0];
   $name_query = mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
   $name_row = mysqli_fetch_array($name_query,MYSQLI_NUM);
   $student_name = $name_row[0];   
   $total_marks=0;
   $sr_no=0;
   $dummy="";
   $dummy1="Total marks";
		echo "<font color='black'>"."</br>";
		echo "--------------------------------------------"."<br>";
		echo "PRN NO.       :".$prn_no."</br>";
		echo "Student Name  :".$student_name."</br>";
		echo "Tutorial code :".$test_code."<br>";
		echo "</br>";
		echo "<table border='2'>"; 
		echo "<th>Q.No.</th><th>Question</th><th>Option selected</th><th>Correct Option</th><th>Marks</th>";
		$result = mysqli_query($conn,"SELECT question_id,student_answer,marks_obtained FROM tbl_student_response 
									WHERE prn_no='$prn_no' AND test_code='$test_code' AND test_status='Completed' ORDER BY question_id");
		while($row=mysqli_fetch_array($result,MYSQLI_NUM))
		{ echo "<tr>";
		   $sr_no=$sr_no+1;
		   $question_id=$row[0];
		   $student_answer=$row[1];
		   $marks_obtained=$row[2];
		   $total_marks=$total_marks + $marks_obtained;
		   $get_test=mysqli_query($conn,"SELECT question_description,correct_option FROM tbl_tests_data 
						 WHERE test_code='$test_code' AND question_id='$question_id'");
		   $test_row=mysqli_fetch_array($get_test,MYSQLI_NUM);
		   $question_description=$test_row[0];
		   $correct_option=$test_row[1];
		   echo "<td align='center' style='width:40px'>".$sr_no."</td>";
		   echo "<td align='left' style='width:400px'>".$question_description."</td>";
		   echo "<td align='left' style='width:100px'>".$student_answer."</td>";   
		   echo "<td align='left' style='width:100px'>".$correct_option."</td>";   
		   echo "<td align='center' style='width:60px'>".$marks_obtained."</td>";   
		   echo "</tr>";
			}
		   echo "<tr>";
		   echo "<td align='center' style='width:40px'>".$dummy."</td>";
		   echo "<td align='center' style='width:40px'>".$dummy."</td>";
		   echo "<td align='center' style='width:40px'>".$dummy."</td>";
		   echo "<td align='center' style='width:40px'>".$dummy1."</td>";
		   echo "<td align='center' style='width:40px'>".number_format((float)$total_marks, 2, '.', '')."</td>";   
		   echo "</tr>";
		   echo "</table>";
        
	}
}
?>

</body>
</html>
