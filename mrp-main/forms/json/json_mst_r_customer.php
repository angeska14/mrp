<?php

/*
 * Author : Ahmad Saefulloh
 */

// session_start();
include("../../connect/koneksi.php");
// header("Content-type: application/json");
$sql = "SELECT customer_id,customer_name from mst_customer order by customer_id";
$result = mysqli_query($dbcon,$sql);
$arrData = array();
$arrNo = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $arrData[$arrNo] = array(
        "customer_id" => rtrim($row['customer_id']),
        "customer_name" => rtrim($row['customer_name'])
    );
    $arrNo++;
}
echo json_encode($arrData);

?>