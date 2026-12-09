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
if ($act == "upload_fc") {
    $periode = $_REQUEST['periode'];
    $revision = $_REQUEST['revision'];
    $item_no = trim($_REQUEST['item_no']);
    $fc1 = isset($_REQUEST['fc1']) ? $_REQUEST['fc1'] : 0 ;
    $fc2 = isset($_REQUEST['fc2']) ? $_REQUEST['fc2'] : 0 ;
    $fc3 = isset($_REQUEST['fc3']) ? $_REQUEST['fc3'] : 0 ;
    $fc4 = isset($_REQUEST['fc4']) ? $_REQUEST['fc4'] : 0 ;
    $fc5 = isset($_REQUEST['fc5']) ? $_REQUEST['fc5'] : 0 ;
    $fc6 = isset($_REQUEST['fc6']) ? $_REQUEST['fc6'] : 0 ;
    $fc7 = isset($_REQUEST['fc7']) ? $_REQUEST['fc7'] : 0 ;
    $fc8 = isset($_REQUEST['fc8']) ? $_REQUEST['fc8'] : 0 ;
    $fc9 = isset($_REQUEST['fc9']) ? $_REQUEST['fc9'] : 0 ;
    $fc10 = isset($_REQUEST['fc10']) ? $_REQUEST['fc10'] : 0 ;
    $fc11 = isset($_REQUEST['fc11']) ? $_REQUEST['fc11'] : 0 ;
    $fc12 = isset($_REQUEST['fc12']) ? $_REQUEST['fc12'] : 0 ;   

    // $forecast_id = 'FC/202111/00001';    

    $qforecast = mysqli_query($dbcon,"select distinct forecast_id 
    from forecast_customer where periode = '$periode' and revision = $revision");
    if(mysqli_num_rows($qforecast) != 0 ) {
        $forecast_id = mysqli_fetch_assoc($qforecast)['forecast_id'];
    } else {
        $max_code = ("select max(forecast_id) as forecast_id from forecast_customer 
        where periode = '$periode' and revision = '$revision' ");
        $qr_uom = mysqli_query($dbcon,$max_code);
        if (mysqli_num_rows($qr_uom) != 0) {
            $row = mysqli_fetch_assoc($qr_uom);
            $kode = (int) substr($row['forecast_id'], 10,5);
            $kode = $kode + 1;
            $forecast_id = 'FC/'.trim($periode).'/'.str_pad($kode, 5, "0", STR_PAD_LEFT);
        } else {
            $forecast_id = 'FC/'.trim($periode).'/'.'00001';
        }       
    }

    // $qitem = mysqli_fetch_array(mysqli_query($dbcon,"select cc_item_no 
    // from mst_customer_contract where trim(cc_item_no) = '$item_no'"));

    // $cc_item_no =  trim($qitem['cc_item_no']);

    // if  ($cc_item_no != '' ){
        $qitem = mysqli_fetch_array(mysqli_query($dbcon,"select item_no from mst_item 
        where item_no = '$item_no'"));

        $item_no =  trim($qitem['item_no']);

        if($item_no != '') {
            $qexist = mysqli_query($dbcon,"select * from forecast_customer where 
            item_no = '$item_no' and revision = $revision and periode = '$periode' 
            and forecast_id = '$forecast_id'");
            if(mysqli_num_rows($qexist) == 0 ){
                $q = "INSERT INTO forecast_customer(forecast_id, periode, upload_by, last_upload,
                item_no, fc1, fc2, fc3, fc4, fc5, fc6, fc7, fc8, fc9, fc10, fc11, fc12, revision) 
                VALUES ('$forecast_id', '$periode', '$user', now(), '$item_no', '$fc1', '$fc2', 
                '$fc3', '$fc4','$fc5','$fc6','$fc7', '$fc8','$fc9','$fc10', '$fc11','$fc12',
                '$revision')";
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
       } else {
            $result = "failed";
            $info = "failed, Item No doesn't exist, at Master Item";        
       }
    // } else {
    //     $result = "failed";
    //     $info = "failed, Item No doesn't exist in customer, at Master Customer";        
    // } 
} elseif ($act == "upload_batch") {
    $rows = json_decode($_POST['rows'] ?? '[]', true);
    $batchResults = array();
    $suksesCount = 0;
    $failedCount = 0;
    $forecastIdCache = array();
    $itemCache = array();

    if (is_array($rows) && count($rows) > 0) {
        mysqli_begin_transaction($dbcon);
        foreach ($rows as $r) {
            $periode = mysqli_real_escape_string($dbcon, trim($r['periode'] ?? ''));
            $revision = mysqli_real_escape_string($dbcon, trim($r['revision'] ?? ''));
            $rawItemNo = trim($r['item_no'] ?? '');
            $escItemNo = mysqli_real_escape_string($dbcon, $rawItemNo);
            $fc1 = mysqli_real_escape_string($dbcon, $r['fc1'] ?? 0);
            $fc2 = mysqli_real_escape_string($dbcon, $r['fc2'] ?? 0);
            $fc3 = mysqli_real_escape_string($dbcon, $r['fc3'] ?? 0);
            $fc4 = mysqli_real_escape_string($dbcon, $r['fc4'] ?? 0);
            $fc5 = mysqli_real_escape_string($dbcon, $r['fc5'] ?? 0);
            $fc6 = mysqli_real_escape_string($dbcon, $r['fc6'] ?? 0);
            $fc7 = mysqli_real_escape_string($dbcon, $r['fc7'] ?? 0);
            $fc8 = mysqli_real_escape_string($dbcon, $r['fc8'] ?? 0);
            $fc9 = mysqli_real_escape_string($dbcon, $r['fc9'] ?? 0);
            $fc10 = mysqli_real_escape_string($dbcon, $r['fc10'] ?? 0);
            $fc11 = mysqli_real_escape_string($dbcon, $r['fc11'] ?? 0);
            $fc12 = mysqli_real_escape_string($dbcon, $r['fc12'] ?? 0);

            $fcKey = $periode . '|' . $revision;
            if (!isset($forecastIdCache[$fcKey])) {
                $qforecast = mysqli_query($dbcon, "SELECT DISTINCT forecast_id FROM forecast_customer WHERE periode = '$periode' AND revision = '$revision' LIMIT 1");
                if ($qforecast && mysqli_num_rows($qforecast) != 0) {
                    $forecastIdCache[$fcKey] = mysqli_fetch_assoc($qforecast)['forecast_id'];
                } else {
                    $qr_uom = mysqli_query($dbcon, "SELECT MAX(forecast_id) AS forecast_id FROM forecast_customer WHERE periode = '$periode' AND revision = '$revision'");
                    if ($qr_uom && mysqli_num_rows($qr_uom) != 0) {
                        $rowFc = mysqli_fetch_assoc($qr_uom);
                        $kode = (int) substr((string)$rowFc['forecast_id'], 10, 5) + 1;
                        $forecastIdCache[$fcKey] = 'FC/' . $periode . '/' . str_pad($kode, 5, "0", STR_PAD_LEFT);
                    } else {
                        $forecastIdCache[$fcKey] = 'FC/' . $periode . '/00001';
                    }
                }
            }
            $forecast_id = $forecastIdCache[$fcKey];

            if (!array_key_exists($rawItemNo, $itemCache)) {
                $qi = mysqli_query($dbcon, "SELECT item_no FROM mst_item WHERE item_no = '$escItemNo' LIMIT 1");
                $itemCache[$rawItemNo] = ($qi && ($ri = mysqli_fetch_assoc($qi))) ? trim($ri['item_no']) : '';
            }
            $item_no = $itemCache[$rawItemNo];

            if ($item_no != '') {
                $escMatchedItem = mysqli_real_escape_string($dbcon, $item_no);
                $qexist = mysqli_query($dbcon, "SELECT 1 FROM forecast_customer WHERE periode = '$periode' AND revision = '$revision' AND item_no = '$escMatchedItem' AND forecast_id = '$forecast_id' LIMIT 1");
                if ($qexist && mysqli_num_rows($qexist) == 0) {
                    $q = "INSERT INTO forecast_customer(forecast_id, periode, upload_by, last_upload, item_no, fc1, fc2, fc3, fc4, fc5, fc6, fc7, fc8, fc9, fc10, fc11, fc12, revision) VALUES ('$forecast_id', '$periode', '$user', now(), '$escMatchedItem', '$fc1', '$fc2', '$fc3', '$fc4', '$fc5', '$fc6', '$fc7', '$fc8', '$fc9', '$fc10', '$fc11', '$fc12', '$revision')";
                    if (mysqli_query($dbcon, $q)) {
                        $suksesCount++;
                        $batchResults[] = array('item' => $rawItemNo, 'hasilsave' => 'sukses', 'info' => 'sukses');
                    } else {
                        $failedCount++;
                        $batchResults[] = array('item' => $rawItemNo, 'hasilsave' => 'failed', 'info' => mysqli_error($dbcon));
                    }
                } else {
                    $failedCount++;
                    $batchResults[] = array('item' => $rawItemNo, 'hasilsave' => 'failed', 'info' => 'failed, Data Already exist');
                }
            } else {
                $failedCount++;
                $batchResults[] = array('item' => $rawItemNo, 'hasilsave' => 'failed', 'info' => "failed, Item No doesn't exist, at Master Item");
            }
        }
        mysqli_commit($dbcon);
    }
    echo json_encode(array('results' => $batchResults, 'sukses' => $suksesCount, 'failed' => $failedCount));
    exit;
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));

?>