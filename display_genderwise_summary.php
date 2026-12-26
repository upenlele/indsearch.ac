<html>
<title>Genderwise Student Count</title>
<h1>Genderwise Student Count</h1>

<body>

<form action="" method="post" >
   <tr>
   <td> </td>
  <p>
   <td>Program : <select name="search_program" id="search_program">
                <option value="Select...">Select Program...</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT DISTINCT(prog_name) FROM tbl_programs ORDER BY prog_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
         </select></td>
   </p>

   <td><input type="submit" name="search" value="Display Report (leave blank to show all programs and years list)"></td>
   </tr>
</form>

<form id="form2" name="form2" method="post" action="students_menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Student Information"></td>
   </tr>
</form>

<?php
if(isset($_POST['search']))
{
$search_program= $_POST['search_program'];
require_once('conn.php');
$query_string = ("SELECT * FROM tbl_students WHERE program LIKE '%$search_program%'  ORDER BY admission_year");
$result = mysqli_query($conn,$query_string);
$first_record = 0;
$year_male_count = 0;
$year_female_count = 0;
$year_total_count= 0;
$total_male_count= 0;
$total_female_count=0;
$total_total_count= 0;
$dummy = "Grand Total";
$dummy1 = "  ";
$row=mysqli_fetch_array($result,MYSQLI_NUM);
$previous_year = $row[3];
$admission_year = $row[3];
$gender = $row[2];
         if ($gender != 'Female') 
           {
            $year_male_count = $year_male_count+1;
            $total_male_count = $total_male_count+1;
             } else {
            $year_female_count = $year_female_count+1;
           $total_female_count = $total_female_count+= 1;
           }
         $year_total_count = $year_total_count+1;
echo "Program: "."$search_program";
echo "<table border='2'>";
echo "<th>Year</th><th>Male</th><th>Female</th><th>Total</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $admission_year=$row[3];
   $gender=$row[2];
    if ($gender != 'Female') 
           {
            $year_male_count = $year_male_count+1;
            $total_male_count = $total_male_count+1;
             } else {
            $year_female_count = $year_female_count+1;
           $total_female_count = $total_female_count+= 1;
          }
        $year_total_count = $year_total_count+1;
      if ($admission_year != $previous_year) 
       {
         if ($previous_year <> "") {
         echo "<td align='center'>".$previous_year."</td>";
         echo "<td align='center' style='width:50px'>".$year_male_count."</td>";
         echo "<td align='center' style='width:50px'>".$year_female_count."</td>";
         echo "<td align='center' style='width:50px'>".$year_total_count."</td>";
         }
         $year_male_count = 0;
         $year_female_count = 0;
         $year_total_count = 0;
         $previous_year = $admission_year;
       }
   echo "</tr>";     
}

  echo "<tr>";
         echo "<td align='center'>".$previous_year."</td>";
         echo "<td align='center' style='width:50px'>".$year_male_count."</td>";
         echo "<td align='center' style='width:50px'>".$year_female_count."</td>";
         echo "<td align='center' style='width:50px'>".$year_total_count."</td>";
 echo "</tr>";     
 
  echo "<tr>";
      $total_total_count = $total_male_count + $total_female_count;
      echo "<td align='center' style='width:50px'>".$dummy."</td>";
      echo "<td align='center' style='width:50px'>".$total_male_count."</td>";
      echo "<td align='center' style='width:50px'>".$total_female_count."</td>";
      echo "<td align='center' style='width:50px'>".$total_total_count."</td>";
 echo "</tr>";     
 
echo "</table>";
}
?>

</body>
</html>