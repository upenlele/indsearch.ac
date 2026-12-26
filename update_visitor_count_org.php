<?php  
	$conn_common = mysqli_connect("localhost", "indsearch", "Bavdhan@2022");
	mysqli_select_db($conn_common, "indsearch");
	$visitor_query=mysqli_query($conn_common,"UPDATE visitor_count SET no_of_visits=$no_of_visits");	
?>
