<?php

// session_start();
$result = array();
include("../connect/koneksi.php");
$max_code = ("select max(code_prodfam) as code_prodfam from mst_prodfam");
$qr_uom = mysqli_query($dbcon,$max_code);
if (mysqli_num_rows($qr_uom) != 0) {
	$row = mysqli_fetch_assoc($qr_uom);
    $kode = (int) $row['code_prodfam'];
    $kode = $kode + 1;
    $code_prodfam = str_pad($kode, 3, "0", STR_PAD_LEFT);
} else {
    $code_prodfam = "001";
}
$result["code_prodfam"] = $code_prodfam;
echo json_encode($result);
?>