<!DOCTYPE html>
<html>
<title>Delete assignment</title>
<h1>Delete assignment</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_assignment_record.php">
   <p>
   <td>Subject : <select name="course_code" id="course_code">
                <option value="">Select subject...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_courses  
							ORDER BY course_name ASC");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
   </p>  
   <p>
   Assignment name &nbsp&nbsp&nbsp&nbsp: <select name="test_code" id="test_code" >
                                         <option value="">Select assignment type...</option>
                                         <option value="Assignment">Assignment</option>
                                         <option value="Mid Term Exam">Mid Term Exam</option>
                                         <option value="Final Exam">Final Exam</option>
                                         <option value="Tutorial 1">Tutorial 1</option>
                                         <option value="Tutorial 2">Tutorial 2</option>
                                         <option value="Tutorial 3">Tutorial 3</option>
                                         <option value="Tutorial 4">Tutorial 4</option>
                                         <option value="Tutorial 5">Tutorial 5</option>
                                         <option value="Tutorial 6">Tutorial 6</option>
										 </select>
   </p>
   <p>
   <td>Select Students : <select name="prn_no" id="prn_no">
                <option value="">Select students...</option>
                <option value="ALL">ALL students...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students  
							ORDER BY student_name ASC");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
   </p>  
  <p>
    <font color='black'>
    <input type="submit" name="submit" id="submit" value="Delete Assignment" >
  </p>
</form>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$course_code= $_POST['course_code'];
$test_code = $_POST['test_code'];
$prn_no = $_POST['prn_no'];
}
?>

</body>
</html>