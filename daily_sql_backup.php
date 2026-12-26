<HTML>
<HEAD>
</HEAD>

<BODY>
   
<?php
error_reporting(0);
session_start();
?>
   <h2> Download Databases </h2>
   <form id='form1' name='form1' method='POST' enctype="multipart/form-data" action="export_databases.php?DbName=<?PHP echo $_REQUEST['DbName']; ?>" >

      Select Database:&nbsp&nbsp<select name='DbName' id='DbName'>
                                  <option value=''>Select ...</option>
                                  <option value='indsearch'>indsearch</option>
                                  <option value='indsearch_mba'>indsearch_mba</option>
                                  <option value='indsearch_bba_ib'>indsearch_bba_ib</option>
                                  <option value='indsearch_bms'>indsearch_bms</option>
                                  <option value='indsearch_bms_caba'>indsearch_bms_caba</option>
                                  <option value='indsearch_bms_ecsc'>indsearch_bms_ecsc</option>
                                  <option value='indsearch_bcom_ba'>indsearch_bcom_ba</option>
                                  <option value='indsearch_bcom_bfsi'>indsearch_bcom_bfsi</option>
                                  <option value='indsearch_bcom_hcm'>indsearch_bcom_hcm</option>
                                  <option value='indsearch_pgdbm'>indsearch_pgdbm</option>
                                  <option value='indsearch_pgdcm'>indsearch_pgdcm</option>
                                  <option value='indsearch_pgdem'>indsearch_pgdem</option>
                                  <option value='indsearch_pgdfs'>indsearch_pgdfs</option>
                                  <option value='indsearch_pgdhrm'>indsearch_pgdhrm</option>
                                  <option value='indsearch_pgdiem'>indsearch_pgdiem</option>
                                  <option value='indsearch_pgdmm'>indsearch_pgdmm</option>
                                  <option value='indsearch_pgditsm'>indsearch_pgditsm</option>
                                  <option value='indsearch_pgdoscm'>indsearch_pgdoscm</option>
                                  <option value='indsearch_pgdsmcsr'>indsearch_pgdsmscr</option>
                         </select><BR><BR>

      <input type="submit" name="submit" id="submit" value="Dowbload Database"><BR><BR>	   
   </form>

<form id="form3" name="form3" method="post" action="menu.php" >
<tr>
    <p> </p>
    <td><input type="submit" name="exit" id="exit" value="Back to Main Menu" /></td>
</tr>
</form>

<?php
   if(isset($_POST['submit'])) {
      $DbName=$_POST['DbName'];
   }

?>
</BODY>
</HTML>
