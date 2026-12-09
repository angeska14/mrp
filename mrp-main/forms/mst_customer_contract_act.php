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

if ($act == "upload_cc") {
    $customer_id = $_REQUEST['customer_id'];
    $customer = $_REQUEST['customer'];
    $item_no = $_REQUEST['item_no'];
    $part_no_customer = $_REQUEST['part_no_customer'];
    $item_spesification = $_REQUEST['item_spesification'];

    $qdata = mysqli_fetch_array(mysqli_query($dbcon,"select item_no,item_spesification 
    from mst_item where item_no = '$item_no'"));
    $item_no =  trim($qdata['item_no']);
    $item_name =  trim($qdata['item_spesification']);
    $item_spesification =  trim($qdata['item_spesification']);

    $qdata2 = mysqli_fetch_array(mysqli_query($dbcon,"select customer_id,
    customer_contact_person from mst_customer where customer_id = '$customer_id'"));
    $customer_id =  trim($qdata2['customer_id']);
    $customer_contact_person =  trim($qdata2['customer_contact_person']);    

    // die($code_prodfam);
    if($item_no != '' && $item_no != null) { 
        if($customer_id != '' && $customer_id != null ){
            $qexist = mysqli_query($dbcon,"select a.* from mst_customer_contract a
            left join mst_item b on a.cc_item_no = b.item_no 
            left join mst_customer c on a.customer_contract_id = c.customer_id      
            where a.cc_item_no = '$item_no' and cc_name_customer = '$customer' 
            and customer_contract_id = '$customer_id'");
            if(mysqli_num_rows($qexist) == 0 ){
                $q = "INSERT INTO mst_customer_contract(customer_contract_id, cc_name_customer,
                cc_create_date, cc_create_user, cc_effective_date, cc_contact_person, cc_item_no,
                cc_item_name, cc_item_spesification) VALUES ('$customer_id','$customer',
                now(),'$user',now(),'$customer_contact_person','$item_no','$item_name',
                '$item_spesification')";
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
                $info = "failed, Data Already exist";            
            }
        }else{
            $result = "failed";
            $info = "failed, Data doesn't exist, at master customer";
        }
    }else{
        $result = "failed";
        $info = "failed, Data doesn't exist, at master item";
    }
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));

?>