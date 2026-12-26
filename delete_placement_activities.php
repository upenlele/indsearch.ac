<?php
require_once('conn_common.php');
$activity_id= $_POST['activity_id'];
mysqli_query($conn_common,"DELETE FROM tbl_placement_activities WHERE activity_id='$activity_id'");
header("location:manage_placement_activities.php?action");
?>