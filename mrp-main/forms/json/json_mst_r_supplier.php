<?php

/*
 * Author : Ahmad Saefulloh
 */

// session_start();
include("../../connect/koneksi.php");
// header("Content-type: application/json");
$sql = "SELECT supplier_id,supplier_name from mst_supplier order by supplier_id";
$result = mysqli_query($dbcon,$sql);
$arrData = array();
$arrNo = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $arrData[$arrNo] = array(
        "supplier_id" => rtrim($row['supplier_id']),
        "supplier_name" => rtrim($row['supplier_name'])
    );
    $arrNo++;
}
echo json_encode($arrData);

?>