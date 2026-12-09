<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

    $s_name_routing = trim($_REQUEST['s_name_routing']);
    $s_routing_id = trim($_REQUEST['s_routing_id']);   
    $s_create_date = trim($_REQUEST['s_create_date']);
    $s_create_user = trim($_REQUEST['s_create_user']);
    $s_effective_date = $_REQUEST['s_effective_date'];
    $s_remark = $_REQUEST['s_remark'];
    $q_cek = mysqli_num_rows(mysqli_query($dbcon,"select * from mst_routing
        where routing_id = '$s_routing_id' "));
    if($q_cek > 0 ){
        $q = "UPDATE mst_routing SET routing_name='$s_name_routing',
        routing_create_date = '$s_create_date', routing_create_user = '$s_create_user',
        routing_effective_date = '$s_effective_date', routing_remarks = '$s_remark'
        WHERE routing_id = '$s_routing_id' ";
    }else{
        $q ="INSERT INTO mst_routing(routing_id, routing_name, routing_create_date, 
        routing_create_user, routing_effective_date, routing_remarks) VALUES ('$s_routing_id',
        '$s_name_routing', '$s_create_date','$s_create_user', '$s_effective_date', '$s_remark')";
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