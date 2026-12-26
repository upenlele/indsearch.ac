<?php
require_once('conn.php');
$ann_id= $_POST['ann_id'];
mysqli_query($conn,"DELETE FROM tbl_announcements WHERE ann_id='$ann_id'");
header("location:manage_announcements.php?action");
?>