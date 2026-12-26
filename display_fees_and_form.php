<html>
<title>Display my fees and admission form</title>
<h1>Display my fees and admission form</h1>
<head>
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
</head>

<body>
<?PHP 
session_start();
$prn_no=$_SESSION['un'];
$prog_name=$_SESSION['prog_name'];
$role=$_SESSION['role'];
require_once('conn.php');
$query=mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
$record=mysqli_fetch_array($query,MYSQLI_NUM);
$student_name=$record[0];
?>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>


<form action="" method="post">
   <tr>
   <p>
      PRN No. : <input type="text" name="prn_no" id="prn_no" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $prn_no; ?>"> 
   </p>

   <p>
      Name : <input type="text" name="student_name" id="student_name" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $student_name; ?>"> 
   </p>

	<p> 										  
   <td><input type="submit" name="search" id="search" value="Display my fees and admission form"></td>
    </p>
   </tr>
</form>

<?php
if(isset($_POST['search'])) {
	$transcripts_dir = "data/students/fees/".$prog_name."/";
    $transcript_file=$transcripts_dir.rtrim($prn_no).".pdf";
	echo "<BR><BR>";
    if (file_exists($transcript_file)) {
      echo "<td align='center'><a href='$transcript_file'>View/Download file</a></td>"; 
     } else {
      echo "<td align='center'>File not found.</td>";
     }   
  }
?>

</body>
</html>
