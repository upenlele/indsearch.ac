<?php
require_once('conn_common.php');
$emp_initials= $_POST['emp_initials'];
$emp_type= $_POST['emp_type'];
$emp_title= $_POST['emp_title'];
$emp_name= $_POST['emp_name'];
$contact_numbers= $_POST['contact_numbers'];
$email= $_POST['email'];
$emp_category= $_POST['emp_category'];
$emp_designation= $_POST['emp_designation'];
$emp_rank= $_POST['emp_rank'];
$department= $_POST['department'];
$emp_qual= $_POST['emp_qual'];
$emp_specialization= $_POST['emp_specialization'];
$joining_date= $_POST['joining_date'];
$joining_campus= $_POST['joining_campus'];
$additional_responsibilities= htmlentities($_POST['additional_responsibilities'],ENT_QUOTES);
$linkedin_profile= htmlentities($_POST['linkedin_profile'],ENT_QUOTES);
$remarks= htmlentities($_POST['remarks'],ENT_QUOTES);
$attachment="";
$emp_status= $_POST['emp_status'];
$result=mysqli_query($conn_common,"INSERT INTO tbl_employees (emp_initials,emp_type,emp_title,emp_name,contact_numbers,email,emp_category,emp_designation,
                                emp_rank,department,emp_qual,emp_specialization,joining_date,joining_campus,additional_responsibilities,
								linkedin_profile,remarks,attachment,emp_status)   VALUES
                             ('$emp_initials','$emp_type','$emp_title','$emp_name','$contact_numbers','$email','$emp_category','$emp_designation',
							 '$emp_rank','$department','$emp_qual','$emp_specialization','$joining_date','$joining_campus',
							 '$additional_responsibilities','$linkedin_profile','$remarks','$attachment','$emp_status')");
				 
header("location:manage_employees.php?action");
?>