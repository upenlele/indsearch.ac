<?php
$budget_year=$_GET['budget_year'];
require_once('conn_common.php');

if ($budget_year!="") {
$result_list = mysqli_query($conn_common,"SELECT budget_id,budget_head FROM tbl_placement_budget WHERE
                         budget_year='$budget_year' ORDER BY budget_head");
            echo "<option value=''>"; echo "Select"; echo "</option>";
            while($row = mysqli_fetch_array($result_list,MYSQLI_NUM)) {
            echo "<option value='$row[0]'>"; echo $row[1]; echo "</option>";
			}
}

?>
