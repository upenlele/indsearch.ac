<!DOCTYPE html>
<html>

<head>
  <title>Update my Timetable</title>
  &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<h3>Update my Timetable</h3>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="bootstable.js"></script>
  <script src="bootstable.min.js"></script>
  
<?php
session_start();
ini_set('display_errors', 1); 
error_reporting(E_ALL);
require_once('conn_common.php');
global $conn_common;
global $faculty_initials;
$faculty_initials=$_SESSION['un'];
$id_query=mysqli_query($conn_common,"SELECT MAX(id) FROM time_tables");
$id_record=mysqli_fetch_array($id_query,MYSQLI_NUM);
$next_id=$id_record[0];
$_SESSION['next_id']=$next_id+1;
$_SESSION['conn_common']=$conn_common;
?>

<script type="text/javascript">
// ID is not editable
$( document ).ready(function() {
  $('#editableTable').SetEditable({
	  columnsEd: "1,2,3,4,5",
	  
	  onEdit: function(columnsEd) {
		var id = columnsEd[0].childNodes[1].innerHTML;
		var year_code = columnsEd[0].childNodes[3].innerHTML;
		var division_code = columnsEd[0].childNodes[5].innerHTML;
		var week_day = columnsEd[0].childNodes[7].innerHTML;
        var session_time = columnsEd[0].childNodes[9].innerHTML;
        var course_code = columnsEd[0].childNodes[11].innerHTML;
        var faculty_initials = columnsEd[0].childNodes[13].innerHTML;
		console.log(id,year_code,division_code,week_day,session_time,course_code,faculty_initials);
		$.ajax({
			type: 'POST',			
			url : "update_individual_timetable.php",	
			dataType: "json",					
			data: {id:id,year_code:year_code,division_code:division_code,week_day:week_day, 
			       session_time:session_time,course_code:course_code,
				   faculty_initials:faculty_initials,action:'edit'},			
			success: function (response) {
				if(response.status) {
				}						
			}
		});
	  },
	  
	  onBeforeDelete: function(columnsEd) {
	  var id = columnsEd[0].childNodes[1].innerHTML;
	  $.ajax({
			type: 'POST',			
			url : "update_individual_timetable.php",
			dataType: "json",					
			data: {id:id, action:'delete'},			
			success: function (response) {
				if(response.status) {
				}			
			}
		});
	  },
	});  
  
	  	$('#but_add').click(function() {
		var id  = "Wait";
		var faculty_initials = <?php echo json_encode($_SESSION['un'], JSON_HEX_TAG); ?>;
        var year_code = "";
        var division_code = "";
        var week_day = "";
        var session_time = "";
        var course_code = "";
		console.log(year_code);
		rowAddNew('editableTable', [id,year_code,division_code,week_day,session_time,course_code,
			                            faculty_initials]);						   
 		$.ajax({
			type: 'POST',			
			url : "update_individual_timetable.php",	
			dataType: "json",					
			data: {id:id, year_code:year_code,division_code:division_code,week_day:week_day, 
			       session_time:session_time, course_code:course_code,
				   faculty_initials:faculty_initials, action:'add'},			
			success: function (response) {
				if(response.status) {
				}						
			}
		});
		
	  });
});

</script>


</head>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> 
   &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </p>
   </tr>
</form>

<?php
// Dont show the table at the beginning
$begin_program=0;
?>

<FORM method="POST">
        <p>
          &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="text" name="faculty_initials" id="faculty_initials" size=10 style="background-color:#C0C0C0;" readonly="readonly" value='<?php echo $faculty_initials; ?>'>
        </p>
		<p>
		     &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="submit" id="submit" name="submit" value="Show/Edit Timetable">
		</p>
</FORM>

<?php
if (isset($_POST['submit'])){
$begin_program=1;
$faculty_initials=$_POST['faculty_initials'];
$sr_no=0;
include_once("conn_common.php");
$sqlQuery = "SELECT id,year_code,division_code,week_day,session_time,course_code,faculty_initials 
             FROM time_tables WHERE faculty_initials='$faculty_initials'
			 ORDER BY year_code,week_day,session_time";
$resultSet = mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));
}
?>

<?php
if ($begin_program<>0) {
	refresh_table();
}
?>	

<?php function refresh_table() {
	$faculty_initials=$_SESSION['un'];
	$conn_common=$_SESSION['conn_common'];
	$sqlQuery = "SELECT * FROM time_tables WHERE faculty_initials='$faculty_initials'";
	$resultSet = mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));
	?>

	<table id="editableTable" class="table table-bordered" border="double" style="width:80%">

	  <thead>
		<tr>
		  <th style='width:30px'>ID</th>
		  <th style='width:300px'>Year Code</th>
		  <th style='width:300px'>Division/Specialization</th>
		  <th style='width:200px'>Week Day</th>
		  <th style='width:300px'>Session time</th>
		  <th style='width:800px'>Course Code</th>
		  <th style='width:200px'>Faculty initials</th>
		</tr>
	  </thead>
	  
	<tbody>
		<?php while( $record = mysqli_fetch_assoc($resultSet) ) { ?>
		   <tr id="<?php echo $record ['id']; ?>">
  		   <td style='width:30px'><?php echo $record['id']; ?></td>
		   <td style='width:300px'><?php echo $record['year_code']; ?></td>
		   <td style='width:300px'><?php echo $record['division_code']; ?></td>
		   <td style='width:200px'><?php echo $record['week_day']; ?></td>
		   <td style='width:300px'><?php echo $record ['session_time']; ?></td>
		   <td style='width:800px'><?php echo $record ['course_code']; ?></td>
		   <td style='width:200px'><?php echo $record ['faculty_initials']; ?></td>
		   </tr>
		<?php } ?>
	</tbody>

	  <tfoot>
		<tr>
		  <th style='width:30px'>ID</th>
		  <th style='width:300px'>Year Code</th>
		  <th style='width:300px'>Division/Specialization</th>
		  <th style='width:200px'>Week Day</th>
		  <th style='width:300px'>Session time</th>
		  <th style='width:800px'>Course Code</th>
		  <th style='width:200px'>Faculty initials</th>
		</tr>
      </tfoot>	
	</table>

	<form method="post">
	  <input type="submit" class="button" id="but_add" name="but_add" value="Add new row" style="text-align:center;color:red;font-size:16px; font-weight:bold;">
	</form>
	<BR><BR><BR>


<?php
}
?>


<!-- Perform table refresh if new row is added -->
        	<?php
				  if(isset($_POST['but_add'])){
					   sleep(1);
					   refresh_table();
					}
			?>



</body>
</html>
