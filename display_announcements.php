<html>
<title>Important Announcements</title>
<h1>Important Announcements</h1>

<body>

<form id="form2" name="form2" method="post" action="menu.php" >
   <tr>
   <p> </p>
   <td><input type="submit" name="exit" id="exit" value="Back to Main Menu"></td>
   </tr>
</form>

<?php
require_once('conn.php');
$query_string = "SELECT * FROM tbl_announcements ORDER BY ann_id DESC";
$result = mysqli_query($conn,$query_string);
echo "<table border='2'>";
echo "<th style='width:20px'>Ann ID</th><th style='width:100px'>Ann Date</th><th style='width:200px'>Announcement</th><th style='width:70px'>Attachment</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $ann_id=$row[0];
   $ann_date=$row[1];
   $ann_descr=$row[2];
   $attachment=$row[3];
   $file_link_address = "data/announcements/".$attachment;
   echo "<td align='center' style='width:20px'>".$ann_id."</td>";
   echo "<td align='center' style='width:50px'>".$ann_date."</td>";   
   echo "<td align='left' style='width:500px'>".$ann_descr."</td>";
   if ($attachment !== "") {
   echo "<td> <a href='$file_link_address'>Download file</a></td>"; 
   } else {
   echo "<td>No file</td>";
   }
   echo "</tr>";
  }
echo "</table>";
?>

</body>
</html>