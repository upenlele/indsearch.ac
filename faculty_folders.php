<!DOCTYPE html>
<html lang="ja">
  <head>
  	<meta charset="UTF-8">
		<title></title>
		<link rel="stylesheet" href="runnable.css">
	</head>
	<body>
	<?php
	session_start();
	$faculty_initials=$_SESSION['un'];
	switch($faculty_initials) {
		case ("ac"):
		  $url="https://drive.google.com/open?id=1PKgl4Bpitu1KQ3ocsK-QdZM-R4eO6YRk";
		  break;
		case ("at"):
		  $url="https://drive.google.com/open?id=1WvzBHGIH6CniNPgpxPR6kpViPN469vBy";
		  break;
	    case ("gg"):
		  $url="https://drive.google.com/open?id=12ptXSEHoSNxJwhSj6p6WBU0JsZXc6N26";
		  break;
		case ("hg"):
		  $url="https://drive.google.com/open?id=1xegEimNancpqxFADoTxNXnCqOnazqVrw";
		  break;
		case ("jp"):
		  $url="https://drive.google.com/open?id=1E8rLkuvLhhxWPGP3v_EOii00xOED8e_2";
		  break;
		case ("ns"):
		  $url="https://drive.google.com/open?id=1Yc8o9uaEKsx7MZk-u6La1u7wRJEWifdX";
		  break;
		case ("rg"):
		  $url="https://drive.google.com/open?id=1kUwACoo4EKUcH4XBMouUyLVVDVBOF5Mx";
		  break;
		case ("si"):
		  $url="https://drive.google.com/open?id=19hYLfqPmaeeaea58xhUYWkZ2mzlTH69K";
		  break;
		case ("ss"):
		  $url="https://drive.google.com/open?id=12rY9bhM-72YfdRRUMOqH_fqEWycQ_48W";
		  break;
		case ("sg"):
		  $url="https://drive.google.com/open?id=1dQEeiW5U2347E1vV4mTVFOhId118jppW";
		  break;
		case ("ul"):
		  $url="https://drive.google.com/open?id=1iT_3MTFqHbSXwAseFXbOdyznDmZAkrHy";
		  break;
		case ("vg"):
		  $url="https://drive.google.com/open?id=1U7Z3_GxQZrU8NgVtkcjTdu-bVDj_siuu";
		  break;
		case ("vp"):
		  $url="https://drive.google.com/open?id=1e65HsbVJICw_CR0DDAD6l1UlWPH5RFiZ";
		  break;
	}
	?>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>My documents</h2>
		<ul id="menu" class="menu">
			<li><a href="<?php echo $url ?>">Link to my documents</a></li>		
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