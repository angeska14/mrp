<?php
/*
 * Edited Ahmad Saefulloh
 */
set_time_limit(0);
ini_set('memory_limit', '2024M');
session_start();
require_once("../class/Classes/PHPExcel.php");
include("../connect/koneksi.php");

$user = $_SESSION['logged_in'];

$rs = "select * from mst_customer_contract";    
$hasil = mysqli_query($dbcon,$rs);
// Create new PHPExcel object
$objPHPExcel = new PHPExcel();

$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', "Customer Contract")    
    ->setCellValue('A2', "Print By")
    ->setCellValue('B2', $user)
    ->setCellValue('A3', "Print Date")
    ->setCellValue('B3', date('d-m-Y'));

// Add Data in your file
$objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A4', 'NO')
        ->setCellValue('B4', 'CUSTOMER ID')        
        ->setCellValue('C4', 'CUSTOMER NAME')
        ->setCellValue('D4', 'EFFECTIVE DATE')
        ->setCellValue('E4', 'CONTACT PERSON')
        ->setCellValue('F4', 'UPLOAD BY')
        ->setCellValue('G4', 'LAST UPLOAD')
        ->setCellValue('H4', 'ITEM NO')
        ->setCellValue('I4', 'ITEM NAME')
        ->setCellValue('J4', 'ITEM SPESIFICATION'); 

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:J1');

$noUrut = 0;
$no = 5;
while ($row = mysqli_fetch_array($hasil)){
    $noUrut++;
    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $no, rtrim($noUrut))    
            ->setCellValue('B' . $no, rtrim($row['customer_contract_id']))
            ->setCellValueExplicit('C' . $no, rtrim($row['cc_name_customer']))
            ->setCellValue('D' . $no, rtrim($row['cc_effective_date']))
            ->setCellValue('E' . $no, rtrim($row['cc_contact_person']))
            ->setCellValue('F' . $no, rtrim($row['cc_create_user']))            
            ->setCellValue('G' . $no, rtrim($row['cc_create_date']))
            ->setCellValue('H' . $no, rtrim($row['cc_item_no']))
            ->setCellValue('I' . $no, rtrim($row['cc_item_name']))
            ->setCellValue('J' . $no, rtrim($row['cc_item_spesification']));

    $sheet = $objPHPExcel->getActiveSheet();
    $no++;
}
for ($col = 'A'; $col !== 'J'; $col++) {
    $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
}

$headercol = array('A1', 'B4', 'C4', 'D4','E4','F4','G4','H4','I4','J4');
foreach ($headercol as $value) {
    $objPHPExcel->getActiveSheet()
            ->getStyle($value)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
}

$objPHPExcel->getActiveSheet()->getStyle('A4:J4')->applyFromArray(
        array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => '4bd2fe')
            )
        )
);

$objPHPExcel->getDefaultStyle()
        ->getNumberFormat()
        ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

// Rename worksheet
$objPHPExcel->getActiveSheet()->setTitle('CUSTOMER CONTRACT');

// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);
// Menambahkan file gambar pada document excel pada kolom B2

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:J1');

$objPHPExcel->setActiveSheetIndex(0)->getStyle('A4:J4')->getfont()->setbold(true);
$objPHPExcel->setActiveSheetIndex(0)->getStyle('A1')->getfont()->setbold(true);

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save(str_replace('.php', '.xlsx', __FILE__));

// We'll be outputting an excel file
header('Content-type: application/vnd.ms-excel');

// It will be called file.xls
header('Content-Disposition: attachment; filename="customer_contract.xlsx"');

// Write file to the browser
$objWriter->save('php://output');

?>