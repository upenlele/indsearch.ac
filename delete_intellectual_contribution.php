<?php
require_once('conn.php');
$emp_initials= $_POST['emp_initials'];
$ic_id= $_POST['ic_id'];
mysqli_query($conn,"DELETE FROM tbl_intellectual_contributions WHERE emp_initials='$emp_initials' AND ic_id='$ic_id'");
header("location:manage_intellectual_contributions.php?action");
?>