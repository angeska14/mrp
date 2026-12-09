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
if ($act == "upload_pr") {
    $period = $_REQUEST['period'];
    $revision = $_REQUEST['revision'];    
    $pr_no = trim($_REQUEST['pr_no']);
    $component_no = trim($_REQUEST['component_no']);
    $str = preg_replace('/\D/', '', $_REQUEST['qty']);
    $qty = intval($str);
    if($revision != '' && $period !='' ) {
        $qitem = mysqli_fetch_array(mysqli_query($dbcon,"select item_no from mst_item 
        where item_no = '$component_no'"));
        $component_no =  trim($qitem['item_no'] ?? '');
        if($component_no != ''){
            $qexist = mysqli_query($dbcon,"select * from unconverted_pr 
            where periode = '$period' and component_no = '$component_no' 
            and revision = '$revision' and pr_no = '$pr_no'");
            if(mysqli_num_rows($qexist) == 0 ){
                $q = "INSERT INTO unconverted_pr(periode, pr_no, component_no, qty, create_date,
                create_user, revision) VALUES ('$period', '$pr_no','$component_no', $qty, now(),
                '$user', $revision)";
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
                $qtyAsal = intval($qada['qty']);                 

                $q = "UPDATE unconverted_pr set qty = ($qty + $qtyAsal),
                create_date = now(), create_user = '$user' where 
                periode = '$period' and revision = '$revision' and component_no 
                = '$component_no' and pr_no = '$pr_no'";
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
            $info = "failed, No Component, at master item";
        }
    } else {
        $result = "failed";
        $info = "failed, Periode or Revision is Blank";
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
            $period = mysqli_real_escape_string($dbcon, trim($r['period'] ?? $r['periode'] ?? ''));
            $revision = mysqli_real_escape_string($dbcon, trim($r['revision'] ?? ''));
            $pr_no = mysqli_real_escape_string($dbcon, trim($r['pr_no'] ?? ''));
            $rawComp = trim($r['component_no'] ?? '');
            $escComp = mysqli_real_escape_string($dbcon, $rawComp);
            $qty = intval(preg_replace('/\D/', '', (string)($r['qty'] ?? '0')));

            if ($revision != '' && $period != '') {
                if (!array_key_exists($rawComp, $itemCache)) {
                    $qi = mysqli_query($dbcon, "SELECT item_no FROM mst_item WHERE item_no = '$escComp' LIMIT 1");
                    $itemCache[$rawComp] = ($qi && ($ri = mysqli_fetch_assoc($qi))) ? trim($ri['item_no']) : '';
                }
                $component_no = $itemCache[$rawComp];
                if ($component_no != '') {
                    $escMatched = mysqli_real_escape_string($dbcon, $component_no);
                    $qexist = mysqli_query($dbcon, "SELECT qty FROM unconverted_pr WHERE periode = '$period' AND revision = '$revision' AND component_no = '$escMatched' AND pr_no = '$pr_no' LIMIT 1");
                    if ($qexist && mysqli_num_rows($qexist) == 0) {
                        $q = "INSERT INTO unconverted_pr(periode, pr_no, component_no, qty, create_date, create_user, revision) VALUES ('$period', '$pr_no', '$escMatched', $qty, now(), '$user', '$revision')";
                        if (mysqli_query($dbcon, $q)) {
                            $suksesCount++;
                            $batchResults[] = array('item' => $rawComp, 'hasilsave' => 'sukses', 'info' => 'sukses');
                        } else {
                            $failedCount++;
                            $batchResults[] = array('item' => $rawComp, 'hasilsave' => 'failed', 'info' => mysqli_error($dbcon));
                        }
                    } else {
                        $qada = mysqli_fetch_assoc($qexist);
                        $qtyAsal = intval($qada['qty'] ?? 0);
                        $q = "UPDATE unconverted_pr SET qty = ($qty + $qtyAsal), create_date = now(), create_user = '$user' WHERE periode = '$period' AND revision = '$revision' AND component_no = '$escMatched' AND pr_no = '$pr_no'";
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
                    $batchResults[] = array('item' => $rawComp, 'hasilsave' => 'failed', 'info' => 'failed, No Component, at master item');
                }
            } else {
                $failedCount++;
                $batchResults[] = array('item' => $rawComp, 'hasilsave' => 'failed', 'info' => 'failed, Periode or Revision is Blank');
            }
        }
        mysqli_commit($dbcon);
    }
    echo json_encode(array('results' => $batchResults, 'sukses' => $suksesCount, 'failed' => $failedCount));
    exit;
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));

?>