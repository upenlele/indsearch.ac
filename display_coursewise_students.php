<!DOCTYPE html>
<html>
<title>List of Students Registered for a Subject</title>
<h1>List of Students Registered for a Subject</h1>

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

<form id="form1" name="form1" method="post" enctype="multipart/form-data" >
  <p>
   <td>Course : <select name="course_code" id="course_code">
             <option value="">Select...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT course_code,course_name FROM tbl_courses ORDER BY course_name");

             while($row = mysqli_fetch_array($result_list,MYSQLI_NUM)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
  </p>
  <p>
   <input type="submit" name="submit" id="submit" value="Show students">
  </p>
</form>

<?php
require_once('conn.php');
if(isset($_POST['submit']))
{
$course_code = $_POST['course_code'];

$name_result=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
$course_name=$name_row[0];
$sr_no=0;
echo "------------------------------------------------"."</br>";
echo "Course code.: ".$course_code."</br>";
echo "Course Name : ".$course_name."</br>";
echo "   "."</br>";
$result = mysqli_query($conn,"SELECT * FROM tbl_students_courses WHERE course_code='$course_code' ORDER BY year_code ASC, division_code ASC, prn_no ASC");
echo "<table border='2'>";
echo "<th>Sr.No.</th><th style='width:60px'>Year Code</th><th>Div/Specialzn</th><th>PRN No.</th><th>Student name</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no + 1;
   $prn_no =$row[0];
   $year_code =$row[1];
   $division_code =$row[2];
   $course_code =$row[3];
   $student_query=mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
   $student_row=mysqli_fetch_array($student_query,MYSQLI_NUM);
   $student_name=$student_row[0];
   echo "<td align='center'>".$sr_no."</td>";
   echo "<td align='center'>".$year_code."</td>";
   echo "<td align='center'>".$division_code."</td>";
   echo "<td align='center'>".$prn_no."</td>";
   echo "<td align='left'>".$student_name."</td>";
   echo "</tr>";
	}
echo "</table>";
}
?>

</body>
</html>