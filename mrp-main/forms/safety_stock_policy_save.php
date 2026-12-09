<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
    $info = "gagal";
    $s_code_prodfam = trim($_REQUEST['s_code_prodfam']);
    // die($s_code_prodfam);
    $s_safety_stock = $_REQUEST['s_safety_stock'];   
    $s_create_date = trim($_REQUEST['s_create_date']);
    $s_create_user = trim($_REQUEST['s_create_user']);
    $s_efective_date = trim($_REQUEST['s_efective_date']);
    $s_leadtime = intval($_REQUEST['s_leadtime']);    
    // $act = $_REQUEST['act'];

    // die($act);
    $q_cek = mysqli_num_rows(mysqli_query($dbcon,"select * from safety_stock
        where code_prodfam = '$s_code_prodfam' and leadtime = $s_leadtime "));
        if($q_cek == 0 ){
            $q ="INSERT INTO safety_stock(code_prodfam, safety_stock,leadtime,entry_date,entry_user,
            effective_date) VALUES ('$s_code_prodfam',$s_safety_stock,$s_leadtime,'$s_create_date',
            '$s_create_user','$s_efective_date')";
             $query = mysqli_query($dbcon,$q);
             if ($query) {
                 $info = "sukses";
             } else {
                 $info = mysqli_connect_errno();
             }
        } else {
            $q ="update safety_stock set safety_stock = $s_safety_stock,
            entry_date = '$s_create_date', entry_user = '$s_create_user'
            where code_prodfam = '$s_code_prodfam' and leadtime = $s_leadtime ";
             $query = mysqli_query($dbcon,$q);
             if ($query) {
                 $info = "sukses";
             } else {
                 $info = mysqli_connect_errno();
             }            
        }
    echo json_encode(array('info' => $info));    
?>