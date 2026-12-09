<?php

/*
 * Author : Ahmad Saefulloh
 */

// session_start();
include("../../connect/koneksi.php");
// header("Content-type: application/json");
$sql = "SELECT code_prodfam,name_prodfam from mst_prodfam order by code_prodfam";
$result = mysqli_query($dbcon,$sql);
$arrData = array();
$arrNo = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $arrData[$arrNo] = array(
        "code_prodfam" => rtrim($row['code_prodfam']),
        "name_prodfam" => rtrim($row['name_prodfam'])
    );
    $arrNo++;
}
echo json_encode($arrData);
?>