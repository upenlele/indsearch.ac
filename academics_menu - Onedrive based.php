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
				echo "<li><a href='https://indsearch-my.sharepoint.com/:f:/g/personal/upendralele_indsearch_org/Evztjsl5xXNMj6nsoQTUDMIBZxOdmy3sZ4Y9wOI4mReCOQ'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
		        echo "<li><a href='https://indsearch-my.sharepoint.com/:x:/g/personal/upendralele_indsearch_org/Ee_XVJn7r_tGiA-jTTbPNbsBL74Ou4sUE7jVFwkJDBlA7Q?e=ksNwqV'>Online Tutorials Schedule</a></li>"; 
			 } else {
				echo "<li><a href='...'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
		        echo "<li><a href='...'>Online Tutorials Schedule</a></li>"; 
			 }
			 ?>
        </ul>
		<ul id="menu2" class="menu">
            <li><a href="https://jgateplus.com/home/">Link to JGATE System</a></li>
						            Username: costuser, Password: costuser1047834404
			<li><a href="http://172.18.3.37/">Koha OPAC link</a></li>
			<?php
			 if($prog_name=="MBA") {
    	    	echo "<li><a href='https://indsearch-my.sharepoint.com/:f:/g/personal/upendralele_indsearch_org/ErXfO3O_JPFJpXnZ-OmKAwoBmq7so83FVEz_QcbOkrI3Lw'>Learning Resources</a></li>";
			 } else {
				echo "<li><a href='...'>Learning Resources</a></li>";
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