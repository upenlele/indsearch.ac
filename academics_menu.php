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
	include('check_user.php');
	include('check_user_inactive.php');
	$username = $_SESSION['un'];
	$role = $_SESSION['role'];
	$prog_name = $_SESSION['prog_name'];  
	?>
	<body>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>Academic Information</h2>
		<ul id="menu1" class="menu">
<!--			<li><a href="display_syllabus_structure.php?action">Display Syllabus Structure</a></li>		-->
			<?php
			 if($prog_name=="MBA") {
				echo "<li><a href='https://drive.google.com/drive/u/0/folders/1BxKvHlCGMUzol1n57J3p0rpmsY-kk7TG'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
				if ($role=="coordinator" OR $role=="admin" OR $role=="faculty" OR $role="placement_coordinator"){
			    echo "<li><a href='https://drive.google.com/open?id=1NJKjQXsLd5-zvmvh_dE4pME9a8aPNGq9'>Academic Record</a></li>";	
                }				
			 } else if ($prog_name=='BMS'){
				echo "<li><a href='https://drive.google.com/drive/folders/1sGXahoiaFDBvIb2kcnI9Hr1YWisePlTJ?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
				if ($role=="coordinator" OR $role=="admin" OR $role=="faculty" OR $role="placement_coordinator"){
			    echo "<li><a href='https://drive.google.com/drive/folders/11TVsHLhohHrGo-AodJXOkSc7iXpEmVdo?usp=sharing'>Academic Record</a></li>";	
                }				
			 } else if ($prog_name=='BMS_CABA'){
				echo "<li><a href='https://drive.google.com/drive/folders/1V64_tHwOcByumzo2ukyXMiPn5NT1F-LA?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
				if ($role=="coordinator" OR $role=="admin" OR $role=="faculty" OR $role="placement_coordinator"){
			    echo "<li><a href='https://drive.google.com/drive/folders/19__8CT086ojRncpvNtxI85wvNPnRPxTC?usp=sharing'>Academic Record</a></li>";	
                }				
			 } else if ($prog_name=='BMS_ECSC'){
				echo "<li><a href='https://drive.google.com/drive/folders/1rxqAI3GuXeCuIrY-8AZq_IxJEQi9PYOu?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
				if ($role=="coordinator" OR $role=="admin" OR $role=="faculty" OR $role="placement_coordinator"){
			    echo "<li><a href='https://drive.google.com/drive/folders/13l5Iw5UQ8xfiLfbguEHneuDmnctGnDk3?usp=sharing'>Academic Record</a></li>";	
                }				
			 } else if ($prog_name=='BBA_IB'){
				echo "<li><a href='https://drive.google.com/drive/folders/1HQcqHPsmjhWq7fgSy5O9mAcgmxX5SUNM?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
				if ($role=="coordinator" OR $role=="admin" OR $role=="faculty" OR $role="placement_coordinator"){
			    echo "<li><a href='https://drive.google.com/drive/folders/1jYvr1fogZq6nD65JHWoIeg7k7mQE9VF9?usp=sharing'>Academic Record</a></li>";	
                }				
			 } else if ($prog_name=='BCOM_BFSI'){
				echo "<li><a href='https://drive.google.com/drive/folders/1CATN2j4hqYuMIdQ-yplFDPpPDFoi2OLX?usp=drive_link'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
				if ($role=="coordinator" OR $role=="admin" OR $role=="faculty" OR $role="placement_coordinator"){
			    echo "<li><a href='https://drive.google.com/drive/folders/1cpEdOUiioJjJpw7IXVdZNzheaL-t36_P?usp=drive_link'>Academic Record</a></li>";	
                }				
			 } else if ($prog_name=='BCOM_BA'){
				echo "<li><a href='https://drive.google.com/drive/folders/1pU2wpAZeczw2xJcwzkvKBDdSpMDwcW_w?usp=drive_link'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
				if ($role=="coordinator" OR $role=="admin" OR $role=="faculty" OR $role="placement_coordinator"){
			    echo "<li><a href='https://drive.google.com/drive/folders/1452FZdtSAeh4dIvD7JeJM7jR9gbTQ0XY?usp=drive_link'>Academic Record</a></li>";	
                }				
			 } else if ($prog_name=='BCOM_HCM'){
				echo "<li><a href='https://drive.google.com/drive/folders/1Jz7woGTZqehODjjryIPidSItLRo2-d0T?usp=drive_link'>Course Syllabi, Academic Calendar and Time Tables</a></li>";
				if ($role=="coordinator" OR $role=="admin" OR $role=="faculty" OR $role="placement_coordinator"){
			    echo "<li><a href='https://drive.google.com/drive/folders/1VxXvWCzieOkGfE2imUltpCg8nUgnHsPJ?usp=drive_link'>Academic Record</a></li>";	
                }				
			 } else if ($prog_name=='MMS'){
				echo "<li><a href='https://drive.google.com/drive/folders/1YTRC1S0lTcCtikeCRAc_sZVfrIO7JzF0?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";	 		 
				if ($role=="coordinator" OR $role=="admin" OR $role=="faculty" OR $role="placement_coordinator"){
			    echo "<li><a href='https://drive.google.com/drive/folders/1eqDcMNVpqXe6Q6pg6PT9KZwLE0i30u0p?usp=sharing'>Academic Record</a></li>";	
                }				
			 } else {
				echo "<li><a href='https://drive.google.com/drive/folders/1Nyi6mR74gY55vRquQiP7Hsu_oNVt7HNP?usp=sharing'>Course Syllabi, Academic Calendar and Time Tables</a></li>";	 		 
				if ($role=="coordinator" OR $role=="admin" OR $role=="faculty" OR $role="placement_coordinator"){
			    echo "<li><a href='https://drive.google.com/drive/folders/1nJ_cD4jCTzsUvfL0TCHgkBzhqUT-Y2c4?usp=sharing'>Academic Record</a></li>";	
                }						       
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
			 } else if($prog_name=='BCOM_BFSI') {
				echo "<li><a href='https://drive.google.com/drive/folders/19zxMOKafsI655Oi-Qlrn7mPbzOs4Ku88?usp=drive_link'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='BCOM_BA') {
				echo "<li><a href='https://drive.google.com/drive/folders/1orlNuZMstYMxtQjEkKlg0tPx7dN-lMq9?usp=drive_link'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='BCOM_HCM') {
				echo "<li><a href='https://drive.google.com/drive/folders/1CUJemeEOAiNYVcuzdr1wynBPVesw2UU-?usp=drive_link'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='MMS'){
				echo "<li><a href='https://drive.google.com/drive/folders/1rfvA8o5MAeTtT6nEoah7ErNx9tlFBXAd?usp=sharing'>Learning Resources</a></li><BR>";
			 } else if($prog_name=='Corporate'){
				echo "<li><a href='https://drive.google.com/drive/folders/1PWTQ03vSki2WIH24q1O9JFlZtV7yzkW0?usp=sharing'>Learning Resources</a></li><BR>";
			 } else {
				echo "<li><a href='https://drive.google.com/drive/folders/1EQ0CXkTIYxxRzFuFBQmS96wx28mEkgZz?usp=sharing'>Learning Resources</a></li><BR>";	 
			 }				 
			 if($role<>"student"){
				 if($prog_name=="MBA") {
					echo "<li><a href='https://drive.google.com/open?id=1q-4JU3DfqUJpk2dBssFtpzk2cmip_DoU'>Repository of Recorded Lectures</a></li>";
				 } else {
					echo "<li><a href='https://drive.google.com/open?id=1AY5hMHbKDi8r9aFSQmOMXx-2ege9-T_r'>Repository of Recorded Lectures</a></li>";
				 }			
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
