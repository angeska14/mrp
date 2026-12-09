<?php
/*
 * Author : Ahmad Saefulloh , IT-Dept PT Kinenta

 */
// error_reporting(0);
set_time_limit(0);
ini_set('memory_limit', '-1');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$act = $_REQUEST['act'];
$info = "sukses";

if ($act == "upload_item") {
    $item_no = $_REQUEST['item_no'];
    $item_spesification = $_REQUEST['item_spesification'];
    $uom = trim($_REQUEST['uom']);
    $weight_bruto = $_REQUEST['weight_bruto'];
    $weight_netto = $_REQUEST['weight_netto'];
    $status = $_REQUEST['status'];
    $prodfam = trim($_REQUEST['prodfam']);   
    $item_partname  = $_REQUEST['item_partname'];
    $moq = $_REQUEST['moq'];
    $mpq = $_REQUEST['mpq'];    
    $leadtime = $_REQUEST['leadtime'];

    if($item_no != '' && $item_no != null){
        // $quom = mysqli_query($dbcon,"select * from mst_uom where trim(uom_name) = '$uom'");
        // $row = mysqli_fetch_array($quom);
        // if(mysqli_num_rows($quom) != 0 ){
        //     $uom = rtrim($row['uom_id']);
        //     $qprodfam = mysqli_query($dbcon,"select * from mst_prodfam 
        //     where trim(name_prodfam) = '$prodfam'");
        //     $row1 = mysqli_fetch_array($qprodfam);
        //     if(mysqli_num_rows($qprodfam) != 0 ){
        //         $prodfam = rtrim($row1['code_prodfam']);
                
                $qexist = mysqli_query($dbcon,"select * from mst_item where item_no = '$item_no'");
                if(mysqli_num_rows($qexist) == 0 ){
                    $q = "INSERT INTO mst_item(item_no, item_spesification, item_uom_id,
                    item_weight_bruto, item_weight_netto, item_status, item_create_date,
                    item_create_user, item_effective_date, item_name_prodfam,
                    item_partname, moq, mpq,leadtime) 
                    VALUES ('$item_no','$item_spesification', '$uom','$weight_bruto'
                    ,'$weight_netto','$status',now(), '$user',now(), '$prodfam',
                    '$item_partname','$moq','$mpq','$leadtime')";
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
                    $info = "failed, Assy Already exist";            
                }
        //     } else {
        //         $result = "failed";
        //         $info = "failed, Prodfam Not exist";                   
        //     }
        // } else {
        //     $result = "failed";
        //     $info = "failed, UOM Not exist";            
        // } 
    }else{
        $result = "failed";
        $info = "failed, Assy doesn't exist, at customer";
    }
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));

?>