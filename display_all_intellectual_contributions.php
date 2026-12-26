<html>
<title>List of Intellectual Contributions</title>
<h1>List of Intellectual Contributions</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<form id="form1" name="form1" method="post" >
   <tr>
   <p> </p>
   <td><input type="submit" name="next" id="next" value="Show All Intellectual Contributions"></td>
   </tr>
</form>

<?php
if(isset($_POST['next']))
{
require_once('conn_common.php');
$sr_no=0;
echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
$ic_result = mysqli_query($conn_common,"SELECT emp_initials,ic_id,ic_type,ic_title,ic_citation_details,ic_co_authors,ic_publication_date,
                          ic_indexing,ic_publication_link 
                          FROM tbl_intellectual_contributions ORDER BY emp_initials ASC,ic_id ASC");
echo "<table border='2'>";
echo "<th>Sr.No.</th><th>Faculty</th><th>IC No.</th><th>IC type</th><th>Title</th><th>Citation details</th><th>Co authors</th><th>Publication date</th><th>Indexing</th><th>Link</th>";
while($ic_row=mysqli_fetch_array($ic_result,MYSQLI_NUM))
{
	echo "<tr>";
	$sr_no=$sr_no+1;
	$emp_initials=$ic_row[0];
      $name_result = mysqli_query($conn_common,"SELECT emp_name FROM tbl_employees WHERE emp_initials='$emp_initials'");
      $name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
    $emp_name=$name_row[0];
	$ic_id=$ic_row[1];
	$ic_type=$ic_row[2];
	$ic_title=$ic_row[3];
	$ic_citation_details=$ic_row[4];
	$ic_co_authors=$ic_row[5];
	$ic_publication_date=$ic_row[6];
	$ic_indexing=$ic_row[7];
	$ic_publication_link=$ic_row[8];
    echo "<td align='center'>".$sr_no."</td>";
    echo "<td align='left'>".$emp_name."</td>";
    echo "<td align='center'>".$ic_id."</td>";
    echo "<td align='center'>".$ic_type."</td>";
    echo "<td align='left'>".$ic_title."</td>";
    echo "<td align='left'>".$ic_citation_details."</td>";
    echo "<td align='left'>".$ic_co_authors."</td>";
    echo "<td align='center'>".$ic_publication_date."</td>";
    echo "<td align='center'>".$ic_indexing."</td>";
    echo "<td align='left'>".$ic_publication_link."</td>";
	echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>