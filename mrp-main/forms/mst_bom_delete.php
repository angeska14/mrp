<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

$act = trim($_REQUEST['act']);

if ($act == 'delete') {
    $s_customer_id = trim($_REQUEST['s_customer_id']);
    $s_item_no = trim($_REQUEST['s_item_no']);
    $s_component_no = trim($_REQUEST['s_component_no']);        
    $del = "delete from mst_bom where bom_customer_id='$s_customer_id' 
    and bom_component_no = '$s_component_no' and bom_item_no = '$s_item_no'";
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
} else if ($act == 'delete all') {
    $del = "delete from mst_bom ";
    // die($del);
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
}
?>