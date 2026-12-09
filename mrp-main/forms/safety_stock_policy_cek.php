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
$arrlist_sup = array();
$arrdata = array();
$data_awal = array();
if (trim($allDataInSheet[2]["A"]) != 'No' || 
    trim($allDataInSheet[2]["B"]) != 'Product Family' || 
    trim($allDataInSheet[2]["C"]) != 'Leadtime' || 
    trim($allDataInSheet[2]["D"]) != 'Safety Stock' ) {
    echo json_encode(array('total_data' => 'error_format'));
  } else {
    $data_awal['prodfam'] = addslashes(trim($allDataInSheet[2]["B"]));
    $data_awal['leadtime'] = addslashes(trim($allDataInSheet[2]["C"]));
    $data_awal['safety_stock'] = addslashes(trim($allDataInSheet[2]["D"]));

    for ($i = 3; $i <= $arrayCount; $i++) {
        $arrdata['prodfam'] = addslashes(trim($allDataInSheet[$i]["B"]));
        $arrdata['leadtime'] = addslashes(trim($allDataInSheet[$i]["C"]));
        $arrdata['safety_stock'] = addslashes(trim($allDataInSheet[$i]["D"]));

        array_push($arrlist_sup, $arrdata);
    }
    echo json_encode(array('total_data_sup' => count($arrlist_sup), 'data_sup' => $arrlist_sup,
    'data_awal' => $data_awal));
}
//echo json_encode("Success = " . $success . ", Failed = " . $failed);
?>