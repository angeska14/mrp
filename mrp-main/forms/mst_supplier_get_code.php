<?php

// session_start();
$result = array();
include("../connect/koneksi.php");
$s_supplier_id = $_REQUEST['s_supplier_id'];
$max_code = ("select supplier_id  from mst_supplier where supplier_id = '$s_supplier_id'");
$qr_uom = mysqli_query($dbcon,$max_code);
if (mysqli_num_rows($qr_uom) != 0) {
	$data = "ada";
} else {
    $data = "ok";
}
echo json_encode(array('hasilcek' => $data));
?>