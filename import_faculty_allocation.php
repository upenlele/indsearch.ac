<html>
<title>Import Faculty Course Allocation for New Semester</title>

<h1>Import Faculty Course Allocation for New Semester</h1>
<label>*******************************************************************************************</label>
<h3>Read the instructions below carefully</h3>
<h4><font color='#b30000'>Please ensure that the import file is in CSV format and the columns are as shown below.<BR>
The list of courses should be uploaded first in the system.<BR><BR>
csv file example:
<table border='single'>
    <tr>
       <th>faculty_initials</th>
       <th>course_code</th>
       <th>division_code</th>
       <th>registered_students</th>
    </tr>
    <tr>
       <td align='center'>VDP</td>
       <td align='center'>305</td>
       <td align='center'>Common</td>
       <td align='center'>116</td>
    </tr>
    <tr>
       <td align='center'>UWL</td>
       <td align='center'>302IT</td>
       <td align='center'>IT</td>
       <td align='center'>12</td>
    </tr>
    <tr>
       <td align='center'>UWL</td>
       <td align='center'>303IT</td>
       <td align='center'>IT_Common</td>
       <td align='center'>42</td>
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
        $delete_courses=mysqli_query($conn,"DELETE FROM tbl_course_allocation WHERE substring(course_code,1,1)='$semester' OR substring(course_code,1,2)='$two_digit_sem'");

		// Open CSV file and add records to the SQL table	
        $file = fopen($fileName, "r");
		$error_code = 0;
     	while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
			$faculty_initials=$column[0];
		 	$course_code=$column[1];
		 	$division_code=$column[2];
		 	$registered_students=$column[3];
 
    // Validate faculty initials
	   require_once('conn_common.php');
       $faculty_result=mysqli_query($conn_common,"SELECT username FROM tbl_users WHERE username='$faculty_initials'");
       if(!$faculty_result)	{
		   echo "Faculty with initials ".$faculty_initials." not found. Please correct the faculty initials in the course allocation file.";
		   echo "Re-upload faculty allocation file after corrections.";
	   }

    // Validate course code
	   require_once('conn.php');
       $course_result=mysqli_query($conn,"SELECT course_code FROM tbl_courses WHERE course_code='$course_code'");
       if(!$course_result)	{
		   echo "Course code ".$course_code." not found in the courses table. Please correct the course code in course allocation file.";
		   echo "Re-upload faculty allocation file after corrections.";
	   }

	// Insert faculty allocation record
     $sqlInsert = "INSERT into tbl_course_allocation (faculty_initials,course_code,division_code,registered_students) 
         VALUES ('$faculty_initials','$course_code','$division_code','$registered_students')";
      $result = mysqli_query($conn, $sqlInsert);
      

	     if(!$result){
            echo "Field ".$column[2]." of ".$column[1]." was not uploaded. Please correct the data file and Import again."."</br>";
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
   <input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </p>
</form>

</body>
</html>
