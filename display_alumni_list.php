<html>

<head>
<title>Alumni list</title>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-43LFLPHKYM');
</script>

</head>

<h1>Alumni list</h1>

<body>

<form action="" method="post" >
   <p>
      Student Name: <input type="text" name="student_name" id="student_name" size=50>
   </p>

   <p>
      Program(MBA/MMS/BMS etc.): <input type="text" name="prog_name" id="prog_name" size=10>
  </p>

   <p>
       Specialization: <select name="specialization"> 
                               <option value="">Select...</option>
                               <option value="HR">HR</option>
                               <option value="Finance">Finance</option>
                               <option value="IT">IT</option>
                               <option value="Marketing">Marketing</option>
                               <option value="Operations and Supply Chain">Operations and Supply Chain</option>
                               <option value="Production and Materials">Production and Materials</option>
                       </select>
  </p>

   <p>
      Passing Year: <input type="text" name="passing_year" id="passing_year" size=4>
  </p>

   <p>
      Company name: <input type="text" name="company_name" id="company_name" size=20>
  </p>

   <p>
      Type of help/assistance: <input type="text" name="contribution_areas" id="contribution_areas" size=20>
  </p>

   <p>
     Gender (Male/Female): <select name="search_gender"> 
                                   <option value="">Select...</option>
                                   <option value="Male">Male</option>
                                   <option value="Female">Female</option>
                            </select>
  </p>

   <p>
      <input type="submit" name="search" value="Search students (leave blank to display full list)"></td>
   </p>

</form>

<form id="form2" name="form2" method="post" action="menu.php" >
   <p>
      <input type="submit" name="exit" id="exit" value="Back to Main Menu">
   </p>
</form>

<?php
if(isset($_POST['search']))
{
$student_name= $_POST['student_name'];
$specialization= $_POST['specialization'];
$passing_year= $_POST['passing_year'];
$prog_name= $_POST['prog_name'];
$company_name= $_POST['company_name'];
$contribution_areas= $_POST['contribution_areas'];
$gender= $_POST['search_gender'];
require_once('conn_common.php');
if ($gender != "") {
       $query_string = ("SELECT * FROM tbl_alumni WHERE student_name LIKE '%$student_name%' AND specialization LIKE '%$specialization%' 
                            AND passing_year LIKE '%$passing_year%' AND gender='$gender' AND contribution_areas LIKE'%$contribution_areas%'
                            AND prog_name LIKE '%$prog_name%' AND company_name LIKE '%$company_name%' ORDER BY passing_year DESC, student_name ASC");
} else {
       $query_string = ("SELECT * FROM tbl_alumni WHERE student_name LIKE '%$student_name%' AND specialization LIKE '%$specialization%' 
                        AND passing_year LIKE '%$passing_year%' AND contribution_areas LIKE'%$contribution_areas%' AND company_name LIKE '%$company_name%'
						AND prog_name LIKE '%$prog_name%' ORDER BY passing_year DESC, student_name ASC");
}

$result = mysqli_query($conn_common,$query_string);
$sr_no = 0;
echo "<table border='2' style='width:100%';>"; 
echo "<th>Sr.No.</th><th>Student Name</th><th>Gender</th><th>Program</th><th>Specialization</th><th>Passing Year</th>
      <th>Mobile No.</th><th>Email</th><th>Company</th><th>Location</th><th>Designation</th><th>Type of help</th>
	  <th>Updated on</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no + 1;
   $student_name=$row[1];
   $gender=$row[2];
   $prog_name=$row[3];
   $specialization=$row[4];
   $passing_year=$row[5];
   $mobile=$row[7];
   $email=$row[8];
   $company_name=$row[9];
   $location=$row[10];
   $designation=$row[11];
   $contribution_areas=$row[12];
   $updated_on=$row[13];
   echo "<td align='center'>".$sr_no."</td>";
   echo "<td align='left'>".$student_name."</td>";   
   echo "<td align='center'>".$gender."</td>";   
   echo "<td align='center'>".$prog_name."</td>";   
   echo "<td align='center'>".$specialization."</td>";   
   echo "<td align='center'>".$passing_year."</td>";   
   echo "<td align='center'>".$mobile."</td>";   
   echo "<td align='center'>".$email."</td>";  
   echo "<td align='center'>".$company_name."</td>";   
   echo "<td align='center'>".$location."</td>";  
   echo "<td align='center'>".$designation."</td>";  
   echo "<td align='center'>".$contribution_areas."</td>";  
   echo "<td align='center'>".$updated_on."</td>";  
   echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>
