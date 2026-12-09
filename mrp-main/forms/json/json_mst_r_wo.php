<?php

/*
 * Author : Ahmad Saefulloh
 */

// session_start();
include("../../connect/koneksi.php");
// header("Content-type: application/json");
$sql = "SELECT assy_no,wo_no from unc_work_order order by assy_no";
$result = mysqli_query($dbcon,$sql);
$arrData = array();
$arrNo = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $arrData[$arrNo] = array(
        "wo_no" => rtrim($row['wo_no']),
        "assy_no" => rtrim($row['assy_no'])
    );
    $arrNo++;
}
echo json_encode($arrData);

?>