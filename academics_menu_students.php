<!DOCTYPE html>
<html>
<title>Learning Resources</title>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-43LFLPHKYM');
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
			<?php
			 if($prog_name=="MBA") {
				echo "<li><a href='https://drive.google.com/drive/u/0/folders/1BxKvHlCGMUzol1n57J3p0rpmsY-kk7TG'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
			 } else if ($prog_name=='BMS'){
				echo "<li><a href='https://drive.google.com/drive/folders/1sGXahoiaFDBvIb2kcnI9Hr1YWisePlTJ?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
			 } else if($prog_name=='BMS_CABA') {
				echo "<li><a href='https://drive.google.com/drive/folders/1V64_tHwOcByumzo2ukyXMiPn5NT1F-LA?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li><BR>";
			 } else if($prog_name=='BMS_ECSC') {
				echo "<li><a href='https://drive.google.com/drive/folders/1rxqAI3GuXeCuIrY-8AZq_IxJEQi9PYOu?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li><BR>";
			 } else if ($prog_name=='BBA_IB'){
				echo "<li><a href='https://drive.google.com/drive/folders/1HQcqHPsmjhWq7fgSy5O9mAcgmxX5SUNM?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
			 } else if ($prog_name=='BCOM_BA'){
				echo "<li><a href='https://drive.google.com/drive/folders/1tQ9zNmgc9zIhWIKQ6dc91AbaA0Wy8z94?usp=drive_link'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
			 } else if ($prog_name=='BCOM_BFSI'){
				echo "<li><a href='https://drive.google.com/drive/folders/1hpaLN_Ae151dv8VCci1HpJ7POEtZYPP6?usp=drive_link'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
			 } else if ($prog_name=='MMS') {
				echo "<li><a href='https://drive.google.com/drive/folders/1YTRC1S0lTcCtikeCRAc_sZVfrIO7JzF0?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";	 		 
			 } else if ($prog_name=='Corporate') {
				echo "<li><a href='https://drive.google.com/drive/folders/1cDyDVfC6ufDDtaOcBRF-sOgp1r9Vd7GI?usp=share_link'>Course Syllabi, Academic Calendar and Time Tables</a></li>";	 		 
			 } else {
				echo "<li><a href='https://drive.google.com/drive/folders/1RZ88-Yr2ZkHel_Bv0u8vWd_kj4grYbla?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";	 		 
			 }
			 ?>
        </ul>
		<ul id="menu2" class="menu">
		    <li><a href="library_menu.php">Library Menu</a></li><BR>
			<?php
			 if($prog_name=="MBA") {
    	    	echo "<li><a href='https://drive.google.com/drive/folders/1MfhLTb7sgTSkyiPCrkb2rOd-drkVTjZd?usp=sharing'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='BMS') {
				echo "<li><a href='https://drive.google.com/drive/folders/1Qs43i84uEnt10x0Ua_hKmaHQHg0c3w-Y?usp=sharing'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='BMS_CABA') {
				echo "<li><a href='https://drive.google.com/drive/folders/14WcZRAKatN-RebwDorH-bTGha3YTjdse?usp=sharing'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='BMS_ECSC') {
				echo "<li><a href='https://drive.google.com/drive/folders/14WcZRAKatN-RebwDorH-bTGha3YTjdse?usp=sharing'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='BBA_IB') {
				echo "<li><a href='https://drive.google.com/drive/folders/1Gwt5c-fBkGetqZg8yPFyo9Zkv9OrlUgQ?usp=sharing'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='BCOM_BA') {
				echo "<li><a href='https://drive.google.com/drive/folders/1orlNuZMstYMxtQjEkKlg0tPx7dN-lMq9?usp=drive_link'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='BCOM_BFSI') {
				echo "<li><a href='https://drive.google.com/drive/folders/19zxMOKafsI655Oi-Qlrn7mPbzOs4Ku88?usp=drive_link'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='BCOM_HCM') {
				echo "<li><a href='https://drive.google.com/drive/folders/1CUJemeEOAiNYVcuzdr1wynBPVesw2UU-?usp=drive_link'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='MMS'){
				echo "<li><a href='https://drive.google.com/drive/folders/1rfvA8o5MAeTtT6nEoah7ErNx9tlFBXAd?usp=sharing'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='Corporate'){
				echo "<li><a href='https://drive.google.com/drive/folders/1Z_VHDyv96ATna8X2wKgmtoBIb9hL65rH?usp=sharing'>Learning Resources</a></li>";
			 } else {
				echo "<li><a href='https://drive.google.com/drive/folders/1EQ0CXkTIYxxRzFuFBQmS96wx28mEkgZz?usp=sharing'>Learning Resources</a></li><BR>";	 
			 }				 
         	?>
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
			 } else if($prog_name=='MMS'){
				echo "<li><a href='https://drive.google.com/drive/folders/14IzncKtUcLzPQ7Ljq0MLYAWloZX0lY-Y?usp=sharing'>Download Exam paper</a></li>";
             }	else {
				echo "<li><a href='https://drive.google.com/drive/folders/1PXvIfGECZRvLRCdkd-EA_wlZT7MVJ7vs?usp=sharing'>Download Exam paper</a></li>";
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
