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
$arrlist_fc = array();
$arrdata = array();
$data_awal = array();
if (trim($allDataInSheet[4]["A"]) != 'No' || 
    trim($allDataInSheet[2]["B"]) != 'Periode' || 
    trim($allDataInSheet[3]["B"]) != 'Revision' || 
    trim($allDataInSheet[4]["B"]) != 'Master Item No' ||  
    trim($allDataInSheet[4]["C"]) != 'FC1' ||
    trim($allDataInSheet[4]["D"]) != 'FC2' ||
    trim($allDataInSheet[4]["E"]) != 'FC3' ||
    trim($allDataInSheet[4]["F"]) != 'FC4' ||
    trim($allDataInSheet[4]["G"]) != 'FC5' ||
    trim($allDataInSheet[4]["H"]) != 'FC6' ||
    trim($allDataInSheet[4]["I"]) != 'FC7' ||
    trim($allDataInSheet[4]["J"]) != 'FC8' ||
    trim($allDataInSheet[4]["K"]) != 'FC9' ||
    trim($allDataInSheet[4]["L"]) != 'FC10' ||
    trim($allDataInSheet[4]["M"]) != 'FC11' ||                                        
    trim($allDataInSheet[4]["N"]) != 'FC12') {
    echo json_encode(array('total_data' => 'error_format'));
    } else {
    $data_awal['periode'] = addslashes(trim($allDataInSheet[2]["C"]));
    $data_awal['revision'] = addslashes(trim($allDataInSheet[3]["C"]));
    $data_awal['item_no'] = addslashes(trim($allDataInSheet[5]["B"]));
    $data_awal['fc1'] = addslashes(trim($allDataInSheet[5]["C"]));
    $data_awal['fc2'] = addslashes(trim($allDataInSheet[5]["D"]));
    $data_awal['fc3'] = addslashes(trim($allDataInSheet[5]["E"])); 
    $data_awal['fc4'] = addslashes(trim($allDataInSheet[5]["F"]));
    $data_awal['fc5'] = addslashes(trim($allDataInSheet[5]["G"]));
    $data_awal['fc6'] = addslashes(trim($allDataInSheet[5]["H"])); 
    $data_awal['fc7'] = addslashes(trim($allDataInSheet[5]["I"]));
    $data_awal['fc8'] = addslashes(trim($allDataInSheet[5]["J"]));
    $data_awal['fc9'] = addslashes(trim($allDataInSheet[5]["K"])); 
    $data_awal['fc10'] = addslashes(trim($allDataInSheet[5]["L"]));
    $data_awal['fc11'] = addslashes(trim($allDataInSheet[5]["M"]));
    $data_awal['fc12'] = addslashes(trim($allDataInSheet[5]["N"]));                        

    for ($i = 5; $i <= $arrayCount; $i++) {
        $arrdata['periode'] = addslashes(trim($allDataInSheet[2]["C"]));
        $arrdata['revision'] = addslashes(trim($allDataInSheet[3]["C"]));
        $arrdata['item_no'] = addslashes(trim($allDataInSheet[$i]["B"]));
        $arrdata['fc1'] = addslashes(trim($allDataInSheet[$i]["C"]));
        $arrdata['fc2'] = addslashes(trim($allDataInSheet[$i]["D"]));
        $arrdata['fc3'] = addslashes(trim($allDataInSheet[$i]["E"]));
        $arrdata['fc4'] = addslashes(trim($allDataInSheet[$i]["F"]));
        $arrdata['fc5'] = addslashes(trim($allDataInSheet[$i]["G"]));
        $arrdata['fc6'] = addslashes(trim($allDataInSheet[$i]["H"]));
        $arrdata['fc7'] = addslashes(trim($allDataInSheet[$i]["I"]));
        $arrdata['fc8'] = addslashes(trim($allDataInSheet[$i]["J"]));
        $arrdata['fc9'] = addslashes(trim($allDataInSheet[$i]["K"]));
        $arrdata['fc10'] = addslashes(trim($allDataInSheet[$i]["L"]));
        $arrdata['fc11'] = addslashes(trim($allDataInSheet[$i]["M"]));
        $arrdata['fc12'] = addslashes(trim($allDataInSheet[$i]["N"]));

        array_push($arrlist_fc, $arrdata);
    }
    echo json_encode(array('total_data_fc' => count($arrlist_fc), 'data_fc' => $arrlist_fc,
                               'data_awal' => $data_awal));
}
//echo json_encode("Success = " . $success . ", Failed = " . $failed);
?>