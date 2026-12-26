<html>
<title>Import new batch of students</title>
<h1>Import new batch of students</h1>
<h4><font color='red'>Please ensure that the import-file is in CSV format and the columns are exactly as per the template.<BR>
Remove the header row. Just keep the data rows.<BR>
Columns - PRN No., Student name, Gender, and Program must be filled. Specialization should be Common. Division code will be A, B, C etc. <BR>
Other details could be filled by the students later.</font> </h4>
<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </p>
</form>

<form action="" method="post" name="frmCSVImport" id="frmCSVImport" enctype="multipart/form-data" >
   <p>
      Admission year :&nbsp<select id='adm_year' name='adm_year'>
                              <option value=''>Select...</option>
                              <option value='2020'>2020</option>
                              <option value='2021'>2021</option>
                              <option value='2022'>2022</option>
                              <option value='2023'>2023</option>
                              <option value='2024'>2024</option>
                              <option value='2025'>2025</option>
                              <option value='2026'>2026</option>
                              <option value='2027'>2027</option>
                              <option value='2028'>2028</option>
                              <option value='2029'>2029</option>
                              <option value='2030'>2030</option>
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
     $adm_year = $_POST['adm_year'];
     $fileName = $_FILES["file"]["tmp_name"];
     if ($_FILES["file"]["size"] > 0) {
		// Delete the existing batch of students, if uploaded by mistake
        $delete_students=mysqli_query($conn,"DELETE FROM tbl_students WHERE admission_year='$adm_year'");        

// Open CSV file and add records to the SQL table	
        $file = fopen($fileName, "r");
		$error_code = 0;
     while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
		 $prn_no=$column[0];
		 $student_name=$column[1];
		 $gender=$column[2];
		 // $admission_year=$column[3];
		 $admission_year=$adm_year;
		 $campus=$column[4];
		 $program=$column[5];
		 $specialization=$column[6];
		 $division=$column[7];
		 // $student_status=$column[8];
		 $student_status="Registered";
		 $year_10th=$column[9];
		 $percentage_10th=$column[10];
		 $year_12th=$column[11];
		 $percentage_12th=$column[12];
		 $graduation_degree=$column[13];
		 $graduation_year=$column[14];
		 $graduation_percentage=$column[15];
		 $previous_employer=$column[16];
		 $previous_experience_months=$column[17];
		 $passing_out_year=$column[18];
		 $passing_out_score=$column[19];
		 $address=$column[20];
		 $mobile=$column[21];
		 $email=$column[22];
		 // $date_of_birth=$column[23];
		 $date_of_birth="1900-01-01";
		 $blood_group=$column[24];
		 $employer_name=$column[25];
		 $industry_sector=$column[26];
		 $designation=$column[27];
		 // $joining_date=$column[28];
		 $joining_date=$admission_year."-07-01";
		 $remarks=$column[29];
		 // $attachment=$column[30];
		 $attachment="NA";
		 
     $sqlInsert = "INSERT into tbl_students (prn_no,student_name,gender,admission_year,campus,program,specialization,
	                                         division,student_status,year_10th,percentage_10th,year_12th,percentage_12th,graduation_degree,graduation_year,
											 graduation_percentage,previous_employer,previous_experience_months,passing_out_year,passing_out_score,address,mobile,email,
                                             date_of_birth,blood_group,employer_name,industry_sector,designation,joining_date,remarks,attachment)
      VALUES ('" . $prn_no . "','" . $student_name . "','" . $gender . "','" . $admission_year ."','"
                 . $campus . "','" . $program . "','" . $specialization . "','" . $division ."','"
                 . $student_status . "','" . $year_10th . "','" . $percentage_10th . "','" . $year_12th ."','"
                 . $percentage_12th . "','" . $graduation_degree . "','" . $graduation_year . "','" . $graduation_percentage ."','"
                 . $previous_employer . "','" . $previous_experience_months . "','" . $passing_out_year . "','" . $passing_out_score ."','"
                 . $address . "','" . $mobile . "','" . $email . "','" . $date_of_birth ."','"
                 . $blood_group . "','" . $employer_name . "','" . $industry_sector . "','" . $designation ."','"
                 . $joining_date . "','" . $remarks . "','" . $attachment . "')";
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
	  $batch_code = substr($prn_no,0,4);
	  fclose($file);
	// Add new users to tbl_users
	//First delete all users of the batch
	  require_once('conn_common.php');
	  mysqli_query($conn_common,"DELETE FROM tbl_users WHERE substring(username,1,4)='$batch_code'");
	//Add new students to tbl_users	 
        $file = fopen($fileName, "r");
		$error_code = 0;
     while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
		 $prn_no=$column[0];
		 $student_name=$column[1];
		 $psd="123";
		 $role="student";
		 $program=$column[5];

      $sqlInsert = "INSERT into tbl_users (username,ename,psd,role,prog_name)
                    VALUES ('" . $prn_no . "','" . $student_name . "','" . $psd . "',
					'" . $role ."','". $program . "')";
      $result = mysqli_query($conn_common, $sqlInsert);
		 
      if(!$result){
            echo "Field ".$column[0]." was not uploaded. Please correct the data file and Import again."."</br>";
	     	$error_code=1;
	      }
	    }
		if($error_code==0) 
	    {
		 echo "</br>";
		 echo "User were successfully added";
		 echo "</br>";
		} else {
		 echo "Failed to add users.";
		 echo "</br>";
	    }
		fclose('$file');
    }
  }
?>

</body>
</html>
