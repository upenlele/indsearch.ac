<?php
require_once('conn_common.php');
        $record_id=$_POST['record_id'];
		$student_name=rtrim($_POST['student_name']);
        $gender=$_POST['gender'];
        $prog_name=$_POST['prog_name'];
		$specialization=rtrim($_POST['specialization']);
        $passing_year=$_POST['passing_year'];
        $address=$_POST['address'];
        $mobile=$_POST['mobile'];
        $email=$_POST['email'];
		$company_name=rtrim($_POST['company_name']);
		$location=rtrim($_POST['location']);
		$designation=rtrim($_POST['designation']);
		$contribution_areas=rtrim($_POST['contribution_areas']);
		$updated_on=$_POST['updated_on'];

// Check if record exists. If record exists then update record, else insert record 
$check_existing=mysqli_query($conn_common,"SELECT COUNT(*) FROM tbl_alumni WHERE record_id='$record_id'");
$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

if($test_found[0]==0){
		$sqlQuery = "INSERT INTO tbl_alumni (record_id,student_name, gender, prog_name, specialization, passing_year, address, mobile, email, 
                     company_name, location, designation, contribution_areas, updated_on) 
                     VALUES ('$record_id','$student_name','$gender','$prog_name','$specialization','$passing_year','$address','$mobile','$email', 
                     '$company_name','$location','$designation','$contribution_areas','$updated_on')";	
		mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));	
} else {
		$sqlQuery = "UPDATE tbl_alumni SET student_name='$student_name', gender='$gender', prog_name='$prog_name', specialization='$specialization', 
					 passing_year='$passing_year', address='$address', mobile='$mobile', email='$email', company_name='$company_name',
                     location='$location', designation='$designation', contribution_areas='$contribution_areas', updated_on='$updated_on'	
                     WHERE record_id='$record_id'";	
		mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));	
}
header("location:manage_alumni.php?action");
?>
