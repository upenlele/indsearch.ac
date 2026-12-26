<!DOCTYPE html>
<html>
<title>List of Allotted Subjects</title>
<h1>List of Allotted Subjects</h1>

<script type="text/javascript">
function validateForm()
{ var ann_id=document.form1.emp_initials.value;
  if(emp_initials=="")
  { document.getElementById("errorMessage").innerHTML="Please enter Faculty initials";return false;	}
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
$emp_initials="";
$role= $_SESSION['role'];
if ($role=='faculty')
{
  $emp_initials= $_SESSION['un'];
}
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" >
  <p>
   <?php
  if ($role=='faculty') { ?>
  Faculty initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_initials" id="emp_initials" size=10 style="background-color:#C0C0C0;" readonly="readonly" value=<?php echo $emp_initials ?>>
  <?php 
  } else { ?>  
  <td>Faculty : <select name="emp_initials" id="emp_initials">
              <option value="">Select Faculty ...</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT emp_initials,emp_name FROM tbl_employees WHERE emp_status='Active' 
			                    AND emp_type='faculty' ORDER BY emp_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  <?php } ?>
  </p>
  <p>
   <input type="submit" name="submit" id="submit" value="Show Allotted Subjects">
  </p>
</form>

<?php
require_once('conn.php');
require_once('conn_common.php');
if(isset($_POST['submit']))
{
$emp_initials = $_POST['emp_initials'];

$emp_query=mysqli_query($conn_common,"SELECT emp_name FROM tbl_employees WHERE emp_initials='$emp_initials'");
$emp_row=mysqli_fetch_array($emp_query,MYSQLI_NUM);
$emp_name=$emp_row[0];
$sr_no=0;
$total_credit_hours=0;
$dummy="";
$dummy1="Total";
echo "------------------------------------------------"."</br>";
echo "Faculty initials: ".$emp_initials."</br>";
echo "Name            : ".$emp_name."</br>";
echo "   "."</br>";
$result = mysqli_query($conn,"SELECT course_code FROM tbl_course_allocation WHERE faculty_initials='$emp_initials' 
                      GROUP BY course_code ORDER BY course_code ASC");
echo "<table border='2'>";
echo "<th>Sr.No.</th><th>Subject code</th><th>Subject name</th><th>Credits</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no+1;
   $course_code =$row[0];
   $name_result=mysqli_query($conn,"SELECT course_name,course_credits FROM tbl_courses WHERE course_code='$course_code'");
   $name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
   $course_name=$name_row[0];
   $credit_hours=$name_row[1];
   $total_credit_hours=$total_credit_hours+$credit_hours;
   echo "<td align='center'>".$sr_no."</td>";
   echo "<td align='center'>".$course_code."</td>";
   echo "<td align='left'>".$course_name."</td>";
   echo "<td align='center'>".$credit_hours."</td>";
   echo "</tr>";
	}
	echo "<tr>";
	echo "<td>".$dummy."</td>";
	echo "<td>".$dummy."</td>";
	echo "<td>".$dummy1."</td>";
	echo "<td align='center'>".$total_credit_hours."</td>";
	echo "</tr>";
echo "</table>";
}
?>

</body>
</html>
