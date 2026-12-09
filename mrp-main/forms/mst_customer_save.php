<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];

    $s_customer_id = trim($_REQUEST['s_customer_id']);
    $s_customer_name = $_REQUEST['s_customer_name'];   
    $s_address = trim($_REQUEST['s_address']);
    $s_contact_person = trim($_REQUEST['s_contact_person']);
    $s_phone = $_REQUEST['s_phone'];
    $s_mobile = $_REQUEST['s_mobile'];
    $s_email = $_REQUEST['s_email'];
    $s_website = $_REQUEST['s_website'];
    $q_cek = mysqli_num_rows(mysqli_query($dbcon,"select * from mst_customer
        where customer_id = '$s_customer_id' "));
    if($q_cek > 0 ){
        $q = "UPDATE mst_customer SET customer_name ='$s_customer_name',
        customer_address = '$s_address', customer_contact_person = '$s_contact_person',
        customer_phone = '$s_phone', customer_mobile = '$s_mobile',
        customer_email = '$s_email',customer_website =  $s_website,
        customer_create_date = now(),customer_create_user = '$user'
        WHERE customer_id='$s_customer_id' ";
    }else{
        $q ="INSERT INTO mst_customer(customer_id, customer_name, customer_address,
        customer_contact_person,customer_phone, customer_mobile, customer_email, customer_website,
        customer_create_date,customer_create_user) 
        VALUES ('$s_customer_id', '$s_customer_name', '$s_address','$s_contact_person',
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