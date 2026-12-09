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
$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true,true);
$arrayCountt = count($allDataInSheet);
$arrayCount = $arrayCountt;
$arrlist_rms = array();
$arrdata = array();
$data_awal = array();
if (trim($allDataInSheet[4]["A"]) != 'No' || 
    trim($allDataInSheet[2]["B"]) != 'Periode' || 
    trim($allDataInSheet[3]["B"]) != 'Revision' || 
    trim($allDataInSheet[4]["B"]) != 'Item No' || 
    trim($allDataInSheet[4]["C"]) != 'Stock' ||
    trim($allDataInSheet[4]["D"]) != 'Location' ||
    trim($allDataInSheet[4]["E"]) != 'Lot No') {
    echo json_encode(array('total_data' => 'error_format'));
  } else {
    $data_awal['periode'] = addslashes(trim($allDataInSheet[2]["C"]));
    $data_awal['revision'] = addslashes(trim($allDataInSheet[3]["C"]));
    $data_awal['item_no'] = addslashes(trim($allDataInSheet[5]["B"]));
    $data_awal['stock'] = addslashes(trim($allDataInSheet[5]["C"]));
    $data_awal['location'] = addslashes(trim($allDataInSheet[5]["D"])); 
    $data_awal['lot_no'] = addslashes(trim($allDataInSheet[5]["E"]));        
    for ($i = 5; $i <= $arrayCount; $i++) {
        $arrdata['periode'] = addslashes(trim($allDataInSheet[2]["C"]));
        $arrdata['revision'] = addslashes(trim($allDataInSheet[3]["C"]));
        $arrdata['item_no'] = addslashes(trim($allDataInSheet[$i]["B"]));
        $arrdata['stock'] = addslashes(trim($allDataInSheet[$i]["C"]));
        $arrdata['location'] = addslashes(trim($allDataInSheet[$i]["D"]));
        $arrdata['lot_no'] = addslashes(trim($allDataInSheet[$i]["E"]));                
        // echo($arrdata['stock']);
        array_push($arrlist_rms, $arrdata);
    }
    echo json_encode(array('total_data_rms' => count($arrlist_rms), 'data_rms' => $arrlist_rms,'data_awal' => $data_awal));
}
//echo json_encode("Success = " . $success . ", Failed = " . $failed);
?>