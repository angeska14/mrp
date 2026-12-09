<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
    $user = $_SESSION['logged_in'];
    $form = $_REQUEST['form'][0];
    $info = "sukses";

    $s_supplier_id = $form['s_supplier_id'];

    $qrperson= mysqli_fetch_array(mysqli_query($dbcon,"select supplier_contact_person 
    from mst_supplier where supplier_id = '$s_supplier_id'"));

    $contact_person = $qrperson['supplier_contact_person'];    

    $create_date = $form['s_create_date'];
    $create_user = $form['s_create_user'];
    $effective_date = $form['s_efective_date'];
    $act = isset($form['act']) ? $form['act'] : '';
    if ($act == 'insert') {
        $count = intval($form['count']);
        mysqli_autocommit($dbcon,FALSE) or die("Could not start transaction\n");
        for ($i=1; $i <= $count; $i++) {
            $data = $_REQUEST['form'][$i];
            $component_no = $data['component_no'];
            $share_order = $data['share_order'];
            $q_cek = mysqli_query($dbcon,"SELECT * from mst_supplier_contract
            where supplier_id = '$s_supplier_id' AND component_no='$component_no'");
            if(mysqli_num_rows($q_cek) > 0 ){
                $q = "UPDATE mst_supplier_contract SET share_order='$share_order',
                effective_date='$effective_date',
                contact_person='$contact_person',create_user='$user',
                create_date='$create_date' WHERE supplier_id='$s_supplier_id' 
                AND component_no='$component_no'";
            }else{
                $q ="INSERT INTO mst_supplier_contract(supplier_id, component_no, 
                share_order, effective_date, contact_person,
                create_user, create_date) VALUES ('$s_supplier_id' ,'$component_no',
                '$share_order','$effective_date','$contact_person','$user','$create_date')";
            } 
            if (!mysqli_query($dbcon,$q)) { $info = mysqli_connect_error(); }
        }
        if ($info != 'sukses') { mysqli_rollback($dbcon); }
        else { mysqli_commit($dbcon); }
    }
    echo json_encode(array('info' => $info));
?>