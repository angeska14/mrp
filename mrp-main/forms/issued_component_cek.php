<?php
set_time_limit(0);
ini_set('memory_limit', '-1');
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
// die(var_dump($allDataInSheet));
$arrayCountt = count($allDataInSheet);
$arrayCount = $arrayCountt;
$arrlist_wo = array();
$arrdata = array();
$data_awal = array();
if (trim($allDataInSheet[4]["A"]) != 'No' || 
    trim($allDataInSheet[2]["B"]) != 'Periode' || 
    trim($allDataInSheet[3]["B"]) != 'Revision' ||     
    trim($allDataInSheet[4]["B"]) != 'Component No' || 
    trim($allDataInSheet[4]["C"]) != 'UoM' ||  
    trim($allDataInSheet[4]["D"]) != 'QTY-M3' ||
    trim($allDataInSheet[4]["E"]) != 'QTY-M2' ||
    trim($allDataInSheet[4]["F"]) != 'QTY-M1') {
    echo json_encode(array('total_data' => 'error_format'));
  } else {
    $data_awal['periode'] = addslashes(($allDataInSheet[2]["C"]));
    $data_awal['revision'] = addslashes(trim($allDataInSheet[3]["C"]));
    $data_awal['component_no'] = addslashes(trim($allDataInSheet[5]["B"]));
    $data_awal['uom'] = addslashes(trim($allDataInSheet[5]["C"]));
    $data_awal['qty_m3'] = addslashes(trim($allDataInSheet[5]["D"]));
    $data_awal['qty_m2'] = addslashes(trim($allDataInSheet[5]["E"]));
    $data_awal['qty_m1'] = addslashes(trim($allDataInSheet[5]["F"]));        
    // die(var_dump($data_awal['periode']));
    for ($i = 5; $i <= $arrayCount; $i++) {
        $arrdata['periode'] = addslashes(trim($allDataInSheet[2]["C"]));
        $arrdata['revision'] = addslashes(trim($allDataInSheet[3]["C"]));
        $arrdata['component_no'] = addslashes(trim($allDataInSheet[$i]["B"]));
        $arrdata['uom'] = addslashes(trim($allDataInSheet[$i]["C"]));
        $arrdata['qty_m3'] = addslashes(trim($allDataInSheet[$i]["D"]));
        $arrdata['qty_m2'] = addslashes(trim($allDataInSheet[$i]["E"]));
        $arrdata['qty_m1'] = addslashes(trim($allDataInSheet[$i]["F"]));                
        array_push($arrlist_wo, $arrdata);
    }
    echo json_encode(array('total_data_wo' => count($arrlist_wo), 'data_wo' => $arrlist_wo,
                               'data_awal' => $data_awal));
}
//echo json_encode("Success = " . $success . ", Failed = " . $failed);
?>