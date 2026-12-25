<!DOCTYPE html>
<html lang="ja">
  <head>
  	<meta charset="UTF-8">
		<title></title>
		<link rel="stylesheet" href="runnable.css">
	</head>
	<?php
	session_start();
	$prog_name=$_SESSION['prog_name'];
	?>
	<body>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>Academic Information</h2>
		<ul id="menu1" class="menu">
			<li><a href="display_syllabus_structure.php?action">Display Syllabus Structure</a></li>		
			<?php
			 if($prog_name=="MBA") {
				echo "<li><a href='https://drive.google.com/drive/u/0/folders/1BxKvHlCGMUzol1n57J3p0rpmsY-kk7TG'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
		        echo "<li><a href='https://drive.google.com/open?id=1C9pgnP6srDVKzPaXHeMhnchX6lIdMiYsjna5eJDskY8'>Online Tutorials Schedule</a></li>"; 
			 } else if ($prog_name="BMS") {
				echo "<li><a href='https://drive.google.com/drive/folders/1sGXahoiaFDBvIb2kcnI9Hr1YWisePlTJ?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
			 } else {
				echo "<li><a href='https://drive.google.com/drive/folders/1YTRC1S0lTcCtikeCRAc_sZVfrIO7JzF0?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";	 
			 }
			 ?>
        </ul>
		<ul id="menu2" class="menu">
            <li><a href="https://jgateplus.com/home/">Link to JGATE System</a></li>
						            Username: costuser, Password: costuser1047834404
			<li><a href="http://172.18.3.37/">Koha OPAC link</a></li>
			<?php
			 if($prog_name=="MBA") {
    	    	echo "<li><a href='https://drive.google.com/drive/folders/1MfhLTb7sgTSkyiPCrkb2rOd-drkVTjZd?usp=sharing'>Learning Resources</a></li>";
			 } else if ($prog_name=='BMS') {
				echo "<li><a href='https://drive.google.com/drive/folders/1Qs43i84uEnt10x0Ua_hKmaHQHg0c3w-Y?usp=sharing'>Learning Resources</a></li>";
			 } else {
				echo "<li><a href='https://drive.google.com/drive/folders/1rfvA8o5MAeTtT6nEoah7ErNx9tlFBXAd?usp=sharing'>Learning Resources</a></li>";
			 }				 
			?>
        </ul>
		</form>
     <form id="form2" name="form2" method="post" action="menu.php" >
         <tr>
         <p> </p>
          <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
         </tr>
     </form>
</body>
</html>