<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

    $s_code_prodfam = trim($_REQUEST['s_code_prodfam']);
    $s_name_prodfam = trim($_REQUEST['s_name_prodfam']);
    $s_remark = trim($_REQUEST['s_remark']);   
    $s_create_date = trim($_REQUEST['s_create_date']);
    $s_create_user = trim($_REQUEST['s_create_user']);
    $s_efective_date = trim($_REQUEST['s_efective_date']);    
    $q_cek = mysqli_num_rows(mysqli_query($dbcon,"select * from mst_prodfam 
        where code_prodfam = '$s_code_prodfam' "));
    if($q_cek > 0 ){
        $q = "UPDATE mst_prodfam SET name_prodfam='$s_name_prodfam',remark = '$s_remark',
        create_date = '$s_create_date',create_user = '$s_create_user',
        efective_date = '$s_efective_date' WHERE code_prodfam='$s_code_prodfam' ";
    }else{
        $q ="INSERT INTO mst_prodfam(code_prodfam, name_prodfam,remark,create_date,create_user,
        efective_date) VALUES ('$s_code_prodfam','$s_name_prodfam','$s_remark','$s_create_date',
        '$s_create_user','$s_efective_date')";
    }

     $query = mysqli_query($dbcon,$q);
     if ($query) {
         $info = "sukses";
     } else {
         $info = mysqli_connect_errno();
     }

    echo json_encode(array('info' => $info));    


?>