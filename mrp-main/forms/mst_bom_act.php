<?php

/*
 * Author : Ahmad Saefulloh 
 */
// error_reporting(0);
set_time_limit(0);
ini_set('memory_limit', '-1');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
// die($user);
$act = $_REQUEST['act'];
$info = "sukses";

if ($act == "upload_bom") {
    $customer_id = $_REQUEST['customer_id'];
    $customer_name = $_REQUEST['customer_name'];
    $item_no = $_REQUEST['item_no'];
    $spesification = $_REQUEST['spesification'];
    $routing_id = $_REQUEST['routing_id'];
    $component_no = $_REQUEST['component_no']; 
    $qpa = $_REQUEST['qpa']; 
    $uom_isue = $_REQUEST['uom_isue']; 
    $line_no = $_REQUEST['line_no']; 
    $part_name = $_REQUEST['part_name'];  
    $item_name = $_REQUEST['item_name'];
    $item_spesification = $_REQUEST['item_spesification'];                  

    if ($customer_id !== '' && $customer_name !=='' && $item_no !== '' 
        && $spesification !== '' && $routing_id !== '' && $component_no !== '' 
        && $qpa !== '' && $uom_isue !== '' && $line_no !== '' && $part_name != '' 
        && $item_name !== '' &&  $item_spesification !== '' ) {

        // $qcustomer = mysqli_query($dbcon,"select customer_id from mst_customer
        // where customer_id = '$customer_id'");

        // if(mysqli_num_rows($qcustomer) != 0 ){
            // $quom = mysqli_query($dbcon,"select uom_id from mst_uom 
            // where uom_name = '$uom_isue'");

            // if(mysqli_num_rows($quom) != 0 ){
                $qitem = mysqli_query($dbcon,"select item_no from mst_item 
                where item_no = '$item_no'");

                if(mysqli_num_rows($qitem) != 0 ){
                    // $qrouting = mysqli_query($dbcon,"select routing_id from mst_routing 
                    // where routing_name = '$routing_id'");
                    // if(mysqli_num_rows($qrouting) != 0 ){

                        $qcomponentno = mysqli_query($dbcon,"select item_no from 
                        mst_item where item_no = '$component_no'");

                        if(mysqli_num_rows($qcomponentno) != 0 ){
                                $qexist = mysqli_query($dbcon,"select * from mst_bom
                                where bom_item_no = '$item_no' 
                                and bom_customer_id='$customer_id' 
                                and bom_component_no = '$component_no'");

                                if(mysqli_num_rows($qexist) == 0 ){

                                    $q = "INSERT INTO mst_bom(bom_customer_id, bom_item_no, bom_spesification, bom_routing_id, bom_component_no, bom_qpa, bom_uom, bom_line_no, bom_create_date, bom_create_user, bom_effective_date, bom_part_name, bom_item_name, bom_item_spesification) 
                                        VALUES ('$customer_id','$item_no',
                                        '$spesification', '$routing_id','$component_no',
                                        '$qpa','$uom_isue', '$line_no',now(),'$user',
                                        now(),'$part_name',
                                        '$item_name', '$item_spesification')";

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
                        }else{
                            $result = "failed";
                            $info = "failed, Item No doesn't exist, at Master Item";
                        }
                    // } else {
                    //     $result = "failed";
                    //     $info = "failed, Routing Name doesn't exist, at Master Routing";
                    // }    
                } else {
                    $result = "failed";
                    $info = "failed, Item No doesn't exist, at Master Item";        
                }
            // } else {
            //     $result = "failed";
            //     $info = "failed, Uom Id doesn't exist, at Master UOM";        
            // }
        // } else {
        //     $result = "failed";
        //     $info = "failed, Customer Id doesn't exist, at Master Customer";        
        // }
    }

} elseif ($act == "upload_batch") {
    $rows = json_decode($_POST['rows'] ?? '[]', true);
    $batchResults = array();
    $suksesCount = 0;
    $failedCount = 0;
    $itemCache = array();

    if (is_array($rows) && count($rows) > 0) {
        mysqli_begin_transaction($dbcon);
        foreach ($rows as $r) {
            $customer_id = mysqli_real_escape_string($dbcon, (string)($r['customer_id'] ?? ''));
            $customer_name = (string)($r['customer_name'] ?? '');
            $rawItem = (string)($r['item_no'] ?? '');
            $item_no = mysqli_real_escape_string($dbcon, $rawItem);
            $spesification = mysqli_real_escape_string($dbcon, (string)($r['spesification'] ?? ''));
            $routing_id = mysqli_real_escape_string($dbcon, (string)($r['routing_id'] ?? ''));
            $rawComp = (string)($r['component_no'] ?? '');
            $component_no = mysqli_real_escape_string($dbcon, $rawComp);
            $qpa = mysqli_real_escape_string($dbcon, (string)($r['qpa'] ?? ''));
            $uom_isue = mysqli_real_escape_string($dbcon, (string)($r['uom_isue'] ?? ''));
            $line_no = mysqli_real_escape_string($dbcon, (string)($r['line_no'] ?? ''));
            $part_name = mysqli_real_escape_string($dbcon, (string)($r['part_name'] ?? ''));
            $item_name = mysqli_real_escape_string($dbcon, (string)($r['item_name'] ?? ''));
            $item_spesification = mysqli_real_escape_string($dbcon, (string)($r['item_spesification'] ?? ''));

            if ($customer_id !== '' && $customer_name !== '' && $rawItem !== ''
                && $spesification !== '' && $routing_id !== '' && $rawComp !== ''
                && $qpa !== '' && $uom_isue !== '' && $line_no !== '' && $part_name !== ''
                && $item_name !== '' && $item_spesification !== '') {

                if (!array_key_exists($rawItem, $itemCache)) {
                    $qi = mysqli_query($dbcon, "SELECT item_no FROM mst_item WHERE item_no = '$item_no' LIMIT 1");
                    $itemCache[$rawItem] = ($qi && mysqli_num_rows($qi) > 0);
                }
                if ($itemCache[$rawItem]) {
                    if (!array_key_exists($rawComp, $itemCache)) {
                        $qc = mysqli_query($dbcon, "SELECT item_no FROM mst_item WHERE item_no = '$component_no' LIMIT 1");
                        $itemCache[$rawComp] = ($qc && mysqli_num_rows($qc) > 0);
                    }
                    if ($itemCache[$rawComp]) {
                        $qexist = mysqli_query($dbcon, "SELECT 1 FROM mst_bom WHERE bom_item_no = '$item_no' AND bom_customer_id = '$customer_id' AND bom_component_no = '$component_no' LIMIT 1");
                        if ($qexist && mysqli_num_rows($qexist) == 0) {
                            $q = "INSERT INTO mst_bom(bom_customer_id, bom_item_no, bom_spesification, bom_routing_id, bom_component_no, bom_qpa, bom_uom, bom_line_no, bom_create_date, bom_create_user, bom_effective_date, bom_part_name, bom_item_name, bom_item_spesification) VALUES ('$customer_id','$item_no','$spesification','$routing_id','$component_no','$qpa','$uom_isue','$line_no',now(),'$user',now(),'$part_name','$item_name','$item_spesification')";
                            if (mysqli_query($dbcon, $q)) {
                                $suksesCount++;
                                $batchResults[] = array('item' => $rawItem, 'hasilsave' => 'sukses', 'info' => 'sukses');
                            } else {
                                $failedCount++;
                                $batchResults[] = array('item' => $rawItem, 'hasilsave' => 'failed', 'info' => mysqli_error($dbcon));
                            }
                        } else {
                            $failedCount++;
                            $batchResults[] = array('item' => $rawItem, 'hasilsave' => 'failed', 'info' => 'failed, Assy Already exist');
                        }
                    } else {
                        $failedCount++;
                        $batchResults[] = array('item' => $rawItem, 'hasilsave' => 'failed', 'info' => "failed, Item No doesn't exist, at Master Item");
                    }
                } else {
                    $failedCount++;
                    $batchResults[] = array('item' => $rawItem, 'hasilsave' => 'failed', 'info' => "failed, Item No doesn't exist, at Master Item");
                }
            } else {
                $failedCount++;
                $batchResults[] = array('item' => $rawItem, 'hasilsave' => 'failed', 'info' => 'failed, Incomplete data');
            }
        }
        mysqli_commit($dbcon);
    }
    echo json_encode(array('results' => $batchResults, 'sukses' => $suksesCount, 'failed' => $failedCount));
    exit;
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));
?>