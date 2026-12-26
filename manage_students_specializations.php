<!DOCTYPE html>
<html>

<head>
  <title>Update students specializations</title>
  &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<h3>Update students specializations</h3>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="bootstable.js"></script>
  <script src="bootstable.min.js"></script>

<script type="text/javascript">
// Sr. No. and PRN No. are not editable
$( document ).ready(function() {
  $('#editableTable').SetEditable({
	  columnsEd: "3",
	  onEdit: function(columnsEd) {
		var sr_no = columnsEd[0].childNodes[1].innerHTML;
		var prn_no = columnsEd[0].childNodes[3].innerHTML;
        var student_name = columnsEd[0].childNodes[5].innerHTML;
        var specialization = columnsEd[0].childNodes[7].innerHTML;
		$.ajax({
			type: 'POST',			
			url : "update_students_specializations.php",	
			dataType: "json",					
			data: {prn_no:prn_no, student_name:student_name, 
			       specialization:specialization,action:'edit'},			
			success: function (response) {
				if(response.status) {
				}						
			}
		});
	  },
/*	  onBeforeDelete: function(columnsEd) {
	  var prn_no = columnsEd[0].childNodes[1].innerHTML;
	  $.ajax({
			type: 'POST',			
			url : "update_students_specializations.php",
			dataType: "json",					
			data: {id:prn_no, action:'delete'},			
			success: function (response) {
				if(response.status) {
				}			
			}
		});
	  }, */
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
session_start();
$prog_name=$_SESSION['prog_name'];
// Dont show the table at the beginning
$begin_program=0;
?>

<FORM method="POST">
        <p>
              &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<select name='batch_code' id='batch_code'>
             <?php 
                 require_once('conn_common.php');
                 $result_list = mysqli_query($conn_common,"SELECT batch_code FROM tbl_batches WHERE prog_name='$prog_name' ORDER BY batch_code ASC");
                 while($row = mysqli_fetch_array($result_list)):;?>
                <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
                <?php endwhile;?>
                 </select></td>
        </p>
		<p>
		     &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="submit" id="submit" name="submit" value="submit">
		</p>
</FORM>
<?php
if (isset($_POST['submit'])){
$batch_code=$_POST['batch_code'];
$admission_year=substr($batch_code,0,4);
$begin_program=1;
$sr_no=0;
include_once("conn.php");
$sqlQuery = "SELECT prn_no,student_name,specialization 
             FROM tbl_students WHERE admission_year='$admission_year'
			 ORDER BY prn_no";
$resultSet = mysqli_query($conn, $sqlQuery) or die("database error:". mysqli_error($conn));
}
?>

<?php
if ($begin_program<>0) {
?>	
	
	<table id="editableTable" class="table table-bordered" border="double" style="width:50%">

	  <thead>
		<tr>
		  <th style='width:30px'>Sr.</th>
		  <th style='width:60px'>PRN No</th>
		  <th style='width:300px'>Student Name</th>
		  <th style='width:100px'>Specialization</th>
		</tr>
	  </thead>
	  
	<tbody>
		<?php while( $student = mysqli_fetch_assoc($resultSet) ) { ?>
		   <?php $sr_no=$sr_no+1; ?>
		   <tr id="<?php echo $student ['prn_no']; ?>">
		   <td style='width:20px'><?php echo $sr_no; ?></td>
		   <td style='width:60px'><?php echo $student ['prn_no']; ?></td>
		   <td style='width:300px'><?php echo $student ['student_name']; ?></td>
		   <td style='width:100px'><?php echo $student ['specialization']; ?></td>
		   </tr>
		<?php } ?>
	</tbody>

	  <tfoot>
		<tr>
		  <th style='width:30px'>Sr.</th>
		  <th style='width:60px'>PRN No</th>
		  <th style='width:300px'>Student Name</th>
		  <th style='width:100px'>Specialization</th>
		</tr>
      </tfoot>	
	</table>

<?php
}
?>

</body>
</html>
