<?php
set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
    $user = $_SESSION['logged_in'];
    $form = $_REQUEST['form'][0];
    $customer_id = $form['s_customer_id'];
    $info = "sukses";

    $qrperson= mysqli_fetch_array(mysqli_query($dbcon,"select customer_id, 
    customer_contact_person from mst_customer where customer_id = '$customer_id'"));

    $contact_person = $qrperson['customer_contact_person'];
    $customer_id = $qrperson['customer_id'];

    $create_date = $form['s_create_date'];
    $create_user = $form['s_create_user'];
    $effective_date = $form['s_efective_date'];
    $customer_name = $form['s_customer_name'];   
    $act = isset($form['act']) ? $form['act'] : '';
    if ($act == 'insert') {
        $count = intval($form['count']);
        mysqli_autocommit($dbcon,FALSE) or die("Could not start transaction\n");
        for ($i=1; $i <= $count; $i++) {
            $data = $_REQUEST['form'][$i];
            $cc_item_no = $data['cc_item_no'];
            $cc_item_name = $data['cc_item_name'];
            $cc_item_spesification = $data['cc_item_spesification'];
            $q_cek = mysqli_num_rows(mysqli_query($dbcon,"SELECT a.*, b.customer_id, 
            b.customer_contact_person from mst_customer_contract a 
            JOIN mst_customer b ON a.customer_contract_id = b.customer_id
            where b.customer_id = '$customer_id' and cc_item_no = '$cc_item_no'"));
            if($q_cek > 0 ){
                $q = "UPDATE mst_customer_contract SET cc_name_customer='$customer_name',
                cc_create_date='$create_date', cc_create_user='$create_user',
                cc_effective_date='$effective_date',cc_contact_person='$contact_person',
                cc_item_no='$cc_item_no' WHERE customer_contract_id='$customer_id' 
                and cc_item_name= '$cc_item_name' 
                and cc_item_spesification = '$cc_item_spesification'";
                // die($q);
            }else{
                $q ="INSERT INTO mst_customer_contract(customer_contract_id, cc_name_customer,
                cc_create_date, cc_create_user, cc_effective_date, cc_contact_person,
                cc_item_no, cc_item_name, cc_item_spesification) VALUES ('$customer_id',
                '$customer_name','$create_date','$create_user','$effective_date',
                '$contact_person','$cc_item_no','$cc_item_name','$cc_item_spesification')";
            }
            // die($q);
            if (!mysqli_query($dbcon,$q)) { $info = mysqli_errno(); }
        }
        if ($info != 'sukses') { mysqli_rollback($dbcon); }
        else { mysqli_commit($dbcon); }
    }
    echo json_encode(array('info' => $info));    
?>