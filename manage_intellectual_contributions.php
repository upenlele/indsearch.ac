<!DOCTYPE html>
<html>
<title>Add/Update Intellectual Contributions</title>
<h1>Add/Update Intellectual Contributions</h1>

<script type="text/javascript">
function validateForm()
{ var emp_initials=document.form1.emp_initials.value;
  if(emp_initials=="")
  { document.getElementById("errorMessage").innerHTML="Please enter your ID";return false;	}
}
</script>

<body>

<form id="form3" name="form3" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<p id="errorMessage" style="color:#C00; font-style:italic;"></p>


<?PHP 
session_start();
$emp_initials= $_SESSION['un'];
?>

<?PHP
if($_REQUEST['action']=='update')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_intellectual_contribution.php?emp_initials=<?PHP echo $_REQUEST['emp_initials']; ?>">
  <p>
  Faculty initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_initials" id="emp_initials" size=5 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['emp_initials']; ?>" >
  </p>
  <p>
  Publication number&nbsp&nbsp&nbsp&nbsp: <input type="number" name="ic_id" id="ic_id" size=4 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['ic_id']; ?>" >
   </p>
  <p>
  Publication type&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ic_type" id="ic_type" size=50 value="<?PHP echo $_REQUEST['ic_type']; ?>" >
  </p>
  
  <p class="formfield">
  <label for="ic_title">Publication title&nbsp:</label>
  <textarea name="ic_title" id="ic_title" rows="4" cols="50" ><?PHP echo $_REQUEST['ic_title']; ?></textarea>
  </p> 

  <p class="formfield">
  <label for="ic_citation_details">Citation details&nbsp:</label>
  <textarea name="ic_citation_details" id="ic_citation_details" rows="8" cols="50" ><?PHP echo $_REQUEST['ic_citation_details']; ?></textarea>
  </p> 
  
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
  Publisher/Journal&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ic_publisher_name" id="ic_publisher_name" size=100 value="<?PHP echo $_REQUEST['ic_publisher_name']; ?>" >
  </p>
  <p>
  Co-Author/s&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ic_co_authors" id="ic_co_authors" size=50 value="<?PHP echo $_REQUEST['ic_co_authors']; ?>" >
  </p>
  <p>
  Published on&nbsp&nbsp&nbsp&nbsp: <input type="date" name="ic_publication_date" id="ic_publication_date" value="<?PHP echo $_REQUEST['ic_publication_date']; ?>" >
  </p>
  <p>
  Indexing type&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ic_indexing" id="ic_indexing" size=50 value="<?PHP echo $_REQUEST['ic_indexing']; ?>" >
  </p>
   <p class="formfield">
  <label for="ic_publication_link">Publication Link&nbsp:</label>
  <textarea name="ic_publication_link" id="ic_publication_link" rows="8" cols="50" ><?PHP echo $_REQUEST['ic_publication_link']; ?></textarea>
  </p> 
  <p>
    <input type="submit" name="submit" id="submit" value="Update" >
  </p>
</form>

<?PHP
}
else if($_REQUEST['action']=='delete')
{
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="delete_intellectual_contribution.php?emp_initials=<?PHP echo $_REQUEST['emp_initials']; ?>"" onSubmit="return validateForm();">
  <p>
  Faculty initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_initials" id="emp_initials" size=5 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['emp_initials']; ?>" >
  </p>
  <p>
  Publication number&nbsp&nbsp&nbsp&nbsp: <input type="number" name="ic_id" id="ic_id" size=4 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['ic_id']; ?>" >
   </p>
  <p>
  Publication type (book,article)&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ic_type" id="ic_type" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['ic_type']; ?>" >
   </p>
  <p class="formfield">
  <label for="ic_title">Publication title&nbsp:</label>
  <textarea name="ic_title" id="ic_title" rows="4" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $_REQUEST['ic_title']; ?></textarea>
  </p> 

  <p class="formfield">
  <label for="ic_citation_details">Citation details&nbsp:</label>
  <textarea name="ic_citation_details" id="ic_citation_details" rows="8" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $_REQUEST['ic_citation_details']; ?></textarea>
  </p> 
  
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
  Publisher/Journal&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ic_publisher_name" id="ic_publisher_name" size=100 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['ic_publisher_name']; ?>" >
  </p>
  <p>
  Co-Author/s&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ic_co_authors" id="ic_co_authors" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['ic_co_authors']; ?>" >
  </p>
  <p>
  Published on&nbsp&nbsp&nbsp&nbsp: <input type="date" name="ic_publication_date" id="ic_publication_date" style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['ic_publication_date']; ?>" >
  </p>
  <p>
  Indexing type&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ic_indexing" id="ic_indexing" size=50 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $_REQUEST['ic_indexing']; ?>" >
  </p>
  <p class="formfield">
  <label for="ic_publication_link">Publication Link&nbsp:</label>
  <textarea name="ic_publication_link" id="ic_publication_link" rows="8" cols="50" style="background-color:#C0C0C0;" readonly="readonly"><?PHP echo $_REQUEST['ic_publication_link']; ?></textarea>
  </p> 
  <p>
    <input type="submit" name="submit" id="submit" value="Delete" >
  </p>
</form>

<?PHP
}
else {
require_once('conn_common.php');
$ic_query=mysqli_query($conn_common,"SELECT MAX(ic_id) FROM tbl_intellectual_contributions WHERE emp_initials='$emp_initials'");
$ic_row=mysqli_fetch_array($ic_query,MYSQLI_NUM);
$ic_id=$ic_row[0]+1;
?>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="update_intellectual_contribution.php" onSubmit="return validateForm();">
  <p>
  Faculty initials&nbsp&nbsp&nbsp&nbsp: <input type="text" name="emp_initials" id="emp_initials" size=5 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $emp_initials; ?>" >
  </p>
  <p>
  Publication number&nbsp&nbsp&nbsp&nbsp: <input type="number" name="ic_id" id="ic_id" size=4 style="background-color:#C0C0C0;" readonly="readonly" value="<?PHP echo $ic_id; ?>" >
   </p>
  <p>
  <td>Publication type&nbsp&nbsp&nbsp&nbsp: <select name="ic_type" id="ic_type" >
                                    <option value="Research Article">Research Article</option>
                                    <option value="Conference Paper">Conference Paper</option>
                                    <option value="Book Chapter">Book Chapter</option>
                                    <option value="Original Book">Original Book</option>
                                    <option value="Translated Book">Translated Book</option>
                                    <option value="Other type">Other type</option>
                            </select></td>
  </p>
  <p class="formfield">
  <label for="ic_title">Publication title&nbsp:</label>
  <textarea name="ic_title" id="ic_title" rows="4" cols="50" ></textarea>
  </p> 
  <p class="formfield">
  <label for="ic_citation_details">Citation details&nbsp:</label>
  <textarea name="ic_citation_details" id="ic_citation_details" rows="8" cols="50" ></textarea>
  </p> 
  <style>
   p.formfield * { vertical-align: top; }
  </style>
  <p>
  Publisher/Journal&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ic_publisher_name" id="ic_publisher_name" size=100 >
  </p>
  <p>
  Co-Author/s&nbsp&nbsp&nbsp&nbsp: <input type="text" name="ic_co_authors" id="ic_co_authors" size=50 >
  </p>
  <p>
  Published on&nbsp&nbsp&nbsp&nbsp: <input type="date" name="ic_publication_date" id="ic_publication_date" value="2001-12-31" >
  </p>
  <p>
  <td>Indexing type&nbsp&nbsp&nbsp&nbsp: <select name="ic_indexing" id="ic_indexing" >
                                    <option value="Scopus-Indexed">Scopus Indexed</option>
                                    <option value="Others">Others</option>
                            </select></td>  
  </p>
  <p class="formfield">
  <label for="ic_publication_link">Publication Link&nbsp:</label>
  <textarea name="ic_publication_link" id="ic_publication_link" rows="8" cols="50" ></textarea>
  </p> 
  <p>
    <input type="submit" name="submit" id="submit" value="Submit" >
  </p>
</form>

<?PHP } ?>

