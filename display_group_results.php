<html>
<title>Display group result</title>
<h1>Display group result</h1>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-43LFLPHKYM');
</script>


<?php
error_reporting(~E_NOTICE);
session_start();
$test_code=$_SESSION['test_code'];
$prog_name=$_SESSION['prog_name'];
?>

<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>
<body>

<script type="text/javascript">

 function change_division()
{
	document.getElementById("course_code").innerHTML="";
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
	xmlhttp.open("Get","getTutorialsByCourse.php?course_code="+document.getElementById("course_code").value,false);
	xmlhttp.send(null);
	document.getElementById("test_code").innerHTML=xmlhttp.responseText;
}


</script>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> 
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </p>
   </tr>
</form>

<form action="" method="post" >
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
   <td>Tutorial : 
    <select id="test_code" name="test_code" >
   <option>Select</option>
   </select>
   </td>
    </p>   
   <p> </p>
   <td><input type="submit" name="search" value="Display Results"></td>
   </tr>
</form>

<?php
session_start();
if(isset($_POST['search']))
{
$year_code= $_POST['year_code'];
$division_code= $_POST['division_code'];
$course_code=$_POST['course_code'];
$test_code= $_POST['test_code'];
$_SESSION['test_code']=$search_tutorial;
require_once('conn.php');
$result = mysqli_query($conn,"SELECT prn_no,SUM(marks_obtained),COUNT(question_id) FROM tbl_student_response 
                            WHERE year_code='$year_code' AND division_code='$division_code' 
                            AND course_code='$course_code' AND test_code='$test_code' 
							AND test_status='Completed' GROUP BY prn_no ORDER BY prn_no");
$sr_no = 0;
echo "--------------------------------------------"."<br>";
echo "Year code     :".$year_code."<br>";
echo "Division code :".$division_code."<br>";
echo "Subject       :".$course_code."<br>";
echo "Tutorial code :".$test_code."<br>";
echo "</br>";
echo "<table border='2'>"; 
echo "<th>Sr.No.</th><th style='width:70px'>PRN</th><th>Student Name</th><th>Marks</th><th style='width:80px'>Attempted questions</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $sr_no=$sr_no + 1;
   $prn_no=$row[0];
   $_SESSION['prn_no']=$prn_no;
   $_SESSION['test_code']=$test_code;
   $get_student=mysqli_query($conn,"SELECT student_name FROM tbl_students where prn_no='$prn_no'");
   $student_row=mysqli_fetch_array($get_student,MYSQLI_NUM);
   $student_name=$student_row[0];
   $marks_obtained=$row[1];
   $attempted_questions=$row[2];
   echo "<td align='center' style='width:40px'>".$sr_no."</td>";
   echo "<td align='center' style='width:70px'>".$prn_no."</td>";
   echo "<td align='left' style='width:250px'>".$student_name."</td>";   
   echo "<td align='center' style='width:60px'>".$marks_obtained."</td>";  
   echo "<td align='center' style='width:60px'>".$attempted_questions."</td>";  
   echo "<td style='width:15px'><a href='display_individual_result.php?prn_no=$prn_no&test_code=$test_code'>show_detail</a></td>";
   echo "</tr>";
	}
echo "</table>";

}
?>

</body>
</html>
