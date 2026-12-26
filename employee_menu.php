<!DOCTYPE html>
<html lang="ja">
  <head>
  	<meta charset="UTF-8">
		<title></title>
		<link rel="stylesheet" href="runnable.css">
	</head>
	<body>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>Employee Sub Menu</h2>
		<ul id="menu" class="menu">
			<li><a href="modify_employee.php?action">View/Update my Information</a></li>		
        </ul>
		<ul id="menu1" class="menu">
			<li><a href="faculty_folders.php">My documents Link</a></li>
        </ul>

		<ul id="menu2" class="menu">
			<li><a href="search_employees.php?action">Telephone Directory</a></li>		
        </ul>
		<ul id="menu3" class="menu">
			<li><a href="https://drive.google.com/drive/folders/1fX1iF9Cy-kxhpUjBCgKoyfLaBWPquVFw?usp=sharing">Forms and Templates</a></li>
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