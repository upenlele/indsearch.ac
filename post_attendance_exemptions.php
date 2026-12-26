<html>
<title>Attendance Exemptions posting</title>
<h1>Attendance Exemptions posting</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
session_start();
$role=$_SESSION['role'];
$prn_no=$_SESSION['un'];
?>
<form id="form1" name="form1" method="post" >
   <tr>
   <p> </p>
  <td>Student : <select name="prn_no" id="prn_no">
              <option value="">Select Student ...</option>
             <?php 
             require_once('conn.php');
             $result_list = mysqli_query($conn,"SELECT prn_no,student_name FROM tbl_students WHERE student_status='Registered' ORDER BY student_name");
             while($row = mysqli_fetch_array($result_list)):;?>
            <option value="<?php echo $row[0];?>"><?php echo $row[1];?></option>
            <?php endwhile;?>
         </select></td>  
   <p> </p>
   <p> </p>
   <td>From date :&nbsp&nbsp<input type="date" name="from_date" id="from_date" ></td>   
   <p> </p>
   <p> </p>
   <td>To date :&nbsp&nbsp<input type="date" name="to_date" id="to_date" ></td>   
   <p> </p>
   <p> </p>
   <td>Start time :&nbsp&nbsp<input type="time" name="start_time" id="start_time" ></td>   
   <p> </p>
   <p> </p>
   <td>End time :&nbsp&nbsp<input type="time" name="end_time" id="end_time" ></td>   
   <p> </p>

   <td><input type="submit" name="submit" id="submit" value="Post exemptions"></td>
   </tr>
</form>

<?php
if(isset($_POST['submit']))
{
$prn_no=$_POST['prn_no'];
$from_date=$_POST['from_date'];
$to_date=$_POST['to_date'];
$start_time=$_POST['start_time'];
$end_time=$_POST['end_time'];

require_once('conn.php');

$course_result=mysqli_query($conn,"UPDATE tbl_student_attendance SET attendance_status='E' WHERE prn_no='$prn_no' AND session_date>='$from_date'  
                  AND session_date<='$to_date' AND from_time>='$start_time' AND to_time<='$end_time'");
}
?>

</body>
</html>
