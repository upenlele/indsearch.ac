<html>
<title>Display Semester wise Result for the Group</title>
<h1>Display Semester wise Result for the Group</h1>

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

<form id="form1" name="form1" method="post" >
     <p>
     Admission Year&nbsp&nbsp&nbsp&nbsp: <select name="admission_year" id="admission_year" >
                                           <option value='2017'>2017</option>
                                           <option value='2018'>2018</option>
                                           <option value='2019'>2019</option>
                                           <option value='2020'>2020</option>
                                           <option value='2021'>2021</option>
                                           <option value='2022'>2022</option>
                                           <option value='2023'>2023</option>
                                           <option value='2024'>2024</option>
                                           <option value='2025'>2025</option>
                                          </select>
  </p>
  <p>
   <td><input type="submit" name="next" id="next" value="Show Results"></td>
  </p>
   </tr>
</form>

<?php
if(isset($_POST['next']))
{
$admission_year=$_POST['admission_year'];
$transcripts_dir = "data/students/transcripts/".$prog_name."/";

require_once('conn.php');
echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "Admission Year:&nbsp".$admission_year."</br>";
echo "         "."</br>";
// Display table	
echo "<table border='2'>";
	echo "<th>PRN No.</th><th>Student Name</th><th>Sem 1 Credits</th><th>Sem 1 GPA</th><th>Sem 2 Credits</th><th>Sem 2 GPA</th>
	      <th>Sem 3 Credits</th><th>Sem 3 GPA</th><th>Sem 4 Credits</th><th>Sem 4 GPA</th><th>Total Credits</th><th>Overall GPA</th>
		  <th>Percentage</th><th>Final Grade</th><th>Transcript</th>";
		   
$student_result = mysqli_query($conn,"SELECT * FROM tbl_students_results_semester WHERE admission_year='$admission_year' 
                                 ORDER BY prn_no ASC");


while($student_row=mysqli_fetch_array($student_result,MYSQLI_NUM))
{
	$admission_year=$student_row[0];
	$prn_no=$student_row[1];
	$student_name=$student_row[2];
	$gender=$student_row[3];
	$specialization=$student_row[4]; 
	$sem_1_credits=$student_row[5];
	$sem_1_gpa=$student_row[6];
	$sem_2_credits=$student_row[7];
	$sem_2_gpa=$student_row[8];
	$sem_3_credits=$student_row[9];
	$sem_3_gpa=$student_row[10];
	$sem_4_credits=$student_row[11];
	$sem_4_gpa=$student_row[12];
	$total_credits=$student_row[13];
	$total_gpa=$student_row[14];
	$percent_marks=$student_row[15];
	$final_grade=$student_row[16];
    $transcript_file=$transcripts_dir.rtrim($prn_no).".pdf";

   echo "<tr>";
   echo "<td align='center'>".$prn_no."</td>";
   echo "<td align='left'>".$student_name."</td>";
   echo "<td align='center'>".$sem_1_credits."</td>";
   echo "<td align='center'>".$sem_1_gpa."</td>";   
   echo "<td align='center'>".$sem_2_credits."</td>";
   echo "<td align='center'>".$sem_2_gpa."</td>";   
   echo "<td align='center'>".$sem_3_credits."</td>";
   echo "<td align='center'>".$sem_3_gpa."</td>";   
   echo "<td align='center'>".$sem_4_credits."</td>";
   echo "<td align='center'>".$sem_4_gpa."</td>";   
   echo "<td align='center'>".$total_credits."</td>";   
   echo "<td align='center'>".$total_gpa."</td>";   
   echo "<td align='center'>".$percent_marks."</td>";   
   echo "<td align='center'>".$final_grade."</td>";
  // Show/download transcript   
    if (file_exists($transcript_file)) {
      echo "<td align='center'><a href='$transcript_file'>View/Download file</a></td>"; 
     } else {
      echo "<td align='center'>File not found.</td>";
     }   
   echo "</tr>";	
}
	echo "</table>";
    echo "</br>";		
}

?>

</body>
</html>