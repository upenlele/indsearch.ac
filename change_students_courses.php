<!DOCTYPE html>
<html>
<title>Change of Subjects</title>
<h1>Change of Subjects</h1>

<body>

<form id="form3" name="form3" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>


<?PHP 
session_start();
$prog_name=$_SESSION['prog_name'];
$prn_no="";
$role= $_SESSION['role'];
if ($role=='student')
{
  $prn_no= $_SESSION['un'];
}
?>

<form id="form1" name="form1" method="post" enctype="multipart/form-data" >
  <p>
  
  <td>Student : <select name="prn_no" id="prn_no">
              <option value="">Select Student ...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students WHERE student_status='Registered' ORDER BY student_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>

  </p>
  <p>
  <td>Existing Subject : <select name="current_course_code" id="current_course_code">
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_courses ORDER BY course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo ($row[0]." - ".$row[1]);?></option>
            <?php endwhile;?>
         </select></td>
  </p>
  <p>
  <td>New Subject : <select name="new_course_code" id="new_course_code">
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_courses ORDER BY course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo ($row[0]." - ".$row[1]);?></option>
            <?php endwhile;?>
         </select></td>
  </p>

  <p>
   <input type="submit" name="submit" id="submit" value="Update the change">
  </p>
</form>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$prn_no = $_POST['prn_no'];
$current_course_code = $_POST['current_course_code'];
$new_course_code = $_POST['new_course_code'];
$div_result = mysqli_query($conn,"SELECT division_code FROM tbl_specialization_wise_courses 
                            WHERE course_code='$new_course_code'");
$record = mysqli_fetch_array($div_result,MYSQLI_NUM);
$new_division_code=$record[0];
echo "PRN No.:".$prn_no."</br>";
echo "Existing subject :".$current_course_code."</br>";
echo "Changed subject :".$new_course_code."</br>";
echo "Changed division code :".$new_division_code."</br>";

$result = mysqli_query($conn,"UPDATE tbl_students_courses SET course_code='$new_course_code',
                        division_code='$new_division_code' WHERE prn_no='$prn_no' 
						AND course_code='$current_course_code'");
if($result){
	echo "Record updated successfully.";
	$qry = mysqli_query($conn,"select * from tbl_students_courses where prn_no='$prn_no' and
	                     course_code='$new_course_code'");
	$rec = mysqli_fetch_array($qry,MYSQLI_NUM);
	echo "<BR>**************<BR>";
	echo "PRN No. : ".$rec[0]."<BR>";
	echo "Year code : ".$rec[1]."<BR>";
	echo "Division code : ".$rec[2]."<BR>";
	echo "Course code : ".$rec[3]."<BR>";
	echo "**************";
   }
}
?>

</body>
</html>