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
$revision = trim($_REQUEST['s_revision']);
$wo_no = trim($_REQUEST['s_wo_no']);
$assy_no = trim($_REQUEST['s_assy_no']);
$qty = $_REQUEST['s_qty'];
$q = "UPDATE unc_work_order SET qty= $qty,last_upload=now(),upload_by='$user'
where trim(assy_no) = '$assy_no' and trim(wo_no) = '$wo_no' and period = '$period' 
and revision = '$revision'";
$query = mysqli_query($dbcon,$q);
if ($query) {
 $info = "sukses";
} else {
 $info = mysqli_connect_errno();
}
echo json_encode(array('info' => $info)); 
?>