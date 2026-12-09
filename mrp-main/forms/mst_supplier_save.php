<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];

    $s_supplier_id = trim($_REQUEST['s_supplier_id']);
    $s_supplier_name = $_REQUEST['s_supplier_name'];   
    $s_address = trim($_REQUEST['s_address']);
    $s_contact_person = trim($_REQUEST['s_contact_person']);
    $s_phone = $_REQUEST['s_phone'];
    $s_mobile = $_REQUEST['s_mobile'];
    $s_email = $_REQUEST['s_email'];
    $s_website = $_REQUEST['s_website'];
    $q_cek = mysqli_num_rows(mysqli_query($dbcon,"select * from mst_supplier
        where supplier_id = '$s_supplier_id' "));
    if($q_cek > 0 ){
        $q = "UPDATE mst_supplier SET supplier_name ='$s_supplier_name',
        supplier_address = '$s_address', supplier_contact_person = '$s_contact_person',
        supplier_phone = '$s_phone', supplier_mobile = '$s_mobile',
        supplier_email = '$s_email',supplier_website =  '$s_website',
        supplier_create_date = now(),supplier_create_user = '$user'
        WHERE supplier_id='$s_supplier_id' ";
    }else{
        $q ="INSERT INTO mst_supplier(supplier_id, supplier_name, supplier_address,
        supplier_contact_person,supplier_phone, supplier_mobile, supplier_email, supplier_website,
        supplier_create_date,supplier_create_user) 
        VALUES ('$s_supplier_id', '$s_supplier_name', '$s_address','$s_contact_person',
        '$s_phone', '$s_mobile', '$s_email','$s_website',now(),'$user')";
    }
     $query = mysqli_query($dbcon,$q);
     if ($query) {
         $info = "sukses";
     } else {
         $info = mysqli_connect_errno();
     }
    echo json_encode(array('info' => $info));    


?>