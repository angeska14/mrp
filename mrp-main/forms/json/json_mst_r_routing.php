<?php

/*
 * Author : Ahmad Saefulloh
 */

// session_start();
include("../../connect/koneksi.php");
// header("Content-type: application/json");
$sql = "SELECT routing_id,routing_name from mst_routing order by routing_id";
$result = mysqli_query($dbcon,$sql);
$arrData = array();
$arrNo = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $arrData[$arrNo] = array(
        "routing_id" => rtrim($row['routing_id']),
        "routing_name" => rtrim($row['routing_name'])
    );
    $arrNo++;
}
echo json_encode($arrData);
?>