<html>
<title>Import Seat Number from CSV file</title>
<h1>Import Seat Number from CSV file</h1>
<h4><font color='red'>Please ensure that the import file is in CSV format and the columns are exactly as per the template.<BR>
    <font color='black'>Table structure prn_no, student_name, seat_number. Ensure that header row is removed in the csv file.<BR>     
     </h4>
<body>

<?php
session_start();
   $prog_name=$_SESSION['prog_name'];
?>


<form action="" method="post" name="frmCSVImport" id="frmCSVImport" enctype="multipart/form-data" >
   <tr>
   <font color='black'>
  <p>
   <td>Select Batch : <select name="batch_code" id="batch_code">
             <option value="">Select...</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT batch_code FROM tbl_batches WHERE prog_name='$prog_name' ORDER BY batch_code");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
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
     $batch_code = $_POST['batch_code'];
     $batch_suffix = substr($batch_code,2,2).substr($batch_code,7,2);
     $fileName = $_FILES["file"]["tmp_name"];
     if ($_FILES["file"]["size"] > 0) {
// First delete the existing seat numbers from the SQL table
		mysqli_query($conn,"DELETE FROM tbl_exam_seat_numbers WHERE substring(prn_no,1,4)='$batch_suffix'");
// Now open CSV file and add test questions to the SQL table	
        $file = fopen($fileName, "r");
     while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
		 $prn_no=$column[0];
		 $student_name=$column[1];
		 $seat_no=$column[2];
		 
     $sqlInsert = "INSERT into tbl_exam_seat_numbers (prn_no,student_name,seat_no) VALUES ('$prn_no','$student_name','$seat_no')";
      $result = mysqli_query($conn, $sqlInsert);
      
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
