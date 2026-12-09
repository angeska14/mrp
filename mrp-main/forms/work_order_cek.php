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
    trim($allDataInSheet[4]["B"]) != 'Work Order No' || 
    trim($allDataInSheet[4]["C"]) != 'Master Item No' ||  
    trim($allDataInSheet[4]["D"]) != 'Quantity') {
    echo json_encode(array('total_data' => 'error_format'));
  } else {
    $data_awal['periode'] = addslashes(($allDataInSheet[2]["C"]));
    $data_awal['revision'] = addslashes(trim($allDataInSheet[3]["C"]));
    $data_awal['wo_no'] = addslashes(trim($allDataInSheet[5]["B"]));
    $data_awal['assy_no'] = addslashes(trim($allDataInSheet[5]["C"]));
    $data_awal['qty'] = addslashes(trim($allDataInSheet[5]["D"]));
    // die(var_dump($data_awal['periode']));
    for ($i = 5; $i <= $arrayCount; $i++) {
        $arrdata['periode'] = addslashes(trim($allDataInSheet[2]["C"]));
        $arrdata['revision'] = addslashes(trim($allDataInSheet[3]["C"]));
        $arrdata['wo_no'] = addslashes(trim($allDataInSheet[$i]["B"]));
        $arrdata['assy_no'] = addslashes(trim($allDataInSheet[$i]["C"]));
        $arrdata['qty'] = addslashes(trim($allDataInSheet[$i]["D"]));
        array_push($arrlist_wo, $arrdata);
    }
    echo json_encode(array('total_data_wo' => count($arrlist_wo), 'data_wo' => $arrlist_wo,
                               'data_awal' => $data_awal));
}
//echo json_encode("Success = " . $success . ", Failed = " . $failed);
?>