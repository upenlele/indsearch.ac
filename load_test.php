<html>
<title>Load Test</title>
<h1>Load Test</h1>

<?php

$conn = mysqli_connect("localhost", "indsearch", "Bavdhan@2024");
mysqli_select_db($conn, "indsearch");
 

echo "***************************"."<BR>";
echo "List of Vendors";
$query_string = "SELECT vendor_id,vendor_name,vendor_type,vendor_services FROM tbl_vendors ORDER BY vendor_id ASC";
$result = mysqli_query($conn,$query_string);
echo "<table border='2'>";
echo "<th>ID</th><th>Vendor Name</th><th>Type</th><th>Services</th>";

while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $vendor_id=$row[0];
   $vendor_name=$row[1];
   $vendor_type=$row[2];
   $vendor_services=$row[3];
   echo "<td align='center' style='width:20px'>".$vendor_id."</td>";
   echo "<td align='left' style='width:320px'>".$vendor_name."</td>";
   echo "<td align='left' style='width:170px'>".$vendor_type."</td>";
   echo "<td align='left' style='width:170px'>".$vendor_services."</td>";
   echo "</tr>";
  }
echo "</table>";

// Close SQL connection
mysqli_close($conn);

?>

</body>
</html>
