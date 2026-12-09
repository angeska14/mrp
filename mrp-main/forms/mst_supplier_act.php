<?php

/*
 * Author : Ahmad Saefulloh , IT-Dept PT Kinenta

 */
// error_reporting(0);
set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$act = $_REQUEST['act'];
$info = "sukses";

if ($act == "upload_sup") {
    $supplier_id = $_REQUEST['supplier_id'];
    $supplier_name = $_REQUEST['supplier_name'];
    $address = $_REQUEST['address'];
    $contact_person = $_REQUEST['contact_person'];
    $phone = $_REQUEST['phone'];
    $mobile = $_REQUEST['mobile'];
    $email = $_REQUEST['email'];
    $website = $_REQUEST['website'];

    if($supplier_id != '' && $supplier_id != null){
        $qexist = mysqli_query($dbcon,"select * from mst_supplier 
        where supplier_id = '$supplier_id'");
        if(mysqli_num_rows($qexist) == 0 ){
            $q = "INSERT INTO mst_supplier(supplier_id, supplier_name, supplier_address,
            supplier_contact_person, supplier_phone, supplier_mobile, supplier_email,
            supplier_website, supplier_create_date, supplier_create_user) 
            VALUES ('$supplier_id','$supplier_name','$address','$contact_person','$phone',
            '$mobile','$email','$website',now(),'$user')";
                 $query = mysqli_query($dbcon,$q);
                 if ($query) {
                     $result = "sukses";
                     $info = "sukses";
                 } else {
                     $result = "failed";
                     $info = mysqli_connect_errno();
                 }
        } else {
            $result = "failed";
            $info = "failed, Code Supplier Already exist";            
        }
    }else{
        $result = "failed";
        $info = "failed, Supplier Blank, at customer";
    }
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));

?>