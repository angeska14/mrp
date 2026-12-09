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
$arrlist_pr = array();
$arrdata = array();
$data_awal = array();

if (trim($allDataInSheet[4]["A"]) != 'No' || 
    trim($allDataInSheet[2]["B"]) != 'Periode' ||
    trim($allDataInSheet[3]["B"]) != 'Revision' ||     
    trim($allDataInSheet[4]["B"]) != 'PR No' || 
    trim($allDataInSheet[4]["C"]) != 'Component No' || 
    trim($allDataInSheet[4]["D"]) != 'Quantity') {
    echo json_encode(array('total_data' => 'error_format'));
  } else {
    $data_awal['period'] = addslashes(trim($allDataInSheet[2]["C"]));
    $data_awal['revision'] = addslashes(trim($allDataInSheet[3]["C"]));    
    $data_awal['pr_no'] = addslashes(trim($allDataInSheet[5]["B"]));
    $data_awal['component_no'] = addslashes(trim($allDataInSheet[5]["C"]));
    $data_awal['qty'] = addslashes(trim($allDataInSheet[5]["D"]));

    for ($i = 5; $i <= $arrayCount; $i++) {
        $arrdata['period'] = addslashes(trim($allDataInSheet[2]["C"]));
        $arrdata['revision'] = addslashes(trim($allDataInSheet[3]["C"]));
        $arrdata['pr_no'] = addslashes(trim($allDataInSheet[$i]["B"]));
        $arrdata['component_no'] = addslashes(trim($allDataInSheet[$i]["C"]));
        $arrdata['qty'] = addslashes(trim($allDataInSheet[$i]["D"]));
 
        array_push($arrlist_pr, $arrdata);
    }
    echo json_encode(array('total_data_pr' => count($arrlist_pr), 'data_pr' => $arrlist_pr,
                               'data_awal' => $data_awal));
}
//echo json_encode("Success = " . $success . ", Failed = " . $failed);
?>