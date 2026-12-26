<!DOCTYPE html>
<html>
<head>
<title>Post Exam Results</title>
<h1>Post Exam Results</h1>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/select/1.2.7/css/select.dataTables.min.css">
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/select/1.2.7/js/dataTables.select.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
</head>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>


<?php
error_reporting(0);
session_start();
require_once('conn.php');
$year_code=$_POST['year_code'];
$division_code=$_POST['division_code'];
$course_code=$_POST['course_code'];
$test_code=$_POST['test_code'];

$_SESSION['year_code']=$year_code;
$_SESSION['division_code']=$division_code;
$_SESSION['course_code']=$course_code;
$_SESSION['test_code']=$test_code;

// Get course name
$course_result=mysqli_query($conn,"SELECT course_name FROM tbl_courses WHERE course_code='$course_code'");
$course_row=mysqli_fetch_array($course_result,MYSQLI_NUM);
$course_name=$course_row[0];
$student_result=mysqli_query($conn,"SELECT prn_no,marks_obtained FROM tbl_students_marks WHERE course_code='$course_code' AND test_code='$test_code'
		                       AND year_code='$year_code' AND division_code='$division_code' ORDER BY prn_no");
echo "</br>";
echo "-------------------------"."</br>";
echo "Year code          :".$year_code."</br>";
echo "Div/Specialization :".$division_code."</br>";
echo "Subject            :".$course_code." ".$course_name."</br>";
echo "Exam               :".$test_code."</br>";
?>

<form id="form1" name="form1" method="POST" enctype="multipart/form-data" action="update_exam_results.php?arr_student_records=<?PHP echo json_encode($arr_student_records); ?>">
   
	<table id="exam_marks" class="display" width="50%" style="float:left;">
		<thead>
		  <tr>
			  <th align='left'>PRN No.</th>
			  <th align='left'>Student Name</th>
			  <th align='left'>Marks</th>
		  </tr>
		</thead>
		<tbody>
		   <?php
			  while($student_row=mysqli_fetch_array($student_result,MYSQLI_NUM)) {
				  $prn_no=$student_row[0];
				  $name_result=mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
				  $name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
				  $student_name=$name_row[0];
				  $marks_obtained=$student_row[1];
				  echo "<tr>";
				  echo "<td align='center'>".$prn_no."</td>";
				  echo "<td align='left'>".$student_name."</td>";
				  echo "<td align='center'  contenteditable='true'>".$marks_obtained."</td>";
				  echo "</tr>";
			  }
			  echo "</br>";
			  ?>
		</tbody>
	</table>
	<input type="hidden" name="arr_student_records" id="arr_student_records" >
   <br />
   <p> </p>
   <input type="submit" name="btnUpdateMarks" id="btnUpdateMarks" value="Update Marks">
   
   <br />

   	<script type="text/javascript">
		// Global variables
        var tblExamMarks;
		
	    $(document).ready(function() {
			
			// Initialize datatable on page load.
			tblExamMarks = $('#exam_marks').DataTable({
                "dom": "rt",
                "paging": false,
                "ordering": false,
                "language": {
                    "emptyTable": "No records available"
                }
            });
			
           // Handle form submission event 
	        $('#btnUpdateMarks').on('click', function(e){
				  var prn_no;
				  var marks_obtained;
				  var objMarks;
				  var student_records=[];
				  
				  // Destroy the initial initialization of the datatables
			      // to grab the updated values.
			      tblExamMarks.destroy();
			     tblExamMarks = $('#exam_marks').DataTable({
                   "dom": "rt",
                   "paging": false,
                   "ordering": false,
                   "language": {
                    "emptyTable": "No records available"
                   }
                 });
						 
				  tblExamMarks.rows().every(function () {        
					prn_no = this.data()[0];        
					marks_obtained = this.data()[2]; 
					objMarks = {						
						key:   prn_no,
						value: marks_obtained
					};
					student_records.push(objMarks);
				 console.log(student_records);
			  });   

			$('#arr_student_records').val(JSON.stringify(student_records));
		
		   });  
		});

	</script>


   
   
   
</form>

</body>
</html>