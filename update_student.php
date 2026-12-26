<?php
require_once('conn.php');
$prn_no= $_POST['prn_no'];
$student_name= $_POST['student_name'];
$gender= $_POST['gender'];
$admission_year= $_POST['admission_year'];
$campus= $_POST['campus'];
$program= $_POST['program'];
$specialization= $_POST['specialization'];
$division= $_POST['division'];
$student_status= $_POST['student_status'];
$year_10th= $_POST['year_10th'];
$percentage_10th= $_POST['percentage_10th'];
$year_12th= $_POST['year_12th'];
$percentage_12th= $_POST['percentage_12th'];
$graduation_degree= $_POST['graduation_degree'];
$graduation_year= $_POST['graduation_year'];
$graduation_percentage= $_POST['graduation_percentage'];
$previous_employer= $_POST['previous_employer'];
$previous_experience_months= $_POST['previous_experience_months'];
$passing_out_year= $_POST['passing_out_year'];
$passing_out_score= $_POST['passing_out_score'];
$address=  htmlentities($_POST['address'],ENT_QUOTES);
$mobile= $_POST['mobile'];
$email= $_POST['email'];
$date_of_birth= $_POST['date_of_birth'];
$blood_group= $_POST['blood_group'];
$employer_name= $_POST['employer_name'];
$industry_sector= $_POST['industry_sector'];
$designation= $_POST['designation'];
$joining_date= $_POST['joining_date'];
$remarks= htmlentities($_POST['remarks'],ENT_QUOTES);

$result=mysqli_query($conn,"UPDATE tbl_students SET student_name='$student_name',gender='$gender',admission_year='$admission_year',campus='$campus',
                               program='$program',specialization='$specialization',division='$division',student_status='$student_status',
							   year_10th='$year_10th',percentage_10th='$percentage_10th',year_12th='$year_12th',
							   percentage_12th='$percentage_12th',graduation_degree='$graduation_degree',
							   graduation_year='$graduation_year',graduation_percentage='$graduation_percentage',
							   previous_employer='$previous_employer',previous_experience_months='$previous_experience_months',
                               passing_out_year='$passing_out_year',passing_out_score='$passing_out_score',address='$address',
							   mobile='$mobile',email='$email',date_of_birth='$date_of_birth',blood_group='$blood_group',
							   employer_name='$employer_name',industry_sector='$industry_sector',designation='$designation',
							   joining_date='$joining_date',remarks='$remarks' WHERE prn_no='$prn_no'");
							   
header("location:manage_students.php?action");
?>
