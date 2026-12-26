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

  <title>Display Companies approached for placements</title>
  &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<h3>Display Companies approached for placements</h3>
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
$prog_name= $_SESSION['prog_name'];
// Dont show the table at the beginning
$begin_program=0;
?>

<FORM method="POST">
        <p>
           Program : <label style="background-color:#C0C0C0;"><?PHP echo $prog_name; ?></label>
        </p>

        <p>
            Course : <select name="batch_code" id="batch_code">
             <option value="">Select...</option>
             <?php 
             require_once('conn_common.php');
             $result_list = mysqli_query($conn_common,"SELECT batch_code FROM tbl_batches WHERE prog_name='$prog_name' ORDER BY batch_code");

             while($row = mysqli_fetch_array($result_list,MYSQLI_NUM)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
            <?php endwhile;?>
         </select>
        </p>

		<p>
		     &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type="submit" id="submit" name="submit" value="submit">
		</p>
</FORM>
<?php
if (isset($_POST['submit'])){
$batch_code=$_POST['batch_code'];
$begin_program=1;
$sr_no=0;
$no_of_positions=0;
$no_of_students_applied=0;
$no_of_students_placed=0;
$selection_percentage=0;
include_once("conn_common.php");
     $sqlQuery = "SELECT * FROM tbl_placement_data_companies WHERE prog_name='$prog_name' AND batch_code='$batch_code' 
	              ORDER BY offer_date ASC";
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
		  <th style='width:30px'>Program</th>
		  <th style='width:50px'>Batch</th>
		  <th style='width:150px'>Company name</th>
		  <th style='width:110px'>Job date</th>
		  <th style='width:150px'>Job description</th>
		  <th style='width:50px'>No.of positions</th>
		  <th style='width:70px'>Students applied</th>
		  <th style='width:200px'>Names of students</th>
		  <th style='width:270px'>Current status</th>
		  <th style='width:60px'>Status date</th>
		  <th style='width:50px'>Students selected</th>
		  <th style='width:250px'>Remarks</th>
		</tr>
	  </thead>
	  
	<tbody>
		<?php while( $record = mysqli_fetch_assoc($resultSet) ) {
		         $sr_no=$sr_no+1; 
                 $no_of_positions = $no_of_positions + $record['no_of_jobs'];
                 $no_of_students_applied = $no_of_students_applied + $record['no_of_applications'];
                 $no_of_students_placed = $no_of_students_placed + $record['students_selected'];
           ?>
		   <tr id="<?php echo $record ['id']; ?>">
		   <td align='center' style='width:30px'><?php echo $sr_no; ?></td>
		   <td align='center'><?php echo $record ['prog_name']; ?></td>
		   <td align='center'><?php echo $record ['batch_code']; ?></td>
		   <td ><?php echo $record ['company_name']; ?></td>
		   <td align='center'><?php echo $record ['offer_date']; ?></td>  				   				   				  
		   <td ><?php echo $record ['designation']; ?></td>
		   <td align='center'><?php echo $record ['no_of_jobs']; ?></td>
		   <td align='center'><?php echo $record ['no_of_applications']; ?></td>
		   <td ><?php echo $record ['student_name']; ?></td>
		   <td ><?php echo $record ['current_status']; ?></td>
		   <td align='center'><?php echo $record ['status_date']; ?></td>
		   <td align='center'><?php echo $record ['students_selected']; ?></td>
		   <td ><?php echo $record ['remarks']; ?></td>
		   </tr>
		<?php } ?>	
 
	  <thead>
		<tr>
		  <th style='width:30px'></th>
		  <th style='width:30px'></th>
		  <th style='width:50px'></th>
		  <th style='width:150px'></th>
		  <th style='width:110px'></th>
		  <th style='width:150px'></th>
		  <th align='center' style='width:50px'><?php echo $no_of_positions; ?></th>
		  <th align='center' style='width:70px'><?php echo $no_of_students_applied; ?></th>
		  <th style='width:200px'></th>
		  <th style='width:270px'></th>
		  <th style='width:60px'></th>
		  <th align='center' style='width:50px'><?php echo $no_of_students_placed; ?></th>
          <?php  $selection_percentage = $no_of_students_placed*100/$no_of_positions;
                 $selection_percentage = round($selection_percentage,2);
           ?>
		  <th align='center' style='width:250px'><?php echo $selection_percentage; ?>%</th>
		</tr>
	  </thead>
               
  	  </tbody>
	</table>



<?php
}
?>

</body>
</html>
