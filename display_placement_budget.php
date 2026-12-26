<html>
<title>Placement Expenses versus Budget</title>
<h1>Placement Expenses versus Budget</h1>

<body>

<form action="" method="post" >
   <tr>
   <td> </td>
   <td>Budget Year: <select name="search_year" id="search_year"> 
                                               <option value="">Select...</option>
                                               <option value="2018-2019">2018-2019</option>
                                               <option value="2019-2020">2019-2020</option>
                                               <option value="2020-2021">2020-2021</option>
                                               <option value="2021-2022" selected>2021-2022</option>
                                               <option value="2022-2023">2022-2023</option>
                                               <option value="2023-2024">2023-2024</option>
                                              </select></td>
	<p> </p>										  
   <td><input type="submit" name="search" value="Display Budget"></td>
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
$search_year= $_POST['search_year'];
require_once('conn_common.php');
$query_string = ("SELECT budget_year,budget_id,budget_head,budget_amount,budget_remarks FROM tbl_placement_budget 
                            WHERE budget_year='$search_year' ORDER BY budget_id");
$result = mysqli_query($conn_common,$query_string);
$sr_no = 0;
$total_budget=0;
$total_expenses=0;
$dummy="";
$dummy1="Total";
echo "<table border='2'>"; 
echo "<th>Year</th><th>Budget ID</th><th>Budget Head</th><th>Budgeted Amount</th><th>Amount Spent</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no + 1;
   $budget_year=$row[0];
   $budget_id=$row[1];
   $budget_head=$row[2];
   $budget_amount=$row[3];
   $budget_spent=0;
   $budget_remarks=$row[4];
   $total_budget=$total_budget+$budget_amount;
   
   $activity_result=mysqli_query($conn_common,"SELECT SUM(amount_spent) FROM tbl_placement_activities WHERE budget_id='$budget_id'
                                  AND budget_year='$search_year'");
   $activity_row=mysqli_fetch_array($activity_result,MYSQLI_NUM);
   $budget_spent=$activity_row[0];
   $total_expenses=$total_expenses+$budget_spent;
   
   echo "<td align='center' style='width:100px'>".$budget_year."</td>";
   echo "<td align='center' style='width:30px'>".$budget_id."</td>";   
   echo "<td align='left' style='width:200px'>".$budget_head."</td>";   
   echo "<td align='center' style='width:70px'>".$budget_amount."</td>";   
   echo "<td align='center' style='width:70px'>".$budget_spent."</td>";   
   echo "<td align='left' style='width:300px'>".$budget_remarks."</td>";   
   echo "</tr>";
	}
  echo "<TR>";
  echo "<td align='center'>".$dummy."</td>";  
  echo "<td align='center'>".$dummy."</td>";  
  echo "<td align='center'>".$dummy1."</td>";  
  echo "<td align='center'>".$total_budget."</td>";  
  echo "<td align='center'>".$total_expenses."</td>";  
  echo "</TR>";
echo "</table>";
echo "<font color='red'>"."Note:"."</br>";
echo "<font color='red'>"."Industrial visits are currently managed through student-contributions, hence no budget provision is made for them."."</br>";
echo "<font color='red'>"."For details of Industrial visits, please see activities list."."</br>";
echo "<font color='black'>"."</br>";
}
?>

</body>
</html>