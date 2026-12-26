<html>
<title>Companies list</title>
<h1>Companies list</h1>

<body>

<form action="" method="post" >
   <tr>
   <td> </td>
   <p> </p>
   <td>Company Name: <input type="text" name="search_company_name" id="search_company_name" size=50></td>
   <p> </p>
   <td>Industry Sector: <select name="search_sector" id="search_sector"> 
                                               <option value="">Select...</option>
                                              <option value="Finance">Finance</option>
                                              <option value="IT">IT</option>
                                              <option value="Manufacturing">Manufacturing</option>
                                              <option value="Insurance">Insurance</option>
                                              <option value="Healthcare">Healthcare</option>
                                              <option value="Telecom">Telecom</option>
                                              </select></td>
  <p> </p>
   <td>Contact Person: <input type="text" name="search_contact_person" id="search_contact_person" size=50></td>
  <p> </p>
   <td><input type="submit" name="search" value="Search companies (leave blank to display full list)"></td>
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
$search_company_name= $_POST['search_company_name'];
$search_sector= $_POST['search_sector'];
$search_contact_person= $_POST['search_contact_person'];
require_once('conn_common.php');
$query_string = ("SELECT company_name,company_location,company_sector,company_contact_person,company_contact_no,company_email_id,company_info FROM tbl_companies 
                            WHERE company_name LIKE '%$search_company_name%' AND company_sector LIKE '%$search_sector%' 
                            AND company_contact_person LIKE '%$search_contact_person%' ORDER BY company_name");
$result = mysqli_query($conn_common,$query_string);
$sr_no = 0;
echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th>Company</th><th>Location</th><th>Sector</th><th>Contact person</th><th>Contact No.</th><th>Email</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no + 1;
   $company_name=$row[0];
   $company_location=$row[1];
   $company_sector=$row[2];
   $company_contact_person=$row[3];
   $company_contact_no=$row[4];
   $company_email_id=$row[5];
   $company_info=$row[6];
   echo "<td align='center' style='width:40px'>".$sr_no."</td>";
   echo "<td align='left' style='width:300px'>".$company_name."</td>";   
   echo "<td align='left' style='width:100px'>".$company_location."</td>";   
   echo "<td align='left' style='width:100px'>".$company_sector."</td>";   
   echo "<td align='left' style='width:100px'>".$company_contact_person."</td>";   
   echo "<td align='left' style='width:100px'>".$company_contact_no."</td>";   
   echo "<td align='left' style='width:100px'>".$company_email_id."</td>";   
   echo "<td align='left' style='width:200px'>".$company_info."</td>";   
   echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>