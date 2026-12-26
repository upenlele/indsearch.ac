<html>
<title>List of Placement Activities</title>
<h1>List of Placement Activities</h1>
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
<form action="" method="post" >
   <tr>
   <p>
   <td>Academic Year: <select name="budget_year" id="budget_year" onchange="change_budget_year()"> 
                                               <option value="">Select...</option>
                                               <option value="2018-2019">2018-2019</option>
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
   <td><input type="submit" name="search" value="Display Placement Activities"></td>
   </p>
   </tr>
</form>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
if(isset($_POST['search']))
{
$budget_year= $_POST['budget_year'];
$budget_id= $_POST['budget_id'];
require_once('conn_common.php');
if ($budget_id==0){
$query_string = ("SELECT activity_id,activity_date,activity_description,no_of_students,amount_spent,remarks,budget_id FROM tbl_placement_activities
                            WHERE budget_year='$budget_year' ORDER BY activity_date ASC");
} else{
$query_string = ("SELECT activity_id,activity_date,activity_description,no_of_students,amount_spent,remarks,budget_id FROM tbl_placement_activities
                            WHERE budget_year='$budget_year' AND budget_id='$budget_id' ORDER BY activity_date ASC");
}
$result = mysqli_query($conn_common,$query_string);
$sr_no = 0;
$total_budget=0;
$total_expenses=0;
$total_students=0;
$dummy="";
$dummy1="Total";
echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th>Budget Head</th><th>Date</th><th>Activity Description</th><th>No. of students</th><th>Amount Spent</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no + 1;
   $activity_id=$row[0];
   $activity_date=date("d-M-Y",strtotime($row[1]));
   $activity_description=$row[2];
   $no_of_students=$row[3];
   $amount_spent=$row[4];
   $remarks=$row[5];
   $budget_id=$row[6];
   //get budget head from budget id
   $budget_query=mysqli_query($conn_common,"SELECT budget_head FROM tbl_placement_budget WHERE budget_id='$budget_id'");
   $budget_row=mysqli_fetch_array($budget_query,MYSQLI_NUM);
   $budget_head=$budget_row[0];
   $total_expenses=$total_expenses+$amount_spent;
   $total_students=$total_students+$no_of_students;
//   echo "<td align='center' style='width:60px'>".$activity_id."</td>";
   echo "<td align='center' style='width:60px'>".$sr_no."</td>";
   echo "<td align='left' style='width:100px'>".$budget_head."</td>";   
   echo "<td align='center' style='width:100px'>".$activity_date."</td>";
   echo "<td align='left' style='width:200px'>".$activity_description."</td>";   
   echo "<td align='center' style='width:70px'>".$no_of_students."</td>";   
   echo "<td align='center' style='width:70px'>".$amount_spent."</td>";   
   echo "<td align='left' style='width:300px'>".$remarks."</td>";   
   echo "</tr>";
	}
  echo "<TR>";
  echo "<td align='center'>".$dummy."</td>";  
  echo "<td align='center'>".$dummy."</td>";  
  echo "<td align='center'>".$dummy."</td>";  
  echo "<td align='center'>".$dummy1."</td>";  
  echo "<td align='center'>".$total_students."</td>";  
  echo "<td align='center'>".$total_expenses."</td>";  
  echo "</TR>";
echo "</table>";
}
?>

</body>
</html>