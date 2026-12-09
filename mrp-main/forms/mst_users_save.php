<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$act = trim($_REQUEST['act']);
$s_username = trim($_REQUEST['s_username']);
$s_create_date = trim($_REQUEST['s_create_date']);
$s_create_user = trim($_REQUEST['s_create_user']);
$s_effective_date = $_REQUEST['s_effective_date'];
$s_full_name = $_REQUEST['s_full_name'];
$s_status_users = $_REQUEST['s_status_users'];
if ($act == 'save') {
    $s_password = md5(base64_decode($_REQUEST['s_password']));     
    $q ="INSERT INTO tb_users_detail(username, password,fullname,status,
    create_date, create_user, effective_date) VALUES ('$s_username', '$s_password',
    '$s_full_name','$s_status_users','$s_create_date', '$s_create_user',
    '$s_effective_date')";
} else {
    $q = "UPDATE tb_users_detail SET fullname = '$s_full_name', 
    create_date = '$s_create_date', create_user = '$s_create_user', 
    effective_date = '$s_effective_date', status = '$s_status_users' 
    WHERE username = '$s_username' ";
}
$query = mysqli_query($dbcon,$q);
if ($query) {
    $info = "sukses";
} else {
    $info = mysqli_connect_errno();
}
echo json_encode(array('info' => $info));    


?>