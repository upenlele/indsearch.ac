<!DOCTYPE html>
<html>
<title>Add/Update Students Placement Status</title>
<h1>Add/Update Students Placement Status</h1>
<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>
<script type="text/javascript">
function validateForm()
{ var prn_no=document.form1.prn_no.value;
  if(prn_no=="")
  { document.getElementById("errorMessage").innerHTML="Please enter PRN No.";return false;	}
}

function change_job_profile()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getJobProfile.php?company_id="+document.getElementById("company_id").value+
	              "&budget_year="+document.getElementById("budget_year").value,false,false);
	xmlhttp.send(null);
	document.getElementById("job_name").innerHTML=xmlhttp.responseText;
}

function change_job_description()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getJobDescription.php?company_id="+document.getElementById("company_id").value+
	            "&job_name="+document.getElementById("job_name").value,false,false);
	xmlhttp.send(null);
	document.getElementById("job_description").innerHTML=xmlhttp.responseText;
}


</script>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

<?PHP 
session_start();
	// Check if user is inactive for more than 15 minutes. In that case log him out.
	if(isset($_SESSION["name"])){
		if((time()-$_SESSION['last_login_timestamp'])>900){
			header("location:user_logout.php");
		} else{
			$_SESSION['last_login_timestamp']=time();
		}
	}else{
		header("location:user_logout.php");
	}

