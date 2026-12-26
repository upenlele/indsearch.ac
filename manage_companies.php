<!DOCTYPE html>
<html>
<title>Update Companies</title>
<h1>Update Companies</h1>

<script type="text/javascript">
function validateForm()
{ var company_id=document.form1.company_id.value;
  if(company_id=="")
  { document.getElementById("errorMessage").innerHTML="Please enter Company id";return false;	}
}
</script>

<body>
<form id="form3" name="form3" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>


<?PHP 
session_start();
if($_REQUEST['action']=='update')
{
        global $company_id;
		global $company_name;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_company.php?company_id=<?PHP echo $_REQUEST['company_id']; ?>"" onSubmit="return validateForm();">
  <p>
  Company ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_id" id="company_id" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $_REQUEST['company_id']; ?>" >
  </p>
  <p>
  Company name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_name" id="company_name" size=100 value="<?PHP echo $_REQUEST['company_name']; ?>" >
  </p>
  <p>
  Company Sector&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_sector" id="company_sector" size=50 value="<?PHP echo $_REQUEST['company_sector']; ?>" >
  </p>
  <p>
  Company Location&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_location" id="company_location" size=50 value="<?PHP echo $_REQUEST['company_location']; ?>" >
  </p>
  <p class="formfield">
  <label for="company_address">Address&nbsp:</label>
  <textarea name="company_address" id="company_address" rows="8" cols="50" ><?PHP echo $_REQUEST['company_address']; ?></textarea>
  </p> 
 <p>
  Contact Person&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_contact_person" id="company_contact_person" size=100 value="<?PHP echo $_REQUEST['company_contact_person']; ?>" >
  </p>
  <p>
  Mobile Numbers&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_contact_no" id="company_contact_no" size=50 value="<?PHP echo $_REQUEST['company_contact_no']; ?>" >
  </p>
  <p>
  Email&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_email_id" id="company_email_id" size=100 value="<?PHP echo $_REQUEST['company_email_id']; ?>" >
  </p>
  <p>
  Website&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_website" id="company_website" size=100 value="<?PHP echo $_REQUEST['company_website']; ?>" >
  </p>
  <p>
  Engagement date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="company_engagement_date" id="company_engagement_date" value="<?PHP echo $_REQUEST['company_engagement_date']; ?>" >
  </p>
  <p class="formfield">
  <label for="company_info">Any other information&nbsp:</label>
  <textarea name="company_info" id="company_info" rows="8" cols="50" ><?PHP echo $_REQUEST['company_info']; ?></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
    <input type="submit" name="submit" id="submit" value="Update" >
  </p>
</form>

<?PHP
}
else 
if($_REQUEST['action']=='delete')
{
        global $company_id;
		global $company_name;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_company.php?company_id=<?PHP echo $_REQUEST['company_id']; ?>"" onSubmit="return validateForm();">
  <p>
  Company ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_id" id="company_id" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $_REQUEST['company_id']; ?>" >
  </p>
  <p>
  Company name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_name" id="company_name" size=100 value="<?PHP echo $_REQUEST['company_name']; ?>" >
  </p>
  <p>
  Company Sector&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_sector" id="company_sector" size=50 value="<?PHP echo $_REQUEST['company_sector']; ?>" >
  </p>
  <p>
  Company Location&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_location" id="company_location" size=50 value="<?PHP echo $_REQUEST['company_location']; ?>" >
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Delete" >
  </p>
</form>
<?PHP
}
else
{
    require_once('conn_common.php');
	$next_company_id = 1;
	$last_record = mysqli_query($conn_common,"SELECT MAX(company_id) FROM tbl_companies");
	$last_row = mysqli_fetch_array($last_record,MYSQLI_NUM);
	$next_company_id = $last_row[0] + 1;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_company.php" onSubmit="return validateForm();">
  <p>
  Company ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_id" id="company_id" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $next_company_id; ?>" >
  </p>
  <p>
  Company name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_name" id="company_name" size=100 >
  </p>
  <p>
  Company Sector&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_sector" id="company_sector" size=50 >
  </p>
  <p>
  Company Location&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_location" id="company_location" size=50 >
  </p>
  <p class="formfield">
  <label for="company_address">Address&nbsp:</label>
  <textarea name="company_address" id="company_address" rows="8" cols="50" ></textarea>
  </p> 
 <p>
  Contact Person&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_contact_person" id="company_contact_person" size=100 >
  </p>
  <p>
  Mobile Numbers&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_contact_no" id="company_contact_no" size=50  >
  </p>
  <p>
  Email&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_email_id" id="company_email_id" size=100 >
  </p>
  <p>
  Website&nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_website" id="company_website" size=100 >
  </p>
  <p>
  Engagement date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="company_engagement_date" id="company_engagement_date" value="2019-01-01">
  </p>
  <p class="formfield">
  <label for="company_info">Any other information&nbsp:</label>
  <textarea name="company_info" id="company_info" rows="8" cols="50" ></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
  </p>
</form>

<?PHP } ?>

