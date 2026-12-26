<!DOCTYPE html>
<html>
<title>Learning Resources</title>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RDBVCCPFVB"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RDBVCCPFVB');
</script>

  <head>
  	<meta charset="UTF-8">
		<title></title>
		<link rel="stylesheet" href="runnable.css">
	</head>

	<?php
	session_start();
	// Check if user is inactive for more than 15 minutes. In that case log him out.
	if(isset($_SESSION["name"])){
		if((time()-$_SESSION['last_login_timestamp'])>900){
			header("location:user_logout.php");
		} else{
			$_SESSION['last_login_timestamp']=time();
		}
	}else{
		header("location:user_logout.php");
	}
	
	$prog_name=$_SESSION['prog_name'];
	$role=$_SESSION['role'];
	$exam_flag="N";
	?>
	<body>
	
       <?php 
	     if ($exam_flag<>"Y") {
		?> 
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>Academic Information</h2>
		<ul id="menu1" class="menu">
<!--			<li><a href="display_syllabus_structure.php?action">Display Syllabus Structure</a></li>		-->
			<?php
			 if($prog_name=="MBA") {
				echo "<li><a href='https://drive.google.com/drive/u/0/folders/1BxKvHlCGMUzol1n57J3p0rpmsY-kk7TG'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
    	    	echo "<li><a href='https://drive.google.com/drive/folders/1MfhLTb7sgTSkyiPCrkb2rOd-drkVTjZd?usp=sharing'>Learning Resources</a></li>";
			 } else if ($prog_name=='BMS'){
				echo "<li><a href='https://drive.google.com/drive/folders/1sGXahoiaFDBvIb2kcnI9Hr1YWisePlTJ?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
				echo "<li><a href='https://drive.google.com/drive/folders/1Qs43i84uEnt10x0Ua_hKmaHQHg0c3w-Y?usp=sharing'>Learning Resources</a></li>";
			 } else if ($prog_name=='MMS'){
				echo "<li><a href='https://drive.google.com/drive/folders/1YTRC1S0lTcCtikeCRAc_sZVfrIO7JzF0?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";	 		 
				echo "<li><a href='https://drive.google.com/drive/folders/1rfvA8o5MAeTtT6nEoah7ErNx9tlFBXAd?usp=sharing'>Learning Resources</a></li>";
			 } else {
				echo "<li><a href='https://drive.google.com/drive/folders/1Nyi6mR74gY55vRquQiP7Hsu_oNVt7HNP?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";	 		 
				echo "<li><a href='https://drive.google.com/drive/folders/1EQ0CXkTIYxxRzFuFBQmS96wx28mEkgZz?usp=sharing'>Learning Resources</a></li>";
			 }
			 ?>
        </ul>
		<ul id="menu2" class="menu">
            <li><a href="http://indsearch.ac.in/Library_website/index.htm">IndSearch Library</a></li>
            <li><a href="https://jgateplus.com/home/">Link to JGATE System</a></li>
						            Username: costuser, Password: costuser620459079
			<li><a href="http://indsearchlibrary.firstray.in/">Koha OPAC link</a></li>
        </ul>
		</form>
         <?php 
		 } else {
		  ?>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>Download Exam Paper</h2>
		<ul id="menu2" class="menu">		
			<?php
			 if($prog_name=="MBA") {
    	    	echo "<li><a href='https://drive.google.com/drive/folders/1vnxqsdPbQJrgoi1ElA3VEUnRz5aO8S4K?usp=sharing'>Download Exam paper</a></li>";
			 } else if($prog_name=='BMS') {
				echo "<li><a href='https://drive.google.com/drive/folders/1Hc3wrgwAeraQTZlGqbJiL9dCd3MXZwVc?usp=sharing'>Download Exam paper</a></li>";
			 } else if ($prog_name=='MMS'){
				echo "<li><a href='https://drive.google.com/drive/folders/14IzncKtUcLzPQ7Ljq0MLYAWloZX0lY-Y?usp=sharing'>Download Exam paper</a></li>";
             }	else {
				echo "<li><a href='https://drive.google.com/drive/folders/1r2Uutd-u5XbfmYjygxeossTckNwTFxca?usp=sharing'>Download Exam paper</a></li>";
			 }
            ?>			 
        </ul>
		</form>
         <?php
		 }
		 ?>

     <form id="form2" name="form2" method="post" action="menu.php" >
         <tr>
         <p> </p>
          <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
         </tr>
     </form>
</body>
</html>