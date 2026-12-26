<html>
<title>Import Subject wise Sessions per week for New Semester</title>
<h1>Import Subject wise Sessions per week for New Semester</h1>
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
		 $course_code=$column[0];
		 $course_credits=$column[1];
		 $week1=$column[2];
		 $week2=$column[3];
		 $week3=$column[4];
		 $week4=$column[5];
		 $week5=$column[6];
		 $week6=$column[7];
		 $week7=$column[8];
		 $week8=$column[9];
		 $week9=$column[10];
		 $week10=$column[11];
		 $week11=$column[12];
		 $week12=$column[13];
		 $week13=$column[14];
		 $week14=$column[15];
		 $week15=$column[16];
		 $week16=$column[17];
		 $week17=$column[18];
		 $week18=$column[19];
		 $week19=$column[20];
		 $week20=$column[21];
		 $week21=$column[22];
		 
     $sqlInsert = "INSERT into tbl_weekly_sessions (course_code,course_credits,week1,week2,week3,week4,week5,
	                                                week6,week7,week8,week9,week10,week11,week12,week13,week14,
													week15,week16,week17,week18,week19,week20,week21)
      VALUES ('" . $course_code . "','" . $course_credits . "','" . $week1 . "','" . $week2 ."','"
                 . $week3 . "','" . $week4 . "','" . $week5 . "','" . $week6 ."','"
                 . $week7 . "','" . $week8 . "','" . $week9 . "','" . $week10 ."','"
                 . $week11 . "','" . $week12 . "','" . $week13 . "','" . $week14 ."','"
                 . $week15 . "','" . $week16 . "','" . $week17 . "','" . $week18 ."','"
                 . $week19 . "','" . $week20 . "','" . $week21 . "')";
      $result = mysqli_query($conn, $sqlInsert);
      

	     if(!$result){
            echo "Field ".$column[0]." was not uploaded. Please correct the data file and Import again."."</br>";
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