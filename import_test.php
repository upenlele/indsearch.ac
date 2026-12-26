<html>
<title>Import Tutorial from Excel Sheet</title>
<h1>Import Tutorial from Excel Sheet</h1>
<h4><font color='red'>Please ensure that the import file is in CSV format and the columns are exactly as per the template.</h4>
<body>

<form action="" method="post" name="frmCSVImport" id="frmCSVImport" enctype="multipart/form-data" >
   <tr>
   <font color='black'>
  <p>
   <td>Course : <select name="course_code" id="course_code">
             <option value="">Select...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_courses ORDER BY course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  </p>
   <p> </p>
   <td> </td>
   <div class="input-row">
   <label class="col-md-4 control-label">Choose CSV File</label> 
   <input type="file" name="file" id="file" accept=".csv"> 
   <p> </p>
   <p>
   <button type="submit" id="submit" name="import" class="btn btn-success">Import</button>
   </p>
   </div>
</form>   
   
<?php
echo "</br>";
require_once('conn.php');
$error_code=0;
if (isset($_POST["import"])) {
     $fileName = $_FILES["file"]["tmp_name"];
     if ($_FILES["file"]["size"] > 0) {
// First delete the existing test from the SQL table
    	$file = fopen($fileName, "r");
		$existing_test=fgetcsv($file, 10000, ",");
		$test_code=$existing_test[1];
		mysqli_query($conn,"DELETE FROM tbl_tests_data WHERE test_code='$test_code'");
        fclose($file);
// Now reopen CSV file and add test questions to the SQL table	
        $file = fopen($fileName, "r");
		$sr_no = 0;
     while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
		 $sr_no = $sr_no+1;
//		 $course_code=$column[0];
         $course_code=$_POST['course_code'];
		 $test_code=$column[1];
//		 $question_id=$column[2];
         $question_id=$sr_no;
		 $question_type=$column[3];
		 $question_description=htmlentities($column[4],ENT_SUBSTITUTE);
		 $option_1=htmlentities($column[5],ENT_SUBSTITUTE);
		 $option_2=htmlentities($column[6],ENT_SUBSTITUTE);
		 $option_3=htmlentities($column[7],ENT_SUBSTITUTE);
		 $option_4=htmlentities($column[8],ENT_SUBSTITUTE);
		 $correct_option=htmlentities($column[9],ENT_SUBSTITUTE);
		 $max_marks=$column[10];
		 
     $sqlInsert = "INSERT into tbl_tests_data (course_code,test_code,question_id,question_type,question_description,option_1,option_2,option_3,
	               option_4,correct_option,max_marks)
      VALUES ('" . $course_code . "','" . $test_code . "','" . $question_id . "','" . $question_type . "','" . $question_description . "','" . $option_1 . "
              ','" . $option_2 . "','" . $option_3 . "','" . $option_4 . "','" . $correct_option . "','" . $max_marks . "')";
      $result = mysqli_query($conn, $sqlInsert);
      
	  if($column[0]!=='course_code') 
	  {
	     if(!$result){
            echo "Question No.".$column[2]." of ".$column[1]." was not uploaded. Please correct the data file and Import again."."</br>";
	     	$error_code=1;
	      }
	  }
     }
	 if($error_code==0) 
	 {
		 echo "</br>";
		 echo "File was successfully uploaded";
		 echo "</br>";
		 echo "</br>";
	 }
    }
  }
?>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

</body>
</html>