<html>
<title>List all Issues</title>
<h1>List all Issues</h1>

<body>
<?php
require_once('conn_common.php');
global $issue_id;
$query_string = "SELECT * FROM tbl_issuebase ORDER BY issue_id";
$result = mysqli_query($conn_common,$query_string);
?>
<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
   </tr>
</form>

<?php
require_once('conn_common.php');
if(isset($_POST['submit']))
{
$issue_id = $_POST['issue_id'];
}
echo "<table border='2'>";
echo "<th style='width:50px'>Issue ID</th><th>Issue date</th><th>Reported by</th><th>Issue type</th><th>Description</th>
      <th>Assign comments</th><th>Assigned to</th><th>Actions taken</th><th>Attachment</th><th>Status</th><th>Status date</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $issue_id=$row[0];$issue_date=$row[1];$reported_by=$row[2];$issue_type=$row[3];
   $descr=$row[4];$assign_comments=$row[5];$assigned_to=$row[6];$closure_comments=$row[7];$attachment=$row[8];$issue_status=$row[9];$status_date=$row[10];
   $file_link_address = "data/".$attachment;
   echo "<td align='center'>".$issue_id."</td>";
   echo "<td align='center' style='width:60px'>".date('d/M/Y',strtotime($issue_date))."</td>";   
   echo "<td align='center' style='width:70px'>".$reported_by."</td>";
   echo "<td align='center' style='width:100px'>".$issue_type."</td>";   
   echo "<td style='width:300px'>".$descr."</td>";
   echo "<td style='width:300px'>".$assign_comments."</td>";
   echo "<td style='width:70px'>".$assigned_to."</td>";
   echo "<td style='width:300px'>".$closure_comments."</td>";
   if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>View file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }
   echo "<td align='center' style='width:100px'>".$issue_status."</td>";
   echo "<td align='center' style='width:60px'>".date('d/M/Y',strtotime($status_date))."</td>";
   echo "<td><a href='list_all_issues.php?issue_id=$issue_id&action=close&issue_id=$issue_id&descr=$descr'>close</a></td>";
   echo "<td><a href='list_all_issues.php?issue_id=$issue_id&action=delete&issue_id=$issue_id&descr=$descr'>delete</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

<?PHP
if($_REQUEST['action']=='close')
{
		global $status_date;
		$issue_status = "Closed";
		$status_date = date('d/M/Y');
?>
<form id="form1" name="form1" method="post" action="update_closure.php?issue_id=<?PHP echo $_REQUEST['issue_id']; ?>" onSubmit="return validateForm();">
  <p>
   Issue ID:&nbsp&nbsp&nbsp<input type="text" size="5" readonly="readonly" name="issue_id" value='<?PHP echo $_REQUEST['issue_id']; ?>'>
                           <input type="text" size="100" readonly="readonly" name="descr" value='<?PHP echo $_REQUEST['descr']; ?>'>
  </p>
  <p>
   Confirm closure? <input type="submit" name="submit" id="submit" value="submit" >
  </p>
</form>
<?PHP } ?>

<?PHP
if($_REQUEST['action']=='delete')
{
		global $status_date;
		$status_date = date('d/M/Y');
?>
<form id="form3" name="form3" method="post" action="delete_issue.php?issue_id=<?PHP echo $_REQUEST['issue_id']; ?>" onSubmit="return validateForm();">
  <p>
   Issue ID:&nbsp&nbsp&nbsp<input type="text" size="5" readonly="readonly" name="issue_id" value='<?PHP echo $_REQUEST['issue_id']; ?>'>
                           <input type="text" size="100" readonly="readonly" name="descr" value='<?PHP echo $_REQUEST['descr']; ?>'>
  </p>
  <p>
   Confirm deletion? <input type="submit" name="submit" id="submit" value="submit" >
  </p>
</form>
<?PHP } ?>

</body>
</html>