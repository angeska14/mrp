<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

$act = trim($_REQUEST['act']);

if ($act == 'delete') {
    $s_supplier_id = trim($_REQUEST['s_supplier_id']);
    $s_component_no = trim($_REQUEST['s_component_no']);
    $del = "delete from mst_supplier_contract where trim(supplier_id) ='$s_supplier_id' and 
    trim(component_no) = '$s_component_no'";
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
} 
?>