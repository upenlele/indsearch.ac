<HTML>
<HEAD> Upload Assignment </HEAD><BR>
<TITLE> Upload Assignment </TITLE><BR>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RDBVCCPFVB"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RDBVCCPFVB');
</script>


<BODY>
<?php
session_start();
require_once('conn.php');
$prn_no= $_POST['prn_no'];
$prog_name= $_SESSION['prog_name'];
$student_name= $_POST['student_name'];
$course_code= $_POST['course_code'];
$test_code = $_POST['test_code'];
$attachment= $_POST['attachment'];
$filename=$_FILES["attachment"]["name"];
$ext = end(explode(".", $filename));

// For final exams the file name should contain seat number instead of name and prn no
if (rtrim($test_code)=="Final Exam"){
	$seat_no_query=mysqli_query($conn,"SELECT seat_no FROM tbl_exam_seat_numbers WHERE prn_no='$prn_no'");
	$seat_record=mysqli_fetch_array($seat_no_query,MYSQLI_NUM);
	$seat_no=$seat_record[0];
}

// upload selected file to specified directory
$target_dir = "data/students/assignments/".$prog_name."/";
$timestamp = date('d-m-Y');
if ($test_code=="Final Exam"){
   $target_file = $target_dir.trim($course_code)."_".trim($test_code)."_Seat No_".trim($seat_no).".".$ext;
}else{
   $target_file = $target_dir.trim($course_code)."_".trim($test_code)."_".trim($prn_no)."_".trim($student_name).".".$ext;
}

if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file)) {
        echo ("The file ".$_FILES["attachment"]["name"]." has been uploaded.<BR>");
//		mail($email_id,"Submission of Exam paper",$msg);
		$check_existing=mysqli_query($conn,"SELECT * FROM tbl_assignments WHERE prn_no='$prn_no'
		                             AND course_code='$course_code' AND test_code='$test_code'");
		$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

		if($test_found[0]==0){
		    mysqli_query($conn,"INSERT INTO tbl_assignments (prn_no,course_code,test_code,attachment) VALUES
		                     ('$prn_no','$course_code','$test_code','$target_file')");
		} else {
			mysqli_query($conn,"UPDATE tbl_assignments SET attachment='$target_file' WHERE prn_no='$prn_no' AND
		                             course_code='$course_code' AND test_code='$test_code'");
		}
    } else {
        echo "No file was uploaded.";
    }
$attachment = $_FILES['attachment']['name'];
?>
<form id="form2" name="form2" method="post" enctype="multipart/form-data" action="menu.php">
    Press OK to return to Main Menu.<input type="submit" name="submit" id="submit" value="OK" >
</form>
<BODY>
</HTML>