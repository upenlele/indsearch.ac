<?php
require_once('conn_common.php');
$emp_initials = $_POST['emp_initials'];
$ic_id = $_POST['ic_id'];
$ic_type = $_POST['ic_type'];
$ic_title = htmlentities($_POST['ic_title'],ENT_QUOTES);
$ic_citation_details = htmlentities($_POST['ic_citation_details'],ENT_QUOTES);
$ic_publisher_name = htmlentities($_POST['ic_publisher_name'],ENT_QUOTES);
$ic_co_authors = $_POST['ic_co_authors'];
$ic_publication_date = $_POST['ic_publication_date'];
$ic_indexing = $_POST['ic_indexing'];
$ic_publication_link = $_POST['ic_publication_link'];
if ($ic_indexing=='Others') 
  {
	$ic_points=1;
   } else {
	$ic_points=4;
  }
  
// Check if record exists  
 
$check_existing=mysqli_query($conn_common,"SELECT COUNT(*) FROM tbl_intellectual_contributions WHERE emp_initials='$emp_initials' AND ic_id='$ic_id'");
$test_found=mysqli_fetch_array($check_existing,MYSQLI_NUM);

if($test_found[0]==0){
     $result=mysqli_query($conn_common,"INSERT INTO tbl_intellectual_contributions (emp_initials,ic_id,ic_type,ic_title,ic_citation_details,
	              ic_publisher_name,ic_co_authors,ic_publication_date,ic_indexing,ic_points,ic_publication_link) 
	           VALUES ('$emp_initials','$ic_id','$ic_type','$ic_title','$ic_citation_details',
	              '$ic_publisher_name','$ic_co_authors','$ic_publication_date','$ic_indexing','$ic_points','$ic_publication_link')");	
   } else {
	$result1=mysqli_query($conn_common,"UPDATE tbl_intellectual_contributions SET ic_type='$ic_type',ic_title='$ic_title',
	             ic_citation_details='$ic_citation_details',ic_publisher_name='$ic_publisher_name',
				 ic_co_authors='$ic_co_authors',ic_publication_date='$ic_publication_date',ic_indexing='$ic_indexing',
				 ic_points='$ic_points',ic_publication_link='$ic_publication_link' 	
	             WHERE emp_initials='$emp_initials' AND ic_id='$ic_id'");
    }

header("location:manage_intellectual_contributions.php?action");
?>