<html>
<title>Search ALL students</title>
<h1>Search ALL students</h1>

<body>

<form action="" method="post" >
   <tr>
   <td> </td>
   <p>
   <td>Student Name: <input type="text" name="search_name" id="search_name" size=50></td>
   </p>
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
   <td>Program : <select name="search_program" id="search_program">
                <option value="Select...">Select Program...</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT DISTINCT(prog_name) FROM tbl_programs ORDER BY prog_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
         </select></td>
   </p>
   <p>
   <td>Admission year: <input type="text" name="search_admission_year" id="search_admission_year" size=4></td>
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

<form id="form2" name="form2" method="post" action="students_menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Student Information"></td>
   </tr>
</form>

<?php
if(isset($_POST['search']))
{
$search_name= $_POST['search_name'];
$search_specialization= $_POST['search_specialization'];
$search_program= $_POST['search_program'];
$search_admission_year= $_POST['search_admission_year'];
$search_gender= $_POST['search_gender'];
require_once('conn.php');
if ($search_gender != "") {
$query_string = ("SELECT * FROM tbl_students WHERE student_name LIKE '%$search_name%' AND specialization LIKE '%$search_specialization%' 
                            AND program LIKE '%$search_program%' AND admission_year LIKE '%$search_admission_year%' AND gender='$search_gender' 
                           ORDER BY prn_no, admission_year, program, student_name");
} else {
$query_string = ("SELECT * FROM tbl_students WHERE student_name LIKE '%$search_name%' AND specialization LIKE '%$search_specialization%' 
                            AND program LIKE '%$search_program%' AND admission_year LIKE '%$search_admission_year%' 
                           ORDER BY prn_no, admission_year, program, student_name");
}
$result = mysqli_query($conn,$query_string);
$sr_no = 0;
echo "<table border='2'>";
echo "<th>Sr.No.</th><th>Photo</th><th style='width:70px'>PRN</th><th>Student Name</th><th>Gender</th><th>Admission Year</th><th>Campus</th>
                           <th>Program</th><th>Specialization</th><th>Division</th><th>Status</th>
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
   $division=$row[7];
   $student_status= $row[8];
   $mobile=$row[21];
   $email=$row[22];
   $remarks=$row[29];
   $attachment = $row[30];
   $cv_dir = "data/students/cvs/";
   $file_link_address = $cv_dir.rtrim($student_name)."_".rtrim($prn_no).".pdf";
   $photo_dir = "data/students/photos/";
   $photo_file=$photo_dir.rtrim($student_name)."_".rtrim($prn_no).".jpg";
   echo "<td align='center' style='width:40px'>".$sr_no."</td>";
   echo "<td><img src='$photo_file' align='center' style='width:100px;height:100px;'></td>";
   echo "<td align='center' style='width:70px'>".$prn_no."</td>";
   echo "<td align='left' style='width:300px'>".$student_name."</td>";   
   echo "<td align='center' style='width:40px'>".$gender."</td>";   
   echo "<td align='center' style='width:50px'>".$admission_year."</td>";   
   echo "<td align='center' style='width:50px'>".$campus."</td>";   
   echo "<td align='center' style='width:50px'>".$prog_name."</td>";   
   echo "<td align='center' style='width:100px'>".$specialization."</td>";   
   echo "<td align='center' style='width:20px'>".$division."</td>";   
   echo "<td align='center' style='width:20px'>".$student_status."</td>";   
   echo "<td align='center' style='width:100px'>".$mobile."</td>";   
   echo "<td align='center' style='width:100px'>".$email."</td>";
   if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>Download file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }
   
     // Show/download transcript 16-Sept-21
	$transcripts_dir = "data/students/transcripts/".$prog_name."/";
    $transcript_file=$transcripts_dir.rtrim($prn_no).".pdf";
    if (file_exists($transcript_file)) {
      echo "<td align='center'><a href='$transcript_file'>View/Download file</a></td>"; 
     } else {
      echo "<td align='center'>File not found.</td>";
     }   
  
   
   echo "<td align='center' style='width:100px'>".$remarks."</td>";   
   echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>