$prn_no= "";
$role= $_SESSION['role'];
if ($role=='student') {
	$prn_no= $_SESSION['un'];
}
if($_REQUEST['action']=='update')
{
        global $prn_no;
		global $company_id;
		global $job_name;
		global $placement_status;
		global $budget_year;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_students_placements.php?prn_no=<?PHP echo $_REQUEST['prn_no']; ?>" onSubmit="return validateForm();">
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $_REQUEST['prn_no']; ?>" >
  </p>
  <p>
  Company &nbsp&nbsp&nbsp&nbsp: <input type="number" name="company_id" id="company_id" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['company_id']; ?>" >
  </p>
  <p>
  Job profile&nbsp&nbsp&nbsp&nbsp: <input type="job_name" name="job_name" id="job_name" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['job_name']; ?>" >
  </p>
  <p>
  Placement year &nbsp&nbsp&nbsp&nbsp: <input type="text" name="budget_year" id="budget_year" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['budget_year']; ?>" >
  </p>

  <p>
   <td>Placement Status: <select name="placement_status" id="placement_status"> 
                                              <option value="Applied">Applied</option>
                                              <option value="Short listed">Short listed by Company</option>
                                              <option value="Attended GD-PI">Attended GD-PI</option>
                                              <option value="Selected">Selected</option>
                                              <option value="Rejected">Rejected</option>
                                              <option value="Kept on Hold">Kept on Hold by Company</option>
                                              <option value="Absent from GD-PI">Did not appear for GD-PI</option>
                                              <option value="Opted Out">Opted Out</option>
                                              </select></td>
  </p>
  <?php
  if ($role!=='student')
  {
  ?>
  <p class="formfield">
  <label for="ann_descr">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" ><?PHP echo $_REQUEST['remarks']; ?></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <?php 
    } 
	else 
	{ ?>
		 <input type="hidden" name="remarks" id="remarks" value=<?PHP echo $_REQUEST['remarks']; ?>>
	<?php 	}?>
  <p>
    <input type="submit" name="submit" id="submit" value="Update" >
  </p>
</form>

<?PHP
}
else 
if($_REQUEST['action']=='delete')
{
        global $prn_no;
		global $company_id;
		global $job_name;
		global $placement_status;
		global $budget_year;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_students_placements.php?prn_no=<?PHP echo $_REQUEST['prn_no']; ?>" onSubmit="return validateForm();">
  <p>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" style="background-color:#C0C0C0;" readonly="readonly" size=4 value="<?PHP echo $_REQUEST['prn_no']; ?>" >
  </p>
  <p>
  Company &nbsp&nbsp&nbsp&nbsp: <input type="number" name="company_id" id="company_id" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['company_id']; ?>" >
  </p>
  <p>
  Job profile&nbsp&nbsp&nbsp&nbsp: <input type="job_name" name="job_name" id="job_name" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['job_name']; ?>" >
  </p>
  <p>
  Placement year &nbsp&nbsp&nbsp&nbsp: <input type="text" name="budget_year" id="budget_year" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['budget_year']; ?>" >
  </p>
  <p>
  Placement Status &nbsp&nbsp&nbsp&nbsp: <input type="text" name="placement_status" id="placement_status" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['placement_status']; ?>" >
  </p>
  <?php
  if ($role!=='student')
  {
  ?>
  <p class="formfield">
  <label for="ann_descr">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $_REQUEST['remarks']; ?></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <?php } ?>
  <p>
    <input type="submit" name="submit" id="submit" value="Delete" >
  </p>
</form>
<?PHP
}
else
{
        global $prn_no;
		global $company_id;
		global $job_name;
		global $placement_status;
		global $budget_year;
		$placement_status='Applied';
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_students_placements.php" onSubmit="return validateForm();">
  <p>
  <?php
  if ($role=='student') { ?>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=10 style="background-color:#C0C0C0;" readonly="readonly" value=<?php echo $prn_no ?>>
  <?php 
  } else { ?>  
  <td>Student : <select name="prn_no" id="prn_no">
              <option value="">Select Student PRN...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students WHERE student_status='Registered' ORDER BY student_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  <?php } ?>
  </p>
  <p>
  <td>Company : <select name="company_id" id="company_id" onchange="change_job_profile()">
              <option value="">Select Company...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT company_id,company_name FROM tbl_companies ORDER BY company_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  </p>

    <p>
   <td>Job Profile : 
   <select id="job_name" name="job_name" onchange="change_job_description()" >
   <option>Select</option>
   </select>
   </td>
    </p>

    <p class="formfield">
   <td>Job Description :
   <textarea name="job_description" id="job_description" rows="8" cols="50" style="background-color:#C0C0C0;" readonly="readonly" ></textarea> 
   </td>
    </p>
	<style>
	   p.formfield * { vertical-align: top; }
	</style>

  <p>
   <td>Placement Year: <select name="budget_year" id="budget_year"> 
                                               <option value="2018-2019">2018-2019</option>
                                              <option value="2019-2020">2019-2020</option>
                                              <option value="2020-2021" selected>2020-2021</option> 
                                              <option value="2021-2022">2021-2022</option> 
                                              <option value="2022-2023">2022-2023</option> 
                                              </select></td>
  </p>
  <?php
  if ($role!=='student')
  {
  ?>
  <p class="formfield">
  <label for="ann_descr">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" ></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
  <?php 
  } else {  ?>
  <input type="hidden" name="remarks" id="remarks" value="">  
  <?php } ?>
  
  <input type="hidden" name="placement_status" id="placement_status" value="Applied">  
  
    <input type="submit" name="submit" id="submit" value="Submit" >
  </p>
</form>

<?PHP
}
?>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$prn_no = $_POST['prn_no'];
$company_id = $_POST['company_id'];
$job_name = $_POST['job_name'];
$budget_year = $_POST['budget_year'];
  if ($placement_status!=='Applied') {
      $placement_status = $_POST['placement_status'];
  }
  if ($role!=='student') {
     $remarks = $_POST['remarks'];
  }
}
if ($role=='student')
{
   $result = mysqli_query($conn,"SELECT * FROM tbl_students_placements WHERE prn_no='$prn_no' ORDER BY prn_no ASC, company_id ASC, job_name ASC");
} else {
   $result = mysqli_query($conn,"SELECT * FROM tbl_students_placements ORDER BY prn_no ASC, company_id ASC, job_name ASC");
}
echo "<table border='2'>";
echo "<th style='width:10px'>PRN No.</th><th>Student Name</th><th>Company</th><th>Job profile</th>
          <th>Budget Year</th><th>Placement Status</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $prn_no =$row[0];
   $company_id=$row[1];
   $job_name=$row[2];
   $budget_year =$row[3];
   $placement_status =$row[4];
   $remarks =$row[5];

   $student_query=mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
   $student_row=mysqli_fetch_array($student_query,MYSQLI_NUM);
   $student_name=$student_row[0];

   $company_query=mysqli_query($conn,"SELECT company_name FROM tbl_companies WHERE company_id='$company_id'");
   $company_row=mysqli_fetch_array($company_query,MYSQLI_NUM);
   $company_name=$company_row[0];
   
   echo "<td align='center' style='width:60px'>".$prn_no."</td>";
   echo "<td align='center' style='width:100px'>".$student_name."</td>";
   echo "<td align='left' style='width:200px'>".$company_name."</td>";  
   echo "<td align='center' style='width:70px'>".$job_name."</td>";
   echo "<td align='center' style='width:80px'>".$budget_year."</td>";
   echo "<td align='center' style='width:70px'>".$placement_status."</td>";
   echo "<td align='left' style='width:300px'>".$remarks."</td>";
   
   if($role!=='student') {
   echo "<td style='width:15px'><a href='manage_students_placements.php?prn_no=$prn_no&action=update&company_id=$company_id&job_name=$job_name
							 &budget_year=$budget_year&placement_status=$placement_status&remarks=$remarks'>update</a></td>";

   echo "<td style='width:15px'><a href='manage_students_placements.php?prn_no=$prn_no&action=delete&company_id=$company_id&job_name=$job_name
							 &budget_year=$budget_year&placement_status=$placement_status&remarks=$remarks'>delete</a></td>";
	}
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>