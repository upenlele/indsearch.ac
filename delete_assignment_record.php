<?php
require_once('conn.php');
$course_code= $_POST['course_code'];
$test_code = $_POST['test_code'];
$prn_no = $_POST['prn_no'];
if ($prn_no=="ALL") {
	$find_assignment=mysqli_query($conn,"SELECT prn_no,attachment FROM tbl_assignments WHERE course_code='$course_code' AND
                             test_code='$test_code'");
		while ($assignment_record=mysqli_fetch_array($find_assignment,MYSQLI_NUM)) {
			 $prn_no=$assignment_record[0];
			 $attachment=$assignment_record[1];
			 mysqli_query($conn,"DELETE FROM tbl_assignments WHERE course_code='$course_code' AND test_code='$test_code'
								 AND prn_no='$prn_no'");
			 unlink($attachment);
		}
} else {
	$find_assignment=mysqli_query($conn,"SELECT prn_no,attachment FROM tbl_assignments WHERE course_code='$course_code' AND
                             test_code='$test_code' AND prn_no='$prn_no'");
			 $assignment_record=mysqli_fetch_array($find_assignment,MYSQLI_NUM);
			 $prn_no=$assignment_record[0];
			 $attachment=$assignment_record[1];
			 mysqli_query($conn,"DELETE FROM tbl_assignments WHERE course_code='$course_code' AND test_code='$test_code'
								 AND prn_no='$prn_no'");
			 unlink($attachment);
}
header("location:delete_assignment.php");
?>