<html>
<title>Current students' list</title>

<head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-43LFLPHKYM');
</script>

</head>

<h1>Current students' list</h1>

<body>

<form action="" method="post" >
   <tr>
   <td> </td>
   <p>
   <td>Student Name: <input type="text" name="search_name" id="search_name" size=50></td>
   </p>
   <p>
   <td>Specialization: <select name="search_specialization" id="search_specialization"> 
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
   <td>Admission Year: <select name="search_admission_year" id="search_admission_year">
                                              <option value="">Select...</option>
                                              <option value="2017">2017</option>
                                              <option value="2018">2018</option>
                                              <option value="2019">2019</option>
                                              <option value="2020">2020</option>
                                              <option value="2021">2021</option>
                                              <option value="2022">2022</option>
                                              <option value="2023">2023</option>
                                              <option value="2024">2024</option>
                                              <option value="2025">2025</option>
                                              <option value="2026">2026</option>
                                              <option value="2027">2027</option>
                                              </select></td>
  </p>
   <p>
   <td>Division (A/B):  <select name="search_division"> 
                                               <option value="">Select...</option>
                                              <option value="A">A</option>
                                              <option value="B">B</option>
                                              </select></td>
  </p>
   <p>
   <td>Gender (Male/Female): <select name="search_gender"> 
                                               <option value="">Select...</option>
                                              <option value="Male">Male</option>
                                              <option value="Female">Female</option>
                                              </select></td>
  <p> </p>
   <p> </p>
   <td><input type="submit" name="search" value="Search students (leave blank to display full list)"></td>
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
$search_admission_year= $_POST['search_admission_year'];
$search_division= $_POST['search_division'];
$search_gender= $_POST['search_gender'];
require_once('conn.php');

if ($search_gender != "") {
       $query_string = ("SELECT * FROM tbl_students WHERE student_name LIKE '%$search_name%' AND specialization LIKE '%$search_specialization%' 
                            AND admission_year LIKE '%$search_admission_year%' AND division LIKE '%$search_division%' AND gender='$search_gender' 
                            AND student_status='Registered' ORDER BY prn_no");
} else {
       $query_string = ("SELECT * FROM tbl_students WHERE student_name LIKE '%$search_name%' AND specialization LIKE '%$search_specialization%' 
                            AND admission_year LIKE '%$search_admission_year%' AND division LIKE '%$search_division%'  AND student_status='Registered' ORDER BY prn_no");
}

$result = mysqli_query($conn,$query_string);
$sr_no = 0;
echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th>Photo</th><th style='width:70px'>PRN</th><th>Student Name</th><th>Gender</th><th>Admission Year</th><th>Campus</th>
                           <th>Program</th><th>Specialization</th><th>Division</th><th>Status</th>
						   <th>SSC score</th><th>HSC score</th><th>Bachelor degree</th><th>Bachelor score</th>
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
   $percentage_SSC= $row[10];
   $percentage_HSC= $row[12];
   $bachelors_degree= $row[13];
   $percentage_bachelors= $row[15];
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
   echo "<td align='left' style='width:200px'>".$student_name."</td>";   
   echo "<td align='center' style='width:40px'>".$gender."</td>";   
   echo "<td align='center' style='width:50px'>".$admission_year."</td>";   
   echo "<td align='center' style='width:50px'>".$campus."</td>";   
   echo "<td align='center' style='width:50px'>".$prog_name."</td>";   
   echo "<td align='center' style='width:100px'>".$specialization."</td>";   
   echo "<td align='center' style='width:20px'>".$division."</td>";   
   echo "<td align='center' style='width:20px'>".$student_status."</td>";
   // students academic history added on 5th July 2021
   echo "<td align='center' >".$percentage_SSC."</td>";
   echo "<td align='center' >".$percentage_HSC."</td>";
   echo "<td align='center' >".$bachelors_degree."</td>";
   echo "<td align='center' >".$percentage_bachelors."</td>";
  // students contact details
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
