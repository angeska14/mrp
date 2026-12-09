<?php

// session_start();
$result = array();
include("../connect/koneksi.php");
$max_code = ("select max(routing_id) as routing_id from mst_routing");
$qr_uom = mysqli_query($dbcon,$max_code);
if (mysqli_num_rows($qr_uom) != 0) {
	$row = mysqli_fetch_assoc($qr_uom);
    $kode = (int) $row['routing_id'];
    $kode = $kode + 1;
    $routing_id = str_pad($kode, 3, "0", STR_PAD_LEFT);
} else {
    $routing_id = "001";
}
$result["routing_id"] = $routing_id;
echo json_encode($result);
?>