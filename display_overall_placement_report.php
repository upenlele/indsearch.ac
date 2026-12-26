<html>
<title>Overall Placement Report</title>
<h1>Overall Placement Report</h1>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RDBVCCPFVB"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RDBVCCPFVB');
</script>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>


<form action="" method="post" >
   <tr>
   <td> </td>
   <td>Budget Year: <select name="search_year" id="search_year"> 
                                               <option value="">Select</option>
                                               <option value="2019-2020">2019-2020</option>
                                               <option value="2020-2021" selected>2020-2021</option>
                                               <option value="2021-2022">2021-2022</option>
                                               <option value="2022-2023">2022-2023</option>
                                              </select></td>
	<p> </p>										  
   <td><input type="submit" name="search" id="search" value="Display Company wise Report"></td>
   </tr>
</form>

<?php
if(isset($_POST['search']))
{
$search_year= $_POST['search_year'];
require_once('conn.php');
$query_string = ("SELECT budget_year,company_id,job_name,no_of_vacancies FROM tbl_jobs_offered WHERE budget_year='$search_year' ORDER BY company_id");
$result = mysqli_query($conn,$query_string);
$sr_no = 0;
$company_total_count=0;

$total_vacancies=0;
$total_applied=0;
$total_short_listed=0;
$total_attended_gdpi=0;
$total_selected=0;
$total_rejected=0;
$total_kept_onhold=0;
$total_absent_from_gdpi=0;
$total_opted_out=0;
$grand_total=0;
$status_count=0;

$dummy="";
$dummy1="Total";
echo "----------------------------------------------"."</br>";
echo "Placement year : ".$search_year."</br>";
echo "</br>";
echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th>Company</th><th>Job profile</th><th>Vacancies</th><th>Awaiting interview</th><th>Short listed</th><th>Attended GD-PI</th>
      <th>Selected</th><th>Rejected</th><th>Kept on Hold</th><th>Absent from GD-PI</th><th>Opted Out</th><th>Total Applied</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no + 1;
   $budget_year=$row[0];
   $company_id=$row[1];
   $job_name=$row[2];
   $no_of_vacancies=$row[3];
   $total_vacancies=$total_vacancies+$no_of_vacancies;

   $company_result=mysqli_query($conn,"SELECT company_name FROM tbl_companies WHERE company_id='$company_id'");
   $company_row=mysqli_fetch_array($company_result,MYSQLI_NUM);
   $company_name=$company_row[0];
   
   echo "<td align='center' style='width:100px'>".$sr_no."</td>";
   echo "<td align='left' style='width:150px'>".$company_name."</td>";   
   echo "<td align='left' style='width:150px'>".$job_name."</td>";   
   echo "<td align='center' style='width:70px'>".$no_of_vacancies."</td>";   
   
   $placement_status="Applied";
   $student_placement_result=mysqli_query($conn,"SELECT COUNT(placement_status) FROM tbl_students_placements WHERE company_id='$company_id'
                              AND job_name='$job_name' AND budget_year='$search_year' AND placement_status='$placement_status'");
		$status_row=mysqli_fetch_array($student_placement_result,MYSQLI_NUM);
		$status_count=$status_row[0];
		$company_total_count=$company_total_count+$status_count;
		$total_applied=$total_applied+$status_count;
		$grand_total=$grand_total+$status_count;
        echo "<td align='center' style='width:70px'>".$status_count."</td>";
        $status_count=0;		
		
   $placement_status="Short listed";
   $student_placement_result=mysqli_query($conn,"SELECT COUNT(placement_status) FROM tbl_students_placements WHERE company_id='$company_id'
                              AND job_name='$job_name' AND budget_year='$search_year' AND placement_status='$placement_status'");
		$status_row=mysqli_fetch_array($student_placement_result,MYSQLI_NUM);
		$status_count=$status_row[0];
		$company_total_count=$company_total_count+$status_count;
		$total_short_listed=$total_short_listed+$status_count;
		$grand_total=$grand_total+$status_count;
        echo "<td align='center' style='width:70px'>".$status_count."</td>";
        $status_count=0;		
		
   $placement_status="Attended GD-PI";
   $student_placement_result=mysqli_query($conn,"SELECT COUNT(placement_status) FROM tbl_students_placements WHERE company_id='$company_id'
                              AND job_name='$job_name' AND budget_year='$search_year' AND placement_status='$placement_status'");
		$status_row=mysqli_fetch_array($student_placement_result,MYSQLI_NUM);
		$status_count=$status_row[0];
		$company_total_count=$company_total_count+$status_count;
		$total_attended_gdpi=$total_attended_gdpi+$status_count;
		$grand_total=$grand_total+$status_count;
        echo "<td align='center' style='width:70px'>".$status_count."</td>";
        $status_count=0;		
		
   $placement_status="Selected";
   $student_placement_result=mysqli_query($conn,"SELECT COUNT(placement_status) FROM tbl_students_placements WHERE company_id='$company_id'
                              AND job_name='$job_name' AND budget_year='$search_year' AND placement_status='$placement_status'");
		$status_row=mysqli_fetch_array($student_placement_result,MYSQLI_NUM);
		$status_count=$status_row[0];
		$company_total_count=$company_total_count+$status_count;
		$total_selected=$total_selected+$status_count;
		$grand_total=$grand_total+$status_count;
        echo "<td align='center' style='width:70px'>".$status_count."</td>";
        $status_count=0;		
		
   $placement_status="Rejected";
   $student_placement_result=mysqli_query($conn,"SELECT COUNT(placement_status) FROM tbl_students_placements WHERE company_id='$company_id'
                              AND job_name='$job_name' AND budget_year='$search_year' AND placement_status='$placement_status'");
		$status_row=mysqli_fetch_array($student_placement_result,MYSQLI_NUM);
		$status_count=$status_row[0];
		$company_total_count=$company_total_count+$status_count;
		$total_rejected=$total_rejected+$status_count;
		$grand_total=$grand_total+$status_count;
        echo "<td align='center' style='width:70px'>".$status_count."</td>";
        $status_count=0;		
		
   $placement_status="Kept on Hold";
   $student_placement_result=mysqli_query($conn,"SELECT COUNT(placement_status) FROM tbl_students_placements WHERE company_id='$company_id'
                              AND job_name='$job_name' AND budget_year='$search_year' AND placement_status='$placement_status'");
		$status_row=mysqli_fetch_array($student_placement_result,MYSQLI_NUM);
		$status_count=$status_row[0];
		$company_total_count=$company_total_count+$status_count;
		$total_kept_onhold=$total_kept_onhold+$status_count;
		$grand_total=$grand_total+$status_count;
        echo "<td align='center' style='width:70px'>".$status_count."</td>";
        $status_count=0;		

   $placement_status="Absent from GD-PI";
   $student_placement_result=mysqli_query($conn,"SELECT COUNT(placement_status) FROM tbl_students_placements WHERE company_id='$company_id'
                              AND job_name='$job_name' AND budget_year='$search_year' AND placement_status='$placement_status'");
		$status_row=mysqli_fetch_array($student_placement_result,MYSQLI_NUM);
		$status_count=$status_row[0];
		$company_total_count=$company_total_count+$status_count;
		$total_absent_from_gdpi=$total_absent_from_gdpi+$status_count;
		$grand_total=$grand_total+$status_count;
        echo "<td align='center' style='width:70px'>".$status_count."</td>";
        $status_count=0;		

   $placement_status="Opted Out";
   $student_placement_result=mysqli_query($conn,"SELECT COUNT(placement_status) FROM tbl_students_placements WHERE company_id='$company_id'
                              AND job_name='$job_name' AND budget_year='$search_year' AND placement_status='$placement_status'");
		$status_row=mysqli_fetch_array($student_placement_result,MYSQLI_NUM);
		$status_count=$status_row[0];
		$company_total_count=$company_total_count+$status_count;
		$total_opted_out=$total_opted_out+$status_count;
		$grand_total=$grand_total+$status_count;
        echo "<td align='center' style='width:70px'>".$status_count."</td>";
        $status_count=0;		
		
        echo "<td align='center' style='width:70px'>".$company_total_count."</td>";
        $company_total_count=0;
		
   echo "</tr>";
	}
    $dummy=" ";
	$dummy1="Total";
	echo "<td align='center'>".$dummy."</td>";
	echo "<td align='center'>".$dummy."</td>";
	echo "<td align='center'>".$dummy1."</td>";
	echo "<td align='center'>".$total_vacancies."</td>";
	echo "<td align='center'>".$total_applied."</td>";
	echo "<td align='center'>".$total_short_listed."</td>";
	echo "<td align='center'>".$total_attended_gdpi."</td>";
	echo "<td align='center'>".$total_selected."</td>";
	echo "<td align='center'>".$total_rejected."</td>";
	echo "<td align='center'>".$total_kept_onhold."</td>";
	echo "<td align='center'>".$total_absent_from_gdpi."</td>";
	echo "<td align='center'>".$total_opted_out."</td>";
	echo "<td align='center'>".$grand_total."</td>";
	
echo "</table>";
}
?>

</body>
</html>