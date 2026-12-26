<!DOCTYPE html>
<html>
<title>Select assignment for uploading</title>
<h1>Select assignment for uploading</h1>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-43LFLPHKYM');
</script>



<script type="text/javascript">
function validateForm()
{ var student_name=document.form1.student_name.value;
  if(student_name=="")
  { document.getElementById("errorMessage").innerHTML="Please enter student name";return false;	}
}
</script>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

<?PHP 
session_start();
	// Check if user is inactive for more than 15 minutes. In that case log him out.
	if(isset($_SESSION["name"])){
		if((time()-$_SESSION['last_login_timestamp'])>900){
			header("location:user_logout.php");
		} else{
			$_SESSION['last_login_timestamp']=time();
		}
	}else{
		header("location:user_logout.php");
	}

require_once('conn.php');
   $prn_no=$_SESSION['un'];
   $result=mysqli_query($conn,"SELECT * FROM tbl_students WHERE prn_no='$prn_no'");
   $row=mysqli_fetch_array($result,MYSQLI_NUM);
   $student_name=$row[1];
?>

<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="upload_assignment.php">
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=12 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo "$prn_no"; ?>" >
  </p>
  <p>
  Student Name (firstname, lastname)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="student_name" id="student_name" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo "$student_name"; ?>" >
  </p>
   <p>
   <td>Subject : <select name="course_code" id="course_code">
                <option value="">Select subject...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT tbl_students_courses.course_code,tbl_courses.course_name FROM tbl_students_courses 
							INNER JOIN tbl_courses ON tbl_students_courses.course_code=tbl_courses.course_code 
							WHERE tbl_students_courses.prn_no='$prn_no' ORDER BY tbl_courses.course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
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
   Upload assignment&nbsp&nbsp&nbsp : <input type="file" name="attachment" id="attachment" >
	<!-- <font color='red'>Max file size 2 MB -->
  </p> 
  <p>
    <font color='black'>
    <input type="submit" name="submit" id="submit" value="Attach Files" >
  </p>
</form>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$prn_no= $_POST['prn_no'];
$student_name= $_POST['student_name'];
$course_code= $_POST['course_code'];
$test_code = $_POST['test_code'];
$attachment = $_POST['attachment'];
}

?>

</body>
</html>
