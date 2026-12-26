<!DOCTYPE html>
<html>

<head>
  <title>Update students placement record</title>
  &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<h3>Update students placement record</h3>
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
	  columnsEd: "2,3,4,5,6,7,8,9,10,11,12,13,14,15",
	  onEdit: function(columnsEd) {
		var sr_no = columnsEd[0].childNodes[1].innerHTML;
		var prn_no = columnsEd[0].childNodes[3].innerHTML;
        var student_name = columnsEd[0].childNodes[5].innerHTML;
        var specialization = columnsEd[0].childNodes[7].innerHTML;
        var company_name = columnsEd[0].childNodes[9].innerHTML;
        var office_location = columnsEd[0].childNodes[11].innerHTML;
        var designation = columnsEd[0].childNodes[13].innerHTML;
        var joining_date = columnsEd[0].childNodes[15].innerHTML;
        var ctc = columnsEd[0].childNodes[17].innerHTML;
        var company_email = columnsEd[0].childNodes[19].innerHTML;
        var personal_email = columnsEd[0].childNodes[21].innerHTML;
        var mobile_no = columnsEd[0].childNodes[23].innerHTML;
        var source = columnsEd[0].childNodes[25].innerHTML;
        var remarks = columnsEd[0].childNodes[27].innerHTML;
		$.ajax({
			type: 'POST',			
			url : "update_placement_data_students.php",	
			dataType: "json",					
			data: {prn_no:prn_no, student_name:student_name, specialization:specialization, company_name:company_name,
				   office_location:office_location, designation:designation, joining_date:joining_date,
				   ctc:ctc, company_email:company_email, personal_email:personal_email, mobile_no:mobile_no,
				   source:source, remarks:remarks, action:'edit'},			
			success: function (response) {
				if(response.status) {
				}						
			}
		});
	  },
	  onBeforeDelete: function(columnsEd) {
	  var prn_no = columnsEd[0].childNodes[1].innerHTML;
	  $.ajax({
			type: 'POST',			
			url : "update_placement_data_students.php",
			dataType: "json",					
			data: {id:prn_no, action:'delete'},			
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
              &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<select name='batch_code' id='batch_code'>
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
              &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<select name='placement_status' id='placement_status'>
	                        <option value="">Select placement status...</option>
							<option value="Placed">Placed</option>
							<option value="Not placed">Not placed</option>
							<option value="ALL">ALL</option>
	          </select>
        </p>
		<p>
		     &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="submit" id="submit" name="submit" value="submit">
		</p>
</FORM>
<?php
if (isset($_POST['submit'])){
$batch_code=$_POST['batch_code'];
$placement_status=$_POST['placement_status'];
$begin_program=1;
$sr_no=0;
include_once("conn_common.php");
if ($placement_status=="Placed"){
     $sqlQuery = "SELECT * FROM tbl_placement_data_students WHERE batch_code='$batch_code'
                  AND company_name<>'' AND company_name<>'NA' ORDER BY prn_no";
} else if ($placement_status=="Not placed") {
     $sqlQuery = "SELECT * FROM tbl_placement_data_students WHERE batch_code='$batch_code' 
	              AND (company_name='' OR company_name='NA') ORDER BY prn_no";
} else {
     $sqlQuery = "SELECT * FROM tbl_placement_data_students WHERE batch_code='$batch_code' ORDER BY prn_no";
}
$resultSet = mysqli_query($conn_common, $sqlQuery) or die("database error:". mysqli_error($conn_common));
}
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
		  <th style='width:50px'>Major</th>
		  <th style='width:100px'>Company Name    </th>
		  <th style='width:60px'>Location</th>
		  <th style='width:80px'>Designation</th>
		  <th style='width:110px'>Joining date</th>
		  <th style='width:50px'>CTC (Rs.lakhs)</th>
		  <th style='width:150px'>Company email</th>
		  <th style='width:150px'>Personal email</th>
		  <th style='width:60px'>Mobile No.</th>
		  <th style='width:40px'>Source</th>
		  <th style='width:150px'>Remarks</th>
		</tr>
	  </thead>
	  
	<tbody>
		<?php while( $student = mysqli_fetch_assoc($resultSet) ) { ?>
		   <?php $sr_no=$sr_no+1; ?>
		   <tr id="<?php echo $student ['prn_no']; ?>">
		   <td style='width:20px'><?php echo $sr_no; ?></td>
		   <td style='width:60px'><?php echo $student ['prn_no']; ?></td>
		   <td style='width:100px'><?php echo $student ['student_name']; ?></td>
		   <td style='width:50px'><?php echo $student ['specialization']; ?></td>
		   <td style='width:100px'><?php echo $student ['company_name']; ?></td>  				   				   				  
		   <td style='width:60px'><?php echo $student ['office_location']; ?></td>
		   <td style='width:80px'><?php echo $student ['designation']; ?></td>
		   <td style='width:60px'><?php echo $student ['joining_date']; ?></td>
		   <td style='width:50px'><?php echo $student ['ctc']; ?></td>
		   <td style='width:150px'><?php echo $student ['company_email']; ?></td>
		   <td style='width:150px'><?php echo $student ['personal_email']; ?></td>
		   <td style='width:60px'><?php echo $student ['mobile_no']; ?></td>
		   <td style='width:40px'><?php echo $student ['source']; ?></td>
		   <td style='width:150px'><?php echo $student ['remarks']; ?></td>
		   </tr>
		<?php } ?>
	</tbody>

	  <tfoot>
		<tr>
		  <th style='width:30px'>Sr.</th>
		  <th style='width:60px'>PRN No</th>
		  <th style='width:100px'>Student Name</th>
		  <th style='width:50px'>Major</th>
		  <th style='width:100px'>Company Name    </th>
		  <th style='width:60px'>Location</th>
		  <th style='width:80px'>Designation</th>
		  <th style='width:110px'>Joining date</th>
		  <th style='width:50px'>CTC (Rs.lakhs)</th>
		  <th style='width:150px'>Company email</th>
		  <th style='width:150px'>Personal email</th>
		  <th style='width:60px'>Mobile No.</th>
		  <th style='width:40px'>Source</th>
		  <th style='width:150px'>Remarks</th>
		</tr>
      </tfoot>	
	</table>

<?php
}
?>

</body>
</html>
