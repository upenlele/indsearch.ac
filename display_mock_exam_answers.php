<html>
<title>Display Mock Exam Answers</title>
<h1>Display Mock Exam Answers</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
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

require_once('conn.php');
$prn_no=$_SESSION['un'];
$_SESSION['prn_no']=$prn_no;
$check_student=mysqli_query($conn,"SELECT year_code,division_code FROM tbl_students_courses WHERE prn_no='$prn_no'");
$student_row=mysqli_fetch_array($check_student,MYSQLI_NUM);
$year_code=$student_row[0];
$division_code=$student_row[1];
?>

<form id="form1" name="form1" method="post" >
   <tr>
   <p>
   <td>PRN No : <input type="text" name="prn_no" id="prn_no" name="prn_no" style="background-color:#C0C0C0;" readonly="readonly" size=10 value=<?php echo $prn_no; ?>> </td>    
   </p>
   <p> </p>
   <td>Tutorial code : <select name="test_code" id="test_code">
             <option value="">Select tutorial/exam     ...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT DISTINCT test_code FROM tbl_tests_data
               			 WHERE test_code LIKE '%mock%' ORDER BY test_code");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
         </select></td>     
   <p> </p>
   <p>  
   <td><input type="submit" name="next" id="next" value="Display tutorial/exam"></td>
   </p>
   </tr>
</form>


<?php
if(isset($_POST['next']))
{
$test_code=$_POST['test_code'];
echo "***************************"."<BR>";
echo "Test code : ".$test_code."<BR><BR>";
require_once('conn.php');
$query_string = "SELECT question_id,question_description,option_1,option_2,option_3,option_4,
                 correct_option FROM tbl_tests_data WHERE test_code='$test_code' ORDER BY question_id ASC";
$result = mysqli_query($conn,$query_string);
echo "<table border='2'>";
echo "<th>Q.No.</th><th>Question Description</th><th>Option 1</th><th>Option 2</th>
      <th>Option 3</th><th>Option 4</th><th>Answer</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $question_id=$row[0];
   $question_descr=$row[1];
   $opt_1=$row[2];
   $opt_2=$row[3];
   $opt_3=$row[4];
   $opt_4=$row[5];
   $answer=$row[6];
   echo "<td align='center' style='width:20px'>".$question_id."</td>";
   echo "<td align='left' style='width:320px'>".$question_descr."</td>";
   echo "<td align='left' style='width:170px'>".$opt_1."</td>";
   echo "<td align='left' style='width:170px'>".$opt_2."</td>";
   echo "<td align='left' style='width:170px'>".$opt_3."</td>";
   echo "<td align='left' style='width:170px'>".$opt_4."</td>";
   echo "<td align='left' style='width:170px'>".$answer."</td>";
   echo "</tr>";
  }
echo "</table>";
}
?>

</body>
</html>