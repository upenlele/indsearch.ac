<html>
<title>Display Consolidated Result for the Subject</title>
<h1>Display Consolidated Result for the Subject</h1>
<head>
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
		 
// Get student names for the report				 
$name_result = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students ORDER BY prn_no ASC");
// Get course name
$result_list = mysqli_query($conn,"SELECT course_name,course_credits FROM tbl_courses WHERE course_code='$course_code'");
$course_name_row = mysqli_fetch_array($result_list,MYSQLI_NUM);
$course_name = $course_name_row[0];
$course_credits = $course_name_row[1];

// Show year, specialization and course details at the top of the report
echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "Year:     ".$year_code."</br>";
echo "Course:     ".$course_code." ".$course_name."</br>";
echo "Divn/Specialzn. : ".$division_code."</br>";
echo "Subject credits : ".$course_credits."</br>";
echo "         "."</br>";
// Start report creation now
$tutorial_actuals=0.00;
$mid_term_1_actuals=0.00;
$mid_term_2_actuals=0.00;
$du_actuals=0.00;
$eval_1_actuals=0.00;
$eval_2_actuals=0.00;
$dummy="";

// Check the course credits and prepare report accordingly
if ($course_credits==4 || $course_credits==3){

echo "<table border='2'>";
echo "<tr>";
$grand_total=0;
echo "<td>PRN No.</td>";
echo "<td>Student Name</td>";
// Start with selecting tutorials
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Tutorial' ORDER BY test_code ASC");
// Get exam names for the course

if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	echo "<td align='center'>".$exam_row[0]."</td>";
	$max_marks=$exam_row[1];
	$tutorial_actuals = $tutorial_actuals + $max_marks;
   }
}
echo "<td align='center'>"."Tutorials Total"."</td>";
// Now get mid term 1 results
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Mid Term 1' ORDER BY test_code ASC");
				 
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	echo "<td align='center'>".$exam_row[0]."</td>";
	$max_marks=$exam_row[1];
	$mid_term_1_actuals = $mid_term_1_actuals + $max_marks;
   }
}
// Now get mid term 2 results only if it is Semester system i.e. year code MBA-II
if($year_code=="MBA-II")
{
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Mid Term 2' ORDER BY test_code ASC");
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	echo "<td align='center'>".$exam_row[0]."</td>";
	$max_marks=$exam_row[1];
	$mid_term_2_actuals = $mid_term_2_actuals + $max_marks;
   }
}
}
// Get DU marks now for Full credit courses
 $exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code'  
                 AND course_code='DU' AND test_type='DU' ORDER BY test_code ASC");
// Get exam names for the course
   if ($exam_types_result) 
   {
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
       {
	   echo "<td align='center'>".$exam_row[0]."</td>";
	   $max_marks=$exam_row[1];
	   $du_actuals = $du_actuals + $max_marks;
       }
   }    

// Print calculated scores header line
echo "<td align='center' style='color:red;'>"."<strong>Tutorials out of</strong>"."</td>";
if($year_code=="MBA-II")
{
echo "<td align='center' style='color:red;'>"."<strong>Mid Term 1 out of</strong>"."</td>";
echo "<td align='center' style='color:red;'>"."<strong>Mid Term 2 out of</strong>"."</td>";
} else {
echo "<td align='center' style='color:red;'>"."<strong>Mid Term out of</strong>"."</td>";
}
echo "<td align='center' style='color:red;'>"."<strong>DU out of</strong>"."</td>";
echo "<td align='center' style='color:red;'>"."<strong>Total weighted marks out of</strong>"."</td>";
echo "</tr>";


// Print second row of the title
echo "<tr>";
echo "<td>".$dummy."</td>";
echo "<td align='right'>"."Maximum marks==>"."</td>";

// Start with selecting tutorials
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Tutorial' ORDER BY test_code ASC");
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	$max_marks=$exam_row[1];
	echo "<td align='center'>".$max_marks."</td>";
   }
    echo "<td align='center'>".number_format((float)$tutorial_actuals, 2, '.', '')."</td>";
}
// Mid term 1 - second title row
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Mid Term 1' ORDER BY test_code ASC");
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	$max_marks=$exam_row[1];
	echo "<td align='center'>".$max_marks."</td>";
   }
}

// Mid term 2 - second title row - only for MBA-II
if($year_code=="MBA-II")
{
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Mid Term 2' ORDER BY test_code ASC");
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	$max_marks=$exam_row[1];
	echo "<td align='center'>".$max_marks."</td>";
   }
   
