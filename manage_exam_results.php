<html>
<title>Update Exam Results</title>
<h1>Update Exam Results</h1>

<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>
<body>

<script type="text/javascript">

function change_division()
{
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getCoursesByDivision.php?year_code="+document.getElementById("year_code").value+
	           "&division_code="+document.getElementById("division_code").value,false);
	xmlhttp.send(null);
	document.getElementById("course_code").innerHTML=xmlhttp.responseText;
}

function change_course()
{
	document.getElementById("test_code").innerHTML="";
	var xmlhttp = new XMLHttpRequest();
	xmlhttp.open("Get","getExamsByCourse.php?course_code="+document.getElementById("course_code").value+
	             "&division_code="+document.getElementById("division_code").value,false);
	xmlhttp.send(null);
	document.getElementById("test_code").innerHTML=xmlhttp.responseText;
}
	
</script>

<?PHP 
session_start();
$prog_name=$_SESSION['prog_name'];
?>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<form id="form1" name="form1" method="post" action="post_exam_results.php">
   <tr>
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
   <td>Division/Specialization: <select name="division_code" id="division_code" onchange="change_division()"> 
             <option value="">Select</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT * FROM tbl_specializations ORDER BY div_specialization");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
			</select></td>
   </p>
   
   <p>
   <td>Subject : 
   <select id="course_code" name="course_code" onchange="change_course()">
   <option>Select</option>
   </select>
   </td>
    </p>

   <p>
   <td>Exam : 
    <select id="test_code" name="test_code" >
   <option>Select</option>
   </select>
   </td>
    </p>   
   
   <p>
   <td><input type="submit" name="next" id="next" value="Show Results"></td>
   </p>
   
   </tr>
</form>

<?php
if(isset($_POST['next']))
{
session_start();
$year_code=$_POST['year_code'];
$division_code=$_POST['division_code'];
$course_code=$_POST['course_code'];
$test_code=$_POST['test_code'];

$_SESSION['year_code']=$year_code;
$_SESSION['division_code']=$division_code;
$_SESSION['course_code']=$course_code;
$_SESSION['test_code']=$test_code;
}
?>

</body>
</html>