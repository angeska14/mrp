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
$info = "failed";  
if ($act == "upload_sc") {
    $supplier_id = $_REQUEST['supplier_id'];
    $component_no = $_REQUEST['component_no'];
    $share_order = $_REQUEST['share_order'];            

    $qdata = mysqli_fetch_array(mysqli_query($dbcon,"select bom_component_no from mst_bom 
    where bom_component_no = '$component_no'"));
    $component_no = trim($qdata['bom_component_no']);

    $qdata2 = mysqli_fetch_array(mysqli_query($dbcon,"select supplier_id,
    supplier_contact_person from mst_supplier where supplier_id = '$supplier_id'"));
    $supplier_id =  trim($qdata2['supplier_id']);
    $supplier_contact_person =  trim($qdata2['supplier_contact_person']);    

    // die($code_prodfam);
    if($component_no != '' && $component_no != null ) {
        if($supplier_id != '' && $supplier_id != null ){
            $qexist = mysqli_query($dbcon,"select a.* from mst_supplier_contract a
            left join mst_bom b on a.component_no = b.bom_component_no 
            left join mst_supplier c on a.supplier_id = c.supplier_id      
            where a.component_no = '$component_no' and a.supplier_id = '$supplier_id'");
            if(mysqli_num_rows($qexist) == 0 ){
                $q = "INSERT INTO mst_supplier_contract(supplier_id, component_no,
                share_order, effective_date, contact_person,
                create_user, create_date) VALUES ('$supplier_id',
                '$component_no','$share_order',now(),
                '$supplier_contact_person','$user',now())";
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
            $info = "failed, Data doesn't exist, at supplier";
        }        
    }else{
        $result = "failed";
        $info = "failed, Data doesn't exist, at master item";
    }
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));

?>