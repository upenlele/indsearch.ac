<!DOCTYPE html>
<html>
<title>Add/Update Vendors</title>
<h1>Add/Update Vendors</h1>

<script type="text/javascript">
function validateForm()
{ var vendor_id=document.form1.vendor_id.value;
  if(ann_id=="")
  { document.getElementById("errorMessage").innerHTML="Please enter Vendor id";return false;	}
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
        global $vendor_id;
		global $vendor_name;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_vendor.php?vendor_id=<?PHP echo $_REQUEST['vendor_id']; ?>"" onSubmit="return validateForm();">
  <p>
  Vendor ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_id" id="vendor_id" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $_REQUEST['vendor_id']; ?>" >
  </p>
  <p>
  Vendor Name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_name" id="vendor_name" size=50 value="<?PHP echo $_REQUEST['vendor_name']; ?>" >
  </p>
  <p>
  Vendor type&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_type" id="vendor_type" size=50 value="<?PHP echo $_REQUEST['vendor_type']; ?>" >
  </p>
  <p class="formfield">
  <label for="vendor_services">Services provided&nbsp:</label>
  <textarea name="vendor_services" id="vendor_services" rows="8" cols="50" ><?PHP echo $_REQUEST['vendor_services']; ?></textarea>
  </p> 
  <p>
  Contract No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="contract_id" id="contract_id" size=20 value="<?PHP echo $_REQUEST['contract_id']; ?>" >
  </p>
  <p>
  Contract start date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="contract_from" id="contract_from" value="<?PHP echo $_REQUEST['contract_from']; ?>" >
  </p>
  <p>
  Contract end date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="contract_to" id="contract_to" value="<?PHP echo $_REQUEST['contract_to']; ?>" >
  </p>
  <p class="formfield">
  <label for="vendor_address">Vendor Address&nbsp:</label>
  <textarea name="vendor_address" id="vendor_address" rows="8" cols="50" ><?PHP echo $_REQUEST['vendor_address']; ?></textarea>
  </p> 
  <p>
  Contact Numbers&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_contact_no" id="vendor_contact_no" size=50 value="<?PHP echo $_REQUEST['vendor_contact_no']; ?>" >
  </p>
  <p>
  Email ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_email" id="vendor_email" size=100 value="<?PHP echo $_REQUEST['vendor_email']; ?>" >
  </p>
   <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" ><?PHP echo $_REQUEST['remarks']; ?></textarea>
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
        global $vendor_id;
		global $vendor_name;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_vendor.php?vendor_id=<?PHP echo $_REQUEST['vendor_id']; ?>"" onSubmit="return validateForm();">
  <p>
  Vendor ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_id" id="vendor_id" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $_REQUEST['vendor_id']; ?>" >
  </p>
  <p>
  Vendor Name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_name" id="vendor_name" style="background-color:#C0C0C0;" readonly="readonly" size=50 value="<?PHP echo $_REQUEST['vendor_name']; ?>" >
  </p>
  <p>
  Vendor type&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_type" id="vendor_type" style="background-color:#C0C0C0;" readonly="readonly" size=50 value="<?PHP echo $_REQUEST['vendor_type']; ?>" >
  </p>
  <p class="formfield">
  <label for="vendor_services">Services provided&nbsp:</label>
  <textarea name="vendor_services" id="vendor_services" rows="8" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $_REQUEST['vendor_services']; ?></textarea>
  </p> 
  <p>
  Contract No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="contract_id" id="contract_id" style="background-color:#C0C0C0;" readonly="readonly" size=20 value="<?PHP echo $_REQUEST['contract_id']; ?>" >
  </p>
  <p>
  Contract start date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="contract_from" id="contract_from" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['contract_from']; ?>" >
  </p>
  <p>
  Contract end date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="contract_to" id="contract_to" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['contract_to']; ?>" >
  </p>
  <p class="formfield">
  <label for="vendor_address">Vendor Address&nbsp:</label>
  <textarea name="vendor_address" id="vendor_address" rows="8" cols="50"style="background-color:#C0C0C0;" readonly="readonly" ><?PHP echo $_REQUEST['vendor_address']; ?></textarea>
  </p> 
  <p>
  Contact Numbers&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_contact_no" id="vendor_contact_no" style="background-color:#C0C0C0;" readonly="readonly" size=50 value="<?PHP echo $_REQUEST['vendor_contact_no']; ?>" >
  </p>
  <p>
  Email ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_email" id="vendor_email" style="background-color:#C0C0C0;" readonly="readonly" size=100 value="<?PHP echo $_REQUEST['vendor_email']; ?>" >
  </p>
   <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $_REQUEST['remarks']; ?></textarea>
  </p> 
  
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  
  <p>
    <input type="submit" name="submit" id="submit" value="Delete" >
  </p>
</form>
<?PHP
}
else
{
    require_once('conn_common.php');
	$next_vendor_id = 1;
	$last_record = mysqli_query($conn_common,"SELECT MAX(vendor_id) FROM tbl_vendors");
	$last_row = mysqli_fetch_array($last_record,MYSQLI_NUM);
	$next_vendor_id = $last_row[0] + 1;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_vendor.php" onSubmit="return validateForm();">
  <p>
  Vendor ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_id" id="vendor_id" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $next_vendor_id; ?>" >
  </p>
  <p>
  Vendor Name&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_name" id="vendor_name" size=50 >
  </p>
  <p>
  <td>Vendor type&nbsp&nbsp&nbsp&nbsp: <select name="vendor_type" id="vendor_type" >
                                    <option value="Book Supplier">Book Supplier</option>
                                    <option value="Cleaning Services">Cleaning Services</option>
                                    <option value="Computer Hardware Supplier">Computer Hardware Supply</option>
                                    <option value="Electronic Services">Electronic Services</option>
                                    <option value="ELectrician">Electrician</option>
                                    <option value="Food Services">Food Services</option>
                                    <option value="Furniture Supplier">Furniture Supplier</option>
                                    <option value="Gardener">Gardener</option>
                                    <option value="Internet Service Provider">Internet Service Provider</option>
                                    <option value="IT Consultant">IT Consultant</option>
                                    <option value="Pest Control Services">Pest Control Services</option>
                                    <option value="Plumber">Plumber</option>
                                    <option value="Stationery Supplier">Stationery Supplier</option>
                                    <option value="Transport Services">Transport Services</option>
                                    <option value="UPS Maintenance Services">UPS Maintenance Services</option>
                                    <option value="Others">Others</option>
                            </select></td>
  </p>
  <p class="formfield">
  <label for="vendor_services">Services provided&nbsp:</label>
  <textarea name="vendor_services" id="vendor_services" rows="8" cols="50" ></textarea>
  </p> 
  <p>
  Contract No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="contract_id" id="contract_id" size=20 >
  </p>
  <p>
  Contract start date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="contract_from" id="contract_from" value="2001-12-31" >
  </p>
  <p>
  Contract end date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="contract_to" id="contract_to" value="2001-12-31" >
  </p>
  <p class="formfield">
  <label for="vendor_address">Vendor Address&nbsp:</label>
  <textarea name="vendor_address" id="vendor_address" rows="8" cols="50" ></textarea>
  </p> 
  <p>
  Contact Numbers&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_contact_no" id="vendor_contact_no" size=50 >
  </p>
  <p>
  Email ID&nbsp&nbsp&nbsp&nbsp: <input type="text" name="vendor_email" id="vendor_email" size=100 >
  </p>
   <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" ></textarea>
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
$vendor_id = $_POST['vendor_id'];
$vendor_name = $_POST['vendor_name'];
$vendor_type = $_POST['vendor_type'];
$vendor_services = $_POST['vendor_services'];
$contract_id = $_POST['contract_id'];
$contract_from = $_POST['contract_from'];
$contract_to = $_POST['contract_to'];
$vendor_address = $_POST['vendor_address'];
$vendor_contact_no = $_POST['vendor_contact_no'];
$vendor_email = $_POST['vendor_email'];
$remarks = $_POST['remarks'];
}
$sr_no = 0;
$result = mysqli_query($conn_common,"SELECT * FROM tbl_vendors ORDER BY vendor_name ASC");
echo "<table border='2'>";
echo "<th style='width:10px'>Sr.No.</th><th>Vendor Name</th><th>Services provided</th><th>Address</th><th>Contact No.</th><th>Email</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no+1;
   $vendor_id =$row[0];
   $vendor_name=$row[1];
   $vendor_type=$row[2];
   $vendor_services = $row[3];
   $contract_id =$row[4];
   $contract_from =$row[5];
   $contract_to =$row[6];
   $vendor_address =$row[7];
   $vendor_contact_no =$row[8];
   $vendor_email =$row[9];
   $remarks =$row[10];
   echo "<td align='center'>".$sr_no."</td>";
   echo "<td align='left'>".$vendor_name."</td>";
   echo "<td align='left'>".$vendor_services."</td>";
   echo "<td align='left'>".$vendor_address."</td>";
   echo "<td align='left'>".$vendor_contact_no."</td>";
   echo "<td align='left'>".$vendor_email."</td>";
   echo "<td style='width:15px'><a href='manage_vendors.php?vendor_id=$vendor_id&action=update&vendor_name=$vendor_name
                             &vendor_type=$vendor_type&vendor_services=$vendor_services&contract_id=$contract_id
							 &contract_from=$contract_from&contract_to=$contract_to&vendor_address=$vendor_address
							 &vendor_contact_no=$vendor_contact_no&vendor_email=$vendor_email&remarks=$remarks'>Update</a></td>";
   echo "<td style='width:15px'><a href='manage_vendors.php?vendor_id=$vendor_id&action=delete&vendor_name=$vendor_name
                             &vendor_type=$vendor_type&vendor_services=$vendor_services&contract_id=$contract_id
							 &contract_from=$contract_from&contract_to=$contract_to&vendor_address=$vendor_address
							 &vendor_contact_no=$vendor_contact_no&vendor_email=$vendor_email&remarks=$remarks'>Delete</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>