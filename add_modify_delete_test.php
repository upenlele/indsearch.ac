<!DOCTYPE html>
<html>
<title>Add/Modify/Delete Test Questions</title>
<h1>Add/Modify/Delete Test Questions</h1>

<script type="text/javascript">
function validateForm()
{ var username=document.form1.test_code.value;
  if(test_code=="")
  { document.getElementById("errorMessage").innerHTML="Please enter test code";return false;	}
}
</script>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>


<?PHP 
session_start();
   global $test_code;
   global $course_code;
   global $question_id;
   global $question_description;
   include('check_user.php');
   include('check_role_not_student.php');
if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_test_data.php?test_code=<?PHP echo $_REQUEST['test_code']; ?>" onSubmit="return validateForm();">
  <p>
  Course code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_code" id="course_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['course_code']; ?>" >
  </p>
  <p>
  Test code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="test_code" id="test_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['test_code']; ?>" >
  </p>
  <p>
  Question No.&nbsp&nbsp&nbsp&nbsp: <input type="number" name="question_id" id="question_id" size=4 value="<?PHP echo $_REQUEST['question_id']; ?>" >
  </p>
  <p>
  <td>Question type : <select name="question_type" id="question_type" >
                      <option value="MCQ">MCQ</option>
                      <option value="MCQ">TF</option>
                      <option value="MCQ">DESCRIPTIVE</option>
                      </select></td>
  </p>
  <p class="formfield">
  <label for="question_description">Question description&nbsp:</label>
  <textarea name="question_description" id="question_description" rows="8" cols="50" ><?PHP echo $_REQUEST['question_description']; ?></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>Use only Option 1 and 2 for True-False type questions. Leave Option 1 to 4 blank for Descriptive questions.</p>
  <p>
  Option 1&nbsp&nbsp&nbsp&nbsp: <input type="text" name="option_1" id="option_1" size=100 value="<?PHP echo $_REQUEST['option_1']; ?>" >
  </p>
  <p>
  Option 2&nbsp&nbsp&nbsp&nbsp: <input type="text" name="option_2" id="option_2" size=100 value="<?PHP echo $_REQUEST['option_2']; ?>" >
  </p>
  <p>
  Option 3&nbsp&nbsp&nbsp&nbsp: <input type="text" name="option_3" id="option_3" size=100 value="<?PHP echo $_REQUEST['option_3']; ?>" >
  </p>
  <p>
  Option 4&nbsp&nbsp&nbsp&nbsp: <input type="text" name="option_4" id="option_4" size=100 value="<?PHP echo $_REQUEST['option_4']; ?>" >
  </p>
  <p class="formfield">
  <label for="correct_option">Correct option&nbsp:</label>
  <textarea name="correct_option" id="correct_option" rows="8" cols="50" ><?PHP echo $_REQUEST['correct_option']; ?></textarea>
  </p> 
  <p>
  Maximum Marks&nbsp&nbsp&nbsp&nbsp: <input type="number" name="max_marks" id="max_marks" min="0" step="0.01" value="<?PHP echo $_REQUEST['max_marks']; ?>" >
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Update" >
  </p>
</form>

<?PHP
}
else 
if($_REQUEST['action']=='delete')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_test_data.php?test_code=<?PHP echo $_REQUEST['test_code']; ?>" onSubmit="return validateForm();">
  <p>
  Course code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_code" id="course_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['course_code']; ?>" >
  </p>
  <p>
  Test code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="test_code" id="test_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['test_code']; ?>" >
  </p>
  <p>
  Question No.&nbsp&nbsp&nbsp&nbsp: <input type="number" name="question_id" id="question_id" size=4 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['question_id']; ?>" >
  </p>
  <p>
  Question type&nbsp&nbsp&nbsp&nbsp: <input type="text" name="question_type" id="question_type" size=15 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['question_type']; ?>" >
  </p>
  <p class="formfield">
  <label for="question_description">Question description&nbsp:</label>
  <textarea name="question_description" id="question_description" rows="8" cols="50" ><?PHP echo $_REQUEST['question_description']; ?></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
  Option 1&nbsp&nbsp&nbsp&nbsp: <input type="text" name="option_1" id="option_1" size=100 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['option_1']; ?>" >
  </p>
  <p>
  Option 2&nbsp&nbsp&nbsp&nbsp: <input type="text" name="option_2" id="option_2" size=100 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['option_2']; ?>" >
  </p>
  <p>
  Option 3&nbsp&nbsp&nbsp&nbsp: <input type="text" name="option_3" id="option_3" size=100 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['option_3']; ?>" >
  </p>
  <p>
  Option 4&nbsp&nbsp&nbsp&nbsp: <input type="text" name="option_4" id="option_4" size=100 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['option_4']; ?>" >
  </p>
  <p class="formfield">
  <label for="correct_option">Correct option&nbsp:</label>
  <textarea name="correct_option" id="correct_option" rows="8" cols="50" ><?PHP echo $_REQUEST['correct_option']; ?></textarea>
  </p> 
  <p>
  Maximum Marks&nbsp&nbsp&nbsp&nbsp: <input type="number" name="max_marks" id="max_marks" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $_REQUEST['max_marks']; ?>" >
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Delete" >
  </p>
