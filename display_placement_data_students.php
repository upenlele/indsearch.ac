<!DOCTYPE html>
<html>

<head>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-43LFLPHKYM');
</script>

  <title>Display students placement data</title>
  &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<h3>Display students placement data</h3>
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
              &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<select name='prog_name' id='prog_name'>
	                        <option value="">Select program...</option>
							<option value="MBA">MBA</option>
							<option value="BMS">BMS</option>
          </select>
        </p>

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
$prog_name=$_POST['prog_name'];
$batch_code=$_POST['batch_code'];
$placement_status=$_POST['placement_status'];
$begin_program=1;
$sr_no=0;
include_once("conn_common.php");
if ($placement_status=="Placed"){
     $sqlQuery = "SELECT * FROM tbl_placement_data_students WHERE prog_name='$prog_name' AND  batch_code='$batch_code'
                  AND company_name<>'' AND company_name<>'NA' ORDER BY prn_no";
} else if ($placement_status=="Not placed") {
     $sqlQuery = "SELECT * FROM tbl_placement_data_students WHERE prog_name='$prog_name' AND batch_code='$batch_code' 
	              AND (company_name='' OR company_name='NA') ORDER BY prn_no";
} else {
     $sqlQuery = "SELECT * FROM tbl_placement_data_students WHERE prog_name='$prog_name' AND batch_code='$batch_code' 
	              ORDER BY prn_no";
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
	
	</table>

<?php
}
?>

</body>
</html>
