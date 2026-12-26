<!DOCTYPE html>
<html lang="ja">
  <head>
  	<meta charset="UTF-8">
		<title></title>
		<link rel="stylesheet" href="runnable.css">
	</head>
	<body>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>Student Information</h2>
		<ul id="menu" class="menu">
			<li><a href="display_current_students_list.php?action">Display current students</a></li>		
			<li><a href="search_all_students.php?action">Search ALL students</a></li>		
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