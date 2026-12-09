<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

$act = trim($_REQUEST['act']);

if ($act == 'delete') {
    $s_username = trim($_REQUEST['s_username']);
    $del = "delete from tb_users_detail where username = '$s_username'";
    $delete = mysqli_query($dbcon,$del);
    if ($delete) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
} else if ($act == 'delete_akses') {
    $s_username = trim($_REQUEST['s_username']);
    $del = "delete from tb_users_detail where username = '$s_username'";

    $del_akses = mysqli_query($dbcon,"delete from tb_users_access where username = '$s_username'");    

    $delete = mysqli_query($dbcon,$del);
    if ($delete && $del_akses ) {
        $result = "sukses";
    } else {
        $result = mysqli_connect_errno();
    }
    echo json_encode($result);
}
?>