<html>
<title>Display Semester wise Result</title>
<h1>Display Semester wise Result</h1>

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

<?PHP
session_start();
	// Check if user is inactive for more than 15 minutes. In that case log him out.
	if(isset($_SESSION["name"])){
		if((time()-$_SESSION['last_login_timestamp'])>900){
			header("location:user_logout.php");
		} else{
			$_SESSION['last_login_timestamp']=time();
		}
	}else{
		header("location:user_logout.php");
	}

$prn_no="";
$role = $_SESSION['role'];
if ($role=='student' OR $role='placement_officer')  {
	$prn_no=$_SESSION['un'];
}
?>

<form id="form1" name="form1" method="post" >
   <tr>
   <p> </p>
   <?PHP
     if ($role=='student' OR $role='placement_officer') {
   ?>
          PRN No. : <input type="text" name="prn_no" id="prn_no" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $prn_no; ?>"> 
	<?PHP } else { ?>
      <td>Student : <select type="text" name="prn_no" id="prn_no" ></td>
             <?php 
             require_once('conn.php');
             $prn_list = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students WHERE student_status='Registered' ORDER BY student_name ASC");
             while($prn_row = mysqli_fetch_array($prn_list)):;?>
            <option value="<?php echo $prn_row[0];?>"><?php echo $prn_row[1];?></option>
            <?php endwhile;?>
			</select></td>
	<?PHP } ?>
   <p> </p>
   <td><input type="submit" name="next" id="next" value="Show Results"></td>
   </tr>
</form>

<?php
if(isset($_POST['next']))
{
$prn_no=$_POST['prn_no'];
require_once('conn.php');
$name_result = mysqli_query($conn,"SELECT student_name,specialization FROM tbl_students WHERE prn_no='$prn_no'");
$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
$student_name=$name_row[0];
$specialization=$name_row[1];
echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "PRN No.:&nbsp".$prn_no."</br>";
echo "Name &nbsp&nbsp&nbsp&nbsp:&nbsp".$student_name."</br>";
echo "Div/Specialzn &nbsp&nbsp&nbsp&nbsp:&nbsp".$specialization."</br>";
echo "         "."</br>";
// Display table	
echo "<table border='2'>";
	echo "<th>Sem 1 Credits</th><th>Sem 1 GPA</th><th>Sem 2 Credits</th><th>Sem 2 GPA</th><th>Sem 3 Credits</th>
	      <th>Sem 3 GPA</th><th>Sem 4 Credits</th><th>Sem 4 GPA</th><th>Total Credits</th><th>Overall GPA</th>
		  <th>Percentage</th><th>Final Grade</th>";
		   
$student_result = mysqli_query($conn,"SELECT * FROM tbl_students_results_semester WHERE prn_no='$prn_no'");
while($student_row=mysqli_fetch_array($student_result,MYSQLI_NUM))
{
/*	$year_code=$student_row[0];
	$prn_no=$student_row[1];
	$student_name=$student_row[2];
	$gender=$student_row[3];
	$specialization=$student_row[4]; */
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
    echo "<tr>";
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
    echo "</tr>";	
	echo "</table>";
    echo "</br>";		
  echo "<font color='red'>Note:This result is indicative only. Please check the hard copy provided by the College.";
    echo "</br>";		
}
}

?>

</body>
</html>