<!DOCTYPE html>
<html>
<title>Add/Update Jobs Offered by Companies</title>
<h1>Add/Update Jobs Offered by Companies</h1>

<script type="text/javascript">
function validateForm()
{ var company_id=document.form1.company_id.value;
  if(company_id=="")
  { document.getElementById("errorMessage").innerHTML="Please enter Company id";return false;	}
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
    global $company_id;
	global $job_name;
	global $budget_year;
if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_jobs_offered.php?" onSubmit="return validateForm();">
  <p>
   Placement Year: <input type="text" name="budget_year" id="budget_year" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['budget_year']; ?>" >
  </p>
  <p>
  Company &nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_id" id="company_id" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['company_id']; ?>" >
  </p>
  <p>
  Job profile&nbsp&nbsp&nbsp&nbsp: <input type="job_name" name="job_name" id="job_name" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['job_name']; ?>" >
  </p>
  <p>
  Job Category: <input type="text" name="job_category" id="job_category" value="<?PHP echo $_REQUEST['job_category']; ?>"> 
  </p>
  <p class="formfield">
  <label for="job_description">Job description&nbsp:</label>
  <textarea name="job_description" id="job_description" rows="8" cols="50" ><?PHP echo $_REQUEST['job_description']; ?></textarea>
  </p> 
  <p>
  No. of Vacancies&nbsp&nbsp&nbsp&nbsp: <input type="number" name="no_of_vacancies" id="no_of_vacancies" Size=4 value="<?PHP echo $_REQUEST['no_of_vacancies']; ?>">
  </p>
  <p>
  Start date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="job_start_date" id="job_start_date" value="<?PHP echo $_REQUEST['job_start_date']; ?>" >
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
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_jobs_offered.php?" onSubmit="return validateForm();">
  <p>
   Placement Year: <input type="text" name="budget_year" id="budget_year" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['budget_year']; ?>" >
  </p>
  <p>
  Company &nbsp&nbsp&nbsp&nbsp: <input type="text" name="company_id" id="company_id" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['company_id']; ?>" >
  </p>
  <p>
  Job profile&nbsp&nbsp&nbsp&nbsp: <input type="job_name" name="job_name" id="job_name" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['job_name']; ?>" >
  </p>
  <p>
  Job Category: <input type="text" name="job_category" id="job_category" value="<?PHP echo $_REQUEST['job_category']; ?>"> 
  </p>
  <p class="formfield">
  <label for="job_description">Job description&nbsp:</label>
  <textarea name="job_description" id="job_description" rows="8" cols="50" ><?PHP echo $_REQUEST['job_description']; ?></textarea>
  </p> 
  <p>
  No. of Vacancies&nbsp&nbsp&nbsp&nbsp: <input type="number" name="no_of_vacancies" id="no_of_vacancies" Size=4 value="<?PHP echo $_REQUEST['no_of_vacancies']; ?>">
  </p>
  <p>
  Start date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="job_start_date" id="job_start_date" value="<?PHP echo $_REQUEST['job_start_date']; ?>" >
  </p>
  <p class="formfield">
  <label for="remarks">Remarks&nbsp:</label>
  <textarea name="remarks" id="remarks" rows="8" cols="50" ><?PHP echo $_REQUEST['remarks']; ?></textarea>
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
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_jobs_offered.php?" onSubmit="return validateForm();">
  <p>
   <td>Placement Year: <select name="budget_year" id="budget_year"> 
                                              <option value="2018-2019">2018-2019</option>
                                              <option value="2019-2020">2019-2020</option>
                                              <option value="2020-2021" selected>2020-2021</option>
                                              <option value="2021-2022">2021-2022</option>
                                              <option value="2022-2023">2022-2023</option>
                                              </select></td>
  </p>
  <p>
  <td>Company : <select name="company_id" id="company_id">
             <option value="">Select...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT company_id,company_name FROM tbl_companies ORDER BY company_name ASC");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  </p>
  <p>
  Job profile&nbsp&nbsp&nbsp&nbsp: <input type="job_name" name="job_name" id="job_name" size=50  >
  </p>
  <p>
  <td>Job Category: <select name="job_category" id="job_category"> 
                                              <option value="">Select...</option>
                                              <option value="Marketing">Marketing</option>
                                              <option value="HR">HR</option>
                                              <option value="Finance">Finance</option>
                                              <option value="Operations">Operations</option>
                                              <option value="IT">IT</option>
                                              <option value="Others">Others</option>
                                              </select></td>
  </p>
  <p class="formfield">
  <label for="job_description">Job description&nbsp:</label>
  <textarea name="job_description" id="job_description" rows="8" cols="50" ></textarea>
  </p> 
  <p>
  No. of Vacancies&nbsp&nbsp&nbsp&nbsp: <input type="number" name="no_of_vacancies" id="no_of_vacancies" Size=4 >
  </p>
  <p>
  Start date&nbsp&nbsp&nbsp&nbsp: <input type="date" name="job_start_date" id="job_start_date" >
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

<?PHP
}
?>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$budget_year = $_POST['budget_year'];
$company_id = $_POST['company_id'];
$job_name = $_POST['job_name'];
$job_category = $_POST['job_category'];
$job_description = $_POST['job_description'];
$no_of_vacancies = $_POST['no_of_vacancies'];
$job_start_date = $_POST['job_start_date'];
$remarks = $_POST['remarks'];
}
$sr_no=0;
$result = mysqli_query($conn,"SELECT * FROM tbl_jobs_offered ORDER BY company_id ASC, job_name ASC");
echo "<table border='2'>";
echo "<th style='width:10px'>Sr.No.</th><th>Company</th><th>Job profile</th><th>Job category</th>
          <th>Job description</th><th>Vacancies</th><th>Placement year</th><th>Start date</th><th>Remarks</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no + 1;
   $budget_year=$row[0];
   $company_id=$row[1];
   $job_name=$row[2];
   $job_category =$row[3];
   $job_description =$row[4];
   $no_of_vacancies =$row[5];
   $job_start_date =$row[6];
   $remarks =$row[7];

   $company_query=mysqli_query($conn,"SELECT company_name FROM tbl_companies WHERE company_id='$company_id'");
   $company_row=mysqli_fetch_array($company_query,MYSQLI_NUM);
   $company_name=$company_row[0];

   echo "<td align='center' style='width:60px'>".$sr_no."</td>";
   echo "<td align='left' style='width:100px'>".$company_name."</td>";  
   echo "<td align='center' style='width:100px'>".$job_name."</td>";
   echo "<td align='center' style='width:100px'>".$job_category."</td>";
   echo "<td align='center' style='width:300px'>".$job_description."</td>";
   echo "<td align='center' style='width:70px'>".$no_of_vacancies."</td>";
   echo "<td align='center' style='width:100px'>".$budget_year."</td>";
   echo "<td align='center' style='width:100px'>".$job_start_date."</td>";
   echo "<td align='left' style='width:400px'>".$remarks."</td>";
   echo "<td style='width:15px'><a href='manage_jobs_offered.php?budget_year=$budget_year&company_id=$company_id&action=update&job_name=$job_name
                             &job_category=$job_category&job_description=$job_description
							 &no_of_vacancies=$no_of_vacancies&job_start_date=$job_start_date&remarks=$remarks'>update</a></td>";
   echo "<td style='width:15px'><a href='manage_jobs_offered.php?budget_year=$budget_year&company_id=$company_id&action=delete&job_name=$job_name
                             &job_category=$job_category&job_description=$job_description
							 &no_of_vacancies=$no_of_vacancies&job_start_date=$job_start_date&remarks=$remarks'>delete</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>

</body>
</html>