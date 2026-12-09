<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

$act = trim($_REQUEST['act']);

if ($act == 'delete') {
    $periode = $_REQUEST['periode'];
    $revision = $_REQUEST['revision'];
    $item_no = trim($_REQUEST['item_no']); 
    $del = "delete from raw_material_stock where periode = '$periode' and revision = $revision 
    and trim(item_no) = '$item_no'";
    // die($del);
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
} else if ($act == 'delete all') {
    $periode = $_REQUEST['periode'];
    $revision = $_REQUEST['revision'];
    $del = "delete from raw_material_stock where periode = '$periode' and revision = $revision";
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
} 
?>