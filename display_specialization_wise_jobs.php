<html>
<title>Specialization wise jobs offered by Companies</title>
<h1>Specialization wise jobs offered by Companies</h1>

<body>

<form action="" method="post" >
   <tr>
   <p> 
   <td> Placement Year: <select name="budget_year" id="budget_year">
					<option value=''>Select...</option>
                   <option value="2018-2019">2018-2019</option>
                   <option value="2019-2020">2019-2020</option>
                   <option value="2020-2021">2020-2021</option>
				   </select></td> 
   </p>
   <p> 
   <td> Specialization: <select name="specialization" id="specialization">
             <option value="">Select</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT * FROM tbl_specializations ORDER BY div_specialization");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
			</select></td> 
   </p>
   <p>
   <td><input type="submit" name="search" value="Display jobs offered by companies"></td>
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
$specialization= $_POST['specialization'];
require_once('conn.php');
$query_string = ("SELECT * FROM tbl_jobs_offered WHERE job_category='$specialization' AND budget_year='$budget_year'
                 ORDER BY company_id ASC, job_name ASC");
$result = mysqli_query($conn,$query_string);
$sr_no = 0;
echo "----------------------------------"."</br>";
echo "Placement Year: ".$budget_year."</br>";
echo "Specialization: ".$specialization."</br>";
echo "</br>";
echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th>Company</th><th>Job name</th><th>Job description</th><th>Vacancies</th><th>Starting date</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no + 1;
   $budget_year=$row[0];
   $company_id=$row[1];
   $job_name=$row[2];
   $specialization=$row[3];
   $job_description=$row[4];
   $no_of_vacancies=$row[5];
   $start_date=$row[6];
   $remarks=$row[7];
// Get company_name from company_id
   $company_query=mysqli_query($conn,"SELECT company_name FROM tbl_companies WHERE company_id='$company_id'");
   $name_row=mysqli_fetch_array($company_query,MYSQLI_NUM);
   $company_name=$name_row[0];
   echo "<td align='center'>".$sr_no."</td>";
   echo "<td align='left' style='width:200px'>".$company_name."</td>";   
   echo "<td align='left'>".$job_name."</td>";   
   echo "<td align='left' style='width:300px'>".$job_description."</td>";   
   echo "<td align='center'>".$no_of_vacancies."</td>";   
   echo "<td align='center' style='width:100px'>".$start_date."</td>";   
   echo "<td align='left' style='width:300px'>".$remarks."</td>";   
   echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>