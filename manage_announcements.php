<!DOCTYPE html>
<html>
<title>Update Annoucements</title>
<h1>Update Announcements</h1>

<script type="text/javascript">
function validateForm()
{ var ann_id=document.form1.ann_id.value;
  if(ann_id=="")
  { document.getElementById("errorMessage").innerHTML="Please enter Announcement id";return false;	}
}
</script>

<body>
<?PHP 
session_start();
if($_REQUEST['action']=='update')
{
        global $ann_id;
		global $ann_date;
		global $ann_descr;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_announcement.php?ann_id=<?PHP echo $_REQUEST['ann_id']; ?>"" onSubmit="return validateForm();">
  <p>
  Announcement ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ann_id" id="ann_id" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $_REQUEST['ann_id']; ?>" >
  </p>
  <p>
  Announcement Date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="ann_date" id="ann_date" value="<?PHP echo $_REQUEST['ann_date']; ?>" >
  </p>
  <p class="formfield">
  <label for="ann_descr">Announcement&nbsp:</label>
  <textarea name="ann_descr" id="ann_descr" rows="8" cols="50" ><?PHP echo $_REQUEST['ann_descr']; ?></textarea>
  </p> 

  <p>
    <input type="submit" name="submit" id="submit" value="Update" >
  </p>
</form>

<?PHP
}
else 
if($_REQUEST['action']=='delete')
{
                global $ann_id;
		global $ann_date;
		global $ann_descr;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_announcement.php?ann_id=<?PHP echo $_REQUEST['ann_id']; ?>"" onSubmit="return validateForm();">
  <p>
  Announcement ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ann_id" id="ann_id" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $_REQUEST['ann_id']; ?>" >
  </p>
  <p>
  Announcement Date (mm-dd-yyyy)&nbsp&nbsp&nbsp&nbsp: <input type="date" name="ann_date" id="ann_date" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['ann_date']; ?>" >
  </p>
  <p class="formfield">
  <label for="ann_descr">Announcement&nbsp:</label>
  <textarea name="ann_descr" id="ann_descr" rows="8" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $_REQUEST['ann_descr']; ?></textarea>
  </p> 
  <p>
   Confirm deletion? <input type="submit" name="submit" id="submit" value="Delete" >
  </p>
</form>
<?PHP
}
else
{
        require_once('conn.php');
	$next_ann_id = 1;
	$last_record = mysqli_query($conn,"SELECT MAX(ann_id) FROM tbl_announcements");
	$last_row = mysqli_fetch_array($last_record,MYSQLI_NUM);
	$next_ann_id = $last_row[0] + 1;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="insert_announcement.php" onSubmit="return validateForm();">
  <p>
  Announcement ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ann_id" id="ann_id" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo "$next_ann_id" ?>" >
  </p>
  <p>
  Announcement Date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="ann_date" id="ann_date"  >
  </p>
  <p class="formfield">
  <label for="ann_descr">Announcement&nbsp:</label>
  <textarea name="ann_descr" id="ann_descr" rows="8" cols="50" ></textarea>
  </p> 
  <p>
    Attachment&nbsp&nbsp&nbsp : <input type="file" name="attachment" id="attachment" value="<?PHP echo $_REQUEST['attachment']; ?>" >
  </p> 
  <p>
   <input type="submit" name="submit" id="submit" value="Submit">
  </p>
</form>
<?PHP } ?>

<form id="form3" name="form3" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$ann_id = $_POST['ann_id'];
$ann_date = $_POST['ann_date'];
$ann_descr = $_POST['ann_descr'];
if (isset($_POST['attachment'])) {
    $attachment = $_POST['attachment'];
}
}
$result = mysqli_query($conn,"SELECT * FROM tbl_announcements ORDER BY ann_id DESC");
echo "<table border='2'>";
echo "<th style='width:10px'>Ann ID</th><th style='width:15px'>Date</th><th style='width:100px'>Announcement</th><th style='width:70px'>Attachment</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $ann_id =$row[0];
   $ann_date=$row[1];
   $ann_descr=$row[2];
   $attachment = $row[3];
   $file_link_address = "data/anouncements/".$attachment;
   echo "<td align='center'>".$ann_id."</td>";
   echo "<td align='center'>".$ann_date."</td>";
   echo "<td align='left'>".$ann_descr."</td>";
   if ($attachment !== "") {
   echo "<td align='center'> <a href='$file_link_address'>Download file</a></td>"; 
   } else {
   echo "<td align='center'>No file</td>";
   }   
   echo "<td style='width:15px'><a href='manage_announcements.php?ann_id=$ann_id&action=update&ann_id=$ann_id
                             &ann_date=$ann_date&ann_descr=$ann_descr&attachment=$attachment'>update</a></td>";
   echo "<td style='width:15px'><a href='manage_announcements.php?ann_id=$ann_id&action=delete&ann_id=$ann_id
                             &ann_date=$ann_date&ann_descr=$ann_descr&attachment=$attachment'>delete</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>