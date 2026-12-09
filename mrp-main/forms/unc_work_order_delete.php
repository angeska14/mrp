<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

$act = trim($_REQUEST['act']);

if ($act == 'delete') {
    $assy_no = trim($_REQUEST['assy_no']);
    $period = trim($_REQUEST['period']);
    $revision = trim($_REQUEST['revision']);        
    $wo_no = trim($_REQUEST['wo_no']);
    $del = "delete from unc_work_order where trim(assy_no) = '$assy_no' 
    and trim(period) = '$period' and trim(revision) = '$revision' and trim(wo_no) = '$wo_no'";
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
} else if ($act == 'delete all') {
    $period = trim($_REQUEST['s_periode']);
    $revision = trim($_REQUEST['s_revision']);        
    $del = "delete from unc_work_order where period = '$period' and revision = '$revision'";
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
} 
?>