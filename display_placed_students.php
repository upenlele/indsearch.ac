<html>
<title>List of placed students</title>
<h1>List of placed students</h1>

<body>
<?PHP 
session_start();
$prog_name=$_SESSION['prog_name'];
?>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<form action="" method="post" >
   <tr>
   <p>
   <td>Admission Year&nbsp&nbsp&nbsp&nbsp: <select name="admission_year" id="admission_year" >
                                 <?php
								 if ($prog_name=="MBA") {
									echo "<option value=''>Select..</option>";
									echo "<option value='2017'>2017</option>";
									echo "<option value='2018'>2018</option>";
									echo "<option value='2019'>2019</option>";
								 } else {
									echo "<option value=''>Select..</option>";
									echo "<option value='2016'>2016</option>";
									echo "<option value='2017'>2017</option>";
									echo "<option value='2018'>2018</option>";
									echo "<option value='2019'>2019</option>";
								 }
									?>
                            </select></td>
  </p>
   <p> 
   <td> Placement Year: <select name="budget_year" id="budget_year">
					<option value=''>Select..</option>
                   <option value="2018-2019">2018-2019</option>
                   <option value="2019-2020">2019-2020</option>
                   <option value="2020-2021">2020-2021</option>
				   </select></td> 
   </p>
   <p> 
   <td> Specialization: <select name="division_code" id="division_code">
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
   <td><input type="submit" name="search" id="search" value="Display list of Selected students"></td>
    </p>
   </tr>
</form>

<?php
if(isset($_POST['search']))
{
$admission_year= $_POST['admission_year'];
$budget_year= $_POST['budget_year'];
$division_code= $_POST['division_code'];
require_once('conn.php');
$sr_no = 0;
$dummy="";
$dummy1="Total";
echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th>PRN No.</th><th>Student Name</th><th>Company</th><th>Location</th><th>Job profile</th><th>Placement status</th>
      <th>Mobile</th><th>Email</th><th>CV</th><th>Remarks</th>";

$students_list=mysqli_query($conn,"SELECT prn_no,student_name,mobile,email,attachment FROM tbl_students WHERE admission_year='$admission_year' AND
                                   specialization LIKE'%$division_code%' ORDER BY prn_no ASC");
								   
while ($student_row=mysqli_fetch_array($students_list,MYSQLI_NUM))
{
	$prn_no=$student_row[0];
	$student_name=$student_row[1];
	$mobile=$student_row[2];
	$email=$student_row[3];
	$attachment=$student_row[4];
	$file_link_address = $attachment;
	$placement_result=mysqli_query($conn,"SELECT * FROM tbl_students_placements WHERE prn_no='$prn_no' 
	                              AND budget_year='$budget_year' AND placement_status='Selected'"); 

    if(mysqli_num_rows($placement_result)!==0) {
    	echo "<tr>";
		$row=mysqli_fetch_array($placement_result,MYSQLI_NUM);
        $sr_no=$sr_no + 1;
//        $prn_no=$row[0];
        $company_id=$row[1];
        $job_name=$row[2];
        $budget_year=$row[3];
        $placement_status=$row[4];
        $remarks=$row[5];
// Get company name;  
        $company_result=mysqli_query($conn,"SELECT company_name,company_location FROM tbl_companies WHERE company_id='$company_id'");
        $company_row=mysqli_fetch_array($company_result,MYSQLI_NUM);
        $company_name=$company_row[0];
		$company_location=$company_row[1];
// Print record;   
   echo "<td align='center' style='width:40px'>".$sr_no."</td>";
   echo "<td align='center' style='width:75px'>".$prn_no."</td>";   
   echo "<td align='left' style='width:200px'>".$student_name."</td>";   
   echo "<td align='left' style='width:150px'>".$company_name."</td>";   
   echo "<td align='center' style='width:50px'>".$company_location."</td>";   
   echo "<td align='left' style='width:150px'>".$job_name."</td>";   
   echo "<td align='center' style='width:80px'>".$placement_status."</td>";   
   echo "<td align='center' >".$mobile."</td>";   
   echo "<td align='left' >".$email."</td>";   
   if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>Download file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }  
   echo "<td align='left' style='width:200px'>".$remarks."</td>";   
   echo "</tr>";
	}
}
echo "</table>";
}
?>

</body>
</html>