//    echo "<td align='center'>".number_format((float)$mid_term_2_actuals, 2, '.', '')."</td>";
}
}

// DU - second title row
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code'  
                 AND course_code='DU' AND test_type='DU' ORDER BY test_code ASC");
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	$max_marks=$exam_row[1];
	echo "<td align='center'>".$max_marks."</td>";
   }
   
//    echo "<td align='center'>".number_format((float)$mid_term_2_actuals, 2, '.', '')."</td>";
}

if($year_code=="MBA-II")
{
echo "<td align='center' style='color:red;'>"."<strong>10.00</strong>"."</td>";
echo "<td align='center' style='color:red;'>"."<strong>15.00</strong>"."</td>";
echo "<td align='center' style='color:red;'>"."<strong>20.00</strong>"."</td>";
} else {
echo "<td align='center' style='color:red;'>"."<strong>20.00</strong>"."</td>";
echo "<td align='center' style='color:red;'>"."<strong>25.00</strong>"."</td>";
}
echo "<td align='center' style='color:red;'>"."<strong>5.00</strong>"."</td>";
// Total internal marks are 50
 echo "<td align='center' style='color:red;'>"."<strong>50</strong>"."</td>";
echo "</tr>";

// Now start reading students exam marks and compute results

$student_result=mysqli_query($conn,"SELECT * FROM tbl_students_courses WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' ORDER BY prn_no ASC");
while($result_row=mysqli_fetch_array($student_result,MYSQLI_NUM))
{
    echo "<tr>";
	$prn_no=$result_row[0];
    $name_result = mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");	
	$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
	$student_name=$name_row[0];
	echo "<td align='center'>".$prn_no."</td>";
	echo "<td align='left'>".$student_name."</td>";
	// initialize actual marks
	$tutorial_marks=0.00;
    $mid_term_1_marks=0.00;
    $mid_term_2_marks=0.00;
    $du_marks=0.00;
    // initialize weighted marks
    $tutorial_marks_weighted=0.00;
    $mid_term_1_marks_weighted=0.00;
    $mid_term_2_marks_weighted=0.00;
    $du_marks_weighted=0.00;
	$total_marks=0.00;
	// first read tutorial marks
    $exams_result=mysqli_query($conn,"SELECT prn_no,course_code,test_code,marks_obtained FROM tbl_students_marks 
	                           WHERE course_code='$course_code' AND prn_no='$prn_no' AND test_type='Tutorial' 
							   ORDER BY test_code ASC");	
	if ($exams_result) 
    {		
	  while($exam_row=mysqli_fetch_array($exams_result,MYSQLI_NUM))
	   {
		$marks_obtained=$exam_row[3];
		echo "<td align='center'>".$marks_obtained."</td>";
		$tutorial_marks=$tutorial_marks+$marks_obtained;
	   }
	   if($year_code=="MBA-II"){
	    $tutorial_marks_weighted=number_format((float)($tutorial_marks*10/$tutorial_actuals),0);
		echo "<td align='center'>".number_format((float)$tutorial_marks, 0, '.', '')."</td>";	
	   } else {
	    $tutorial_marks_weighted=number_format((float)($tutorial_marks*20/$tutorial_actuals),0);
		echo "<td align='center'>".number_format((float)$tutorial_marks, 0, '.', '')."</td>";	
	   }
	}
	// now read mid term 1 marks
    $exams_result=mysqli_query($conn,"SELECT prn_no,course_code,test_code,marks_obtained FROM tbl_students_marks 
	                           WHERE course_code='$course_code' AND prn_no='$prn_no' AND test_type='Mid Term 1' 
							   ORDER BY prn_no ASC, test_code ASC");	
	if ($exams_result) 
    {		
	  while($exam_row=mysqli_fetch_array($exams_result,MYSQLI_NUM))
	   {
		$marks_obtained=$exam_row[3];
		echo "<td align='center'>".$marks_obtained."</td>";
		$mid_term_1_marks=$mid_term_1_marks+$marks_obtained;
	   }
	   if($year_code=="MBA-II"){
	    $mid_term_1_marks_weighted=number_format((float)($mid_term_1_marks*15/$mid_term_1_actuals),0);
	   } else {
	    $mid_term_1_marks_weighted=number_format((float)($mid_term_1_marks*25/$mid_term_1_actuals),0);
	   }
	}		

	// now read mid term 2 marks - only for MBA-II semester system
	if($year_code=="MBA-II")
	{
    $exams_result=mysqli_query($conn,"SELECT prn_no,course_code,test_code,marks_obtained FROM tbl_students_marks 
	                           WHERE course_code='$course_code' AND prn_no='$prn_no' AND test_type='Mid Term 2' 
							   ORDER BY prn_no ASC, test_code ASC");	
	if ($exams_result) 
    {		
	  while($exam_row=mysqli_fetch_array($exams_result,MYSQLI_NUM))
	   {
		$marks_obtained=$exam_row[3];
		echo "<td align='center'>".$marks_obtained."</td>";
		$mid_term_2_marks=$mid_term_2_marks+$marks_obtained;
	   }
	    $mid_term_2_marks_weighted=number_format((float)($mid_term_2_marks*20/$mid_term_2_actuals),0);
//		echo "<td align='center'>".number_format((float)$mid_term_2_marks, 2, '.', '')."</td>";	
	}		
	}
// now read du marks for Full Credit course
    $exams_result=mysqli_query($conn,"SELECT prn_no,course_code,test_code,marks_obtained FROM tbl_students_marks 
	                           WHERE course_code='DU' AND prn_no='$prn_no' AND test_type='DU' 
							   ORDER BY prn_no ASC, test_code ASC");	
	if ($exams_result) 
    {		
	  while($exam_row=mysqli_fetch_array($exams_result,MYSQLI_NUM))
	   {
		$marks_obtained=$exam_row[3];
		echo "<td align='center'>".$marks_obtained."</td>";
		$du_marks=$du_marks+$marks_obtained;
	   }
	    $du_marks_weighted=number_format((float)($du_marks*5/$du_actuals),0);
	}		

// Write all weighted marks now	
	echo "<td align='center'>".number_format((float)$tutorial_marks_weighted, 0, '.', '')."</td>";	
	echo "<td align='center'>".number_format((float)$mid_term_1_marks_weighted, 0, '.', '')."</td>";
    if($year_code=="MBA-II")
	{		
	echo "<td align='center'>".number_format((float)$mid_term_2_marks_weighted, 0, '.', '')."</td>";	
	}
   	echo "<td align='center'>".number_format((float)$du_marks_weighted, 0, '.', '')."</td>";	
	$total_marks_weighted=$tutorial_marks_weighted+$mid_term_1_marks_weighted+$mid_term_2_marks_weighted+$du_marks_weighted;	
	echo "<td align='center'>".number_format((float)$total_marks_weighted, 0, '.', '')."</td>";	
	echo "</tr>";
}
echo "</table>";

} else if ($course_credits==2) {
	
	
echo "<table border='2'>";
echo "<tr>";
$grand_total=0;
echo "<td>PRN No.</td>";
echo "<td>Student Name</td>";
// Start with selecting tutorials
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Tutorial' ORDER BY test_code ASC");
// Get exam names for the course

if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	echo "<td align='center'>".$exam_row[0]."</td>";
	$max_marks=$exam_row[1];
	$tutorial_actuals = $tutorial_actuals + $max_marks;
   }
}
echo "<td align='center'>"."Tutorials Total"."</td>";
// Now get mid term 1 results
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Mid Term 1' ORDER BY test_code ASC");
				 
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	echo "<td align='center'>".$exam_row[0]."</td>";
	$max_marks=$exam_row[1];
	$mid_term_1_actuals = $mid_term_1_actuals + $max_marks;
   }
}
// Print calculated scores header line
echo "<td align='center' style='color:red;'>"."<strong>Tutorials out of</strong>"."</td>";
echo "<td align='center' style='color:red;'>"."<strong>Mid Term 1 out of</strong>"."</td>";
echo "<td align='center' style='color:red;'>"."<strong>Total weighted marks out of</strong>"."</td>";
echo "</tr>";

