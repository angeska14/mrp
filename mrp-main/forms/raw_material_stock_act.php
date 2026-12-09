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

if ($act == "upload_rms") {
    $periode = $_REQUEST['periode'];
    $revision = $_REQUEST['revision'];
    $item_no = $_REQUEST['item_no'];
    $location = $_REQUEST['location'];
    $lot_no = $_REQUEST['lot_no'];    
    // $str = preg_replace('/\D/', '', $_REQUEST['stock']);
    $stock = $_REQUEST['stock'];    
    $qdata = mysqli_fetch_array(mysqli_query($dbcon,"select item_no,item_name_prodfam,
    code_prodfam from mst_item a
    left join mst_prodfam b on a.item_name_prodfam = b.code_prodfam      
    where item_no = '$item_no'"));

    $code_prodfam =  trim($qdata['code_prodfam']);
    // if($code_prodfam != '' && $code_prodfam != null){
        $qexist = mysqli_query($dbcon,"select a.*,name_prodfam from raw_material_stock a
        left join mst_item b on a.item_no = b.item_no 
        left join mst_prodfam c on b.item_name_prodfam = c.code_prodfam      
        where a.item_no = '$item_no' and revision = '$revision' and periode = '$periode'");
        $qdt = mysqli_fetch_array($qexist);
        if(mysqli_num_rows($qexist) == 0 ){
            $q = "INSERT INTO raw_material_stock(periode, prodfam_code, last_upload, upload_by,
            revision, item_no, stock,location,lot_no) VALUES ('$periode','$code_prodfam',now(),'$user',
            '$revision','$item_no','$stock','$location','$lot_no')";
                 $query = mysqli_query($dbcon,$q);
                 if ($query) {
                     $result = "sukses";
                     $info = "sukses";
                 } else {
                     $result = "failed";
                     $info = mysqli_connect_errno();
                 }
        } else {
            $t_stock =  trim($qdt['stock']);
            $qexist = mysqli_query($dbcon,"UPDATE raw_material_stock 
            SET prodfam_code='$code_prodfam',last_upload=now(),upload_by='$user',
            item_no='$item_no',stock= $t_stock + $stock,location='$location',lot_no = '$lot_no' 
            WHERE item_no = '$item_no' and revision = '$revision' and periode = '$periode'");
        }
    // }else{
    //     $result = "failed";
    //     $info = "failed, Data doesn't exist, at prodfam family";
    // }
} elseif ($act == "upload_batch") {
    $rows = json_decode($_POST['rows'] ?? '[]', true);
    $batchResults = array();
    $suksesCount = 0;
    $failedCount = 0;
    $prodfamCache = array();

    if (is_array($rows) && count($rows) > 0) {
        mysqli_begin_transaction($dbcon);
        foreach ($rows as $r) {
            $periode = mysqli_real_escape_string($dbcon, trim($r['periode'] ?? ''));
            $revision = mysqli_real_escape_string($dbcon, trim($r['revision'] ?? ''));
            $rawItem = trim($r['item_no'] ?? '');
            $escItem = mysqli_real_escape_string($dbcon, $rawItem);
            $location = mysqli_real_escape_string($dbcon, trim($r['location'] ?? ''));
            $lot_no = mysqli_real_escape_string($dbcon, trim($r['lot_no'] ?? ''));
            $stock = floatval($r['stock'] ?? 0);

            if (!array_key_exists($rawItem, $prodfamCache)) {
                $qd = mysqli_query($dbcon, "SELECT b.code_prodfam FROM mst_item a LEFT JOIN mst_prodfam b ON a.item_name_prodfam = b.code_prodfam WHERE a.item_no = '$escItem' LIMIT 1");
                $prodfamCache[$rawItem] = ($qd && ($rd = mysqli_fetch_assoc($qd))) ? trim((string)$rd['code_prodfam']) : '';
            }
            $code_prodfam = mysqli_real_escape_string($dbcon, $prodfamCache[$rawItem]);

            $qexist = mysqli_query($dbcon, "SELECT stock FROM raw_material_stock WHERE periode = '$periode' AND revision = '$revision' AND item_no = '$escItem' LIMIT 1");
            if ($qexist && mysqli_num_rows($qexist) == 0) {
                $q = "INSERT INTO raw_material_stock(periode, prodfam_code, last_upload, upload_by, revision, item_no, stock, location, lot_no) VALUES ('$periode','$code_prodfam',now(),'$user','$revision','$escItem','$stock','$location','$lot_no')";
                if (mysqli_query($dbcon, $q)) {
                    $suksesCount++;
                    $batchResults[] = array('item' => $rawItem, 'hasilsave' => 'sukses', 'info' => 'sukses');
                } else {
                    $failedCount++;
                    $batchResults[] = array('item' => $rawItem, 'hasilsave' => 'failed', 'info' => mysqli_error($dbcon));
                }
            } else {
                $qdt = mysqli_fetch_assoc($qexist);
                $t_stock = floatval($qdt['stock'] ?? 0);
                $newStock = $t_stock + $stock;
                $qu = "UPDATE raw_material_stock SET prodfam_code='$code_prodfam', last_upload=now(), upload_by='$user', stock='$newStock', location='$location', lot_no='$lot_no' WHERE periode = '$periode' AND revision = '$revision' AND item_no = '$escItem'";
                if (mysqli_query($dbcon, $qu)) {
                    $suksesCount++;
                    $batchResults[] = array('item' => $rawItem, 'hasilsave' => 'sukses', 'info' => 'sukses');
                } else {
                    $failedCount++;
                    $batchResults[] = array('item' => $rawItem, 'hasilsave' => 'failed', 'info' => mysqli_error($dbcon));
                }
            }
        }
        mysqli_commit($dbcon);
    }
    echo json_encode(array('results' => $batchResults, 'sukses' => $suksesCount, 'failed' => $failedCount));
    exit;
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));

?>