<?php
require_once('conn_common.php');
$emp_initials= $_POST['emp_initials'];
$emp_type= $_POST['emp_type'];
$emp_title= $_POST['emp_title'];
$emp_name= $_POST['emp_name'];
$contact_numbers= $_POST['contact_numbers'];
$email= $_POST['email'];
$emp_category= $_POST['emp_category'];
$emp_designation= htmlentities($_POST['emp_designation'],ENT_QUOTES);
$emp_rank= htmlentities($_POST['emp_rank'],ENT_QUOTES);
$department= $_POST['department'];
$emp_qual= htmlentities($_POST['emp_qual'],ENT_QUOTES);
$emp_specialization= htmlentities($_POST['emp_specialization'],ENT_QUOTES);
$joining_date= $_POST['joining_date'];
$joining_campus= $_POST['joining_campus'];
$additional_responsibilities= htmlentities($_POST['additional_responsibilities'],ENT_QUOTES);
$linkedin_profile= htmlentities($_POST['linkedin_profile'],ENT_QUOTES);
$remarks= htmlentities($_POST['remarks'],ENT_QUOTES);
$emp_status= $_POST['emp_status'];

$result=mysqli_query($conn_common,"UPDATE tbl_employees SET emp_title='$emp_title',emp_type='$emp_type',emp_name='$emp_name',contact_numbers='$contact_numbers',
                              email='$email',emp_category='$emp_category',emp_designation='$emp_designation',emp_rank='$emp_rank',
							  department='$department',emp_qual='$emp_qual',
                              emp_specialization='$emp_specialization',joining_date='$joining_date',joining_campus='$joining_campus',
                              additional_responsibilities='$additional_responsibilities',linkedin_profile='$linkedin_profile',
							  remarks='$remarks',emp_status='$emp_status'  
                              WHERE emp_initials='$emp_initials'");


header("location:manage_employees.php?action");
?>