// Print second row of the title
echo "<tr>";
echo "<td>".$dummy."</td>";
echo "<td align='right'>"."Maximum marks==>"."</td>";

// Start with selecting tutorials
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Tutorial' ORDER BY test_code ASC");
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	$max_marks=$exam_row[1];
	echo "<td align='center'>".$max_marks."</td>";
   }
    echo "<td align='center'>".number_format((float)$tutorial_actuals, 2, '.', '')."</td>";
}
// Mid term 1 - second title row
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Mid Term 1' ORDER BY test_code ASC");
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	$max_marks=$exam_row[1];
	echo "<td align='center'>".$max_marks."</td>";
   }
}

echo "<td align='center' style='color:red;'>"."<strong>10.00</strong>"."</td>";
echo "<td align='center' style='color:red;'>"."<strong>15.00</strong>"."</td>";

// Total internal marks are 25
echo "<td align='center' style='color:red;'>"."<strong>25</strong>"."</td>";
echo "</tr>";

// Now start reading students exam marks and compute results

$student_result=mysqli_query($conn,"SELECT * FROM tbl_students_courses WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' ORDER BY prn_no ASC");
while($result_row=mysqli_fetch_array($student_result,MYSQLI_NUM))
{
    echo "<tr>";
	$prn_no=$result_row[0];
    $name_result = mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");	
	$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
	$student_name=$name_row[0];
	echo "<td align='center'>".$prn_no."</td>";
	echo "<td align='left'>".$student_name."</td>";
	// initialize actual marks
	$tutorial_marks=0.00;
    $mid_term_1_marks=0.00;
    $mid_term_2_marks=0.00;
    $du_marks=0.00;
    // initialize weighted marks
    $tutorial_marks_weighted=0.00;
    $mid_term_1_marks_weighted=0.00;
    $mid_term_2_marks_weighted=0.00;
    $du_marks_weighted=0.00;
	$total_marks=0.00;
	// first read tutorial marks
    $exams_result=mysqli_query($conn,"SELECT prn_no,course_code,test_code,marks_obtained FROM tbl_students_marks 
	                           WHERE course_code='$course_code' AND prn_no='$prn_no' AND test_type='Tutorial' 
							   ORDER BY test_code ASC");	
	if ($exams_result) 
    {		
	  while($exam_row=mysqli_fetch_array($exams_result,MYSQLI_NUM))
	   {
		$marks_obtained=$exam_row[3];
		echo "<td align='center'>".$marks_obtained."</td>";
		$tutorial_marks=$tutorial_marks+$marks_obtained;
	   }
	   
	    $tutorial_marks_weighted=number_format((float)($tutorial_marks*10/$tutorial_actuals),0);
		echo "<td align='center'>".number_format((float)$tutorial_marks, 2, '.', '')."</td>";	
	}
	// now read mid term 1 marks
    $exams_result=mysqli_query($conn,"SELECT prn_no,course_code,test_code,marks_obtained FROM tbl_students_marks 
	                           WHERE course_code='$course_code' AND prn_no='$prn_no' AND test_type='Mid Term 1' 
							   ORDER BY prn_no ASC, test_code ASC");	
	if ($exams_result) 
    {		
	  while($exam_row=mysqli_fetch_array($exams_result,MYSQLI_NUM))
	   {
		$marks_obtained=$exam_row[3];
		echo "<td align='center'>".$marks_obtained."</td>";
		$mid_term_1_marks=$mid_term_1_marks+$marks_obtained;
	   }
	    $mid_term_1_marks_weighted=number_format((float)($mid_term_1_marks*15/$mid_term_1_actuals),0);
	}		
// Write all weighted marks now	
	echo "<td align='center'>".number_format((float)$tutorial_marks_weighted, 0, '.', '')."</td>";	
	echo "<td align='center'>".number_format((float)$mid_term_1_marks_weighted, 0, '.', '')."</td>";	
	$total_marks_weighted=$tutorial_marks_weighted+$mid_term_1_marks_weighted;	
	echo "<td align='center'>".number_format((float)$total_marks_weighted, 0, '.', '')."</td>";	
	echo "</tr>";
}
echo "</table>";
	
// For Quarter Credit courses, there are only two evaluations of 12 and 13 marks each	
} else {
	
echo "<table border='2'>";
echo "<tr>";
$grand_total=0;
echo "<td>PRN No.</td>";
echo "<td>Student Name</td>";
//Get Eval 1 exam names
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Evaluation 1' ORDER BY test_code ASC");
				 
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	echo "<td align='center'>".$exam_row[0]."</td>";
	$max_marks=$exam_row[1];
	$eval_1_actuals = $eval_1_actuals + $max_marks;
   }
}
// Now get Eval 2 results
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Evaluation 2' ORDER BY test_code ASC");
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	echo "<td align='center'>".$exam_row[0]."</td>";
	$max_marks=$exam_row[1];
	$eval_2_actuals = $eval_2_actuals + $max_marks;
   }
}
// Print calculated scores header line
echo "<td align='center' style='color:red;'>"."<strong>Evaluation 1 out of</strong>"."</td>";
echo "<td align='center' style='color:red;'>"."<strong>Evaluation 2 out of</strong>"."</td>";
echo "<td align='center' style='color:red;'>"."<strong>Total weighted marks out of</strong>"."</td>";
echo "</tr>";

