<html>
<title>Members directory</title>
<h1>Members directory</h1>

<body>

<form action="" method="post" >
   <tr>
   <td> </td>
   <p> </p>
   <td><input type="text" name="valueToSearch"  size=50></td>
  <p> </p>
   <td><input type="submit" name="search" value="Search Member (leave blank to display all members)"></td>
   </tr>
</form>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
if(isset($_POST['search']))
{
$search_string= $_POST['valueToSearch'];
require_once('conn.php');
$query_string = ("SELECT * FROM tbl_members WHERE first_name LIKE '%$search_string%' OR second_name LIKE '%$search_string%'
                             OR third_name LIKE '%$search_string%' OR flat_no LIKE '%$search_string%' ORDER BY flat_no");
$result = mysqli_query($conn,$query_string);
echo "<table border='2'>";
echo "<th style='width:100px'>Flat No.</th><th>First name</th><th>Second name</th><th>Third name</th>
          <th>Associate Member</th><th>Nomination</th><th>Address</th><th>Contact No
          </th><th>Email</th><th>Flat type</th>
          <th>Carpet area</th><th>Index II No</th><th>Regn date</th>
          <th>Possession date</th><th>Share cert No.</th><th>Collected on</th><th>Parking type</th>
          <th>Parking No</th><th>Parking floor</th><th>Bldg if diff</th><th>Occupancy status</th>
          <th>Leasee name</th><th>Leased from</th><th>Leased to</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $flat_no =$row[0];
   $first_name=$row[1];
   $second_name=$row[2];
   $third_name=$row[3];
   $associate_member=$row[4];
   $nomination=$row[5];
   $address=$row[6];
   $contact_no=$row[7];
   $email=$row[8];
   $flat_type=$row[9];
   $saleble_area=$row[10];
   $carpet_area=$row[11];
   $index_2_no=$row[12];
   $regn_date=$row[13];
   $possession_date=$row[14];
   $share_cert_no=$row[15];
   $collected_on=$row[16];
   $parking_type=$row[17];
   $parking_no=$row[18];
   $parking_floor=$row[19];
   $bldg_if_diff=$row[20];
   $occupancy_status=$row[21];
   $leasee_name=$row[22];
   $leased_from=$row[23];
   $leased_to=$row[24];
   $remarks=$row[25];
   echo "<td align='center'>".$flat_no."</td>";
   echo "<td align='center'>".$first_name."</td>";   
   echo "<td align='center'>".$second_name."</td>";   
   echo "<td align='center'>".$third_name."</td>";   
   echo "<td align='center'>".$associate_member."</td>";   
   echo "<td align='center'>".$nomination."</td>";   
   echo "<td align='center'>".$address."</td>";   
   echo "<td align='center'>".$contact_no."</td>";   
   echo "<td align='center'>".$email."</td>";   
   echo "<td align='center'>".$flat_type."</td>";   
//   echo "<td align='center'>".$saleble_area."</td>";   
   echo "<td align='center'>".$carpet_area."</td>";   
   echo "<td align='center'>".$index_2_no."</td>";   
   echo "<td align='center'>".$regn_date."</td>";   
   echo "<td align='center'>".$possession_date."</td>";   
   echo "<td align='center'>".$share_cert_no."</td>";   
   echo "<td align='center'>".$collected_on."</td>";   
   echo "<td align='center'>".$parking_type."</td>";   
   echo "<td align='center'>".$parking_no."</td>";   
   echo "<td align='center'>".$parking_floor."</td>";   
   echo "<td align='center'>".$bldg_if_diff."</td>";   
   echo "<td align='center'>".$occupancy_status."</td>";   
   echo "<td align='center'>".$leasee_name."</td>";   
   echo "<td align='center'>".$leased_from."</td>";   
   echo "<td align='center'>".$leased_to."</td>";   
    echo "<td align='center'>".$remarks."</td>";   
   echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>
