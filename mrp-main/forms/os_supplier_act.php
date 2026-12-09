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

if ($act == "upload_os") {
    $periode = $_REQUEST['periode'];
    $revision = $_REQUEST['revision'];
    $supplier_id = trim($_REQUEST['supplier_id']);
    $supplier_name = trim($_REQUEST['supplier_name']);
    $po_no = trim($_REQUEST['po_no']);
    $comp_no = trim($_REQUEST['comp_no']);
    $str = preg_replace('/\D/', '', $_REQUEST['qty']);
    $qty = intval($str);

    if ($periode != '' && $revision != '' ){
        $qsupplier = mysqli_fetch_array(mysqli_query($dbcon,"select supplier_id,supplier_name 
        from mst_supplier where supplier_id = '$supplier_id'"));

        $supplier_id =  trim($qsupplier['supplier_id']);
        $supplier_name  =  trim($qsupplier['supplier_name']);


        if($supplier_id != '') {
            $qitem = mysqli_fetch_array(mysqli_query($dbcon,"select item_no
            from mst_item where item_no = '$comp_no'"));

            $comp_no =  trim($qitem['item_no']);

            if($comp_no != ''){
                $qexist = mysqli_query($dbcon,"select * from os_supplier 
                where supplier_id = '$supplier_id' and po_no = '$po_no' 
                and periode = '$periode' and revision = '$revision' 
                and component_no = '$comp_no'");
                if(mysqli_num_rows($qexist) == 0 ){

                    $q = "INSERT INTO os_supplier(periode, revision, supplier_id, supplier_name,
                    po_no, component_no, quantity_os,create_date,create_user)
                    VALUES ('$periode', '$revision', '$supplier_id', '$supplier_name',
                    '$po_no', '$comp_no', $qty,now(),'$user')";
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
                    $qada = mysqli_fetch_array($qexist);
                    $qty_os = intval($qada['quantity_os']); 

                    $q = "UPDATE os_supplier set quantity_os = ($qty + $qty_os),
                    create_date = now(), create_user = '$user' where 
                    periode = '$periode' and revision = '$revision' and supplier_id 
                    = '$supplier_id' and po_no = '$po_no' 
                    and component_no ='$comp_no'";
                    $query = mysqli_query($dbcon,$q);
                    if ($query) {
                         $result = "sukses";
                         $info = "sukses";
                    } else {
                         $result = "failed";
                         $info = mysqli_connect_errno();
                    }                                        
                }
            }else{
                $result = "failed";
                $info = "failed, Component doesn't exist, at Master Item";
            }            
        }else{
            $result = "failed";
            $info = "failed, Supplier doesn't exist, at Master Supplier";
        }
    } else {
        $result = "failed";
        if ($periode == '' ){
            $info = "failed, Periode Blank, at Master Item";        
        } else if ($revision == '' ){
            $info = "failed, Revision Blank, at Master Item";        
        }                
    }
} elseif ($act == "upload_batch") {
    $rows = json_decode($_POST['rows'] ?? '[]', true);
    $batchResults = array();
    $suksesCount = 0;
    $failedCount = 0;
    $supplierCache = array();
    $itemCache = array();

    if (is_array($rows) && count($rows) > 0) {
        mysqli_begin_transaction($dbcon);
        foreach ($rows as $r) {
            $periode = mysqli_real_escape_string($dbcon, trim($r['periode'] ?? ''));
            $revision = mysqli_real_escape_string($dbcon, trim($r['revision'] ?? ''));
            $rawSup = trim($r['supplier_id'] ?? '');
            $escSup = mysqli_real_escape_string($dbcon, $rawSup);
            $po_no = mysqli_real_escape_string($dbcon, trim($r['po_no'] ?? ''));
            $rawComp = trim($r['comp_no'] ?? '');
            $escComp = mysqli_real_escape_string($dbcon, $rawComp);
            $qty = intval(preg_replace('/\D/', '', (string)($r['qty'] ?? '0')));

            if ($periode != '' && $revision != '') {
                if (!array_key_exists($rawSup, $supplierCache)) {
                    $qs = mysqli_query($dbcon, "SELECT supplier_id, supplier_name FROM mst_supplier WHERE supplier_id = '$escSup' LIMIT 1");
                    $supplierCache[$rawSup] = ($qs && ($rs = mysqli_fetch_assoc($qs))) ? array('id' => trim($rs['supplier_id']), 'name' => trim($rs['supplier_name'])) : array('id' => '', 'name' => '');
                }
                $supId = $supplierCache[$rawSup]['id'];
                $supName = mysqli_real_escape_string($dbcon, $supplierCache[$rawSup]['name']);

                if ($supId != '') {
                    $escMatchedSup = mysqli_real_escape_string($dbcon, $supId);
                    if (!array_key_exists($rawComp, $itemCache)) {
                        $qi = mysqli_query($dbcon, "SELECT item_no FROM mst_item WHERE item_no = '$escComp' LIMIT 1");
                        $itemCache[$rawComp] = ($qi && ($ri = mysqli_fetch_assoc($qi))) ? trim($ri['item_no']) : '';
                    }
                    $compNo = $itemCache[$rawComp];

                    if ($compNo != '') {
                        $escMatchedComp = mysqli_real_escape_string($dbcon, $compNo);
                        $qexist = mysqli_query($dbcon, "SELECT quantity_os FROM os_supplier WHERE periode = '$periode' AND revision = '$revision' AND supplier_id = '$escMatchedSup' AND po_no = '$po_no' AND component_no = '$escMatchedComp' LIMIT 1");
                        if ($qexist && mysqli_num_rows($qexist) == 0) {
                            $q = "INSERT INTO os_supplier(periode, revision, supplier_id, supplier_name, po_no, component_no, quantity_os, create_date, create_user) VALUES ('$periode', '$revision', '$escMatchedSup', '$supName', '$po_no', '$escMatchedComp', $qty, now(), '$user')";
                            if (mysqli_query($dbcon, $q)) {
                                $suksesCount++;
                                $batchResults[] = array('item' => $rawComp, 'hasilsave' => 'sukses', 'info' => 'sukses');
                            } else {
                                $failedCount++;
                                $batchResults[] = array('item' => $rawComp, 'hasilsave' => 'failed', 'info' => mysqli_error($dbcon));
                            }
                        } else {
                            $qada = mysqli_fetch_assoc($qexist);
                            $qty_os = intval($qada['quantity_os'] ?? 0);
                            $q = "UPDATE os_supplier SET quantity_os = ($qty + $qty_os), create_date = now(), create_user = '$user' WHERE periode = '$periode' AND revision = '$revision' AND supplier_id = '$escMatchedSup' AND po_no = '$po_no' AND component_no = '$escMatchedComp'";
                            if (mysqli_query($dbcon, $q)) {
                                $suksesCount++;
                                $batchResults[] = array('item' => $rawComp, 'hasilsave' => 'sukses', 'info' => 'sukses');
                            } else {
                                $failedCount++;
                                $batchResults[] = array('item' => $rawComp, 'hasilsave' => 'failed', 'info' => mysqli_error($dbcon));
                            }
                        }
                    } else {
                        $failedCount++;
                        $batchResults[] = array('item' => $rawComp, 'hasilsave' => 'failed', 'info' => "failed, Component doesn't exist, at Master Item");
                    }
                } else {
                    $failedCount++;
                    $batchResults[] = array('item' => $rawComp, 'hasilsave' => 'failed', 'info' => "failed, Supplier doesn't exist, at Master Supplier");
                }
            } else {
                $failedCount++;
                $msg = ($periode == '') ? 'failed, Periode Blank, at Master Item' : 'failed, Revision Blank, at Master Item';
                $batchResults[] = array('item' => $rawComp, 'hasilsave' => 'failed', 'info' => $msg);
            }
        }
        mysqli_commit($dbcon);
    }
    echo json_encode(array('results' => $batchResults, 'sukses' => $suksesCount, 'failed' => $failedCount));
    exit;
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));

?>