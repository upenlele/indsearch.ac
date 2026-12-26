<html>
<title>Student wise Placement Report</title>
<h1>Student wise Placement Report</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
session_start();
$role= $_SESSION['role'];
$prn_no = "";
if ($role=='student') {
	$prn_no=$_SESSION['un'];
}
?>

<form action="" method="post" >
   <tr>
   <p> </p>
   <?php if ($role=='student') { ?>
   <td> PRN No.: <input name="prn_no" id="prn_no" size=10 style="background-color:#C0C0C0;" readonly="readonly" value="<?php echo $prn_no ?>"></td> 
   <?php } else { ?>
   <td>Student : <select name="prn_no" id="prn_no">
              <option value="">Select Student...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students WHERE student_status='Registered' ORDER BY student_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
   <?php } ?>
	<p> </p>										  
   <td><input type="submit" name="search" id="search" value="Display Student wise Placement Report"></td>
   </tr>
</form>

<?php
if(isset($_POST['search']))
{
$prn_no= $_POST['prn_no'];
require_once('conn.php');

   if ($prn_no=="") { 
      $query_string = ("SELECT * FROM tbl_students_placements ORDER BY prn_no");
   } else {
      $query_string = ("SELECT * FROM tbl_students_placements WHERE prn_no='$prn_no' ORDER BY prn_no");
   }
$result = mysqli_query($conn,$query_string);
$sr_no = 0;
$dummy="";
$dummy1="Total";

echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th>PRN No.</th><th>Student Name</th><th>Company</th><th>Job profile</th><th>Placement status</th>
        <th>Remarks</th><th>Mobile No.</th><th>Email</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no + 1;
   $prn_no=$row[0];
   $company_id=$row[1];
   $job_name=$row[2];
   $budget_year=$row[3];
   $placement_status=$row[4];
   $remarks=$row[5];

   $student_result=mysqli_query($conn,"SELECT student_name, mobile, email FROM tbl_students WHERE prn_no='$prn_no'");
   $student_row=mysqli_fetch_array($student_result,MYSQLI_NUM);
   $student_name=$student_row[0];
   $mobile=$student_row[1];
   $email=$student_row[2];
   
   $company_result=mysqli_query($conn,"SELECT company_name FROM tbl_companies WHERE company_id='$company_id'");
   $company_row=mysqli_fetch_array($company_result,MYSQLI_NUM);
   $company_name=$company_row[0];
   
   echo "<td align='center' style='width:100px'>".$sr_no."</td>";
   echo "<td align='center'>".$prn_no."</td>";   
   echo "<td align='left' style='width:150px'>".$student_name."</td>";   
   echo "<td align='left' style='width:150px'>".$company_name."</td>";   
   echo "<td align='left' style='width:150px'>".$job_name."</td>";   
   echo "<td align='center'>".$placement_status."</td>";   
   echo "<td align='left' style='width:200px'>".$remarks."</td>";   
   echo "<td align='center'>".$mobile."</td>";   
   echo "<td align='center' style='width:200px'>".$email."</td>";   
   echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>