<!DOCTYPE html>
<html>
<title>Online Test</title>
<h1>Online Test</h1>

<body>

<?PHP
$prn_no='1820101';
require_once('conn.php');

	$question_type=$_SESSION['question_type'];
	$question_description=$_SESSION['question_description'];
	$option_1=$_SESSION['option_1'];
	$option_2=$_SESSION['option_2'];
	$option_3=$_SESSION['option_3'];
	$option_4=$_SESSION['option_4'];
	$correct_option=$_SESSION['correct_option'];
	$max_marks=$_SESSION['max_marks'];
?>

<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_student_response.php">
  <p class="formfield">
  <label for="question_description">Question Description : </label>
  <textarea name="question_description" id="question_description" rows="8" cols="50" readonly="readonly"><?php echo $question_description ?></textarea>
  </p>  
  
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  
   <p>
  Option 1: <input type="text" name="option_1" id="option_1" readonly="readonly" size=10 value=<?php echo $option_1 ?> >
  </p>
   <p>
  Option 2: <input type="text" name="option_2" id="option_2" readonly="readonly" size=10 value=<?php echo $option_2 ?>>
  </p>
   <p>
  Option 3: <input type="text" name="option_3" id="option_3" readonly="readonly" size=10 value=<?php echo $option_3 ?>>
  </p>
   <p>
  Option 4: <input type="text" name="option_4" id="option_4" readonly="readonly" size=10 value=<?php echo $option_4 ?>>
  </p>
   <p>
  Select desired option: <input type="text" name="option_selected" id="option_selected" size=10 >
  </p>

  <p>
    <input type="submit" name="next" id="next" value="Next" >
  </p>
  
</form>

<?PHP
if(isset($_POST['submit']))
{
$option_selected = $_POST['option_selected'];
}

?>
</body>
</html>