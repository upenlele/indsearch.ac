<?php
error_reporting(0);
session_start();
$prog_name=$_SESSION['prog_name'];
$username=$_SESSION['un'];
$batch_code=$_SESSION['batch_code'];
$role=$_SESSION['role'];

$conn = mysqli_connect("localhost", "indsearch", "Bavdhan2025@");
	 if (!$conn)
           {
	    die("Could not connect: " . mysqli_error());
	   }
// Select the database according to the program
  if ($prog_name=="MBA") 
  {
	mysqli_select_db($conn, "indsearch_mba");;
  } 
  else if ($prog_name=="BMS")
  {
	mysqli_select_db($conn, "indsearch_bms");
  }	
  else if ($prog_name=="BMS_CABA")
  {
	mysqli_select_db($conn, "indsearch_bms_caba");
  }	
  else if ($prog_name=="BMS_ECSC")
  {
	mysqli_select_db($conn, "indsearch_bms_ecsc");
  }	
  else if ($prog_name=="BBA_IB")
  {
	mysqli_select_db($conn, "indsearch_bba_ib");
  }	
  else if ($prog_name=="BCOM_BFSI")
  {
	mysqli_select_db($conn, "indsearch_bcom_bfsi");
  }	
  else if ($prog_name=="BCOM_HCM")
  {
	mysqli_select_db($conn, "indsearch_bcom_hcm");
  }	
  else if ($prog_name=="BCOM_BA")
  {
	mysqli_select_db($conn, "indsearch_bcom_ba");
  }	
  else if ($prog_name=="MMS")
  {
	mysqli_select_db($conn, "indsearch_mms");
  }	
  else if ($prog_name=="PGDBM")
  {
	mysqli_select_db($conn, "indsearch_pgdbm");
  }	
  else if ($prog_name=="PGDCM")
  {
	mysqli_select_db($conn, "indsearch_pgdcm");
  }	
  else if ($prog_name=="PGDEM")
  {
	mysqli_select_db($conn, "indsearch_pgdem");
  }	
  else if ($prog_name=="PGDFS")
  {
	mysqli_select_db($conn, "indsearch_pgdfs");
  }	
  else if ($prog_name=="PGDHRM")
  {
	mysqli_select_db($conn, "indsearch_pgdhrm");
  }	
  else if ($prog_name=="PGDIEM")
  {
	mysqli_select_db($conn, "indsearch_pgdiem");
  }	
  else if ($prog_name=="PGDMM")
  {
	mysqli_select_db($conn, "indsearch_pgdmm");
  }	
  else if ($prog_name=="Corporate")
  {
	mysqli_select_db($conn, "indsearch_corporate");
  }	
  else 
  {
	  echo "DB not found";
  }
?>
