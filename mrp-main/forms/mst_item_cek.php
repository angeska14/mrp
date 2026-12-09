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
    $objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
} catch (Exception $e) {
die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME) . '": ' . $e->getMessage());
}

$objPHPExcel->setActiveSheetIndex(0);
$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
$arrayCountt = count($allDataInSheet);
$arrayCount = $arrayCountt;
$arrlist_item = array();
$arrdata = array();
$data_awal = array();
if (trim($allDataInSheet[2]["A"]) != 'No' || 
    trim($allDataInSheet[2]["B"]) != 'Item No' || 
    trim($allDataInSheet[2]["C"]) != 'Item Partname' ||     
    trim($allDataInSheet[2]["D"]) != 'Item Spesification' || 
    trim($allDataInSheet[2]["E"]) != 'UOM' || 
    trim($allDataInSheet[2]["F"]) != 'Prodfam' ||    
    trim($allDataInSheet[2]["G"]) != 'Weight Bruto' ||  
    trim($allDataInSheet[2]["H"]) != 'Weight Netto' ||
    trim($allDataInSheet[2]["I"]) != 'Status' ||
    trim($allDataInSheet[2]["J"]) != 'MOQ' ||
    trim($allDataInSheet[2]["K"]) != 'MPQ' ||
    trim($allDataInSheet[2]["L"]) != 'Leadtime') {
    echo json_encode(array('total_data' => 'error_format'));
  } else {
    $data_awal['item_no'] = addslashes(trim($allDataInSheet[2]["B"]));
    $data_awal['item_partname'] = addslashes(trim($allDataInSheet[2]["C"]));    
    $data_awal['item_spesification'] = addslashes(trim($allDataInSheet[2]["D"]));
    $data_awal['uom'] = addslashes(trim($allDataInSheet[2]["E"]));
    $data_awal['prodfam'] = addslashes(trim($allDataInSheet[2]["F"])); 
    $data_awal['weight_bruto'] = addslashes(trim($allDataInSheet[2]["G"]));
    $data_awal['weight_netto'] = addslashes(trim($allDataInSheet[2]["H"]));
    $data_awal['status'] = addslashes(trim($allDataInSheet[2]["I"]));
    $data_awal['moq'] = addslashes(trim($allDataInSheet[2]["J"]));
    $data_awal['mpq'] = addslashes(trim($allDataInSheet[2]["K"]));
    $data_awal['leadtime'] = addslashes(trim($allDataInSheet[2]["L"]));            

    for ($i = 3; $i <= $arrayCount; $i++) {
        $arrdata['item_no'] = addslashes(trim($allDataInSheet[$i]["B"]));
        $arrdata['item_partname'] = addslashes(trim($allDataInSheet[$i]["C"]));
        $arrdata['item_spesification'] = addslashes(trim($allDataInSheet[$i]["D"]));
        $arrdata['uom'] = addslashes(trim($allDataInSheet[$i]["E"]));
        $arrdata['prodfam'] = addslashes(trim($allDataInSheet[$i]["F"]));        
        $arrdata['weight_bruto'] = addslashes(trim($allDataInSheet[$i]["G"]));
        $arrdata['weight_netto'] = addslashes(trim($allDataInSheet[$i]["H"]));
        $arrdata['status'] = addslashes(trim($allDataInSheet[$i]["I"]));
        $arrdata['moq'] = addslashes(trim($allDataInSheet[$i]["J"]));
        $arrdata['mpq'] = addslashes(trim($allDataInSheet[$i]["K"]));
        $arrdata['leadtime'] = addslashes(trim($allDataInSheet[$i]["L"]));        
 
        array_push($arrlist_item, $arrdata);
    }
    echo json_encode(array('total_data_item' => count($arrlist_item), 'data_item' => $arrlist_item,
                               'data_awal' => $data_awal));
}
//echo json_encode("Success = " . $success . ", Failed = " . $failed);
?>