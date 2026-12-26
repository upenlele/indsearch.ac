<html>
<title>Import Exam Results from CSV File</title>
<h1>Import Exam Results from CSV File</h1>
<h4><font color='black'>Please ensure that the import file is in CSV format and without column headings.</br>
   <font color='black'>Create and import separate CSV file for each stream - MKTG,HR,OPE,IT,FIN.</br>
   <font color='black'>CSV Data format should be - prn_no,student_name,marks_obtained.</br>
  <font color='red'>Note that this import will replace any previous marks in the system with new values from CSV file for that exam.</h4>

<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>
<body>

<script type="text/javascript">

function change_division()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getCoursesByDivision.php?year_code="+document.getElementById("year_code").value+
	           "&division_code="+document.getElementById("division_code").value,false);
	xmlhttp.send(null);
	document.getElementById("course_code").innerHTML=xmlhttp.responseText;
}

function change_course()
{
	document.getElementById("test_code").innerHTML="";
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getExamsByCourse.php?division_code="+document.getElementById("division_code").value+
	             "&course_code="+document.getElementById("course_code").value,false);
	xmlhttp.send(null);
	document.getElementById("test_code").innerHTML=xmlhttp.responseText;
}
	
</script>  

<?PHP 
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
 <p>
    <p>
   <td>Year code : <select name="year_code" id="year_code">
                <option value="Select Year code...">Select Year code...</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT year_code FROM tbl_programs 
			                                  WHERE prog_name='$prog_name' ORDER BY year_code");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
         </select></td>
   </p>
   <p> 
   <td>Division/Specialization: <select name="division_code" id="division_code" onchange="change_division()"> 
             <option value="">Select</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT * FROM tbl_specializations ORDER BY div_specialization");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
			</select></td>
   </p>
   
   <p>
   <td>Subject : 
   <select id="course_code" name="course_code" onchange="change_course()">
   <option>Select</option>
   </select>
   </td>
    </p>

   <p>
   <td>Exam : 
    <select id="test_code" name="test_code" >
   <option>Select</option>
   </select>
   </td>
    </p>   
   <p>
   <td>Exam type : 
    <select id="test_type" name="test_type" >
        <option value="">Select</option>
        <option value="Tutorial">Tutorial</option>
        <option value="Mid Term 1">Mid Term 1</option>
        <option value="Mid Term 2">Mid Term 2</option>
        <option value="DU">DU</option>
        <option value="Evaluation 1">Evaluation 1</option>
        <option value="Evaluation 2">Evaluation 2</option>
   </select>
   </td>
    </p>   

	</p>
    <label class="col-md-4 control-label">Choose CSV File</label> 
   <input type="file" name="file" id="file" accept=".csv"> 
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
	 $year_code=$_POST['year_code'];
	 $division_code=$_POST['division_code'];
	 $course_code=$_POST['course_code'];
	 $test_code=$_POST['test_code'];
	 $test_type=$_POST['test_type'];
	 $test_query=mysqli_query($conn,"SELECT max_marks FROM tbl_exams WHERE year_code='$year_code' AND division_code='$division_code'
	                          AND course_code='$course_code' AND test_code='$test_code'");
	 $test_row=mysqli_fetch_array($test_query,MYSQLI_NUM);
     $max_marks=	 
     $fileName = $_FILES["file"]["tmp_name"];
     if ($_FILES["file"]["size"] > 0) {
// First delete all the students records for the test from Exams file
	 mysqli_query($conn,"DELETE FROM tbl_students_marks WHERE year_code='$year_code' AND division_code='$division_code' 
		             AND course_code='$course_code' AND test_code='$test_code'");
// Now open CSV file and import the exam results into SQL table
        $file = fopen($fileName, "r");
     while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
		 $prn_no=$column[0];
		 $student_name=$column[1];
		 $marks_obtained=$column[2];
     $sqlInsert = "INSERT into tbl_students_marks (prn_no,year_code,division_code,course_code,test_code,marks_obtained,test_type)
      VALUES ('" . $prn_no . "','" . $year_code . "','" . $division_code . "','" . $course_code . "','" . $test_code . "',
	          '" . $marks_obtained . "','" . $test_type . "')";
      $result = mysqli_query($conn, $sqlInsert);
      
	     if(!$result){
            echo "Results for PRN No.".$column[0]." was not uploaded. Please correct the data file."."</br>";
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
	
?>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

</body>
</html>