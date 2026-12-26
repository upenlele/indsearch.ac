<html>
<title>Display Individual Result</title>
<h1>Display Individual Result</h1>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RDBVCCPFVB"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RDBVCCPFVB');
</script>

<body>
<?php
session_start();
$prn_no="";
$test_code="";
$role=$_SESSION['role'];
if ($role=="student" || $role=="placement_officer") {
	$prn_no=$_SESSION['un'];
	$test_code="";
?>
<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>
<?php
} else {
    $prn_no=$_GET['prn_no'];
    $test_code=$_GET['test_code'];
?>
<form id="form2" name="form2" method="post" action="display_group_results.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Group Reults"></td>
   </tr>
</form>
<?php
}
?>

<form action="" method="post" >
   <tr>
   <td> </td>
   <p> </p>
  <p> </p>
   <td>PRN No: <input type="text" name="search_prn" id="search_prn" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?php echo $prn_no; ?>"></td>
  <p> </p>
   <p> </p>
   
   <td>Tutorial : <select type="text" name="search_tutorial" id="search_tutorial" ></td>
             <option value="">Select</option>
             <?php 
             require_once('conn.php');
             $test_list = mysqli_query($conn,"SELECT DISTINCT test_code FROM tbl_student_response WHERE prn_no='$prn_no'
                        			 ORDER BY test_code ASC");
             while($test_row = mysqli_fetch_array($test_list)):;?>
            <option value="<?php echo $test_row[0];?>"><?php echo $test_row[0];?></option>
            <?php endwhile;?>
			</select></td>
  <p> </p>
   <p> </p>
   <td><input type="submit" name="search" value="Display Results"></td>
   </tr>
</form>

<?php
require_once('conn.php');
if(isset($_POST['search']))
{
$prn_no= $_POST['search_prn'];
$test_code= $_POST['search_tutorial'];

# allow display of results only if show_results flag is Yes
$get_test=mysqli_query($conn,"SELECT show_results FROM tbl_test_assignment where test_code='$test_code'");
$test_assignment_row=mysqli_fetch_array($get_test,MYSQLI_NUM);
$show_results=$test_assignment_row[0];

if ($show_results=="Yes"){

$get_student=mysqli_query($conn,"SELECT student_name FROM tbl_students where prn_no='$prn_no'");
$student_row=mysqli_fetch_array($get_student,MYSQLI_NUM);
$student_name=$student_row[0];

$result = mysqli_query($conn,"SELECT question_id,student_answer,marks_obtained FROM tbl_student_response 
                            WHERE prn_no='$prn_no' AND test_code='$test_code' AND test_status='Completed' ORDER BY question_id");

$result_found=mysqli_fetch_array($result,MYSQLI_NUM);
if (!$result) {
	echo "<font color='red'>"."You have not appeared for the Tutorial. There are no results available.";
}

$total_marks=0;
$sr_no=0;
$dummy="";
$dummy1="Total marks";
echo "<font color='black'>"."</br>";
echo "--------------------------------------------"."<br>";
echo "PRN NO.       :".$prn_no."</br>";
echo "Student Name  :".$student_name."</br>";
echo "Tutorial code :".$test_code."<br>";
echo "</br>";
echo "<table border='2'>"; 
echo "<th>Q.No.</th><th>Question</th><th>Option selected</th><th>Correct Option</th><th>Marks</th>";
$result = mysqli_query($conn,"SELECT question_id,student_answer,marks_obtained FROM tbl_student_response 
                            WHERE prn_no='$prn_no' AND test_code='$test_code' AND test_status='Completed' ORDER BY question_id");
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no+1;
   $question_id=$row[0];
   $student_answer=$row[1];
   $marks_obtained=$row[2];
   $total_marks=$total_marks + $marks_obtained;
   $get_test=mysqli_query($conn,"SELECT question_description,correct_option FROM tbl_tests_data 
                 WHERE test_code='$test_code' AND question_id='$question_id'");
   $test_row=mysqli_fetch_array($get_test,MYSQLI_NUM);
   $question_description=$test_row[0];
   $correct_option=$test_row[1];
   echo "<td align='center' style='width:40px'>".$sr_no."</td>";
   echo "<td align='left' style='width:400px'>".$question_description."</td>";
   echo "<td align='left' style='width:100px'>".$student_answer."</td>";   
   echo "<td align='left' style='width:100px'>".$correct_option."</td>";   
   echo "<td align='center' style='width:60px'>".$marks_obtained."</td>";   
   echo "</tr>";
	}
   echo "<tr>";
   echo "<td align='center' style='width:40px'>".$dummy."</td>";
   echo "<td align='center' style='width:40px'>".$dummy."</td>";
   echo "<td align='center' style='width:40px'>".$dummy."</td>";
   echo "<td align='center' style='width:40px'>".$dummy1."</td>";
   echo "<td align='center' style='width:40px'>".$total_marks."</td>";   
   echo "</tr>";
echo "</table>";

} else {
echo "Display of results not enabled. Contact respective faculty.";
}  # end if for checking show results yes or no

}
?>

</body>
</html>
