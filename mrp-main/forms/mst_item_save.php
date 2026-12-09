<?php
set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");

    $s_name_prodfam = trim($_REQUEST['s_name_prodfam']);
    $s_item_no = $_REQUEST['s_item_no'];   
    $s_create_date = trim($_REQUEST['s_create_date']);
    $s_create_user = trim($_REQUEST['s_create_user']);
    $s_effective_date = $_REQUEST['s_effective_date'];
    $s_item_spesification = $_REQUEST['s_item_spesification'];
    $s_weight_bruto = $_REQUEST['s_weight_bruto'];
    $s_weight_netto = $_REQUEST['s_weight_netto'];
    $s_uom_id = $_REQUEST['s_uom_id'];
    $s_status_item = $_REQUEST['s_status_item'];
    $s_item_partname = $_REQUEST['s_item_partname'];
    $s_moq = $_REQUEST['s_moq'];
    $s_mpq = $_REQUEST['s_mpq'];
    $s_leadtime = $_REQUEST['s_leadtime'];    
    $act = $_REQUEST['act'];    

    if ($act == 'edit') {
        $qprodfam = mysqli_fetch_array(mysqli_query($dbcon,"select
        code_prodfam,name_prodfam from mst_prodfam where name_prodfam 
        = '$s_name_prodfam'"));
        $prodfam_id =  trim($qprodfam['code_prodfam']);

        $quom = mysqli_fetch_array(mysqli_query($dbcon,"select uom_id,uom_name 
        from mst_uom where uom_id= '$s_uom_id'"));
        $uom_id =  trim($quom['uom_id']);
    } else if ($act == 'save') {
        $uom_id = $s_uom_id; 
        $prodfam_id =  $s_name_prodfam;      
    }

    $q_cek = mysqli_num_rows(mysqli_query($dbcon,"select * from mst_item 
    where item_no = '$s_item_no' "));
    if($q_cek > 0 ){
        $q = "UPDATE mst_item SET item_spesification='$s_item_spesification',
        item_uom_id = '$uom_id', item_create_date = '$s_create_date',
        item_create_user = '$s_create_user', item_effective_date = '$s_effective_date',
        item_weight_bruto = $s_weight_bruto,item_weight_netto =  $s_weight_netto,
        item_status = '$s_status_item',item_name_prodfam = '$prodfam_id',
        item_partname = '$s_item_partname',moq = '$s_moq',mpq = '$s_mpq',
        leadtime = '$s_leadtime' WHERE item_no='$s_item_no' ";
        // die($q);
    }else{
        $q ="INSERT INTO mst_item(item_no, item_spesification, item_uom_id,
        item_weight_bruto, item_weight_netto, item_status, item_create_date,
        item_create_user, item_effective_date, item_name_prodfam, item_partname, moq, 
        mpq, leadtime) 
        VALUES ('$s_item_no', '$s_item_spesification', '$uom_id',
        $s_weight_bruto, $s_weight_netto, '$s_status_item', '$s_create_date',
        '$s_create_user','$s_effective_date','$prodfam_id','$s_item_partname','$s_moq',
        '$s_mpq','$s_leadtime')";
    }
     $query = mysqli_query($dbcon,$q);
     if ($query) {
         $info = "sukses";
     } else {
         $info = mysqli_connect_errno();
     }
    echo json_encode(array('info' => $info));    


?>