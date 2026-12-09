<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

$act = trim($_REQUEST['act']);

if ($act == 'delete') {
    $po_no = trim($_REQUEST['po_no']);
    $supplier_id = trim($_REQUEST['supplier_id']);
    $component_no = trim($_REQUEST['component_no']);
    $periode = trim($_REQUEST['periode']);
    $revision = trim($_REQUEST['revision']);
    $del = "delete from os_supplier where trim(supplier_id) = '$supplier_id' 
    and trim(component_no) = '$component_no' and trim(po_no) = '$po_no' 
    and periode = '$periode' and revision= '$revision'";
    // die($del);
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
} else if ($act == 'delete all') {
    $periode = trim($_REQUEST['periode']);
    $revision = trim($_REQUEST['revision']);
    $del = "delete from os_supplier where periode = '$periode' and revision= '$revision'";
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