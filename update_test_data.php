<?php
require_once('conn.php');
$test_code= $_POST['test_code'];
$course_code= $_POST['course_code'];
$question_id= $_POST['question_id'];
$question_type= $_POST['question_type'];
$question_description=$_POST['question_description'];
$option_1=$_POST['option_1'];
$option_2=$_POST['option_2'];
$option_3=$_POST['option_3'];
$option_4=$_POST['option_4'];
$correct_option=$_POST['correct_option'];
$max_marks=$_POST['max_marks'];

	mysqli_query($conn,"UPDATE tbl_tests_data SET question_type='$question_type',question_description='$question_description',
                     option_1='$option_1',option_2='$option_2',option_3='$option_3',option_4='$option_4',correct_option='$correct_option',
                     max_marks='$max_marks'	 WHERE test_code='$test_code' AND question_id='$question_id'");
header("location:add_modify_delete_test.php?action");
?>