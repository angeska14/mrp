<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

$act = trim($_REQUEST['act']);

if ($act == 'delete') {
    $s_forecast_id = trim($_REQUEST['s_forecast_id']);
    $s_item_no = trim($_REQUEST['s_item_no']);
    $s_revision = trim($_REQUEST['s_revision']);  
    $s_periode = trim($_REQUEST['s_periode']);
    $del = "delete from forecast_customer where forecast_id ='$s_forecast_id' 
    and revision = '$s_revision' and periode = '$s_periode' and item_no = '$s_item_no'";
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
} else if ($act == 'delete all') {
    $s_revision = trim($_REQUEST['s_revision']);  
    $s_periode = trim($_REQUEST['s_periode']);
    $del = "delete from forecast_customer where revision = '$s_revision' and periode = '$s_periode'";
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
} 
?>