<html>
<title>Current students' list</title>
<h1>Current students' list</h1>

<body>

<form action="" method="post" >
   <tr>
   <td> </td>
   <p> </p>
   <td>Student Name: <input type="text" name="search_name" id="search_name" size=50></td>
   <p>
   <td>Specialization: <select name="search_specialization"> 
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
   <td>Admission Year: <select name="search_admission_year" id="search_admission_year" ></td>
                                               <option value="">Select...</option>
                                              <option value="2017">2017</option>
                                              <option value="2018">2018</option>
                                              <option value="2019">2019</option>
											  <option value="2020">2020</option>
											  <option value="2021">2021</option>
											  <option value="2022">2022</option>
											  <option value="2023">2023</option>
                                              </select></td>
  </p>
   <p>
   <td>Gender (Male/Female): <select name="search_gender"> 
                                               <option value="">Select...</option>
                                              <option value="Male">Male</option>
                                              <option value="Female">Female</option>
                                              </select></td>
  </p>
   <p>
   <td><input type="submit" name="search" value="Search students (leave blank to display full list)"></td>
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
$search_name= $_POST['search_name'];
$search_specialization= $_POST['search_specialization'];
$search_admission_year= $_POST['search_admission_year'];
$search_gender= $_POST['search_gender'];
require_once('conn.php');
if ($search_gender != "") {
       $query_string = ("SELECT * FROM tbl_students WHERE student_name LIKE '%$search_name%' AND specialization LIKE '%$search_specialization%' 
                            AND admission_year LIKE '%$search_admission_year%' AND gender='$search_gender' 
                            AND student_status='Registered' ORDER BY prn_no");
} else {
       $query_string = ("SELECT * FROM tbl_students WHERE student_name LIKE '%$search_name%' AND specialization LIKE '%$search_specialization%' 
                            AND admission_year LIKE '%$search_admission_year%' AND student_status='Registered' ORDER BY prn_no");
}

$result = mysqli_query($conn,$query_string);
$sr_no = 0;
echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th style='width:70px'>PRN</th><th>Student Name</th><th>Gender</th><th>Admission Year</th>
                           <th>Program</th><th>Specialization</th><th>10th Percent</th><th>12th Percent</th><th>Grad Percent</th>
						   <th>Grad Degree</th><th>Grad Year</th><th>Prev Experience in months</th>
						   <th>Mobile No.</th><th>Email</th><th>CV file</th><th>Transcript</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no + 1;
   $prn_no=$row[0];
   $student_name=$row[1];
   $gender=$row[2];
   $admission_year=$row[3];
   $campus=$row[4];
   $prog_name=$row[5];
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
   echo "<td align='center' style='width:40px'>".$sr_no."</td>";
   echo "<td align='center' style='width:70px'>".$prn_no."</td>";
   echo "<td align='left' style='width:200px'>".$student_name."</td>";   
   echo "<td align='center' style='width:40px'>".$gender."</td>";   
   echo "<td align='center' style='width:50px'>".$admission_year."</td>";   
//   echo "<td align='center' style='width:50px'>".$campus."</td>";   
   echo "<td align='center' style='width:50px'>".$prog_name."</td>";   
   echo "<td align='center' style='width:100px'>".$specialization."</td>";   
//   echo "<td align='center' style='width:20px'>".$division."</td>";   
//   echo "<td align='center' style='width:20px'>".$student_status."</td>";   
   echo "<td align='center' style='width:100px'>".$percentage_10th."</td>";   
   echo "<td align='center' style='width:100px'>".$percentage_12th."</td>";   
   echo "<td align='center' style='width:100px'>".$percentage_graduation."</td>";   
   echo "<td align='center' style='width:100px'>".$graduation_degree."</td>";   
   echo "<td align='center' style='width:100px'>".$graduation_year."</td>";   
   echo "<td align='center' style='width:100px'>".$previous_experience."</td>";   
   echo "<td align='center' style='width:100px'>".$mobile."</td>";   
   echo "<td align='center' style='width:100px'>".$email."</td>";
   if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>Download file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }
   // Show/download transcript	
	$transcripts_dir = "data/students/transcripts/".$prog_name."/";
    $transcript_file=$transcripts_dir.rtrim($prn_no).".pdf";
	echo "<BR><BR>";
    if (file_exists($transcript_file)) {
      echo "<td align='center'><a href='$transcript_file'>View/Download file</a></td>"; 
     } else {
      echo "<td align='center'>File not found.</td>";
     }   

   echo "<td align='center' style='width:130px'>".$remarks."</td>";   
   echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>