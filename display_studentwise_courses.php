<!DOCTYPE html>
<html>
<title>List of Registered Subjects for a Student</title>
<h1>List of Registered Subjects for a Student</h1>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RDBVCCPFVB"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RDBVCCPFVB');
</script>


<script type="text/javascript">
function validateForm()
{ var ann_id=document.form1.ann_id.value;
  if(ann_id=="")
  { document.getElementById("errorMessage").innerHTML="Please enter Announcement id";return false;	}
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

$prn_no="";
$role= $_SESSION['role'];
if ($role=='student' OR $role=='placement_officer')
{
  $prn_no= $_SESSION['un'];
}
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" >
  <p>
   <?php
  if ($role=='student' OR $role=='placement_officer') { ?>
  PRN No.&nbsp&nbsp&nbsp&nbsp: <input type="text" name="prn_no" id="prn_no" size=10 style="background-color:#C0C0C0;" readonly="readonly" value=<?php echo $prn_no ?>>
  <?php 
  } else { ?>  
  <td>Student : <select name="prn_no" id="prn_no">
              <option value="">Select Student ...</option>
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
   <input type="submit" name="submit" id="submit" value="Show Registered Subjects">
  </p>
</form>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$prn_no = $_POST['prn_no'];

$student_query=mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
$student_row=mysqli_fetch_array($student_query,MYSQLI_NUM);
$student_name=$student_row[0];
$sr_no=0;
$total_credit_hours=0;
$dummy="";
$dummy1="Total";
echo "------------------------------------------------"."</br>";
echo "PRN No.: ".$prn_no."</br>";
echo "Name   : ".$student_name."</br>";
echo "   "."</br>";
$result = mysqli_query($conn,"SELECT * FROM tbl_students_courses WHERE prn_no='$prn_no' ORDER BY course_code ASC");
echo "<table border='2'>";
echo "<th>Sr.No.</th><th style='width:60px'>Year Code</th><th>Div/Specialzn</th><th>Subject code</th><th>Subject name</th><th>Credit Hours</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no+1;
   $prn_no =$row[0];
   $year_code =$row[1];
   $division_code =$row[2];
   $course_code =$row[3];
   $name_result=mysqli_query($conn,"SELECT course_name,course_credits FROM tbl_courses WHERE course_code='$course_code'");
   $name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
   $course_name=$name_row[0];
   $credit_hours=$name_row[1];
   $total_credit_hours=$total_credit_hours+$credit_hours;
   echo "<td align='center'>".$sr_no."</td>";
   echo "<td align='center'>".$year_code."</td>";
   echo "<td align='center'>".$division_code."</td>";
   echo "<td align='center'>".$course_code."</td>";
   echo "<td align='left'>".$course_name."</td>";
   echo "<td align='center'>".$credit_hours."</td>";
   echo "</tr>";
	}
	echo "<tr>";
	echo "<td>".$dummy."</td>";
	echo "<td>".$dummy."</td>";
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