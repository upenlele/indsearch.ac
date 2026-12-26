<html>
<title>Display Assignments</title>
<h1>Display Assignments</h1>
<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>

<script type="text/javascript">

 function change_faculty()
{
	document.getElementById("course_code").innerHTML="";
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getCoursesByFaculty.php?faculty_initials="+document.getElementById("faculty_initials").value,false);
	xmlhttp.send(null);
	document.getElementById("course_code").innerHTML=xmlhttp.responseText;
}
</script>


<body>
<?PHP 
session_start();
$faculty_initials=$_SESSION['un'];
$role=$_SESSION['role'];
$conn = mysqli_connect("localhost", "root", "Physics123$");
mysqli_select_db($conn, "indsearch_mba_1820");
?>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
if ($role=="coordinator" or $role=="admin") 
{
?>
<form action="" method="post">
   <tr>
   <p>
   <td>Faculty : <select name='faculty_initials' id='faculty_initials' onchange="change_faculty()">
                 <?php
				 require_once('conn.php');
				 $result_list = mysqli_query($conn,"SELECT emp_initials,emp_name FROM tbl_employees 
								WHERE emp_type='faculty' AND emp_status='Active' ORDER BY emp_name ASC");
                 while($row = mysqli_fetch_array($result_list)):;?>
                 <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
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
	
   <p>
   Assignment name &nbsp&nbsp&nbsp&nbsp: <select name="test_code" id="test_code" >
                                         <option value="">Select assignment type...</option>
                                         <option value="Assignment">Assignment</option>
                                         <option value="Mid Term 1">Mid Term 1</option>
                                         <option value="Mid Term 2">Mid Term 2</option>
                                         <option value="Final Exam">Final Exam</option>
                                         <option value="Tutorial 1">Tutorial 1</option>
                                         <option value="Tutorial 2">Tutorial 2</option>
                                         <option value="Tutorial 3">Tutorial 3</option>
                                         <option value="Tutorial 4">Tutorial 4</option>
                                         <option value="Tutorial 5">Tutorial 5</option>
                                         <option value="Tutorial 6">Tutorial 6</option>
										 </select>
   </p>
	<p> 										  
   <td><input type="submit" name="search" id="search" value="Display assignments"></td>
    </p>
   </tr>
</form>

<?php
} 
else 
{
?>
<form action="" method="post" >
   <tr>
   <p>
   <td>Subject : <select name="course_code" id="course_code" >
                <option value="Select...">Select...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT DISTINCT(tbl_course_allocation.course_code),tbl_courses.course_name FROM tbl_course_allocation 
							INNER JOIN tbl_courses ON tbl_course_allocation.course_code=tbl_courses.course_code 
							WHERE tbl_course_allocation.faculty_initials='$faculty_initials' ORDER BY tbl_courses.course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
   </p>
   <p>
   Assignment name &nbsp&nbsp&nbsp&nbsp: <select name="test_code" id="test_code" >
                                         <option value="">Select assignment type...</option>
                                         <option value="Assignment">Assignment</option>
                                         <option value="Mid Term 1">Mid Term 1</option>
                                         <option value="Mid Term 2">Mid Term 2</option>
                                         <option value="Final Exam">Final Exam</option>
                                         <option value="Tutorial 1">Tutorial 1</option>
                                         <option value="Tutorial 2">Tutorial 2</option>
                                         <option value="Tutorial 3">Tutorial 3</option>
                                         <option value="Tutorial 4">Tutorial 4</option>
                                         <option value="Tutorial 5">Tutorial 5</option>
                                         <option value="Tutorial 6">Tutorial 6</option>
										 </select>
   </p>
	<p> 										  
   <td><input type="submit" name="search" id="search" value="Display assignments"></td>
    </p>
   </tr>
</form>
<?php
}
?>

<?php
if(isset($_POST['search']))
{
if($role=="coordinator" or $role=="admin")
{
	$faculty_initials=$_POST['faculty_initials'];
}
$faculty_query=mysqli_query($conn,"SELECT emp_name FROM tbl_employees WHERE emp_initials='$faculty_initials'");
$faculty_row=mysqli_fetch_array($faculty_query,MYSQLI_NUM);
$faculty_name=$faculty_row[0];
$course_code= $_POST['course_code'];
$test_code= $_POST['test_code'];
require_once('conn.php');
$course_name_query=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
$name_result=mysqli_fetch_array($course_name_query,MYSQLI_NUM);
$course_name=$name_result[0];
$sr_no = 0;
echo "**********************"."<BR>";
echo "Faculty     : ".$faculty_name."<BR>";
echo "Course code : ".$course_code."<BR>";
echo "Course name : ".$course_name."<BR>";
echo "Assignment  : ".$test_code."<BR><BR>";
echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th>PRN No.</th><th>Student Name</th><th>Assignment File</th>";

$students_list=mysqli_query($conn,"SELECT prn_no FROM tbl_students_courses WHERE course_code='$course_code' ORDER BY prn_no ASC");
								   
while ($student_row=mysqli_fetch_array($students_list,MYSQLI_NUM))
{
   	echo "<tr>";
	$sr_no=$sr_no+1;

	$prn_no=$student_row[0];
	$name_query=mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
    $student_result=mysqli_fetch_array($name_query,MYSQLI_NUM);
	$student_name=$student_result[0];
	$test_query=mysqli_query($conn,"SELECT attachment FROM tbl_assignments WHERE prn_no='$prn_no' 
	                         AND course_code='$course_code' AND test_code='$test_code'");
	$test_found=mysqli_fetch_array($test_query,MYSQLI_NUM);
	
    $attachment=$test_found[0];
    $file_link_address = $attachment;

    echo "<td align='center' style='width:40px'>".$sr_no."</td>";
    echo "<td align='center' style='width:75px'>".$prn_no."</td>";   
    echo "<td align='left' style='width:200px'>".$student_name."</td>";   
    if (mysqli_num_rows($test_query) !== 0) {
      echo "<td align='center'><a href='$file_link_address'>Download file</a></td>"; 
     } else {
      echo "<td align='center'>No file</td>";
     }   
	 echo "</tr>";
  }
echo "</table>";
}
?>

</body>
</html>