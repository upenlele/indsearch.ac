<html>
<title>Reassign Issue</title>
<h1>Reassign Issue</h1>

<script type="text/javascript">
function validateForm()
{ var issue_id=document.form1.issue_id.value;
  var issue_type=document.form1.issue_type.value;
  if(issue_id=="" && issue_type!="")
  {	  
  document.getElementById("errorMessage").innerHTML="Please enter issue id";return false;	}
  if(issue_id!="" && issue_type=="")
  {	   document.getElementById("errorMessage").innerHTML="Please enter issue type"; return false;	}
  if(issue_id=="" && issue_type=="")
	  {	 document.getElementById("errorMessage").innerHTML="Please enter issue id & issue type";return false;	}
	}
</script>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

<?php
require_once('conn_common.php');
session_start();
$username = $_SESSION['un']; 
if(isset($_POST['submit']))
{
$issue_type = $_POST['issue_type'];
$descr = $_POST['descr'];
$assign_comments = $_POST['assign_comments'];
$assigned_to = $_POST['assigned_to'];
$closure_comments = $_POST['closure_comments'];
$issue_status = $_POST['issue_status'];
$status_date = $_POST['status_date'];
}
$sr_no=0;
$result = mysqli_query($conn_common,"SELECT * FROM tbl_issuebase WHERE issue_status<>'Closed'  ORDER BY issue_id");
echo "<table border='2'>";
echo "<th style='width:50px'>Sr.No.</th><th>Issue date&nbsp&nbsp&nbsp</th><th>Reported by</th><th>Issue type</th><th>Description</th>
      <th>Assign Comments</th><th>Assigned to</th><th>Attachment</th><th>Closure Comments</th><th>Status</th><th>Status date&nbsp&nbsp</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $issue_id=$row[0];$issue_date=$row[1];$reported_by=$row[2];$issue_type=$row[3];
   $descr=$row[4];$assign_comments=$row[5];$assigned_to=$row[6];$closure_comments=$row[7];$attachment=$row[8];$issue_status=$row[9];$status_date=$row[10];
   $file_link_address = "data/".$attachment;
   $sr_no=$sr_no+1;
   echo "<td align='center'>".$sr_no."</td>";
//   echo "<td align='center'>".$issue_id."</td>";
   echo "<td align='center' style='width:60px'>".date('d/M/Y',strtotime($issue_date))."</td>";   
   echo "<td align='center' style='width:70px'>".$reported_by."</td>";
   echo "<td align='center' style='width:100px'>".$issue_type."</td>";   
   echo "<td style='width:300px'>".$descr."</td>";
   echo "<td style='width:300px'>".$assign_comments."</td>";
   echo "<td style='width:70px'>".$assigned_to."</td>";
    if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>View file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }
   echo "<td style='width:300px'>".$closure_comments."</td>";  
   echo "<td align='center' style='width:100px'>".$issue_status."</td>";
   echo "<td align='center' style='width:60px'>".date('d/M/Y',strtotime($status_date))."</td>";
   echo "<td><a href='reassign_issue.php?issue_id=$issue_id&action=reassign&issue_id=$issue_id&issue_date=$issue_date&reported_by=$reported_by&issue_type=$issue_type
&descr=$descr&assign_comments=$assign_comments&assigned_to=$assigned_to&closure_comments=$closure_comments&attachment=$attachment&issue_status=$issue_status&status_date=$status_date'>reassign</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

<?PHP 
if($_REQUEST['action']=='reassign')
{
		global $status_date;
		$issue_status = "Assigned";
		$status_date = date('d/M/Y');
?>
<form id="form1" name="form1" method="post" action="update_reassignment_of_issue.php?issue_id=<?PHP echo $_REQUEST['issue_id']; ?>" onSubmit="return validateForm();">
  <p>
  Issue ID&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp: <input type="text" style="background-color:#C0C0C0;" readonly="readonly" name="issue_id" id="issue_id"
  size=4 value="<?PHP echo $_REQUEST['issue_id']; ?>" > 
  </p> 
  <p>
    Reported on&nbsp&nbsp: <input type="Y-m-d" style="background-color:#C0C0C0;" readonly="readonly" name="issue_date" id="issue_date"
  size=20 value="<?PHP echo $_REQUEST['issue_date']; ?>" >
  </p>
  <p>
    Reported by&nbsp&nbsp: <input type="text" style="background-color:#C0C0C0;" readonly="readonly" name="reported_by" id="reported_by"
  size=50 value="<?PHP echo $_REQUEST['reported_by']; ?>" >
  </p>  
  <p>
  Issue Type&nbsp&nbsp&nbsp&nbsp: <input type="text" style="background-color:#C0C0C0;" readonly="readonly" name="issue_type" id="issue_type" size=25 value="<?PHP echo $_REQUEST['issue_type']; ?>" >
  </p>

  <p class="formfield">
   <label for="descr">Description&nbsp&nbsp&nbsp:</label> 
   <textarea style="background-color:#C0C0C0;" name="descr" id="descr" readonly="readonly" rows="8" cols="50" ><?PHP echo $_REQUEST['descr']; ?></textarea>
  </p>

  <p class="formfield">
  <label for="assign_comments">Assign Comments&nbsp:</label>
  <textarea name="assign_comments" id="assign_comments" rows="8" cols="50" ><?PHP echo $_REQUEST['assign_comments']; ?></textarea>
  </p> 

  <style>
   p.formfield * { vertical-align: top; }
  </style>

  <p>
        Assigned to&nbsp : <select name="assigned_to" id="assigned_to" >
		    <option value="">Select..</option>
            <?php 
             $result_list = mysqli_query($conn_common,"SELECT * FROM tbl_employees 
			                             where emp_status='Active' ORDER BY emp_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[3];?></option>
            <?php endwhile;?>
        </select>
  </p>

  <p class="formfield">
  <label for="closure_comments">Closure Comments&nbsp:</label>
  <textarea name="closure_comments" id="closure_comments" rows="8" cols="50" ><?PHP echo $_REQUEST['closure_comments']; ?></textarea>
  </p>

  <p>
  Attachment&nbsp&nbsp&nbsp : <a href='data/<?php echo $_REQUEST['attachment']; ?>' target='_blank'>view file</a>
  </p>

  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
    <input type="reset" name="Reset" id="Reset" value="Reset" >
  </p>

</form>

<?PHP } ?>

</body>
</html>