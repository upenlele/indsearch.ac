<!DOCTYPE html>
<html>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-43LFLPHKYM');
</script>



<head>
<meta charset="UTF-8">
<title>Update Attendance</title>
<h1>Update Attendance</h1>
<link rel="stylesheet" href="data/CSS/jquery.dataTables.min.css">
<link rel="stylesheet" href="data/CSS/select.dataTables.min.css">


<!-- Required JS -->
<script src="data/JS/jquery-3.7.0.min.js"></script>
<script src="data/JS/jquery.dataTables.min.js"></script>
<script src="data/JS/dataTables.select.min.js"></script>
</head>
<script type="text/javascript">

//https://jsfiddle.net/qveza4f6/
var attendance_table;

$(document).ready(function() {
   attendance_table = $('#tbl_student_attendance').DataTable({
     "order": [[1, "asc"]],
     "columnDefs": [{
       orderable: false,
       className: 'select-checkbox',
       targets: 0
     }],
     "select": {
       style: 'multi',
       selector: 'td'
     },
     "lengthMenu": [[-1, 10, 20, 30], ["All", 10, 20, 30]]
   });
   
   // Handle form submission event 
	$('#form1').on('submit', function(e){
		
	  var prn_id;
      var selectedvalues = [];
      var unselectedvalues = [];
	  
      attendance_table.rows().every(function () {        
        var rowNode = this.node();
        var data = this.data()[1];        
         if($(rowNode).hasClass('selected') === true) {
            prn_id = data;
            selectedvalues.push(prn_id);
         } else {
            prn_id = data;
            unselectedvalues.push(prn_id);
         }      	     
      });      

      $('#arr_prn_no').val(selectedvalues);	  //this is comma separated string
		  
   });  
   
});

</script>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<?PHP 
  error_reporting(0);
  session_start();
  include('check_user.php');
  include('check_user_inactive.php');
  include('check_role_not_student.php');
  $year_code = $_SESSION['year_code'];
  $division_code = $_SESSION['division_code'];
  $course_code = $_SESSION['course_code'];
  $faculty_initials = strtoupper($_SESSION['faculty_initials']);
  $session_date = $_SESSION['session_date'];
  $from_time = $_SESSION['from_time'];
  $to_time = $_SESSION['to_time'];
 
echo "------------------------------------------"."</br>";
echo "Year code : ".$year_code."</br>";
echo "Division code : ".$division_code."</br>";
echo "Course code : ".$course_code."</br>";
echo "Faculty initials : ".$faculty_initials."</br>";
echo "Lecture date : ".$session_date."</br>";
echo "Start time : ".$from_time."</br>";
echo "End time : ".$to_time."</br>";
echo "</br>";

?>
  
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_students_attendance.php?prn_no=<?PHP echo $arr_prn_no; ?>">
   <p>
   <td>Select the students using checkboxes for changing their attendance status. </td>
   </p>
   <p>
   <td>Choose the desired Attendance status: <select name="attendance_status" id="attendance_status"> 
                                              <option value="A">A</option>
                                              <option value="P">P</option>
                                           </select></td> 
   </p>
   <p>
	<input type="hidden" name="arr_prn_no" id="arr_prn_no" >
    <td>Press submit to change status of selected students :<input type="submit" name="submit" id="submit" value="Submit" ></td>
  </p>

<?PHP 
require_once('conn.php');

$attendance_status = $_POST['attendance_status'];

$result = mysqli_query($conn,"SELECT prn_no,attendance_status FROM tbl_student_attendance WHERE 
             year_code='$year_code' AND division_code='$division_code' AND course_code='$course_code' AND 
             faculty_initials='$faculty_initials' AND session_date='$session_date' AND from_time='$from_time' 
             ORDER BY prn_no ASC");
			 
echo "<div style='width:60%'><table id='tbl_student_attendance' class='display' border='2'><thead>";
echo "<tr><th></th><th style='width:10px'>PRN</th><th>Name</th><th>Status</th></tr></thead>";
echo "<tbody>";
			 
   while($row=mysqli_fetch_array($result,MYSQLI_NUM))
   { echo "<tr>";
    $prn_no =$row[0];
	$name_result=mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
	$name_row=mysqli_fetch_array($name_result,MYSQLI_NUM);
	$student_name=$name_row[0];
    $attendance_status = $row[1];
    echo "<td align='center'></td>";
    echo "<td align='center'>".$prn_no."</td>";
    echo "<td align='left'>".$student_name."</td>";
    echo "<td align='center'>".$attendance_status."</td>";
    echo "</tr>";
   }
echo "</tbody>";
echo "</table></div>";

?>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>

</form>

</body>
</html>
