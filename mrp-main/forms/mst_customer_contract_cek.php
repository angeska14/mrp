<?php
session_start();
require_once("../class/Classes/PHPExcel.php");
require_once('../class/phpexcel/PHPExcel/IOFactory.php');
include("../connect/koneksi.php");
$name_file = $_FILES['s_file']['name'];
$inputFileName = $_FILES['s_file']['tmp_name'];
try {
    $objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
} catch (Exception $e) {
die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME) . '": ' . $e->getMessage());
}

$objPHPExcel->setActiveSheetIndex(0);
$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
$arrayCountt = count($allDataInSheet);
$arrayCount = $arrayCountt;
$arrlist_cc = array();
$arrdata = array();
$data_awal = array();
if (trim($allDataInSheet[2]["A"]) != 'No' || 
    trim($allDataInSheet[2]["B"]) != 'Customer Id' || 
    trim($allDataInSheet[2]["C"]) != 'Customer' || 
    trim($allDataInSheet[2]["D"]) != 'Item No' || 
    trim($allDataInSheet[2]["E"]) != 'Part No Customer' ||  
    trim($allDataInSheet[2]["F"]) != 'Item Spesification') {
    echo json_encode(array('total_data' => 'error_format'));
  } else {
    $data_awal['customer_id'] = addslashes(trim($allDataInSheet[2]["B"]));
    $data_awal['customer'] = addslashes(trim($allDataInSheet[2]["C"]));
    $data_awal['item_no'] = addslashes(trim($allDataInSheet[2]["D"]));
    $data_awal['part_no_customer'] = addslashes(trim($allDataInSheet[2]["E"]));
    $data_awal['item_spesification'] = addslashes(trim($allDataInSheet[2]["F"]));
    for ($i = 3; $i <= $arrayCount; $i++) {
        $arrdata['customer_id'] = addslashes(trim($allDataInSheet[$i]["B"]));
        $arrdata['customer'] = addslashes(trim($allDataInSheet[$i]["C"]));
        $arrdata['item_no'] = addslashes(trim($allDataInSheet[$i]["D"]));
        $arrdata['part_no_customer'] = addslashes(trim($allDataInSheet[$i]["E"]));
        $arrdata['item_spesification'] = addslashes(trim($allDataInSheet[$i]["F"]));
        array_push($arrlist_cc, $arrdata);
    }
    echo json_encode(array('total_data_cc' => count($arrlist_cc), 'data_cc' => $arrlist_cc,
                               'data_awal' => $data_awal));
}
//echo json_encode("Success = " . $success . ", Failed = " . $failed);
?>