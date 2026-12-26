<html>
<title>Display Assignments</title>
<h1>Display Assignments</h1>
<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-43LFLPHKYM');
</script>

</head>

<script type="text/javascript">

function change_course()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getDivisionByCourse.php?course_code="+document.getElementById("course_code").value,false);
	xmlhttp.send(null);
	document.getElementById("division_code").innerHTML=xmlhttp.responseText;
}

</script>

<body>
<?PHP 
session_start();
$faculty_initials=$_SESSION['un'];
$prog_name=$_SESSION['prog_name'];
$role=$_SESSION['role'];
?>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>


<form action="" method="post">
   <tr>
   <p>
   <td>Subject : <select name='course_code' id='course_code' onchange="change_course()">
                 <option value="">Select subject....</option>
                 <?php
				 require_once('conn.php');
				 $result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_courses 
								ORDER BY course_name ASC");
                 while($row = mysqli_fetch_array($result_list)):;?>
                 <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
                 <?php endwhile;?>
                 </select></td>
   </p>

   <p>
   <td>Division/Specialization : 
   <select id="division_code" name="division_code">
   <option>Select</option>
   </select>
   </td>
    </p>  
   
   <p>
   Assignment name &nbsp&nbsp&nbsp&nbsp: <select name="test_code" id="test_code" >
                                         <option value="">Select assignment type...</option>
                                         <option value="Assignment">Assignment</option>
                                         <option value="Mid Term Exam">Mid Term Exam</option>
                                         <option value="Final Exam">Final Exam</option>
                                         <option value="Tutorial 1">Tutorial 1</option>
                                         <option value="Tutorial 2">Tutorial 2</option>
                                         <option value="Tutorial 3">Tutorial 3</option>
                                         <option value="Tutorial 4">Tutorial 4</option>
                                         <option value="Tutorial 5">Tutorial 5</option>
                                         <option value="Tutorial 6">Tutorial 6</option>
                                         <option value="Evaluation 1">Evaluation 1</option>
                                         <option value="Evaluation 2">Evaluation 2</option>
                                         <option value="MOOCS">MOOCS certificate</option>
                                         <option value="Internal Backlog Exam">Internal Backlog Exam</option>
                                         <option value="External Backlog Exam">External Backlog Exam</option>
										 </select>
   </p>
	<p> 										  
   <td><input type="submit" name="search" id="search" value="Display assignments"></td>
    </p>
   </tr>
</form>

<?php
if(isset($_POST['search'])) {
$course_code= $_POST['course_code'];
$division_code= $_POST['division_code'];
$test_code= $_POST['test_code'];
require_once('conn.php');
$course_name_query=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
$name_result=mysqli_fetch_array($course_name_query,MYSQLI_NUM);
$course_name=$name_result[0];
$sr_no = 0;
echo "**********************"."<BR>";
echo "Course code : ".$course_code."<BR>";
echo "Course name : ".$course_name."<BR>";
echo "Assignment  : ".$test_code."<BR><BR>";
echo "<table border='2'>"; 

if ($test_code=='Final Exam') {
    echo "<th>Sr.No.</th><th>PRN No.</th><th>Seat No.</th><th>Student Name</th><th>Assignment File</th>";
} else {	
    echo "<th>Sr.No.</th><th>PRN No.</th><th>Student Name</th><th>Assignment File</th>";
}

$students_list=mysqli_query($conn,"SELECT prn_no FROM tbl_students_courses WHERE course_code='$course_code' AND
                            division_code='$division_code' ORDER BY prn_no ASC");
								   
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
    $ext = end(explode(".", $attachment));

    $target_dir = "data/students/assignments/".$prog_name."/";
    $timestamp = date('d-m-Y');
    if ($test_code=='Final Exam'){
		$seatno_query=mysqli_query($conn,"SELECT seat_no FROM tbl_exam_seat_numbers WHERE prn_no='$prn_no'");
		$seatno_record=mysqli_fetch_array($seatno_query,MYSQLI_NUM);
		$seat_no=$seatno_record[0];		
       $file_link_address = $target_dir.rtrim($course_code)."_".rtrim($test_code)."_Seat No_".rtrim($seat_no).".".$ext;
    }else{
       $file_link_address = $target_dir.rtrim($course_code)."_".rtrim($test_code)."_".rtrim($prn_no)."_".rtrim($student_name).".".$ext;
    }

    echo "<td align='center' style='width:40px'>".$sr_no."</td>";
    echo "<td align='center' style='width:75px'>".$prn_no."</td>";
    if ($test_code=='Final Exam') {	
		echo "<td align='center' style='width:75px'>".$seat_no."</td>";   
	}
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
