<?php
echo "Test 1 - Basic PHP code runs successfully.\n";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "Test 2 - Connecting to MySQL Database.\n";
require_once('conn_common.php');

echo "Test 3 - Connecting to MySQL Database indsearch_mba.\n";
session_start();
$prog_name="MBA";
$_SESSION['prog_name'] = $prog_name;
require_once('conn.php');


echo "Test 4 - Run SQL query to fetch records from a Table\n";
$result = mysqli_query($conn_common,"SELECT * FROM tbl_users WHERE username='guest' AND psd='123'");
if (!$result) {
    echo "Query failed to fetch records.\n";
    } else {
	$row = mysqli_fetch_array($result);  
    echo $row;
}

echo "Test 5 - Run SQL query to fetch records from a Table";
$result = mysqli_query($conn,"SELECT * FROM tbl_courses");
if (!$result) {
    echo "Query failed to fetch records.\n";
    } else {
	$row = mysqli_fetch_array($result,MYSQLI_NUM);  
    echo $row;
}



$handle = fopen("php://stdin","r");
$line = fgets($handle);
if(trim($line) != 'yes'){
    echo "ABORTING!\n";
    exit;
}

phpinfo();
?>
