<!DOCTYPE html>
<html>
<title>Update Placement Activities</title>
<h1>Update Placement Activities</h1>
<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>
<body>

<script type="text/javascript">

function change_budget_year()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getBudgetByYear.php?budget_year="+document.getElementById("budget_year").value,false);
	xmlhttp.send(null);
	document.getElementById("budget_id").innerHTML=xmlhttp.responseText;
}
	
</script>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?PHP 
session_start();
if($_REQUEST['action']=='update')
{
        global $activity_id;
		global $activity_date;
		global $activity_description;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_placement_activities.php?activity_id=<?PHP echo $_REQUEST['activity_id']; ?>">
  <p>
  Activity ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="activity_id" id="activity_id" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $_REQUEST['activity_id']; ?>" >
  </p>
  <p>
  Activity Date &nbsp&nbsp&nbsp&nbsp: <input type="date" name="activity_date" id="activity_date" value="<?PHP echo $_REQUEST['activity_date']; ?>" >
  </p>
  <p class="formfield">
  <label for="ann_descr">Description&nbsp:</label>
  <textarea name="activity_description" id="activity_description" rows="8" cols="50" ><?PHP echo $_REQUEST['activity_description']; ?></textarea>
  </p> 
  <p>
  No. of students&nbsp&nbsp&nbsp&nbsp: <input type="number" name="no_of_students" id="no_of_students" size=4 value="<?PHP echo $_REQUEST['no_of_students']; ?>" >
  </p>
  <p>
   <td>Budget Year: <select name="budget_year" id="budget_year" onchange="change_budget_year()"> 
                                               <option value="">Select</option>
                                               <option value="2019-2020">2019-2020</option>
                                               <option value="2020-2021">2020-2021</option>
                                               <option value="2021-2022">2021-2022</option>
                                               <option value="2022-2023">2022-2023</option>
                                               <option value="2023-2024">2023-2024</option>
                                              </select></td>
  </p>
  <p>
  <td>Budget Head : <select name="budget_id" id="budget_id">
             <option>Select</option>
         </select></td>
  <p>
  <p>
   Amount spent&nbsp&nbsp&nbsp&nbsp: <input type="number" name="amount_spent" id="amount_spent" size=10 value="<?PHP echo $_REQUEST['amount_spent']; ?>" >
  </p>
  </p>
  <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" ><?PHP echo $_REQUEST['remarks']; ?></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>

  <p>
    <input type="submit" name="submit" id="submit" value="Update" >
  </p>
</form>

<?PHP
}
else 
if($_REQUEST['action']=='delete')
{
        global $activity_id;
		global $activity_date;
		global $activity_description;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_placement_activities.php?activity_id=<?PHP echo $_REQUEST['activity_id']; ?>">
  <p>
  Activity ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="activity_id" id="activity_id" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $_REQUEST['activity_id']; ?>" >
  </p>
  <p>
  Activity Date &nbsp&nbsp&nbsp&nbsp: <input type="date" name="activity_date" id="activity_date" value="<?PHP echo $_REQUEST['activity_date']; ?>" >
  </p>
  <p class="formfield">
  <label for="ann_descr">Description&nbsp:</label>
  <textarea name="activity_description" id="activity_description" rows="8" cols="50" ><?PHP echo $_REQUEST['activity_description']; ?></textarea>
  </p> 
  <p>
  No. of students&nbsp&nbsp&nbsp&nbsp: <input type="number" name="no_of_students" id="no_of_students" size=4 value="<?PHP echo $_REQUEST['no_of_students']; ?>" >
  </p>
  <p>
  Budget Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="budget_year" id="budget_year" value="<?PHP echo $_REQUEST['budget_year']; ?>"> 
  </p>
  <p>
  Budget Head : <input type="number" name="budget_id" id="budget_id" value="<?PHP echo $_REQUEST['budget_id']; ?>">
  </p>
  <p>
   Amount spent&nbsp&nbsp&nbsp&nbsp: <input type="number" name="amount_spent" id="amount_spent" size=10 value="<?PHP echo $_REQUEST['amount_spent']; ?>" >
  </p>
  </p>
  <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" ><?PHP echo $_REQUEST['remarks']; ?></textarea>
  </p> 
   <style>
   p.formfield * { vertical-align: top; }
  </style>

  <p>
    <input type="submit" name="submit" id="submit" value="Delete" >
  </p>
</form>
<?PHP
}
else
{
    require_once('conn_common.php');
	$next_activity_id = 1;
	$last_record = mysqli_query($conn_common,"SELECT MAX(activity_id) FROM tbl_placement_activities");
	$last_row = mysqli_fetch_array($last_record,MYSQLI_NUM);
	$next_activity_id = $last_row[0] + 1;	
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_placement_activities.php">
  <p>
  Activity ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="activity_id" id="activity_id" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $next_activity_id; ?>" >
  </p>
  <p>
  Activity Date &nbsp&nbsp&nbsp&nbsp: <input type="date" name="activity_date" id="activity_date" >
  </p>
  <p class="formfield">
  <label for="ann_descr">Description&nbsp:</label>
  <textarea name="activity_description" id="activity_description" rows="8" cols="50" ></textarea>
  </p> 
  <p>
  No. of students&nbsp&nbsp&nbsp&nbsp: <input type="number" name="no_of_students" id="no_of_students" size=4 >
  </p>
  <p>
   <td>Budget Year: <select name="budget_year" id="budget_year" onchange="change_budget_year()"> 
                                               <option value="">Select</option>
                                               <option value="2019-2020">2019-2020</option>
                                               <option value="2020-2021">2020-2021</option>
                                               <option value="2021-2022">2021-2022</option>
                                               <option value="2022-2023">2022-2023</option>
                                               <option value="2023-2024">2023-2024</option>
                                              </select></td>
  </p>
  <p>
  <td>Budget Head : <select name="budget_id" id="budget_id">
             <option>Select</option>
         </select></td>
  <p>
   Amount spent&nbsp&nbsp&nbsp&nbsp: <input type="number" name="amount_spent" id="amount_spent" size=10 >
  </p>
  </p>
  <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" ></textarea>
  </p> 
   <style>
   p.formfield * { vertical-align: top; }
  </style>

  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
  </p>
</form>
<?PHP
}
?>
<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

