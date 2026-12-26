<html>

<title>Select Tutorial</title>
<h1>Select Tutorial</h1>

<!-- Google tag (gtag.js) --> 
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script> 
<script> 
    window.dataLayer = window.dataLayer || []; 
    function gtag(){dataLayer.push(arguments);} 
    gtag('js', new Date()); 
    gtag('config', 'G-43LFLPHKYM');
</script>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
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
$_SESSION['prn_no']=$prn_no;
$check_student=mysqli_query($conn,"SELECT year_code FROM tbl_students_courses WHERE prn_no='$prn_no'");
$student_row=mysqli_fetch_array($check_student,MYSQLI_NUM);
//$year_code=$student_row[0];
$division_code=$student_row[1];
?>

<form id="form1" name="form1" method="post" action="take_test.php" >
   <tr>
   <p> </p>
   <td>PRN No : <input type="text" name="prn_no" id="prn_no" name="prn_no" style="background-color:#C0C0C0;" readonly="readonly" size=10 value=<?php echo $prn_no; ?>> </td>    
   <p> </p>
   <p> </p>
   <td>Tutorial code : <select name="test_code" id="test_code">
             <option value="">Select tutorial/exam     ...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT tbl_test_assignment.test_code,tbl_courses.course_name FROM tbl_test_assignment 
			                                    INNER JOIN tbl_courses ON
												tbl_courses.course_code=tbl_test_assignment.course_code
												WHERE tbl_test_assignment.assigned_status='Assigned' 
                                                ORDER BY tbl_test_assignment.course_code");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1]." - ".$row[0];?></option>
            <?php endwhile;?>
         </select></td>     
   <p> </p>
   <p> </p>
       <input type="hidden" name="a" value=0>
       <input type="hidden" name="question_id" value=0>
       <input type="hidden" name="correct_option" value="">
       <input type="hidden" name="max_marks" value=1 step="0.01">
	   
   <td><input type="submit" name="next" id="next" value="Start Tutorial"></td>
   <p> </p>
   </tr>
</form>

<?php
if(isset($_POST['next']))
{
$prn_no=$_POST['prn_no'];
$test_code=$_POST['test_code'];
$a=$_POST['a'];

$check_test=mysqli_query($conn,"SELECT course_code FROM tbl_test_assignment WHERE test_code='$test_code'");
$test_row=mysqli_fetch_array($check_test,MYSQLI_NUM);
$course_code=$test_row[0];

$check_student=mysqli_query($conn,"SELECT year_code,division_code FROM tbl_students_courses WHERE prn_no='$prn_no'");
$student_row=mysqli_fetch_array($check_student,MYSQLI_NUM);
$year_code=$student_row[0];
$division_code=$student_row[1];

$_SESSION['year_code']=$year_code;
$_SESSION['division_code']=$division_code;
$_SESSION['course_code']=$course_code;
$_SESSION['test_code']=$test_code;
$_SESSION['a']=$a;
$_SESSION['question_id']=$question_id;
$_SESSION['correct_option']=$correct_option;
$_SESSION['max_marks']=$max_marks; 

}
?>
</body>
</html>
