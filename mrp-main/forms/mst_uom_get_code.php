<?php

// session_start();
$result = array();
include("../connect/koneksi.php");
$max_code = ("select max(uom_id) as uom_id from mst_uom");
$qr_uom = mysqli_query($dbcon,$max_code);
if (mysqli_num_rows($qr_uom) != 0) {
	$row = mysqli_fetch_assoc($qr_uom);
    $kode = (int) $row['uom_id'];
    $kode = $kode + 1;
    $uom_id = str_pad($kode, 3, "0", STR_PAD_LEFT);
} else {
    $uom_id = "001";
}
$result["uom_id"] = $uom_id;
echo json_encode($result);
?>