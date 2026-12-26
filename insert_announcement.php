<?php
require_once('conn.php');
$ann_id= $_POST['ann_id'];
$ann_date= $_POST['ann_date'];
$ann_descr= htmlentities($_POST['ann_descr'],ENT_QUOTES);
$attachment= $_POST['attachment'];
// upload selected file to specified directory
if($attachment!=="") {
$target_dir = "data/announcements/";
$target_file = $target_dir.$_FILES['attachment']['name'];
if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file)) {
        echo ("The file ".$_FILES["attachment"]["name"]." has been uploaded.");
    } else {
        echo "No file was uploaded.";
    }
$attachment = $_FILES['attachment']['name'];
}
mysqli_query($conn,"INSERT INTO tbl_announcements (ann_id, ann_date, ann_descr, attachment) VALUES ('$ann_id', '$ann_date', '$ann_descr', '$attachment')");
header("location:manage_announcements.php?action");
?>