<?php
require_once('conn_common.php');
$activity_id = $_POST['activity_id'];
$activity_date = $_POST['activity_date'];
$activity_description = $_POST['activity_description'];
$no_of_students = $_POST['no_of_students'];
$budget_year = $_POST['budget_year'];
$budget_id = $_POST['budget_id'];
$amount_spent = $_POST['amount_spent'];
$remarks = $_POST['remarks'];
$check_existing=mysqli_query($conn_common,"SELECT COUNT(*) FROM tbl_placement_activities WHERE activity_id='$activity_id'");
$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

if($test_found[0]==0){
	mysqli_query($conn_common,"INSERT INTO tbl_placement_activities (activity_id,activity_date,activity_description,no_of_students,
	           budget_year,budget_id,amount_spent,remarks) 
	           VALUES ('$activity_id','$activity_date','$activity_description','$no_of_students',
	           '$budget_year','$budget_id','$amount_spent','$remarks')");
} else {
	mysqli_query($conn_common,"UPDATE tbl_placement_activities SET activity_date='$activity_date',activity_description='$activity_description',
               no_of_students='$no_of_students',budget_year='$budget_year',budget_id='$budget_id',amount_spent='$amount_spent',remarks='$remarks' 	
	           WHERE activity_id='$activity_id'");
}
header("location:manage_placement_activities.php?action");
?>