<?php
require_once('conn_common.php');
if(isset($_POST['submit']))
{
$activity_id = $_POST['activity_id'];
$activity_date = $_POST['activity_date'];
$activity_description = $_POST['activity_description'];
$no_of_students = $_POST['no_of_students'];
$budget_year = $_POST['budget_year'];
$budget_id = $_POST['budget_id'];
$amount_spent = $_POST['amount_spent'];
$remarks = $_POST['remarks'];
}
$sr_no=0;
$result = mysqli_query($conn_common,"SELECT * FROM tbl_placement_activities ORDER BY activity_date DESC");
echo "<table border='2'>";
echo "<th style='width:10px'>Sr.No.</th><th>Date</th><th>Description</th><th>No.of students</th>
          <th>Budget Year</th><th>Budget Head</th><th>Amount spent</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $activity_id =$row[0];
   $activity_date=$row[1];
   $activity_description=$row[2];
   $no_of_students =$row[3];
   $budget_year =$row[4];
   $budget_id =$row[5];
   $amount_spent =$row[6];
   $remarks =$row[7];
   // Get budget head from budget id
   $budget_query=mysqli_query($conn_common,"SELECT budget_head FROM tbl_placement_budget WHERE budget_id='$budget_id'");
   $budget_row=mysqli_fetch_array($budget_query,MYSQLI_NUM);
   $budget_head=$budget_row[0];
   $sr_no=$sr_no+1;
   echo "<td align='center' style='width:60px'>".$sr_no."</td>";
//   echo "<td align='center' style='width:60px'>".$activity_id."</td>";
   echo "<td align='center' style='width:100px'>".$activity_date."</td>";
   echo "<td align='left' style='width:200px'>".$activity_description."</td>";  
   echo "<td align='center' style='width:70px'>".$no_of_students."</td>";
   echo "<td align='center' style='width:80px'>".$budget_year."</td>";
   echo "<td align='center' style='width:70px'>".$budget_head."</td>";
   echo "<td align='center' style='width:100px'>".$amount_spent."</td>";
   echo "<td align='left' style='width:300px'>".$remarks."</td>";
   echo "<td style='width:15px'><a href='manage_placement_activities.php?activity_id=$activity_id
                             &action=update&activity_date=$activity_date&activity_description=$activity_description
							 &no_of_students=$no_of_students&budget_year=$budget_year
							 &budget_id=$budget_id&amount_spent=$amount_spent&remarks=$remarks'>update</a></td>";
   echo "<td style='width:15px'><a href='manage_placement_activities.php?activity_id=$activity_id
                             &action=delete&activity_date=$activity_date&activity_description=$activity_description
							 &no_of_students=$no_of_students&budget_year=$budget_year
							 &budget_id=$budget_id&amount_spent=$amount_spent&remarks=$remarks'>delete</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>