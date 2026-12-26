<html>
<title>Export students data in Excel format</title>
<h1>Export students data in Excel format</h1>

<body>

<form action="" method="post" >
   <tr>
   <td> </td>
   <p> </p>
   <p> </p>
     <td>Specialization: <select name="search_specialization"> 
                                               <option value="">Select...</option>
                                              <option value="HR">HR</option>
                                              <option value="FIN">Finance</option>
                                              <option value="IT">IT</option>
                                              <option value="MKTG">Marketing</option>
                                              <option value="OPSCM">Operations and Supply Chain</option>
                                              <option value="PRODN">Production</option>
                                              </select></td>
   <p> </p>
   <p> </p>
     <td>Program: <select name="search_program"> 
                                               <option value="">Select...</option>
                                              <option value="DBM">DBM</option>
                                              <option value="MBA">MBA</option>
                                              <option value="MMS">MMS</option>
                                              <option value="MPM">MPM</option>
                                              <option value="PGDM">PGDM</option>
                                              <option value="PhD">PhD</option>
                                              </select></td>
 <p> </p>
   <p> </p>
   <td>Admission year: <input type="text" name="search_admission_year" id="search_admission_year" size=4></td>
  <p> </p>
   <p> </p>
    <td>Gender (Male/Female): <select name="search_gender"> 
                                               <option value="">Select...</option>
                                              <option value="Male">Male</option>
                                              <option value="Female">Female</option>
                                              </select></td>
   <p> </p>
   <p> </p>
    <td>Student Status: <select name="search_student_status"> 
                                               <option value="">Select...</option>
                                              <option value="Registered">Current Students</option>
                                              <option value="Passed Out">Alumni</option>
                                              </select></td>
   <p> </p>
   <td><input type="submit" name="search" value="Export students data (leave blank to display full list)"></td>
   </tr>
</form>

<form id="form2" name="form2" method="post" action="students_menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Student Information"></td>
   </tr>
</form>

</body>
</html>

<?php
if(isset($_POST['search']))
{
$search_specialization= $_POST['search_specialization'];
$search_program= $_POST['search_program'];
$search_admission_year= $_POST['search_admission_year'];
$search_gender= $_POST['search_gender'];
$search_student_status= $_POST['search_student_status'];
require_once('conn.php');
if ($search_gender != "") {
$query_string = ("SELECT * FROM tbl_students WHERE specialization LIKE '%$search_specialization%' AND program LIKE '%$search_program%' 
                          AND admission_year LIKE '%$search_admission_year%' AND gender='$search_gender' AND student_status LIKE '%$search_student_status%' 
                           ORDER BY prn_no, student_name, admission_year, program");
} else {
$query_string = ("SELECT * FROM tbl_students WHERE specialization LIKE '%$search_specialization%' AND program LIKE '%$search_program%' 
                           AND admission_year LIKE '%$search_admission_year%'  AND student_status LIKE '%$search_student_status%'
                           ORDER BY prn_no, student_name, admission_year, program");
}

$result = mysqli_query($conn,$query_string);
$fp = fopen('students.csv', 'w');

       if($headers) {
            // output header row (if at least one row exists)
            $row = mysql_fetch_assoc($result);
            if($row) {
                fputcsv($fp, array_keys($row));
                // reset pointer back to beginning
                mysql_data_seek($result, 0);
            }
        }
    while($row = mysqli_fetch_assoc($result))
    {
        fputcsv($fp, $row);
    }

    fclose($fp);

    header("Content-disposition: attachment; filename=students.csv");
    header("Content-disposition: attachment; filename=students.csv");
    header("Content-type: application/csv");
    readfile("students.csv");

}
?>
