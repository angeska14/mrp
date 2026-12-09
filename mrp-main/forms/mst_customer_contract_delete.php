<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

$act = trim($_REQUEST['act']);

if ($act == 'delete') {
    $customer_contract_id = trim($_REQUEST['customer_contract_id']);
    $cc_item_no = trim($_REQUEST['cc_item_no']);
    $del = "delete from mst_customer_contract where customer_contract_id='$customer_contract_id' 
    and cc_item_no = '$cc_item_no'";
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