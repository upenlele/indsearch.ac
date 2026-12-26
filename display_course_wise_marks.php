<html>
<title>Display Course Wise Marks</title>
<h1>Display Course Wise Marks</h1>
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

<script type="text/javascript">

function change_division()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getCoursesByDivision.php?year_code="+document.getElementById("year_code").value+
	           "&division_code="+document.getElementById("division_code").value,false);
	xmlhttp.send(null);
	document.getElementById("course_code").innerHTML=xmlhttp.responseText;
}
	
</script>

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
   <p>
   <td>Division/Specialization : <select name="division_code" id="division_code" onchange="change_division()"> 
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
   <select id="course_code" name="course_code">
   <option>Select</option>
   </select>
   </td>
    </p>

   <td><input type="submit" name="next" id="next" value="Show Results"></td>
   </tr>
</form>

<?php
if(isset($_POST['next']))
{
$year_code=$_POST['year_code'];
$division_code=$_POST['division_code'];
$course_code=$_POST['course_code'];
require_once('conn.php');
		 
				 
$name_result = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students ORDER BY prn_no ASC");

$result_list = mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
$course_name_row = mysqli_fetch_array($result_list,MYSQLI_NUM);
$course_name = $course_name_row[0];


echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "Year:     ".$year_code."</br>";
echo "Course:     ".$course_code." ".$course_name."</br>";
echo "Divn/Specialzn. : ".$division_code."</br>";
echo "         "."</br>";

$dummy="";
echo "<table border='2'>";
echo "<tr>";
$grand_total=0;
echo "<td>PRN No.</td>";
echo "<td>Student Name</td>";
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' ORDER BY test_code ASC");

while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
{
	echo "<td>".$exam_row[0]."</td>";
}
echo "<td>"."Total marks"."</td>";
echo "</tr>";

echo "<tr>";
echo "<td>".$dummy."</td>";
echo "<td align='right'>"."Maximum marks==>"."</td>";
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' ORDER BY test_code ASC");
while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
{
	echo "<td align='center'>".$exam_row[1]."</td>";
	$grand_total=$grand_total+$exam_row[1];
}
echo "<td align='center'>".number_format((float)$grand_total, 2, '.', '')."</td>";
echo "</tr>";

$student_result=mysqli_query($conn,"SELECT * FROM tbl_students_courses WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code'ORDER BY prn_no ASC");
while($result_row=mysqli_fetch_array($student_result,MYSQLI_NUM))
{
    echo "<tr>";
	$prn_no=$result_row[0];
    $name_result = mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");	
	$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
	$student_name=$name_row[0];
	echo "<td align='center'>".$prn_no."</td>";
	echo "<td align='left'>".$student_name."</td>";
    $exams_result=mysqli_query($conn,"SELECT prn_no,course_code,test_code,marks_obtained FROM tbl_students_marks 
	                           WHERE course_code='$course_code' AND prn_no='$prn_no' ORDER BY prn_no ASC, test_code ASC");	
	$total_marks=0;
	while($exam_row=mysqli_fetch_array($exams_result,MYSQLI_NUM))
	{
		$marks_obtained=$exam_row[3];
		echo "<td align='center'>".$marks_obtained."</td>";
		$total_marks=$total_marks+$marks_obtained;
	}
		echo "<td align='center'>".number_format((float)$total_marks, 2, '.', '')."</td>";	
	echo "</tr>";
}
echo "</table>";
}
?>

</body>
</html>
