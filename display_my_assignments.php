<html>
<title>Display/Download my Assignment Submissions</title>
<h1>Display/Download my Assignment Submissions</h1>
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

<body>
<?PHP 
session_start();
require_once('conn.php');
   $prn_no=$_SESSION['un'];
   $result=mysqli_query($conn,"SELECT * FROM tbl_students WHERE prn_no='$prn_no'");
   $row=mysqli_fetch_array($result,MYSQLI_NUM);
   $student_name=$row[1];
?>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>


<form action="" method="post">
      <p>
      PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=12 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo "$prn_no"; ?>" >
      </p>

      <p>
      Student Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_name" id="student_name" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo "$student_name"; ?>" >
      </p>
   
   <p>
        Subject : <select name='course_code' id='course_code'>
                 <option value="">Select subject....</option>
                 <?php
				 require_once('conn.php');
				 $result_list = mysqli_query($conn,"SELECT tbl_students_courses.course_code,tbl_courses.course_name FROM tbl_students_courses
                                             INNER JOIN tbl_courses ON tbl_courses.course_code=tbl_students_courses.course_code
                                             WHERE tbl_students_courses.prn_no='$prn_no' 
               								 ORDER BY tbl_courses.course_name ASC");
                 while($row = mysqli_fetch_array($result_list)):;?>
                 <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
                 <?php endwhile;?>
                 </select>
   </p>
  
   <p>
   Assignment name &nbsp&nbsp&nbsp&nbsp: <select name="test_code" id="test_code" >
                                         <option value="">Select assignment type...</option>
                                         <option value="Assignment">Assignment</option>
                                         <option value="Mid Term Exam">Mid Term Exam</option>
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
   <td><input type="submit" name="search" id="search" value="Display/Download my assignment submission"></td>
    </p>
   </tr>
</form>

<?php
if(isset($_POST['search'])) {
$course_code= $_POST['course_code'];
$test_code= $_POST['test_code'];
echo "<table border='2'>";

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

$students_list=mysqli_query($conn,"SELECT prn_no FROM tbl_students_courses WHERE course_code='$course_code' AND prn_no='$prn_no'");
								   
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
       $file_link_address = $target_dir.rtrim($course_code)."_".rtrim($test_code)."_".rtrim($prn_no)."_".rtrim($student_name).".".$ext;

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
