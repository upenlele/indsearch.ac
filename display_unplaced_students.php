<html>
<title>List of Students awaiting placement</title>
<h1>List of Students awaiting placement</h1>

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
   <td><input type="submit" name="search" id="search" value="Display list of students awaiting placement"></td>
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
$mba_cgpa=0.00;
$sr_no = 0;
$dummy="";
$dummy1="Total";
echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th style='width:70px'>PRN</th><th>Student Name</th><th>Gender</th><th>Admission Year</th>
                           <th>Program</th><th>Specialization</th><th>10th Percent</th><th>12th Percent</th><th>Grad Percent</th>
						   <th>Grad Degree</th><th>Grad Year</th><th>MBA CGPA</th><th>Prev Experience in months</th>
						   <th>Mobile No.</th><th>Email</th><th>CV file</th><th>Remarks</th>";

$students_list=mysqli_query($conn,"SELECT * FROM tbl_students WHERE admission_year='$admission_year' AND
                                   specialization='$division_code' ORDER BY prn_no ASC");
								   
while ($row=mysqli_fetch_array($students_list,MYSQLI_NUM))
{
   $prn_no=$row[0];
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
   $remarks=$row[29];
   $attachment = $row[30];
   $file_link_address = $attachment;
// Get CGPA of the student
   $cgpa_query=mysqli_query($conn,"SELECT total_gpa FROM tbl_students_results_semester WHERE prn_no='$prn_no'");
   $cgpa_row=mysqli_fetch_array($cgpa_query,MYSQLI_NUM);
   $mba_cgpa=$cgpa_row[0];
// Check if the student is selected by some company
	$placement_result=mysqli_query($conn,"SELECT * FROM tbl_students_placements WHERE prn_no='$prn_no'
	                               AND budget_year='$budget_year' AND placement_status='Selected'");
    if(mysqli_num_rows($placement_result)==0) {
    // If student is not placed then Print record;   
   $sr_no=$sr_no + 1;
   echo "<tr>";
   echo "<td align='center' style='width:40px'>".$sr_no."</td>";
   echo "<td align='center' style='width:70px'>".$prn_no."</td>";
   echo "<td align='left' style='width:200px'>".$student_name."</td>";   
   echo "<td align='center' style='width:40px'>".$gender."</td>";   
   echo "<td align='center' style='width:50px'>".$admission_year."</td>";   
//   echo "<td align='center' style='width:50px'>".$campus."</td>";   
   echo "<td align='center' style='width:50px'>".$program."</td>";   
   echo "<td align='center' style='width:100px'>".$specialization."</td>";   
//   echo "<td align='center' style='width:20px'>".$division."</td>";   
//   echo "<td align='center' style='width:20px'>".$student_status."</td>";   
   echo "<td align='center' style='width:100px'>".$percentage_10th."</td>";   
   echo "<td align='center' style='width:100px'>".$percentage_12th."</td>";   
   echo "<td align='center' style='width:100px'>".$percentage_graduation."</td>";   
   echo "<td align='center' style='width:100px'>".$graduation_degree."</td>";   
   echo "<td align='center' style='width:100px'>".$graduation_year."</td>";   
   echo "<td align='center' >".$mba_cgpa."</td>";   
   echo "<td align='center' style='width:100px'>".$previous_experience."</td>";   
   echo "<td align='center' style='width:100px'>".$mobile."</td>";   
   echo "<td align='center' style='width:100px'>".$email."</td>";
   if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>Download file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }
   echo "<td align='center' style='width:130px'>".$remarks."</td>";   
   echo "</tr>";
	}
}
echo "</table>";
}
?>

</body>
</html>