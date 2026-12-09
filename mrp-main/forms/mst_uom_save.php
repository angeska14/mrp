<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

    $s_uom_id = trim($_REQUEST['s_uom_id']);
    $s_uom_name = $_REQUEST['s_uom_name'];   
    $s_create_date = trim($_REQUEST['s_create_date']);
    $s_create_user = trim($_REQUEST['s_create_user']);
    $s_effective_date = $_REQUEST['s_effective_date'];
    $q_cek = mysqli_num_rows(mysqli_query($dbcon,"select * from mst_uom
        where uom_id = '$s_uom_id' "));
    if($q_cek > 0 ){
        $q = "UPDATE mst_uom SET uom_name = '$s_uom_name', uom_create_date = '$s_create_date',
        uom_create_user = '$s_create_user', uom_effective_date = '$s_effective_date'
        WHERE uom_id='$s_uom_id' ";
    }else{
        $q ="INSERT INTO mst_uom(uom_id, uom_name, uom_create_date, uom_create_user,
        uom_effective_date) VALUES ('$s_uom_id', '$s_uom_name','$s_create_date',
        '$s_create_user','$s_effective_date')";
    }
    // die($q);
     $query = mysqli_query($dbcon,$q);
     if ($query) {
         $info = "sukses";
     } else {
         $info = mysqli_connect_errno();
     }
    echo json_encode(array('info' => $info));    


?>