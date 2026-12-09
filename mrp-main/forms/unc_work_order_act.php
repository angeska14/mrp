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

if ($act == "upload_wo") {
    $assy_no = trim($_REQUEST['assy_no']);
    $periode = trim($_REQUEST['periode']);
    $revision = $_REQUEST['revision'];
    $wo_no = trim($_REQUEST['wo_no']);
    $qty = $_REQUEST['qty'];

    if ( $periode != '' && $revision != '' ) {
        $qitemid = mysqli_query($dbcon,"select item_no from mst_item where item_no = '$assy_no'");
        if(mysqli_num_rows($qitemid) > 0 ){
            $qexist = mysqli_query($dbcon,"select * from unc_work_order 
            where assy_no = '$assy_no' and revision = '$revision' and period = '$periode' ");
            if(mysqli_num_rows($qexist) == 0 ){
                $q = "INSERT INTO unc_work_order(period, revision, wo_no, assy_no,
                qty, last_upload,upload_by) VALUES ('$periode','$revision',
                '$wo_no','$assy_no','$qty',now(), '$user')";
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
        } else{
            $result = "failed";
            $info = "failed, Master Item No doesn't exist, at Master Item";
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
    $itemCache = array();

    if (is_array($rows) && count($rows) > 0) {
        mysqli_begin_transaction($dbcon);
        foreach ($rows as $r) {
            $assy_no = trim($r['assy_no'] ?? '');
            $escAssy = mysqli_real_escape_string($dbcon, $assy_no);
            $periode = mysqli_real_escape_string($dbcon, trim($r['periode'] ?? ''));
            $revision = mysqli_real_escape_string($dbcon, trim($r['revision'] ?? ''));
            $wo_no = mysqli_real_escape_string($dbcon, trim($r['wo_no'] ?? ''));
            $qty = mysqli_real_escape_string($dbcon, $r['qty'] ?? 0);

            if ($periode != '' && $revision != '') {
                if (!array_key_exists($assy_no, $itemCache)) {
                    $qi = mysqli_query($dbcon, "SELECT item_no FROM mst_item WHERE item_no = '$escAssy' LIMIT 1");
                    $itemCache[$assy_no] = ($qi && mysqli_num_rows($qi) > 0);
                }
                if ($itemCache[$assy_no]) {
                    $qexist = mysqli_query($dbcon, "SELECT 1 FROM unc_work_order WHERE period = '$periode' AND revision = '$revision' AND assy_no = '$escAssy' LIMIT 1");
                    if ($qexist && mysqli_num_rows($qexist) == 0) {
                        $q = "INSERT INTO unc_work_order(period, revision, wo_no, assy_no, qty, last_upload, upload_by) VALUES ('$periode','$revision','$wo_no','$escAssy','$qty',now(),'$user')";
                        if (mysqli_query($dbcon, $q)) {
                            $suksesCount++;
                            $batchResults[] = array('item' => $assy_no, 'hasilsave' => 'sukses', 'info' => 'sukses');
                        } else {
                            $failedCount++;
                            $batchResults[] = array('item' => $assy_no, 'hasilsave' => 'failed', 'info' => mysqli_error($dbcon));
                        }
                    } else {
                        $failedCount++;
                        $batchResults[] = array('item' => $assy_no, 'hasilsave' => 'failed', 'info' => 'failed, Assy Already exist');
                    }
                } else {
                    $failedCount++;
                    $batchResults[] = array('item' => $assy_no, 'hasilsave' => 'failed', 'info' => "failed, Master Item No doesn't exist, at Master Item");
                }
            } else {
                $failedCount++;
                $msg = ($periode == '') ? 'failed, Periode Blank, at Master Item' : 'failed, Revision Blank, at Master Item';
                $batchResults[] = array('item' => $assy_no, 'hasilsave' => 'failed', 'info' => $msg);
            }
        }
        mysqli_commit($dbcon);
    }
    echo json_encode(array('results' => $batchResults, 'sukses' => $suksesCount, 'failed' => $failedCount));
    exit;
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));

?>