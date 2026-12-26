<html>
<title>List of Vendors and Consultants</title>
<h1>List of Vendors and Consultants</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
require_once('conn_common.php');
$query_string = "SELECT vendor_name,vendor_services,contract_id,contract_from,contract_to,vendor_contact_no,
                vendor_email FROM tbl_vendors ORDER BY vendor_name ASC";
$result = mysqli_query($conn_common,$query_string);
$sr_no=0;
echo "<table border='2'>";
echo "<th style='width:20px'>Sr.No.</th><th>Vendor Name</th><th>Services Offered</th><th>Contract No.</th><th>From date</th>
      <th>To date</th><th>Tel.No.</th><th>Email</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no+1;
   $vendor_name=$row[0];
   $vendor_services=$row[1];
   $contract_id=$row[2];
   $contract_from=date("d-M-Y",strtotime($row[3]));
   $contract_to=date("d-M-Y",strtotime($row[4]));
   $vendor_contact_no=$row[5];
   $vendor_email=$row[6];
   echo "<td align='center'>".$sr_no."</td>";
   echo "<td align='left' style='width:150px'>".$vendor_name."</td>";   
   echo "<td align='left' style='width:250px'>".$vendor_services."</td>";
   echo "<td align='center'>".$contract_id."</td>";
   echo "<td align='center' style='width:100px'>".$contract_from."</td>";
   echo "<td align='center' style='width:100px'>".$contract_to."</td>";
   echo "<td align='left' style='width:150px'>".$vendor_contact_no."</td>";
   echo "<td align='left' style='width:250px'>".$vendor_email."</td>";
   echo "</tr>";
  }
echo "</table>";
?>

</body>
</html>