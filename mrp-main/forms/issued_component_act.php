<?php
set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$act = $_REQUEST['act'];
$info = "failed";

// die(var_dump($act));

if ($act == "upload_wo") {
    $uom = $_REQUEST['uom'];
    $periode = $_REQUEST['periode'];
    $revision = $_REQUEST['revision'];
    $component_no = trim($_REQUEST['component_no']);
    $qty_m3 = $_REQUEST['qty_m3'];
    $qty_m2 = $_REQUEST['qty_m2'];
    $qty_m1 = $_REQUEST['qty_m1'];

    if ($periode != '' && $revision != '' ){
        $qitemid = mysqli_query($dbcon,"select item_no from mst_item 
        where item_no = '$component_no'");
        if(mysqli_num_rows($qitemid) > 0 ){
            $qexist = mysqli_query($dbcon,"select * from issued_component where component_no 
            = '$component_no' and revision = '$revision' and period = '$periode'");
            if(mysqli_num_rows($qexist) == 0 ){
                $q = "INSERT INTO issued_component(period, revision, component_no, uom, qty_m3, 
                qty_m2,qty_m1) VALUES ('$periode','$revision','$component_no','$uom',$qty_m3,
                $qty_m2,$qty_m1)";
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
        } else {
            $result = "failed";
            $info = "failed, Assy doesn't exist, at Master Item";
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
            $component_no = trim($r['component_no'] ?? '');
            $escComp = mysqli_real_escape_string($dbcon, $component_no);
            $periode = mysqli_real_escape_string($dbcon, trim($r['periode'] ?? ''));
            $revision = mysqli_real_escape_string($dbcon, trim($r['revision'] ?? ''));
            $uom = mysqli_real_escape_string($dbcon, trim($r['uom'] ?? ''));
            $qty_m3 = floatval($r['qty_m3'] ?? 0);
            $qty_m2 = floatval($r['qty_m2'] ?? 0);
            $qty_m1 = floatval($r['qty_m1'] ?? 0);

            if ($periode != '' && $revision != '') {
                if (!array_key_exists($component_no, $itemCache)) {
                    $qi = mysqli_query($dbcon, "SELECT item_no FROM mst_item WHERE item_no = '$escComp' LIMIT 1");
                    $itemCache[$component_no] = ($qi && mysqli_num_rows($qi) > 0);
                }
                if ($itemCache[$component_no]) {
                    $qexist = mysqli_query($dbcon, "SELECT 1 FROM issued_component WHERE period = '$periode' AND revision = '$revision' AND component_no = '$escComp' LIMIT 1");
                    if ($qexist && mysqli_num_rows($qexist) == 0) {
                        $q = "INSERT INTO issued_component(period, revision, component_no, uom, qty_m3, qty_m2, qty_m1) VALUES ('$periode','$revision','$escComp','$uom',$qty_m3,$qty_m2,$qty_m1)";
                        if (mysqli_query($dbcon, $q)) {
                            $suksesCount++;
                            $batchResults[] = array('item' => $component_no, 'hasilsave' => 'sukses', 'info' => 'sukses');
                        } else {
                            $failedCount++;
                            $batchResults[] = array('item' => $component_no, 'hasilsave' => 'failed', 'info' => mysqli_error($dbcon));
                        }
                    } else {
                        $failedCount++;
                        $batchResults[] = array('item' => $component_no, 'hasilsave' => 'failed', 'info' => 'failed, Assy Already exist');
                    }
                } else {
                    $failedCount++;
                    $batchResults[] = array('item' => $component_no, 'hasilsave' => 'failed', 'info' => "failed, Assy doesn't exist, at Master Item");
                }
            } else {
                $failedCount++;
                $msg = ($periode == '') ? 'failed, Periode Blank, at Master Item' : 'failed, Revision Blank, at Master Item';
                $batchResults[] = array('item' => $component_no, 'hasilsave' => 'failed', 'info' => $msg);
            }
        }
        mysqli_commit($dbcon);
    }
    echo json_encode(array('results' => $batchResults, 'sukses' => $suksesCount, 'failed' => $failedCount));
    exit;
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));

?>