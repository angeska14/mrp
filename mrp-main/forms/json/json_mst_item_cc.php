<?php

/*
 * Author : Ahmad Saefulloh
 */

// session_start();
include("../../connect/koneksi.php");
// header("Content-type: application/json");
$sql = "SELECT item_no,item_partname,item_spesification from mst_item order by item_no";
$result = mysqli_query($dbcon,$sql);
$arrData = array();
$arrNo = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $arrData[$arrNo] = array(
        "item_no" => rtrim($row['item_no']),
        "item_spesification" => rtrim($row['item_spesification']),
        "item_partname" => rtrim($row['item_partname'])        
    );
    $arrNo++;
}
echo json_encode($arrData);
?>