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

<?PHP
session_start();
$emp_initials="";
$role = $_SESSION['role'];
$emp_initials=$_SESSION['un'];
?>

<form id="form1" name="form1" method="post" >
   <tr>
   <p> </p>
   <?php
   if ($role!=='director') {
	   ?>
   Faculty : <input type="text" name="emp_initials" id="emp_initials" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $emp_initials; ?>"> 
   <?php 
   } else { ?>  
   <td>Faculty : <select name="emp_initials" id="emp_initials">
              <option value="">Select Faculty ...</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT emp_initials,emp_name FROM tbl_employees ORDER BY emp_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  <?php } ?>   
   <p> </p>
   <td><input type="submit" name="next" id="next" value="Show Results"></td>
   </tr>
</form>

<?php
if(isset($_POST['next']))
{
$emp_initials=$_POST['emp_initials'];
require_once('conn_common.php');
$name_result = mysqli_query($conn_common,"SELECT emp_name FROM tbl_employees WHERE emp_initials='$emp_initials'");
$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
$emp_name=$name_row[0];
$sr_no=0;
echo " -----------------------------------------------------------------------------------------------------------------------"."</br>";
echo "         "."</br>";
echo "         "."</br>";
echo "Faculty initials:&nbsp".$emp_initials."</br>";
echo "Name &nbsp&nbsp&nbsp&nbsp:&nbsp".$emp_name."</br>";
echo "         "."</br>";
$ic_result = mysqli_query($conn_common,"SELECT ic_id,ic_type,ic_title,ic_citation_details,ic_co_authors,ic_publication_date,
                          ic_indexing,ic_publication_link 
                          FROM tbl_intellectual_contributions WHERE emp_initials='$emp_initials' ORDER BY ic_publication_date DESC");
echo "<table border='2'>";
echo "<th>Sr.No.</th><th>IC type</th><th>Title</th><th>Citation details</th><th>Co authors</th><th>Publication date</th><th>Indexing</th><th>Link</th>";
while($ic_row=mysqli_fetch_array($ic_result,MYSQLI_NUM))
{
	echo "<tr>";
    $sr_no=$sr_no+1;
	$ic_id=$ic_row[0];
	$ic_type=$ic_row[1];
	$ic_title=$ic_row[2];
	$ic_citation_details=$ic_row[3];
	$ic_co_authors=$ic_row[4];
	$ic_publication_date=$ic_row[5];
	$ic_indexing=$ic_row[6];
	$ic_publication_link=$ic_row[7];
    echo "<td align='center'>".$sr_no."</td>";
#    echo "<td align='center'>".$ic_id."</td>";
    echo "<td align='center'>".$ic_type."</td>";
    echo "<td align='center'>".$ic_title."</td>";
    echo "<td align='center'>".$ic_citation_details."</td>";
    echo "<td align='center'>".$ic_co_authors."</td>";
    echo "<td align='center'>".$ic_publication_date."</td>";
    echo "<td align='center'>".$ic_indexing."</td>";
    echo "<td align='center' style='width:150px'>".$ic_publication_link."</td>";
	echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>
