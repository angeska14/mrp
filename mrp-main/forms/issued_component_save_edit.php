<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$info = "sukses";
$period = trim($_REQUEST['s_periode']);
$revision = $_REQUEST['s_revision'];
$component_no = trim($_REQUEST['s_component_no']);
$uom = $_REQUEST['s_uom'];
$qty_m3 = $_REQUEST['s_qty_m3'];
$qty_m2 = $_REQUEST['s_qty_m2'];
$qty_m1 = $_REQUEST['s_qty_m1'];
$q = "UPDATE issued_component SET qty_m3 = $qty_m3, qty_m2= $qty_m2, qty_m1= $qty_m1, uom='$uom'
where trim(component_no) = '$component_no' and trim(period) = '$period' and revision = '$revision'";
$query = mysqli_query($dbcon,$q);
if ($query) {
 $info = "sukses";
} else {
 $info = mysqli_connect_errno();
}
echo json_encode(array('info' => $info)); 
?>