<?php

/*
 * Author : Ahmad Saefulloh
 */

// session_start();
include("../../connect/koneksi.php");
// header("Content-type: application/json");
$sql = "SELECT uom_id,uom_name from mst_uom order by uom_id";
$result = mysqli_query($dbcon,$sql);
$arrData = array();
$arrNo = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $arrData[$arrNo] = array(
        "uom_id" => rtrim($row['uom_id']),
        "uom_name" => rtrim($row['uom_name'])
    );
    $arrNo++;
}
echo json_encode($arrData);
?>