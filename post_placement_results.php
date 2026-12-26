<!DOCTYPE html>
<html>
<title>Post Students Placement Result</title>
<h1>Post Students Placement Result</h1>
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
	xmlhttp.open("Get","getJobProfile.php?company_id="+document.getElementById("company_id").value,false);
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
?>

<form id="form1" name="form1" method="post" enctype="multipart/form-data" onSubmit="return validateForm();">
  <p>
  <td>Student : <select name="prn_no" id="prn_no">
              <option value="">Select Student PRN...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students WHERE student_status='Registered' ORDER BY student_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
               </select></td>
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
                                              <option value="2019-2020" selected>2019-2020</option>
                                              <option value="2020-2021">2020-2021</option> 
                                              </select></td>
  </p>
   <p>
   <td>Placement Status: <select name="placement_status" id="placement_status"> 
                                              <option value="Applied">Applied</option>
                                              <option value="Short listed">Short listed by Company</option>
                                              <option value="Attended GD-PI">Attended GD-PI</option>
                                              <option value="Selected" Selected>Selected</option>
                                              <option value="Rejected">Rejected</option>
                                              <option value="Kept on Hold">Kept on Hold by Company</option>
                                              <option value="Absent from GD-PI">Did not appear for GD-PI</option>
                                              <option value="Opted Out">Opted Out</option>
                                              </select></td>
  </p>
  <p class="formfield">
        <label for="ann_descr">Remarks&nbsp:</label>
        <textarea name="remarks" id="remarks" rows="8" cols="50" ></textarea>
        </p> 
        <style>
          p.formfield * { vertical-align: top; }
        </style>
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
  </p>
</form>


<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$prn_no = $_POST['prn_no'];
$company_id = $_POST['company_id'];
$job_name = $_POST['job_name'];
$budget_year = $_POST['budget_year'];
$placement_status = $_POST['placement_status'];
$remarks=$_POST['remarks'];
mysqli_query($conn,"UPDATE tbl_students_placements SET placement_status='$placement_status',remarks='$remarks'  	
	           WHERE prn_no='$prn_no' AND company_id='$company_id' AND job_name='$job_name' AND budget_year='$budget_year'");
}

?>

</body>
</html>