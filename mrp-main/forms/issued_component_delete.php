<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

$act = trim($_REQUEST['act']);

if ($act == 'delete') {
    $component_no = trim($_REQUEST['component_no']);
    $period = trim($_REQUEST['period']);
    $revision = trim($_REQUEST['revision']);  
    $del = "delete from issued_component where trim(component_no) = '$component_no' 
    and trim(period) = '$period' and trim(revision) = '$revision'";
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
} 
?>