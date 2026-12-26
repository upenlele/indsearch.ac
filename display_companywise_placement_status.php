<html>
<title>Placement status for the Company</title>
<h1>Placement status for the Company</h1>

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
  <td>Company : <select name="company_id" id="company_id" >
              <option value="">Select Company...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT company_id,company_name FROM tbl_companies ORDER BY company_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  </p>
   <td>Placement Year: <select name="budget_year" id="budget_year" onchange="change_budget_year()"> 
                                               <option value="">Select...</option>
                                               <option value="2018-2019">2018-2019</option>
                                               <option value="2019-2020">2019-2020</option>
                                               <option value="2020-2021" selected>2020-2021</option>
                                               <option value="2021-2022">2021-2022</option>
                                               <option value="2022-2023">2022-2023</option>
                                               </select></td>
	</p>
	<p> 										  
   <td><input type="submit" name="search" id="search" value="Display placement status"></td>
    </p>
   </tr>
</form>

<?php
if(isset($_POST['search']))
{
$company_id= $_POST['company_id'];
$budget_year= $_POST['budget_year'];
require_once('conn.php');
$sr_no = 0;
// Get company name and location
$company_query=mysqli_query($conn,"SELECT company_name,company_location FROM tbl_companies WHERE company_id='$company_id'");
$company_record=mysqli_fetch_array($company_query,MYSQLI_NUM);
   $company_name=$company_record[0];
   $company_location=$company_record[1];
echo "------------------------------------------------------------------------"."<br>";
echo "</br>";
echo "Company Name  :".$company_name."</br>";
echo "Location      :".$company_location."</br>";
echo "</br>";
// Create table header
echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th style='width:70px'>PRN</th><th>Student Name</th><th>Admission Year</th><th>Specialization</th>
      <th>10th Marks</th><th>12th Marks</th><th>Grad Degree</th><th>Grad Year</th><th>Grad Marks</th><th>Mobile No.</th><th>Email</th>
	  <th>Job applied</th><th>Placement status</th><th>Remarks</th><th>CV file</th>";
// Get jobs offered by the company and the students list for those jobs
$students_list=mysqli_query($conn,"SELECT prn_no,job_name,placement_status,company_id,remarks FROM tbl_students_placements 
                                   WHERE company_id='$company_id' AND budget_year='$budget_year' ORDER BY prn_no ASC");
					   
while ($student_row=mysqli_fetch_array($students_list,MYSQLI_NUM))
{
   $prn_no=$student_row[0];
   $job_name=$student_row[1];
   $placement_status=$student_row[2];
   $remarks=$student_row[4];
   // Now get student name and his details
   $student_query=mysqli_query($conn,"SELECT * FROM tbl_students WHERE prn_no='$prn_no'");
   $row=mysqli_fetch_array($student_query,MYSQLI_NUM);  
//   $prn_no=$row[0];
   $student_name=$row[1];
   $gender=$row[2];
   $admission_year=$row[3];
   $campus=$row[4];
   $program=$row[5];
   $specialization=$row[6];
//   $division=$row[7];
//   $student_status= $row[8];
   $percentage_10th = $row[10];
   $percentage_12th = $row[12];
   $graduation_degree = $row[13];
   $graduation_year = $row[14];
   $percentage_graduation = $row[15];
   $previous_experience = $row[17];
   $mobile=$row[21];
   $email=$row[22];
//   $remarks=$row[29];
   $attachment = $row[30];
   $file_link_address = $attachment;
   $sr_no=$sr_no + 1;
   echo "<tr>";
   echo "<td align='center' style='width:40px'>".$sr_no."</td>";
   echo "<td align='center' style='width:70px'>".$prn_no."</td>";
   echo "<td align='left' style='width:200px'>".$student_name."</td>";   
//   echo "<td align='center' style='width:40px'>".$gender."</td>";   
   echo "<td align='center' style='width:50px'>".$admission_year."</td>";   
//   echo "<td align='center' style='width:50px'>".$campus."</td>";   
//   echo "<td align='center' style='width:50px'>".$program."</td>";   
   echo "<td align='center' style='width:100px'>".$specialization."</td>";   
//   echo "<td align='center' style='width:20px'>".$division."</td>";   
//   echo "<td align='center' style='width:20px'>".$student_status."</td>";   
   echo "<td align='center' style='width:100px'>".$percentage_10th."</td>";   
   echo "<td align='center' style='width:100px'>".$percentage_12th."</td>";   
   echo "<td align='center' style='width:100px'>".$graduation_degree."</td>";   
   echo "<td align='center' style='width:100px'>".$graduation_year."</td>";   
   echo "<td align='center' style='width:100px'>".$percentage_graduation."</td>";   
//   echo "<td align='center' style='width:100px'>".$previous_experience."</td>";   
   echo "<td align='center' style='width:100px'>".$mobile."</td>";   
   echo "<td align='left' style='width:100px'>".$email."</td>";
   echo "<td align='center' style='width:100px'>".$job_name."</td>";
   echo "<td align='center' style='width:100px'>".$placement_status."</td>";
   echo "<td align='left' >".$remarks."</td>";

   if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>Download file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }
//   echo "<td align='center' style='width:130px'>".$remarks."</td>";   
   echo "</tr>";
	}
  echo "</table>";
}
?>

</body>
</html>