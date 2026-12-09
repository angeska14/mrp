<?php
// error_reporting(0);
set_time_limit(0);
session_start();
ini_set('memory_limit', '1024M');
require_once('connect/koneksi.php');
$result = array();
$act = (isset($_REQUEST['act'])) ? $_REQUEST['act'] : '';

if ($act=='cek') {
    $username = mysqli_real_escape_string($dbcon,addslashes(trim($_REQUEST['user'])));
    $password = md5(mysqli_real_escape_string($dbcon,addslashes(trim(base64_decode($_REQUEST['pass'])))));

    $q  = "SELECT * FROM tb_users_detail WHERE username='$username' AND password='$password'";
    $rs = mysqli_query($dbcon,$q);
    $num_row = mysqli_num_rows($rs);
    $row = mysqli_fetch_object($rs);
    $stat = "ok";

    if ($num_row < 1 || !$row) {
        $stat = "Username or password is not match!";
    } elseif ($row->status != '1') {
        $stat = "User do not have access!";
    } else {
        $_SESSION['logged_in'] = $row->username; 
        $_SESSION['logged_level'] = $row->level;
    }
    $result['stat'] = $stat;
} elseif ($act=='out') { $result['log'] = session_destroy(); }
echo json_encode($result);
?>