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
$arrayCountt = count($allDataInSheet);
$arrayCount = $arrayCountt;
$arrlist_bom = array();
$arrdata = array();
$data_awal = array();

if (
    trim($allDataInSheet[2]["A"]) != 'No' || 
    trim($allDataInSheet[2]["B"]) != 'Master Item No' || 
    trim($allDataInSheet[2]["C"]) != 'Part Name' || 
    trim($allDataInSheet[2]["D"]) != 'Part Spesification' || 
    trim($allDataInSheet[2]["E"]) != 'Customer' ||    
    trim($allDataInSheet[2]["F"]) != 'Customer Abbr' ||  
    trim($allDataInSheet[2]["G"]) != 'Line No' ||
    trim($allDataInSheet[2]["H"]) != 'Component No' ||
    trim($allDataInSheet[2]["I"]) != 'Item Name' ||
    trim($allDataInSheet[2]["J"]) != 'Item Spesification' ||
    trim($allDataInSheet[2]["K"]) != 'QPA' ||
    trim($allDataInSheet[2]["L"]) != 'Issue Unit' ||    
    trim($allDataInSheet[2]["M"]) != 'Operation No') {
    echo json_encode(array('total_data' => 'error_format'));
  } else {
    $data_awal['item_no'] = addslashes(trim($allDataInSheet[2]["B"]));
    $data_awal['part_name'] = addslashes(trim($allDataInSheet[2]["C"])); 
    $data_awal['spesification'] = addslashes(trim($allDataInSheet[2]["D"]));
    $data_awal['customer_id'] = addslashes(trim($allDataInSheet[2]["E"]));
    $data_awal['customer_name'] = addslashes(trim($allDataInSheet[2]["F"]));
    $data_awal['line_no'] = addslashes(trim($allDataInSheet[2]["G"]));
    $data_awal['component_no'] = addslashes(trim($allDataInSheet[2]["H"]));
    $data_awal['item_name'] = addslashes(trim($allDataInSheet[2]["I"]));  
    $data_awal['item_spesification'] = addslashes(trim($allDataInSheet[2]["J"]));  
    $data_awal['qpa'] = addslashes(trim($allDataInSheet[2]["K"]));
    $data_awal['uom_isue'] = addslashes(trim($allDataInSheet[2]["L"]));
    $data_awal['routing_id'] = addslashes(trim($allDataInSheet[2]["M"]));            

    for ($i = 3; $i <= $arrayCount; $i++) {
        $arrdata['item_no'] = addslashes(trim($allDataInSheet[$i]["B"]));
        $arrdata['part_name'] = addslashes(trim($allDataInSheet[$i]["C"]));
        $arrdata['spesification'] = addslashes(trim($allDataInSheet[$i]["D"]));
        $arrdata['customer_id'] = addslashes(trim($allDataInSheet[$i]["E"]));
        $arrdata['customer_name'] = addslashes(trim($allDataInSheet[$i]["F"]));
        $arrdata['line_no'] = addslashes(trim($allDataInSheet[$i]["G"]));
        $arrdata['component_no'] = addslashes(trim($allDataInSheet[$i]["H"]));
        $arrdata['item_name'] = addslashes(trim($allDataInSheet[$i]["I"]));  
        $arrdata['item_spesification'] = addslashes(trim($allDataInSheet[$i]["J"]));  
        $arrdata['qpa'] = addslashes(trim($allDataInSheet[$i]["K"]));
        $arrdata['uom_isue'] = addslashes(trim($allDataInSheet[$i]["L"]));
        $arrdata['routing_id'] = addslashes(trim($allDataInSheet[$i]["M"]));

        array_push($arrlist_bom, $arrdata);
    }
    echo json_encode(array('total_data_bom' => count($arrlist_bom), 
        'data_bom' => $arrlist_bom, 'data_awal' => $data_awal));
}
//echo json_encode("Success = " . $success . ", Failed = " . $failed);
?>