<?php
require_once('conn.php');
$ann_id= $_POST['ann_id'];
$ann_date= $_POST['ann_date'];
$ann_descr= htmlentities($_POST['ann_descr'],ENT_QUOTES);
$result=mysqli_query($conn,"UPDATE tbl_announcements SET ann_date='$ann_date',ann_descr='$ann_descr' WHERE ann_id='$ann_id'");
header("location:manage_announcements.php?action");
?>