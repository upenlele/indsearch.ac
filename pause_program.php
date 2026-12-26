<?php

$query_result = mysqli_query($conn_common,"SELECT * FROM tbl_users WHERE username='$username' AND psd='$psd'");

if ($query_result)
{
	echo "Success";
} else {
	echo "Operation failed";
	echo mysqli_error($conn);
}

echo "Are you sure you want to do this?  Type 'yes' to continue: ";
$handle = fopen("php://stdin","r");
$line = fgets($handle);
if(trim($line) != 'yes'){
    echo "ABORTING!\n";
    exit;
}
echo "\n";
echo "Thank you, continuing...\n";
?>





