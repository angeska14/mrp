<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

$act = trim($_REQUEST['act']);

if ($act == 'delete') {
    $periode = trim($_REQUEST['periode']);
    $revision = $_REQUEST['revision'];
    $component_no = trim($_REQUEST['component_no']);
    $del = "delete from unconverted_pr where periode ='$periode' 
    and component_no = '$component_no' and revision = '$revision'";
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
} else if ($act == 'delete all') {
    $periode = trim($_REQUEST['periode']);
    $revision = $_REQUEST['revision'];
    $del = "delete from unconverted_pr where periode ='$periode' 
    and revision = '$revision'";
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
}  
?>