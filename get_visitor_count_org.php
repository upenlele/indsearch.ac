<?php  
	$conn_common = mysqli_connect("localhost", "indsearch", "Bavdhan@2022");
	mysqli_select_db($conn_common, "indsearch");
    	   $visitor_query=mysqli_query($conn_common,"SELECT * FROM visitor_count_indsearch_org");
	       $visitor_record=mysqli_fetch_array($visitor_query,MYSQLI_NUM);
	       $no_of_visits=$visitor_record[0];
?>
