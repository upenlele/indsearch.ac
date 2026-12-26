<!DOCTYPE html>
<html>
<title>Library Menu</title>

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
	
	?>
	<body>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>Library Menu</h2>
		<ul id="menu1" class="menu">
            <li><a href="http://indsearch.ac/Library_website/index.htm">IndSearch Library</a></li><BR>
            <li><a href="https://jgateplus.com/home/">Link to JGATE System</a></li>
						            Username: costuser, Password: costuser620459079
			<li><a href="http://indsearchlibrary.ourlib.in/">Koha OPAC link</a></li><BR>
			<li><a href="https://shodhganga.inflibnet.ac.in/">Shodh Ganga</a></li>
			<li><a href="https://ess.inflibnet.ac.in/">e Shodh Sindhu</a></li>
			<li><a href="https://ndl.iitkgp.ac.in/">National Digital Library</a></li>
			<li><a href="https://www.swayamprabha.gov.in/">Swayam Prabha</a></li>
			<li><a href="https://play.google.com/store/apps/details?id=national.digital.library">Rashtriya e-Pustakalaya</a></li>
        </ul>
		</form>
	<?php	
	if ($role=="student" || $role=="placement_officer"){
	?>
     <form id="form2" name="form2" method="post" action="academics_menu_students.php" >
         <tr>
         <p> </p>
          <td><input type="submit" name="exit" id="exit" value="Back to Academics Menu" /></td>
         </tr>
     </form>
	 <?php
	 } else {
	 ?>
     <form id="form2" name="form2" method="post" action="academics_menu.php" >
         <tr>
         <p> </p>
          <td><input type="submit" name="exit" id="exit" value="Back to Academics Menu" /></td>
         </tr>
     </form>
     <?php
	 }
     ?>	 
</body>
</html>
