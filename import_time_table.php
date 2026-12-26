<html>
<title>Import Time Table for New Semester</title>
<h1>Import Time Table for New Semester</h1>
<h4><font color='red'>Please ensure that the import file is in CSV format and the columns are exactly as per the template.<BR>
                      Note that all the existing records will be deleted before importing the new file!<BR>
    <font color='black'>Columns - year_code (e.g. MBA-I), week_day(e.g. Monday),session_time (HH:MM), faculty_code (e.g. UWL) </h4>
<body>

<?php
session_start();
   $prog_name=$_SESSION['prog_name'];
?>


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
// First delete the existing time table records
require_once('conn_common.php');
$clear_time_tables=mysqli_query($conn_common,"DELETE FROM time_tables"); 

$error_code=0;
if (isset($_POST["import"])) {
     $fileName = $_FILES["file"]["tmp_name"];
     if ($_FILES["file"]["size"] > 0) {

// Open CSV file and add records to the SQL table	
        $file = fopen($fileName, "r");
		$error_code = 0;
     while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
		 $year_code=$column[0];
		 $week_day=$column[1];
		 $session_time=$column[2];
		 $course_code=$column[3];
		 $faculty_initials=$column[4];
		 
     $sqlInsert = "INSERT into time_tables (year_code,week_day,session_time,course_code,faculty_initials)
      VALUES ('" . $year_code . "','" . $week_day . "','" . $session_time . "','". $course_code . "','" . $faculty_initials . "')";
      $result = mysqli_query($conn_common, $sqlInsert);
      

	     if(!$result){
            echo "Field ".$column[3]." of ".$column[4]." was not uploaded. Please correct the data file and Import again."."</br>";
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
