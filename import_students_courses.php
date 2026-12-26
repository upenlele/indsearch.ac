<html>
<title>Import Student wise Courses for New Semester</title>
<h1>Import Student wise Courses for New Semester</h1>
<h4><font color='red'>Please ensure that the import file is in CSV format and the columns are exactly as per the template.</h4>
<body>

<form action="" method="post" name="frmCSVImport" id="frmCSVImport" enctype="multipart/form-data" >
   <tr>
   <font color='black'>
   <p> </p>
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

// Open CSV file and add records to the SQL table	
        $file = fopen($fileName, "r");
		$error_code = 0;
     while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
		 $prn_no=$column[0];
		 $year_code=$column[1];
		 $division_code=$column[2];
		 $course_code=$column[3];
		 
     $sqlInsert = "INSERT into tbl_students_courses (prn_no,year_code,division_code,course_code)
      VALUES ('" . $prn_no . "','" . $year_code . "','" . $division_code . "','" . $course_code . "')";
      $result = mysqli_query($conn, $sqlInsert);
      

	     if(!$result){
            echo "Field ".$column[3]." of ".$column[0]." was not uploaded. Please correct the data file and Import again."."</br>";
	     	$error_code=1;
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