<?php
require_once('conn_common.php');
if(isset($_POST['submit']))
{
$company_id = $_POST['company_id'];
$company_name = $_POST['company_name'];
$company_sector = $_POST['company_sector'];
$company_location = $_POST['company_location'];
$company_address = $_POST['company_address'];
$company_contact_person = $_POST['company_contact_person'];
$company_contact_no = $_POST['company_contact_no'];
$company_email_id = $_POST['company_email_id'];
$company_website = $_POST['company_website'];
$company_engagement_date = $_POST['company_engagement_date'];
$company_info = $_POST['company_info'];
   if ($company_engagement_date=="") {
	$company_engagement_date="2019-01-01";
    }
}
$result = mysqli_query($conn_common,"SELECT * FROM tbl_companies ORDER BY company_name ASC");
echo "<table border='2'>";
echo "<th style='width:10px'>Comp.ID</th><th>Name</th><th>Sector</th><th>Address</th><th>Location</th><th>Contact Person</th>
           <th>Contact No.</th><th>Email</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $company_id =$row[0];
   $company_name=$row[1];
   $company_sector = $row[2];
   $company_location = $row[3];
   $company_address = $row[4];
   $company_contact_person = $row[5];
   $company_contact_no = $row[6];
   $company_email_id = $row[7];
   $company_website = $row[8];
   $company_engagement_date = $row[9];
   $company_info = $row[10];
   echo "<td align='center'>".$company_id."</td>";
   echo "<td align='left'>".$company_name."</td>";
   echo "<td align='center'>".$company_sector."</td>";
   echo "<td align='left'>".$company_address."</td>";
   echo "<td align='center'>".$company_location."</td>";
   echo "<td align='left'>".$company_contact_person."</td>";
   echo "<td align='left'>".$company_contact_no."</td>";
   echo "<td align='left'>".$company_email_id."</td>";
   echo "<td align='left'>".$company_info."</td>";
   echo "<td style='width:15px'><a href='manage_companies.php?company_id=$company_id&action=update&company_name=$company_name
                             &company_sector=$company_sector&company_location=$company_location&company_address=$company_address
							 &company_contact_person=$company_contact_person&company_contact_no=$company_contact_no
							 &company_email_id=$company_email_id&company_website=$company_website
							 &company_engagement_date=$company_engagement_date&company_info=$company_info'>update</a></td>";
   echo "<td style='width:15px'><a href='manage_companies.php?company_id=$company_id&action=delete&company_name=$company_name
                             &company_sector=$company_sector&company_location=$company_location&company_address=$company_address
							 &company_contact_person=$company_contact_person&company_contact_no=$company_contact_no
							 &company_email_id=$company_email_id&company_website=$company_website
							 &company_engagement_date=$company_engagement_date&company_info=$company_info'>Delete</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>