<?php
require_once('conn_common.php');
if(isset($_POST['submit']))
{
$emp_initials = $_POST['emp_initials'];
$ic_id = $_POST['ic_id'];
$ic_type = $_POST['ic_type'];
$ic_title = html_entities($_POST['ic_title'],ENT_SUBSTITUTE);
$ic_citation_details = html_entities($_POST['ic_citation_details'],ENT_SUBSTITUTE);
$ic_publisher_name = html_entities($_POST['ic_publisher_name'],ENT_SUBSTITUTE);
$ic_co_authors = html_entities($_POST['ic_co_authors'],ENT_SUBSTITUTE);
$ic_publication_date = $_POST['ic_publication_date'];
$ic_indexing = $_POST['ic_indexing'];
$ic_publication_link = $_POST['ic_publication_link'];
}
// Display IC list
$result = mysqli_query($conn_common,"SELECT * FROM tbl_intellectual_contributions WHERE emp_initials='$emp_initials' ORDER BY ic_id DESC");
echo "<table border='2'>";
echo "<th>Sr.No.</th><th>Title</th><th>Citation details</th><th>Co Authors</th><th style='width:150px'>Link</th>";
while($row=mysqli_fetch_array($result,MYSQLI_NUM))
{ echo "<tr>";
   $emp_initials =$row[0];
   $ic_id =$row[1];
   $ic_type =$row[2];
   $ic_title =$row[3];
   $ic_citation_details =$row[4];
   $ic_publisher_name =$row[5];
   $ic_co_authors =$row[6];
   $ic_publication_date =$row[7];
   $ic_indexing =$row[8];
   $ic_points =$row[9];
   $ic_publication_link =$row[10];
   echo "<td align='center'>".$ic_id."</td>";
   echo "<td align='left'>".$ic_title."</td>";
   echo "<td align='left'>".$ic_citation_details."</td>";
   echo "<td align='center'>".$ic_co_authors."</td>";
   echo "<td align='left' style='width:150px'>".$ic_publication_link."</td>";
   echo "<td><a href='manage_intellectual_contributions.php?action=update&emp_initials=$emp_initials&ic_id=$ic_id&ic_type=$ic_type
                             &ic_title=$ic_title&ic_citation_details=$ic_citation_details&ic_publisher_name=$ic_publisher_name
							 &ic_co_authors=$ic_co_authors&ic_publication_date=$ic_publication_date&ic_indexing=$ic_indexing
							 &ic_publication_link=$ic_publication_link'>Update</a></td>";
   echo "<td><a href='manage_intellectual_contributions.php?action=delete&emp_initials=$emp_initials&ic_id=$ic_id&ic_type=$ic_type
                             &ic_title=$ic_title&ic_citation_details=$ic_citation_details&ic_publisher_name=$ic_publisher_name
							 &ic_co_authors=$ic_co_authors&ic_publication_date=$ic_publication_date&ic_indexing=$ic_indexing
							 &ic_publication_link=$ic_publication_link'>Delete</a></td>";
   echo "</tr>";
	}
echo "</table>";
?>
</body>
</html>
