<html>
<title>List of placed students - MBA</title>
<head>
    <!-- Google tag (gtag.js) created for new indsearch.org website on 3rd July 2023 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-LV07Z0TC3E"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-LV07Z0TC3E');
    </script>
</head>

<h1 align='center'>List of placed students - MBA</h1>

<body>

<?php
$conn_common = mysqli_connect("localhost", "indsearch", "Bavdhan@2022");
	 if (!$conn_common) {
	    die("Could not connect: " . mysqli_error());
	   } else {
 	   mysqli_select_db($conn_common, "indsearch");
     } 

$conn = mysqli_connect("localhost", "indsearch", "Bavdhan@2022");
	 if (!$conn_common) {
	    die("Could not connect: " . mysqli_error());
	   } else {
 	   mysqli_select_db($conn, "indsearch_mba");
     } 


$sr_no = 0;
$dummy="";
$dummy1="Total";
echo "<table align='center' border='2' style='font-size:18px;'>"; 
echo "<th>Sr.No.</th><th>Photo</th><th>Student Name</th><th>Batch</th><th>Specialization</th><th>Company";

$placement_result=mysqli_query($conn_common,"SELECT * FROM tbl_placement_data_students WHERE prog_name='MBA' and company_name<>'NA' 
                               ORDER BY batch_code DESC, joining_date DESC, prn_no ASC");
							   
while ($placement_row=mysqli_fetch_array($placement_result,MYSQLI_NUM))
{
	$prn_no=$placement_row[0];
    $student_query=mysqli_query($conn,"SELECT student_name FROM tbl_students WHERE prn_no='$prn_no'");
    $student_record=mysqli_fetch_array($student_query,MYSQLI_NUM);
	$student_name=$student_record[0];
	$student_name_placements=$placement_row[1];
	$batch_code=$placement_row[4];
	$specialization=$placement_row[5];
    $company_name=$placement_row[6];
    $photo_dir = "data/students/photos/";
    $photo_file=$photo_dir.rtrim($student_name)."_".rtrim($prn_no).".jpg";
    // Print record;   
       $sr_no=$sr_no+1;		
	   echo "<tr>";  
       echo "<td align='center' style='width:40px'>".$sr_no."</td>";
       echo "<td><img src='$photo_file' align='center' style='width:100px;height:100px;'></td>";
//       echo "<td align='center' style='width:40px'>".$prn_no."</td>";   
       echo "<td align='left' style='width:250px'>".$student_name_placements."</td>";   
       echo "<td align='center' style='width:90px'>".$batch_code."</td>";   
       echo "<td align='center' style='width:80px'>".$specialization."</td>";   
       echo "<td align='left' style='width:200px'>".$company_name."</td>";   
       echo "</tr>";
}
echo "</table>";

?>

</body>
</html>
