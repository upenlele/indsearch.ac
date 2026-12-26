<html>
<title>Import Courses for New Semester</title>
<h1>Import Courses for New Semester</h1>
<label>*******************************************************************************************</label>
<h3>Read the instructions below carefully</h3>
<h4><font color='#b30000'>Please ensure that the import file is in CSV format and the columns are as shown below.<BR>
The course names should start with semester number e.g. 103, 205, 304MKTG, 603HR etc.<BR>
Avoid use of single or double quotes or ampersand & in the course code or course names. Also, there should not be any spaces in course codes.<BR>
The same course numbers should be used in other import files like faculty allocation, specialization wise courses etc.</h4>
csv file example:
<table border='single'>
    <tr>
       <th>course_code</th>
       <th align='center'>course_name</th>
       <th>course_credits</th>
       <th>sessions_per_week</th>
    </tr>
    <tr>
       <td align='center'>301FIN</td>
       <td>Banking and Financial Institutions</td>
       <td align='center'>3</td>
       <td align='center'>3</td>
    </tr>
</table>
<h4><font color='red'>After creating the csv file, remove the heading row and save it. Then it will be ready for import.</h4>
<font color='black'>
<label>*******************************************************************************************</label>

<body>

<form action="" method="post" name="frmCSVImport" id="frmCSVImport" enctype="multipart/form-data" >
   <p>
      Select semester :&nbsp<select id='semester' name='semester'>
                              <option value=''>Select...</option>
                              <option value='1'>Semester 1</option>
                              <option value='2'>Semester 2</option>
                              <option value='3'>Semester 3</option>
                              <option value='4'>Semester 4</option>
                              <option value='5'>Semester 5</option>
                              <option value='5'>Semester 6</option>
                           </select>
   </p>
   <p>
   <label>Choose CSV File</label> 
   <input type="file" name="file" id="file" accept=".csv"> 
   </p> 
   <p>
   <button type="submit" id="submit" name="import" >Import</button>
   </p>
</form>   
   
<?php
echo "</br>";
require_once('conn.php');
$error_code=0;
if (isset($_POST["import"])) {
     $semester = $_POST['semester'];
     $fileName = $_FILES["file"]["tmp_name"];

     if ($_FILES["file"]["size"] > 0) {
		// Delete the existing course file for the given semester first
		$two_digit_sem = '0'.$semester;
        $delete_courses=mysqli_query($conn,"DELETE FROM tbl_courses WHERE substring(course_code,1,1)='$semester' OR substring(course_code,1,2)='$two_digit_sem'");
		 // Open CSV file and add courses to the SQL table	
        $file = fopen($fileName, "r");
		$sr_no = 0;
     	while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
			$course_code=$column[0];
		 	$course_name=htmlentities($column[1],ENT_SUBSTITUTE);
		 	$course_credits=$column[2];
		 	$sessions_per_week=$column[3];
			
     $sqlInsert = "INSERT into tbl_courses (course_code,course_name,course_credits,sessions_per_week)
	               VALUES ('$course_code','$course_name','$course_credits','$sessions_per_week')";
		 $result = mysqli_query($conn, $sqlInsert);    

	     if(!$result){
            echo "Course code .".$column[0]." : ".$column[1]." was not uploaded. Please correct the data file and Import again."."</br>";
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
   <p>
     <input type="submit" name="exit" id="exit" value="Back to Main Menu">
   </p>
</form>

</body>
</html>
