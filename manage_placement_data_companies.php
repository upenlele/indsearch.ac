<!DOCTYPE html>
<html>

<head>
  <title>Update company wise placements offered</title>
  &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<h3>Update company wise placements offered</h3>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="bootstable.js"></script>
  <script src="bootstable.min.js"></script>

<?php
session_start();
require_once('conn_common.php');
global $conn_common;
global $prog_name;
global $batch_code;
$id_query=mysqli_query($conn_common,"SELECT MAX(id) FROM tbl_placement_data_companies");
$id_record=mysqli_fetch_array($id_query,MYSQLI_NUM);
$next_id=$id_record[0];
$_SESSION['next_id']=$next_id+1;
$current_date=date("Y-m-d");
$_SESSION['current_date']=$current_date;
$_SESSION['conn_common']=$conn_common;
?>


<script type="text/javascript">
// Sr. No. is not editable
$( document ).ready(function() {
  $('#editableTable').SetEditable({
	  columnsEd: "4,5,6,7,8,9,10,11,12,13",
	  
	  onEdit: function(columnsEd) {
		var sr_no = columnsEd[0].childNodes[1].innerHTML;
		var id = columnsEd[0].childNodes[3].innerHTML;
		var prog_name = columnsEd[0].childNodes[5].innerHTML;
        var batch_code = columnsEd[0].childNodes[7].innerHTML;
        var company_name = columnsEd[0].childNodes[9].innerHTML;
        var offer_date = columnsEd[0].childNodes[11].innerHTML;
        var designation = columnsEd[0].childNodes[13].innerHTML;
        var no_of_jobs = columnsEd[0].childNodes[15].innerHTML;
        var no_of_applications = columnsEd[0].childNodes[17].innerHTML;
        var student_name = columnsEd[0].childNodes[19].innerHTML;
        var current_status = columnsEd[0].childNodes[21].innerHTML;
        var status_date = columnsEd[0].childNodes[23].innerHTML;
        var students_selected = columnsEd[0].childNodes[25].innerHTML;
        var remarks = columnsEd[0].childNodes[27].innerHTML;
 		$.ajax({
			type: 'POST',			
			url : "update_placement_data_companies.php",	
			dataType: "json",					
			data: {id:id, prog_name:prog_name, batch_code:batch_code, company_name:company_name, offer_date:offer_date,
				   designation:designation, no_of_jobs:no_of_jobs, no_of_applications:no_of_applications, student_name:student_name,
				   current_status:current_status, status_date:status_date, students_selected:students_selected, 
				   remarks:remarks, action:'edit'},			
			success: function (response) {
				if(response.status) {
				}						
			}
		});
	  },
	  
	  onBeforeDelete: function(columnsEd) {
		var id = columnsEd[0].childNodes[3].innerHTML;
	  $.ajax({
			type: 'POST',			
			url : "update_placement_data_companies.php",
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
		var sr_no = "New row";
		var id  = "Wait";
//		var id = <?php echo json_encode($_SESSION['next_id'], JSON_NUMERIC_CHECK); ?>;
		var prog_name = <?php echo json_encode($_SESSION['prog_name'], JSON_HEX_TAG); ?>;
		var batch_code = <?php echo json_encode($_SESSION['batch_code'], JSON_HEX_TAG); ?>;
        var company_name = "";
        var offer_date = <?php echo json_encode($_SESSION['current_date'], JSON_HEX_TAG); ?>;
        var designation = "";
        var no_of_jobs = 1;
        var no_of_applications = 0;
        var student_name = "";
        var current_status = "";
        var status_date = <?php echo json_encode($_SESSION['current_date'], JSON_HEX_TAG); ?>;
        var students_selected = 0;
        var remarks = "";
		console.log(batch_code);
			rowAddNew('editableTable', [sr_no,id,prog_name,batch_code,company_name,offer_date,
			                                   designation,no_of_jobs,no_of_applications,student_name,current_status,
											   status_date,students_selected,remarks]);						   
 		$.ajax({
			type: 'POST',			
			url : "update_placement_data_companies.php",	
			dataType: "json",					
			data: {id:id, prog_name:prog_name, batch_code:batch_code, company_name:company_name, offer_date:offer_date,
				   designation:designation, no_of_jobs:no_of_jobs, no_of_applications:no_of_applications, student_name:student_name,
				   current_status:current_status, status_date:status_date, students_selected:students_selected, 
				   remarks:remarks, action:'add'},			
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
              &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspProgram:&nbsp&nbsp<select name='prog_name' id='prog_name'>
	                        <option value="">Select Program...</option>
							<option value="MBA" selected="selected">MBA</option>
							<option value="BMS">BMS</option>
	          </select>
        </p>
        <p>
              &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspBatch:&nbsp&nbsp<select name='batch_code' id='batch_code'>
	                        <option value="">Select batch...</option>
							<option value="2018-2020">2018-2020</option>
							<option value="2019-2021">2019-2021</option>
							<option value="2020-2022">2020-2022</option>
							<option value="2021-2023">2021-2023</option>
							<option value="2022-2024">2022-2024</option>
							<option value="2023-2025">2023-2025</option>
							<option value="2024-2026">2024-2026</option>
							<option value="2025-2027">2025-2027</option>
	          </select>
        </p>
		<p>
		     &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="submit" id="submit" name="submit" value="submit">
		</p>	
</FORM>

<?php
if (isset($_POST['submit'])){
$prog_name=$_POST['prog_name'];
$batch_code=$_POST['batch_code'];
$_SESSION['prog_name']=$prog_name;
$_SESSION['batch_code']=$batch_code;
$begin_program=1;
$sr_no=0;
$_SESSION['sr_no']=$sr_no;
include_once("conn_common.php");
$_SESSION['conn_common']=$conn_common;
}
?>

<?php 
if ($begin_program<>0) {
	refresh_table();
}
?>	

<?php function refresh_table() {
	$prog_name=$_SESSION['prog_name'];
	$batch_code=$_SESSION['batch_code'];
	$conn_common=$_SESSION['conn_common'];
	$sr_no=$_SESSION['sr_no'];
	$sqlQuery = "SELECT * FROM tbl_placement_data_companies WHERE prog_name='$prog_name' AND 
				 batch_code='$batch_code' ORDER BY offer_date";
	$resultSet = mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));
	?>
	<table id="editableTable" class="table table-bordered" border="double">

	  <thead>
		<tr>
		  <th style='width:30px'>Sr.</th>
		  <th style='width:30px'>ID</th>
		  <th style='width:30px'>Program</th>
		  <th style='width:50px'>Batch</th>
		  <th style='width:150px'>Company name</th>
		  <th style='width:100px'>Job date</th>
		  <th style='width:150px'>Job description</th>
		  <th style='width:50px'>No.of positions</th>
		  <th style='width:70px'>Students applied</th>
		  <th style='width:200px'>Names of students</th>
		  <th style='width:270px'>Current status</th>
		  <th style='width:100px'>Status date</th>
		  <th style='width:50px'>Students selected</th>
		  <th style='width:250px'>Remarks</th>
		</tr>
	  </thead>
	  
	<tbody>
		<?php while( $record = mysqli_fetch_assoc($resultSet) ) { ?>
		   <?php $sr_no=$sr_no+1; ?>
		   <tr id="<?php echo $record ['id']; ?>">
		   <td style='width:20px'><?php echo $sr_no; ?></td>
		   <td style='width:20px'><?php echo $record ['id']; ?></td>
		   <td ><?php echo $record ['prog_name']; ?></td>
		   <td ><?php echo $record ['batch_code']; ?></td>
		   <td ><?php echo $record ['company_name']; ?></td>
		   <td ><?php echo $record ['offer_date']; ?></td>  				   				   				  
		   <td ><?php echo $record ['designation']; ?></td>
		   <td ><?php echo $record ['no_of_jobs']; ?></td>
		   <td ><?php echo $record ['no_of_applications']; ?></td>
		   <td ><?php echo $record ['student_name']; ?></td>
		   <td ><?php echo $record ['current_status']; ?></td>
		   <td ><?php echo $record ['status_date']; ?></td>
		   <td ><?php echo $record ['students_selected']; ?></td>
		   <td ><?php echo $record ['remarks']; ?></td>
		   </tr>
		<?php } ?>	   
  	  </tbody>

	  <tfoot>
		<tr>
		  <th style='width:30px'>Sr.</th>
		  <th style='width:30px'>ID</th>
		  <th style='width:30px'>Program</th>
		  <th style='width:50px'>Batch</th>
		  <th style='width:150px'>Company name</th>
		  <th style='width:100px'>Job date</th>
		  <th style='width:150px'>Job description</th>
		  <th style='width:50px'>No.of positions</th>
		  <th style='width:70px'>Students applied</th>
		  <th style='width:200px'>Names of students</th>
		  <th style='width:270px'>Current status</th>
		  <th style='width:100px'>Status date</th>
		  <th style='width:50px'>Students selected</th>
		  <th style='width:250px'>Remarks</th>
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
