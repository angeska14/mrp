<?php
session_start();
require_once("../class/Classes/PHPExcel.php");
require_once('../class/phpexcel/PHPExcel/IOFactory.php');
include("../connect/koneksi.php");
$name_file = $_FILES['s_file']['name'];
$inputFileName = $_FILES['s_file']['tmp_name'];
try {
    $objReader = PHPExcel_IOFactory::createReaderForFile($inputFileName);
    $objReader->setReadDataOnly(true);
    $objPHPExcel = $objReader->load($inputFileName);
} catch (Exception $e) {
die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME) . '": ' . $e->getMessage());
}
$objPHPExcel->setActiveSheetIndex(0);
$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
$arrayCountt = count($allDataInSheet);
$arrayCount = $arrayCountt;
$arrlist_os = array();
$arrdata = array();
$data_awal = array();
if (trim($allDataInSheet[4]["A"]) != 'No' || 
    trim($allDataInSheet[2]["B"]) != 'Periode' || 
    trim($allDataInSheet[3]["B"]) != 'Revision' || 
    trim($allDataInSheet[4]["B"]) != 'Supplier Id' || 
    trim($allDataInSheet[4]["C"]) != 'Supplier Name' ||  
    trim($allDataInSheet[4]["D"]) != 'PO No' ||
    trim($allDataInSheet[4]["E"]) != 'Component No' || 
    trim($allDataInSheet[4]["F"]) != 'Quantity OS') {
    echo json_encode(array('total_data' => 'error_format'));
  } else {
    $data_awal['periode'] = addslashes(trim($allDataInSheet[2]["C"]));
    $data_awal['revision'] = addslashes(trim($allDataInSheet[3]["C"]));
    $data_awal['supplier_id'] = addslashes(trim($allDataInSheet[5]["B"]));
    $data_awal['supplier_name'] = addslashes(trim($allDataInSheet[5]["C"]));
    $data_awal['po_no'] = addslashes(trim($allDataInSheet[5]["D"]));
    $data_awal['comp_no'] = addslashes(trim($allDataInSheet[5]["E"]));
    $data_awal['qty'] = addslashes(trim($allDataInSheet[5]["F"]));

    for ($i = 5; $i <= $arrayCount; $i++) {
        $arrdata['periode'] = addslashes(trim($allDataInSheet[2]["C"]));
        $arrdata['revision'] = addslashes(trim($allDataInSheet[3]["C"]));
        $arrdata['supplier_id'] = addslashes(trim($allDataInSheet[$i]["B"]));
        $arrdata['supplier_name'] = addslashes(trim($allDataInSheet[$i]["C"]));
        $arrdata['po_no'] = addslashes(trim($allDataInSheet[$i]["D"]));
        $arrdata['comp_no'] = addslashes(trim($allDataInSheet[$i]["E"]));
        $arrdata['qty'] = addslashes(trim($allDataInSheet[$i]["F"]));
 
        array_push($arrlist_os, $arrdata);
    }
    echo json_encode(array('total_data_os' => count($arrlist_os), 'data_os' => $arrlist_os,
                               'data_awal' => $data_awal));
}
//echo json_encode("Success = " . $success . ", Failed = " . $failed);
?>