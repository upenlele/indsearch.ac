<html>

<title>Assign or Unassign tutorials</title>
<h1>Assign or Unassign tutorials</h1>
<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>
<body>

<script type="text/javascript">

function change_course()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getDivisionByCourse.php?course_code="+document.getElementById("course_code").value,false);
	xmlhttp.send(null);
	document.getElementById("division_code").innerHTML=xmlhttp.responseText;
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getTutorialsByCourse.php?course_code="+document.getElementById("course_code").value,false);
	xmlhttp.send(null);
	document.getElementById("test_code").innerHTML=xmlhttp.responseText;
}

</script>


<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
session_start();
$prog_name=$_SESSION['prog_name'];
$faculty_initials=$_SESSION['un'];
require_once('conn.php');
   global $year_code;
   global $course_code;
   global $division_code;
   global $test_code;
   global $assigned_status;
   global $no_of_questions;
   global $show_results;

if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_test_assignment.php" >
   <p>
  Course Code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_code" id="course_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['course_code']; ?>" >
  </p>
  <p>
  Test code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="test_code" id="test_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['test_code']; ?>" >
  </p>
   <p>
  Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_code" id="year_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['year_code']; ?>" >
  </p>
  <p>
  Division/Specialization&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division_code" id="division_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['division_code']; ?>" >
  </p>
  <p>
  <td>Assigned status&nbsp&nbsp&nbsp&nbsp: <select name="assigned_status" id="assigned_status" >
                                             <option value="Assigned">Assigned</option>
                                             <option value="Unassigned">Unassigned</option>
                               </select></td>
   
  </p>
  <p>
  Number of questions&nbsp&nbsp&nbsp&nbsp: <input type="text" name="no_of_questions" id="no_of_questions"  size=4 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['no_of_questions']; ?>" >
  </p>
  <p>
  <td>Show results to students&nbsp&nbsp&nbsp&nbsp: <select name="show_results" id="show_results" >
                                             <option value="No">No</option>
                                             <option value="Yes">Yes</option>
                               </select></td>
   
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Update" >
  </p>
</form>
<?php
} else if($_REQUEST['action']=='delete'){
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_test_assignment.php" >
   <p>
  Course Code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="course_code" id="course_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['course_code']; ?>" >
  </p>
  <p>
  Test code&nbsp&nbsp&nbsp&nbsp: <input type="text" name="test_code" id="test_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['test_code']; ?>" >
  </p>
   <p>
  Year&nbsp&nbsp&nbsp&nbsp: <input type="text" name="year_code" id="year_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['year_code']; ?>" >
  </p>
  <p>
  Division/Specialization&nbsp&nbsp&nbsp&nbsp: <input type="text" name="division_code" id="division_code" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['division_code']; ?>" >
  </p>
  <p>
  Assigned status&nbsp&nbsp&nbsp&nbsp: <input type="text" name="assigned_status" id="assigned_status" style="background-color:#C0C0C0;" readonly="readonly" size=10 value="<?PHP echo $_REQUEST['assigned_status']; ?>" >
  </p>
  <p>
  Number of questions&nbsp&nbsp&nbsp&nbsp: <input type="text" name="no_of_questions" id="no_of_questions"  size=4 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['no_of_questions']; ?>" >
  </p>
  <p>
  <td>Show results to students&nbsp&nbsp&nbsp&nbsp: <select name="show_results" id="show_results" >
                                             <option value="No">No</option>
                                             <option value="Yes">Yes</option>
                               </select></td>
   
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Delete" >
  </p>
</form>

<?php
} else {
?>

<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_test_assignment.php" >
    <p>
   <td>Year code : <select name="year_code" id="year_code">
                <option value="Select Year code...">Select Year code...</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT year_code FROM tbl_programs 
			                                  WHERE prog_name='$prog_name' ORDER BY year_code");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
         </select></td>
   </p>
  
   <p>
   <td>Subject : <select name="course_code" id="course_code" onchange="change_course()">
                <option value="Select...">Select...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT DISTINCT(tbl_course_allocation.course_code),tbl_courses.course_name FROM tbl_course_allocation 
							INNER JOIN tbl_courses ON tbl_course_allocation.course_code=tbl_courses.course_code 
							WHERE tbl_course_allocation.faculty_initials='$faculty_initials' ORDER BY tbl_courses.course_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>
   </p>
  
   <p>
   <td>Division/Specialization : 
   <select id="division_code" name="division_code">
   <option>Select</option>
   </select>
   </td>
    </p>  
	
   <p>
   <td>Tutorial : 
    <select id="test_code" name="test_code" >
   <option>Select</option>
   </select>
   </td>
    </p>   

  <p>
  <td>Assigned status&nbsp&nbsp&nbsp&nbsp: <select name="assigned_status" id="assigned_status" >
                                             <option value="Assigned">Assigned</option>
                                             <option value="Unassigned">Unassigned</option>
                               </select></td>
   
  </p>

  <p>
  Number of questions&nbsp&nbsp&nbsp&nbsp: <input type="text" name="no_of_questions" id="no_of_questions"  size=4 value=10 >
  </p>
  <p>
  <td>Show results to students&nbsp&nbsp&nbsp&nbsp: <select name="show_results" id="show_results" >
                                             <option value="No">No</option>
                                             <option value="Yes">Yes</option>
                               </select></td>
   
  </p>
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
  </p>
</form>

<?php
}
?>	


<?php
if(isset($_POST['submit']))
{
$course_code = $_POST['course_code'];
$test_code = $_POST['test_code'];
$year_code = $_POST['year_code'];
$division_code = $_POST['division_code'];
$assigned_status = $_POST['assigned_status'];
$no_of_questions = $_POST['no_of_questions'];
$show_results = $_POST['show_results'];
}
$tests_data=mysqli_query($conn,"SELECT * FROM tbl_test_assignment ORDER BY year_code ASC, division_code ASC, course_code ASC, test_code ASC ");
echo "<table border='2'>";
echo "<th>Subject</th><th>Tutorial</th><th>Year Code</th><th>Div/Splzn</th><th>Assigned status</th><th>No.of Questions</th><th>Show results</th>";

while($test_row=mysqli_fetch_array($tests_data,MYSQLI_NUM))
	{
	echo "<tr>";
    $course_code=$test_row[0];
    $test_code=$test_row[1];
    $year_code=$test_row[2];
    $division_code=$test_row[3];
    $assigned_status=$test_row[4];
    $no_of_questions=$test_row[5];
    $show_results=$test_row[6];
    echo "<td align='center'>".$course_code."</td>";
    echo "<td align='center'>".$test_code."</td>";
    echo "<td align='center'>".$year_code."</td>";
    echo "<td align='center'>".$division_code."</td>";
    echo "<td align='center'>".$assigned_status."</td>";
    echo "<td align='center'>".$no_of_questions."</td>";
    echo "<td align='center'>".$show_results."</td>";
    echo "<td style='width:15px'><a href='manage_tests.php?test_code=$test_code&action=update&course_code=$course_code
                                 &year_code=$year_code&division_code=$division_code&assigned_status=$assigned_status
								 &no_of_questions=$no_of_questions&show_results=$show_results'>update</a></td>";
    echo "<td style='width:15px'><a href='manage_tests.php?test_code=$test_code&action=delete&course_code=$course_code
                                 &year_code=$year_code&division_code=$division_code&assigned_status=$assigned_status
								 &no_of_questions=$no_of_questions&show_results=$show_results'>delete</a></td>"; 
   echo "</tr>";
	}
echo "</table>";

?>
</body>
</html>