// Print second row of the title
echo "<tr>";
echo "<td>".$dummy."</td>";
echo "<td align='right'>"."Maximum marks==>"."</td>";

// Eval 1 - second title row
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Evaluation 1' ORDER BY test_code ASC");
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	$max_marks=$exam_row[1];
	echo "<td align='center'>".$max_marks."</td>";
   }
}

// Eval 2 - second title row
$exam_types_result = mysqli_query($conn,"SELECT test_code,max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' AND test_type='Evaluation 2' ORDER BY test_code ASC");
// Get exam names for the course
if ($exam_types_result) 
{
   while($exam_row=mysqli_fetch_array($exam_types_result,MYSQLI_NUM))
   {
	$max_marks=$exam_row[1];
	echo "<td align='center'>".$max_marks."</td>";
   }
}

echo "<td align='center' style='color:red;'>"."<strong>12.00</strong>"."</td>";
echo "<td align='center' style='color:red;'>"."<strong>13.00</strong>"."</td>";
// Total internal marks are 25
echo "<td align='center' style='color:red;'>"."<strong>25</strong>"."</td>";
echo "</tr>";

// Now start reading students exam marks and compute results

$student_result=mysqli_query($conn,"SELECT * FROM tbl_students_courses WHERE year_code='$year_code' AND division_code='$division_code' 
                 AND course_code='$course_code' ORDER BY prn_no ASC");
while($result_row=mysqli_fetch_array($student_result,MYSQLI_NUM))
{
    echo "<tr>";
	$prn_no=$result_row[0];
    $name_result = mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");	
	$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
	$student_name=$name_row[0];
	echo "<td align='center'>".$prn_no."</td>";
	echo "<td align='left'>".$student_name."</td>";
	// initialize actual marks
	$tutorial_marks=0.00;
    $mid_term_1_marks=0.00;
    $mid_term_2_marks=0.00;
    $du_marks=0.00;
	$eval_1_marks=0.00;
	$eval_2_marks=0.00;
    // initialize weighted marks
    $tutorial_marks_weighted=0.00;
    $mid_term_1_marks_weighted=0.00;
    $mid_term_2_marks_weighted=0.00;
    $du_marks_weighted=0.00;
	$eval_1_marks_weighted=0.00;
	$eval_2_marks_weighted=0.00;
	$total_marks=0.00;
	// Read Eval 1 marks
    $exams_result=mysqli_query($conn,"SELECT prn_no,course_code,test_code,marks_obtained FROM tbl_students_marks 
	                           WHERE course_code='$course_code' AND prn_no='$prn_no' AND test_type='Evaluation 1' 
							   ORDER BY prn_no ASC, test_code ASC");	
	if ($exams_result) 
    {		
	  while($exam_row=mysqli_fetch_array($exams_result,MYSQLI_NUM))
	   {
		$marks_obtained=$exam_row[3];
		echo "<td align='center'>".$marks_obtained."</td>";
		$eval_1_marks=$eval_1_marks+$marks_obtained;
	   }
	    $eval_1_marks_weighted=number_format((float)($eval_1_marks*12/$eval_1_actuals),0);
	}		
	
	// now read Eval 2 marks
    $exams_result=mysqli_query($conn,"SELECT prn_no,course_code,test_code,marks_obtained FROM tbl_students_marks 
	                           WHERE course_code='$course_code' AND prn_no='$prn_no' AND test_type='Evaluation 2' 
							   ORDER BY prn_no ASC, test_code ASC");	
	if ($exams_result) 
    {		
	  while($exam_row=mysqli_fetch_array($exams_result,MYSQLI_NUM))
	   {
		$marks_obtained=$exam_row[3];
		echo "<td align='center'>".$marks_obtained."</td>";
		$eval_2_marks=$eval_2_marks+$marks_obtained;
	   }
	    $eval_2_marks_weighted=number_format((float)($eval_2_marks*13/$eval_2_actuals),0);
//		echo "<td align='center'>".number_format((float)$mid_term_2_marks, 2, '.', '')."</td>";	
	}		
// Write all weighted marks now	
	echo "<td align='center'>".number_format((float)$eval_1_marks_weighted, 0, '.', '')."</td>";	
	echo "<td align='center'>".number_format((float)$eval_2_marks_weighted, 0, '.', '')."</td>";	
	$total_marks_weighted=$eval_1_marks_weighted+$eval_2_marks_weighted;	
	echo "<td align='center'>".number_format((float)$total_marks_weighted, 0, '.', '')."</td>";	
	echo "</tr>";
}
echo "</table>";

}

}
?>

</body>
</html>