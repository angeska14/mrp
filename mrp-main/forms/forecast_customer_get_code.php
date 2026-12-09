<?php

// session_start();
$result = array();
include("../connect/koneksi.php");
$max_code = ("select max(forecast_id) as forecast_id from forecast_customer");
$qr_uom = mysqli_query($dbcon,$max_code);
if (mysqli_num_rows($qr_uom) != 0) {
	$row = mysqli_fetch_assoc($qr_uom);
    $kode = (int) $row['forecast_id'];
    $kode = $kode + 1;
    $forecast_id = str_pad($kode, 5, "0", STR_PAD_LEFT);
} else {
    $forecast_id = "00001";
}
$result["forecast_id"] = $forecast_id;
echo json_encode($result);
?>