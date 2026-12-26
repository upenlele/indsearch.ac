<!DOCTYPE html>
<html>

<head>
  <title>Display batch wise internship summary</title>
  &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<h3>Display batch wise internship summary</h3>
 </head>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> 
   &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </p>
   </tr>
</form>


<FORM method="POST">
        <p>
              &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<select name='prog_name' id='prog_name'>
	                        <option value="">Select program...</option>
							<option value="MBA">MBA</option>
							<option value="BMS">BMS</option>
                      </select>
        </p>

		<p>
		     &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="submit" id="submit" name="submit" value="Show summary">
		</p>
</FORM>

<?php
if (isset($_POST['submit'])){
$prog_name=$_POST['prog_name'];
$sr_no=0;
$sp_array=array("Finance","Marketing","HR","IT","BA","Operations");
include_once("conn_common.php");

echo "<h1>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspBatch wise number of students undergone internships</h1>";
echo "<TABLE border=2>";
echo "<tr>";
echo "<th>Batch</th><th>Status</th><th>Finance</th><th>Marketing</th><th>HR</th><th>IT</th><th>BA</th><th>Operations</th><th>Total count</th><th>Internship %</th><th>Remarks</th>";
echo "</tr>";
     $batchQuery = mysqli_query($conn_common,"SELECT DISTINCT batch_code FROM tbl_internship_data_students WHERE prog_name='$prog_name' ORDER BY batch_code DESC");
     $placement_percent=0;     
     while($batch_row=mysqli_fetch_array($batchQuery, MYSQLI_NUM)){
            echo "<tr>";
                echo "<td rowspan='2' align='center' width=80>".$batch_row[0]."</td>";
                echo "<td align='center' width=80>Registered</td>";
                $batch=$batch_row[0];

                $batch_query=mysqli_query($conn_common,"SELECT count(*) FROM tbl_internship_data_students WHERE prog_name='$prog_name' AND batch_code='$batch'");
                $batch_record=mysqli_fetch_array($batch_query,MYSQLI_NUM); 
                $total_count=$batch_record[0];
                $batch_query=mysqli_query($conn_common,"SELECT count(*) FROM tbl_internship_data_students WHERE prog_name='$prog_name' AND
                                        batch_code='$batch' AND company_name<>'NA' AND company_name<>''");
                $batch_record=mysqli_fetch_array($batch_query,MYSQLI_NUM);
                $placed_count=$batch_record[0];
                $placed_percent=round(($placed_count*100)/$total_count,2);
                if ($placed_percent<=10){
                   $remarks="Internships yet to start";
                }else if ($placed_percent<=50){
                   $remarks="Internships in progress";
                }else{
                   $remarks="";
                }

                foreach ($sp_array as $sp){
                    $sp_query=mysqli_query($conn_common,"SELECT count(*) FROM tbl_internship_data_students 
                                           WHERE prog_name='$prog_name' AND specialization='$sp' AND batch_code='$batch_row[0]'");
                    $sp_record=mysqli_fetch_array($sp_query,MYSQLI_NUM); 
                    $sp_count=$sp_record[0];
                    echo "<td align='center' width=80>".$sp_count."</td>";
                }
                echo "<td align='center' height=30 width=80>".$total_count."</td>";
                echo "<td rowspan='2' align='center' width=80>".$placed_percent."</td>";
                echo "<td rowspan='2' align='left' width=160>".$remarks."</td>";
            echo "</tr>";

            echo "<tr>";
                echo "<td align='center' width=80>Placed</td>";
                foreach ($sp_array as $sp){
                    $sp_query=mysqli_query($conn_common,"SELECT count(*) FROM tbl_internship_data_students 
                                           WHERE prog_name='$prog_name' AND specialization='$sp' AND batch_code='$batch_row[0]'
                                           AND company_name<>'NA' AND company_name<>''");
                    $sp_record=mysqli_fetch_array($sp_query,MYSQLI_NUM); 
                    $sp_count=$sp_record[0];
                    echo "<td align='center'>".$sp_count."</td>";
                }
                echo "<td align='center' height=30 width=80>".$placed_count."</td>";
            echo "</tr>";
        echo "</tr>";
     }

}

?>

</body>
</html>
