<!DOCTYPE html>
<html>
<title>Add/Update issue types</title>
<h1>Add/Update issue types</h1>

<script type="text/javascript">
function validateForm()
{ var issue_type=document.form1.issue_type.value;
  if(issue_type=="")
  { document.getElementById("errorMessage").innerHTML="Please enter issue type";return false;	}
}
</script>

<body>
<?PHP 
session_start();
if($_REQUEST['action']=='update')
{
        global $sr_no;
		global $issue_type;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_issue_type.php?sr_no=<?PHP echo $_REQUEST['sr_no']; ?>"" onSubmit="return validateForm();">
  <p>
  Sr. No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="sr_no" id="sr_no" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $_REQUEST['sr_no']; ?>" >
  </p>
  <p>
  Issue Type&nbsp&nbsp&nbsp&nbsp: <input type="text" name="issue_type" id="issue_type" size=40 value="<?PHP echo $_REQUEST['issue_type']; ?>" >
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
    <input type="reset" name="Reset" id="Reset" value="Reset" >
  </p>
</form>

<?PHP
}
else 
if($_REQUEST['action']=='delete')
{
        global $sr_no;
		global $issue_type;
?>
<form id="form3" name="form3" method="post" action="delete_issue_type.php?sr_no=<?PHP echo $_REQUEST['sr_no']; ?>" onSubmit="return validateForm();">
  <p>
   Sr. No.:&nbsp&nbsp&nbsp<input type="text" size="5" style="background-color:#C0C0C0;" readonly="readonly" name="sr_no" value='<?PHP echo $_REQUEST['sr_no']; ?>'>
  </p>
  <p>
   Issue type:&nbsp&nbsp<input type="text" size="40" style="background-color:#C0C0C0;" readonly="readonly" name="issue_type" value='<?PHP echo $_REQUEST['issue_type']; ?>'>
  </p>
  <p>
   Confirm deletion? <input type="submit" name="submit" id="submit" value="submit" >
  </p>
</form>
<?PHP
}
else
{
    require_once('conn_common.php');
	$next_sr_no = 1;
	$last_record = mysqli_query($conn_common,"SELECT MAX(sr_no) FROM tbl_issue_types");
	$last_row = mysqli_fetch_array($last_record,MYSQLI_NUM);
	$next_sr_no = $last_row[0] + 1;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="insert_issue_type.php" onSubmit="return validateForm();">
  <p>
    Sr. No.&nbsp&nbsp: <input type="text" name="sr_no" id="sr_no" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?php echo "$next_sr_no" ?>">
  </p>
  <p>
    Issue type&nbsp&nbsp: <input type="text" name="issue_type" id="issue_type" size=40 value="">
  </p>
  <p>
   <input type="submit" name="submit" id="submit" value="Submit">
   <input type="reset" name="Reset" id="Reset" value="Reset">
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
require_once('conn_common.php');
if(isset($_POST['submit']))
{
$issue_type = $_POST['issue_type'];
}
$result = mysqli_query($conn_common,"SELECT * FROM tbl_issue_types ORDER BY sr_no ASC");
echo "<table border='2'>";
echo "<th style='width:10px'>Sr No.</th><th style='width:150px'>Issue type</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no =$row[0];
   $issue_type=$row[1];
   echo "<td align='center'>".$sr_no."</td>";
   echo "<td align='center'>".$issue_type."</td>";
   echo "<td style='width:15px'><a href='manage_issue_types.php?issue_type=$issue_type&action=update&sr_no=$sr_no&issue_type=$issue_type'>update</a></td>";
   echo "<td style='width:15px'><a href='manage_issue_types.php?issue_type=$issue_type&action=delete&sr_no=$sr_no&issue_type=$issue_type'>delete</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>