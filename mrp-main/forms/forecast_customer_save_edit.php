<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$s_forecast_id = $_REQUEST['s_forecast_id'];
$info = "failed";

foreach ($_REQUEST['form'] as $key => $value) {
	$item_no = $value['item_no'];
	$fc1 = $value['fc1'];
	$fc2 = $value['fc2'];
	$fc3 = $value['fc3'];
	$fc4 = $value['fc4'];
	$fc5 = $value['fc5'];
	$fc6 = $value['fc6'];
	$fc7 = $value['fc7'];
	$fc8 = $value['fc8'];
	$fc9 = $value['fc9'];
	$fc10 = $value['fc10'];
	$fc11 = $value['fc11'];
	$fc12 = $value['fc12'];
	$q = "UPDATE forecast_customer SET upload_by = '$user', last_upload = NOW(), fc1 = $fc1,
	fc2 = $fc2, fc3 = $fc3, fc4 = $fc4, fc5 = $fc5, fc6 = $fc6, fc7 = $fc7, fc8 = $fc8,
	fc9 = $fc9, fc10 = $fc10, fc11 = $fc11, fc12 = $fc12
	WHERE forecast_id='$s_forecast_id' AND item_no='$item_no'";
	// die($q);
     $query = mysqli_query($dbcon,$q);
     if ($query) {
         $result = "sukses";
         $info = "sukses";
     } else {
         $result = "failed";
         $info = mysqli_connect_errno();
     }
}
echo json_encode(array('info' => $info));   
?>