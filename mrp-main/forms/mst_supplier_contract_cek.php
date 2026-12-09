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
$arrlist_sc = array();
$arrdata = array();
$data_awal = array();
if (trim($allDataInSheet[2]["A"]) != 'No' || 
    trim($allDataInSheet[2]["B"]) != 'Supplier Id' || 
    trim($allDataInSheet[2]["C"]) != 'Component No' || 
    trim($allDataInSheet[2]["G"]) != 'Share Order'){
    echo json_encode(array('total_data' => 'error_format'));
  } else {
    $data_awal['supplier_id'] = addslashes(trim($allDataInSheet[2]["B"]));
    $data_awal['component_no'] = addslashes(trim($allDataInSheet[2]["C"]));
    $data_awal['share_order'] = addslashes(trim($allDataInSheet[2]["G"]));            
    for ($i = 3; $i <= $arrayCount; $i++) {
        $arrdata['supplier_id'] = addslashes(trim($allDataInSheet[$i]["B"]));
        $arrdata['component_no'] = addslashes(trim($allDataInSheet[$i]["C"]));
        $arrdata['share_order'] = addslashes(trim($allDataInSheet[$i]["G"]));
        array_push($arrlist_sc, $arrdata);
    }
    echo json_encode(array('total_data_sc' => count($arrlist_sc), 'data_sc' => $arrlist_sc,
                               'data_awal' => $data_awal));
}
//echo json_encode("Success = " . $success . ", Failed = " . $failed);
?>