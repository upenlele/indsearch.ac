<html>
<title>View/Download my Assignment Submissions</title>
<h1>View/Download my Assignment Submissions</h1>
<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>

<body>
<?PHP 
session_start();
$prn_no=$_SESSION['un'];
$prog_name=$_SESSION['prog_name'];
$role=$_SESSION['role'];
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
				 $course_list = mysqli_query($conn,"SELECT tbl_students_courses.course_code, tbl_courses.course_name FROM tbl_students_courses 
                                              INNER JOIN tbl_courses ON tbl_courses.course_code=tbl_students_courses.course_code 
                                              WHERE tbl_students_courses.prn_no='$prn_no' 
                                              ORDER BY tbl_courses.course_name ASC");
                 while($row = mysqli_fetch_array($course_list)):;?>
                 <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
                 <?php endwhile;?>
                 </select>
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
                                         <option value="Internal Backlog Exam">Internal Backlog Exam</option>
                                         <option value="External Backlog Exam">External Backlog Exam</option>
										 </select>
   </p>
   <p>
     Choose folder for download e.g. D:/temp : <input type="text" id="local_path" name="local_path" value="<?php echo 'D:/temp'; ?>" />
   </p>
	<p> 										  
   <td><input type="submit" name="search" id="search" value="Download assignments"></td>
    </p>
   </tr>
</form>

<?php
if(isset($_POST['search'])) {
$course_code= $_POST['course_code'];
$test_code= $_POST['test_code'];
$local_path= $_POST['local_path'];
if($local_path==""){
   $local_path="D:/temp";
}
require_once('conn.php');
$course_name_query=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
$name_result=mysqli_fetch_array($course_name_query,MYSQLI_NUM);
$course_name=$name_result[0];
$sr_no = 0;
echo "**********************"."<BR>";
echo "Course code : ".$course_code."<BR>";
echo "Course name : ".$course_name."<BR>";
echo "Assignment  : ".$test_code."<BR><BR>";

// define some variables
$ftp_server = '13.235.4.225';
$ftp_user_name = 'indsearchuser';
$ftp_user_pass = '!nd$earc6@!ns7';
global $conn_id;
ini_set('track_errors',1);

$conn_id = ftp_ssl_connect($ftp_server) or die("Couldn't connect to $ftp_server");

// login with username and password
$login_result = ftp_login($conn_id, $ftp_user_name, $ftp_user_pass);

if($login_result){
	echo "FTP connection successful<BR>";
	echo "Following files are downloaded to : ".$local_path."<BR>";

}

// turn passive mode on for ftp
ftp_set_option($conn_id, FTP_USEPASVADDRESS, false);
$mode = ftp_pasv($conn_id, true);

$server_path = "data/students/assignments/".$prog_name."/";
$server_contents = ftp_nlist($conn_id, $server_path);

// Get students list for the course
$students_list=mysqli_query($conn,"SELECT prn_no FROM tbl_students_courses WHERE course_code='$course_code' ORDER BY prn_no ASC");
								   
   while ($student_row=mysqli_fetch_array($students_list,MYSQLI_NUM)) {
	$prn_no=$student_row[0];
	$name_query=mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
    $student_result=mysqli_fetch_array($name_query,MYSQLI_NUM);
	$student_name=$student_result[0];
	$test_query=mysqli_query($conn,"SELECT attachment FROM tbl_assignments WHERE prn_no='$prn_no' 
	                         AND course_code='$course_code' AND test_code='$test_code'");
	$test_found=mysqli_fetch_array($test_query,MYSQLI_NUM);
    $attachment=$test_found[0];
    $ext = end(explode(".", $attachment));

    $server_path = "data/students/assignments/".$prog_name."/";
    if ($test_code=='Final Exam'){
		$seatno_query=mysqli_query($conn,"SELECT seat_no FROM tbl_exam_seat_numbers WHERE prn_no='$prn_no'");
		$seatno_record=mysqli_fetch_array($seatno_query,MYSQLI_NUM);
		$seat_no=$seatno_record[0];	
        $filename = rtrim($course_code)."_".rtrim($test_code)."_Seat No_".rtrim($seat_no).".".$ext;		
    }else{
	    $filename = rtrim($course_code)."_".rtrim($test_code)."_".rtrim($prn_no)."_".rtrim($student_name).".".$ext;
    }
 
        $server_file = $server_path.$filename;
		$local_file = $local_path."/".$filename;

		// try to download $server_file and save to $local_file
		if (ftp_get($conn_id, $local_file, $server_file, FTP_BINARY)) {
			echo $filename."<BR>";
			} else {
			echo "There was a problem with ".$filename."<BR>";
			}
		}


// close ftp connection
ftp_close($conn_id);

}
?>

</body>
</html>
