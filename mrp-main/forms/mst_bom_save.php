<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

    $s_item_no = $_REQUEST['s_item_no'];
    $s_create_date = trim($_REQUEST['s_create_date']);
    $s_create_user = trim($_REQUEST['s_create_user']);
    $s_effective_date = $_REQUEST['s_effective_date'];
    $s_part_specification = $_REQUEST['s_part_specification'];
    $s_customer_id = $_REQUEST['s_customer_id'];
    $s_line_no = $_REQUEST['s_line_no'];
    $s_component_no = $_REQUEST['s_component_no'];
    $s_part_name = trim($_REQUEST['s_part_name']);
    $s_item_name = trim($_REQUEST['s_item_name']); 
    $s_item_specification = $_REQUEST['s_item_specification'];
    $s_qpa = $_REQUEST['s_qpa'];
    $s_uom_id = $_REQUEST['s_uom_id'];
    $s_routing_id = $_REQUEST['s_routing_id'];

    // die($s_item_specification);

    if (substr($s_customer_id,0,3) != 'CUS') {
        $qcekcus = mysqli_fetch_array(mysqli_query($dbcon,"select * from 
        mst_customer where customer_name = '$s_customer_id'"));
        $s_customer_id = trim($qcekcus['customer_id']);
    }

    $q_cek = mysqli_num_rows(mysqli_query($dbcon,"select * from mst_bom
        where bom_customer_id = '$s_customer_id' and bom_item_no = '$s_item_no'
        and bom_component_no = '$s_component_no'"));
    if($q_cek > 0 ){
        $q = "UPDATE mst_bom SET bom_spesification='$s_part_specification',
        bom_routing_id='$s_routing_id', bom_qpa='$s_qpa',bom_uom='$s_uom_id', 
        bom_create_date='$s_create_date', bom_create_user='$s_create_user', 
        bom_effective_date='$s_effective_date', bom_part_name= '$s_part_name', 
        bom_item_name = '$s_item_name', bom_line_no = '$s_line_no',
        bom_item_spesification = '$s_item_specification' 
        WHERE bom_customer_id='$s_customer_id' 
        and bom_item_no='$s_item_no' and bom_component_no = '$s_component_no' ";
    }else{
        $q ="INSERT INTO mst_bom(bom_customer_id, bom_item_no, bom_spesification, bom_routing_id, bom_component_no, bom_qpa, bom_uom, bom_create_date, bom_create_user, bom_effective_date,bom_part_name,
            bom_item_name,bom_line_no,bom_item_spesification) 
            VALUES ('$s_customer_id','$s_item_no','$s_part_specification', 
            '$s_routing_id','$s_component_no','$s_qpa', '$s_uom_id', 
            '$s_create_date','$s_create_user', '$s_effective_date',
            '$s_part_name','$s_item_name','$s_line_no','$s_item_specification')";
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