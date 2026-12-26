<html>
<title>Import Specialization wise Courses for New Semester</title>

<h1>Import Specialization wise Courses for New Semester</h1>
<label>*******************************************************************************************</label>
<h3>Read the instructions below carefully</h3>
<h4><font color='#b30000'>Please ensure that the import file is in CSV format and the columns are as shown below.<BR>
The list of courses should be uploaded first in the system.<BR><BR>
csv file example:
<table border='single'>
    <tr>
       <th>year_code</th>
       <th>division_code</th>
       <th>course_code</th>
       <th>course_name</th>
       <th>course_credits</th>
    </tr>
    <tr>
       <td align='center'>BMS-III</td>
       <td align='center'>Common</td>
       <td align='center'>602</td>
       <td align='left'>Indian Management Thoughts and Practices</td>
       <td align='center'>3</td>
    </tr>
    <tr>
       <td align='center'>BMS-II</td>
       <td align='center'>MKTG</td>
       <td align='center'>405MKT</td>
       <td align='left'>Sales and Distribution Management (Major)</td>
       <td align='center'>3</td>
    </tr>
    <tr>
       <td align='center'>BMS-II</td>
       <td align='center'>MKTG_Common</td>
       <td align='center'>406MKT</td>
       <td align='left'>Fundamentals of Retail Management (Minor)</td>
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
		// Delete the existing specialization wise course file for the given semester first
		$two_digit_sem = '0'.$semester;
        $delete_courses=mysqli_query($conn,"DELETE FROM tbl_course_allocation WHERE substring(course_code,1,1)='$semester' OR substring(course_code,1,2)='$two_digit_sem'");

// Open CSV file and add records to the SQL table	
        $file = fopen($fileName, "r");
		$error_code = 0;
     while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
		 $year_code=$column[0];
		 $division_code=$column[1];
		 $course_code=$column[2];
		 $course_name=htmlentities($column[3],ENT_SUBSTITUTE);
		 $course_credits=$column[4];

    // Validate course code
	   require_once('conn.php');
       $course_result=mysqli_query($conn,"SELECT course_code FROM tbl_courses WHERE course_code='$course_code'");
       if(!$course_result)	{
		   echo "Course code ".$course_code." not found in the courses table. Please correct the course code in course allocation file.";
		   echo "Re-upload faculty allocation file after corrections.";
	   }

		 
     $sqlInsert = "INSERT into tbl_specialization_wise_courses (year_code,division_code,course_code,course_name,course_credits)
      VALUES ('$year_code','$division_code','$course_code','$course_name','$course_credits')";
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
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

</body>
</html>
