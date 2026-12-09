<?php
set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$act = $_REQUEST['act'];
$info = "sukses";
if ($act == "upload_cus") {
    $customer_id = $_REQUEST['customer_id'];
    $customer_name = $_REQUEST['customer_name'];
    $address = $_REQUEST['address'];
    $contact_person = $_REQUEST['contact_person'];
    $phone = $_REQUEST['phone'];
    $mobile = $_REQUEST['mobile'];
    $email = $_REQUEST['email'];
    $website = $_REQUEST['website'];

    if($customer_id != '' && $customer_id != null){
        $qexist = mysqli_query($dbcon,"select * from mst_customer 
        where customer_id = '$customer_id'");
        if(mysqli_num_rows($qexist) == 0 ){
            $q = "INSERT INTO mst_customer(customer_id, customer_name, customer_address,
            customer_contact_person, customer_phone, customer_mobile, customer_email,
            customer_website, customer_create_date, customer_create_user) 
            VALUES ('$customer_id','$customer_name','$address','$contact_person','$phone',
            '$mobile','$email','$website',now(),'$user')";
            // die($q);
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
            $info = "failed, Code Customer Already exist";            
        }
    }else{
        $result = "failed";
        $info = "failed, customer Blank, at customer";
    }
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));

?>