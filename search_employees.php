<html>
<title>Telephone directory</title>
<h1>Telephone directory</h1>

<body>

<form action="" method="post" >
   <tr>
   <p> 
   <input type="text" name="valueToSearch"  size=50>
  </p>
   <p> 
   Status :<select name="emp_status" id="emp_status" >
               <option value="">Select..</option>
			   <option value="Active">Active</option>
			   </select>
  </p>
   <p>
   <input type="submit" name="search" value="Search Employee (leave blank to display full list)">
   </p>
   </tr>
</form>

<form id="form2" name="form2" method="post" action="employee_menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Employee Menu"></td>
   </tr>
</form>

<?php
if(isset($_POST['search']))
{
$search_string= $_POST['valueToSearch'];
$emp_status= $_POST['emp_status'];
require_once('conn_common.php');
$query_string = ("SELECT emp_initials,emp_type,emp_title,emp_name,contact_numbers,email,emp_status,attachment 
                 FROM tbl_employees WHERE emp_name LIKE '%$search_string%' AND emp_status LIKE '%$emp_status%' ORDER BY emp_initials");
$result = mysqli_query($conn_common,$query_string);
echo "<table border='2'>";
echo "<th>Emp.Initials</th><th>Emp.Type</th><th>Title</th><th>Employee Name</th><th>Contact numbers</th><th>Email</th><th>Status</th><th>Documents</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $emp_initials=$row[0];
   $emp_type=$row[1];
   $emp_title=$row[2];
   $emp_name=$row[3];
   $contact_numbers=$row[4];
   $email=$row[5];
   $emp_status=$row[6];
   $attachment=$row[7];
   $file_link_address = "data/faculty/".$attachment;
   echo "<td align='center' style='width:50px'>".$emp_initials."</td>";
   echo "<td align='center' style='width:50px'>".$emp_type."</td>";
   echo "<td align='center' style='width:50px'>".$emp_title."</td>";
   echo "<td align='left' style='width:200px'>".$emp_name."</td>";   
   echo "<td align='left' style='width:200px'>".$contact_numbers."</td>";   
   echo "<td align='left' style='width:200px'>".$email."</td>";   
   echo "<td align='left' style='width:200px'>".$emp_status."</td>";   
   if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>Download file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }
   echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>