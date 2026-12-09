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
    trim($allDataInSheet[2]["B"]) != 'Supplier Id' || 
    trim($allDataInSheet[2]["C"]) != 'Supplier Name' || 
    trim($allDataInSheet[2]["D"]) != 'Address' || 
    trim($allDataInSheet[2]["E"]) != 'Contact Person' ||  
    trim($allDataInSheet[2]["F"]) != 'Phone' ||
    trim($allDataInSheet[2]["G"]) != 'Mobile' || 
    trim($allDataInSheet[2]["H"]) != 'Email' || 
    trim($allDataInSheet[2]["I"]) != 'Website') {
    echo json_encode(array('total_data' => 'error_format'));
  } else {
    $data_awal['supplier_id'] = addslashes(trim($allDataInSheet[2]["B"]));
    $data_awal['supplier_name'] = addslashes(trim($allDataInSheet[2]["C"]));
    $data_awal['address'] = addslashes(trim($allDataInSheet[2]["D"]));
    $data_awal['contact_person'] = addslashes(trim($allDataInSheet[2]["E"]));
    $data_awal['phone'] = addslashes(trim($allDataInSheet[2]["F"]));
    $data_awal['mobile'] = addslashes(trim($allDataInSheet[2]["G"]));
    $data_awal['email'] = addslashes(trim($allDataInSheet[2]["H"]));
    $data_awal['website'] = addslashes(trim($allDataInSheet[2]["I"]));

    for ($i = 3; $i <= $arrayCount; $i++) {
        $arrdata['supplier_id'] = addslashes(trim($allDataInSheet[$i]["B"]));
        $arrdata['supplier_name'] = addslashes(trim($allDataInSheet[$i]["C"]));
        $arrdata['address'] = addslashes(trim($allDataInSheet[$i]["D"]));
        $arrdata['contact_person'] = addslashes(trim($allDataInSheet[$i]["E"]));
        $arrdata['phone'] = addslashes(trim($allDataInSheet[$i]["F"]));
        $arrdata['mobile'] = addslashes(trim($allDataInSheet[$i]["G"]));
        $arrdata['email'] = addslashes(trim($allDataInSheet[$i]["H"]));
        $arrdata['website'] = addslashes(trim($allDataInSheet[$i]["I"]));
 
        array_push($arrlist_sup, $arrdata);
    }
    echo json_encode(array('total_data_sup' => count($arrlist_sup), 'data_sup' => $arrlist_sup,
                               'data_awal' => $data_awal));
}
//echo json_encode("Success = " . $success . ", Failed = " . $failed);
?>