<?php

/*
 * Author : Ahmad Saefulloh
 */

// session_start();
include("../../connect/koneksi.php");
// header("Content-type: application/json");
$sql = "SELECT item_no, item_name_prodfam, item_spesification from mst_item order by item_no";
$result = mysqli_query($dbcon,$sql);
$arrData = array();
$arrNo = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $arrData[$arrNo] = array(
        "item_no" => rtrim($row['item_no']),
        "item_name_prodfam" => rtrim($row['item_name_prodfam']),
        "item_spesification" => rtrim($row['item_spesification'])
    );
    $arrNo++;
}
echo json_encode($arrData);
?>