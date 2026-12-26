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
// Sr. No.,PRN No. and Name are not editable
$( document ).ready(function() {
  $('#editableTable').SetEditable({
	  columnsEd: "4",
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
			       specialization:specialization,
                   action:'edit'},			
			success: function (response) {
				if(response.status) {
				}						
			}
		});
	  },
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
              &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<select name='admission_year' id='admission_year'>
	                        <option value="">Select admission year...</option>
							<option value="2017">2017</option>
							<option value="2018">2018</option>
							<option value="2019">2019</option>
							<option value="2020">2020</option>
							<option value="2021">2021</option>
							<option value="2022">2022</option>
							<option value="2023">2023</option>
							<option value="2024">2024</option>
							<option value="2025">2025</option>
	          </select>
        </p>
		<p>
		     &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="submit" id="submit" name="submit" value="submit">
		</p>
</FORM>
<?php
if (isset($_POST['submit'])){
$admission_year=$_POST['admission_year'];
$begin_program=1;
$sr_no=0;
include_once("conn.php");
$sqlQuery = "SELECT prn_no,student_name,specialization
            FROM tbl_students WHERE admission_year='$admission_year' ORDER BY prn_no";
$resultSet = mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));
?>

<?php
if ($begin_program<>0) {
?>	
	
	<table id="editableTable" class="table table-bordered" border="double">

	  <thead>
		<tr>
		  <th style='width:30px'>Sr.</th>
		  <th style='width:60px'>PRN No</th>
		  <th style='width:100px'>Student Name</th>
		  <th style='width:50px'>Specialization</th>
		</tr>
	  </thead>
	  
	<tbody>
		<?php while( $student = mysqli_fetch_assoc($resultSet) ) { ?>
		   <?php $sr_no=$sr_no+1;?>	   
		   <tr id="<?php echo $student ['prn_no']; ?>">
		   <td style='width:20px'><?php echo $sr_no; ?></td>
		   <td style='width:60px'><?php echo $student ['prn_no']; ?></td>
		   <td style='width:100px'><?php echo $student ['student_name']; ?></td>
		   <td style='width:50px'><?php echo $student ['specialization']; ?></td>
		   </tr>
		<?php } ?>
	</tbody>

	  <tfoot>
		<tr>
		  <th style='width:30px'>Sr.</th>
		  <th style='width:60px'>PRN No</th>
		  <th style='width:100px'>Student Name</th>
		  <th style='width:50px'>Specialization</th>
		</tr>
      </tfoot>	
	</table>

<?php
}
?>

</body>
</html>