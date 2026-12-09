<?php
// session_start();
$result = array();
include("../connect/koneksi.php");
$s_customer_id = $_REQUEST['s_customer_id'];
$max_code = ("select customer_id from mst_customer where customer_id = '$s_customer_id'");
$qr_uom = mysqli_query($dbcon,$max_code);
if (mysqli_num_rows($qr_uom) != 0) {
	$data = "ada";
} else {
    $data = "ok";
}
echo json_encode(array('hasilcek' => $data));
?>