</form>
<?PHP
}
else
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="insert_test_data.php" onSubmit="return validateForm();">
  <p>
  <td>Course : <select name="course_code" id="course_code">
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_courses ORDER BY course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  </p>
  <p>
  <td>Test code : <input type="text" name="test_code" id="test_code">
  </p>
  <p> <p>
  Question No.&nbsp&nbsp&nbsp&nbsp: <input type="number" name="question_id" id="question_id" size=4  >
  </p>
  <p>
  <td>Question type : <select name="question_type" id="question_type" >
                      <option value="MCQ">MCQ</option>
                      <option value="MCQ">TF</option>
                      <option value="MCQ">DESCRIPTIVE</option>
                      </select></td>
  
  </p>
  <p class="formfield">
  <label for="question_description">Question description&nbsp:</label>
  <textarea name="question_description" id="question_description" rows="8" cols="50" ></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>Use only Option 1 and 2 for True-False type questions. Leave Option 1 to 4 blank for Descriptive questions.</p>
  <p>
  Option 1&nbsp&nbsp&nbsp&nbsp: <input type="text" name="option_1" id="option_1" size=100  >
  </p>
  <p>
  Option 2&nbsp&nbsp&nbsp&nbsp: <input type="text" name="option_2" id="option_2" size=100  >
  </p>
  <p>
  Option 3&nbsp&nbsp&nbsp&nbsp: <input type="text" name="option_3" id="option_3" size=100  >
  </p>
  <p>
  Option 4&nbsp&nbsp&nbsp&nbsp: <input type="text" name="option_4" id="option_4" size=100  >
  </p>
  <p class="formfield">
  <label for="correct_option">Correct option&nbsp:</label>
  <textarea name="correct_option" id="correct_option" rows="8" cols="50" ></textarea>
  </p> 
  <p>
  Maximum Marks&nbsp&nbsp&nbsp&nbsp: <input type="number" name="max_marks" id="max_marks" min="0" step-"0.01" >
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Insert" >
  </p>
</form>
<?PHP } ?>


<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$course_code = $_POST['course_code'];
$test_code = $_POST['test_code'];
$question_id = $_POST['question_id'];
$question_type = $_POST['question_type'];
$question_description = htmlentities($_POST['question_description'],ENT_QUOTES);
$option_1 = htmlentities($_POST['option_1'],ENT_QUOTES);
$option_2 = htmlentities($_POST['option_2'],ENT_QUOTES);
$option_3 = htmlentities($_POST['option_3'],ENT_QUOTES);
$option_4 = htmlentities($_POST['option_4'],ENT_QUOTES);
$correct_option = htmlentities($_POST['correct_option'],ENT_QUOTES);
$max_marks=$_POST['max_marks'];
}
$result = mysqli_query($conn,"SELECT * FROM tbl_tests_data ORDER BY test_code ASC, question_id ASC");
echo "<table border='2'>";
echo "<th style='width:30px'>Course code</th><th>Test code</th><th>Question No.</th><th>Question type</th><th>Question description</th>
      <th>Option 1</th><th>Option 2</th><th>Option 3</th><th>Option 4</th><th>Correct option</th><th>Max Marks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $course_code =$row[0];
   $test_code =$row[1];
   $question_id=$row[2];
   $question_type=$row[3];
   $question_description=$row[4];
   $option_1=$row[5];
   $option_2=$row[6];
   $option_3=$row[7];
   $option_4=$row[8];
   $correct_option=$row[9];
   $max_marks=$row[10];
   echo "<td align='center'>".$course_code."</td>";
   echo "<td align='center'>".$test_code."</td>";
   echo "<td align='center'>".$question_id."</td>";   
   echo "<td align='center'>".$question_type."</td>";   
   echo "<td align='left'>".$question_description."</td>";   
   echo "<td align='left'>".$option_1."</td>";   
   echo "<td align='left'>".$option_2."</td>";   
   echo "<td align='left'>".$option_3."</td>";   
   echo "<td align='left'>".$option_4."</td>";   
   echo "<td align='left'>".$correct_option."</td>";   
   echo "<td align='center'>".number_format((float)$max_marks, 2, '.', '')."</td>";   
   echo "<td style='width:15px'><a href='add_modify_delete_test.php?test_code=$test_code&action=update&course_code=$course_code
                                &question_id=$question_id&question_type=$question_type&question_description=$question_description
								&option_1=$option_1&option_2=$option_2&option_3=$option_3
								&option_4=$option_4&correct_option=$correct_option&max_marks=$max_marks'>update</a></td>";
   echo "<td style='width:15px'><a href='add_modify_delete_test.php?test_code=$test_code&action=delete&course_code=$course_code
                                &question_id=$question_id&question_type=$question_type&question_description=$question_description
								&option_1=$option_1&option_2=$option_2&option_3=$option_3
								&option_4=$option_4&correct_option=$correct_option&max_marks=$max_marks'>delete</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>