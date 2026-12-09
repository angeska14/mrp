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

$rs = "select a.*,uom_name from mst_item a left join mst_uom b on b.uom_id = a.item_uom_id ";    
$hasil = mysqli_query($dbcon,$rs);
// Create new PHPExcel object
$objPHPExcel = new PHPExcel();

$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', "Master Item")    
    ->setCellValue('A2', "Print By")
    ->setCellValue('B2', $user)
    ->setCellValue('A3', "Print Date")
    ->setCellValue('B3', date('d-m-Y'));

// Add Data in your file
$objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A4', 'NO')
        ->setCellValue('B4', 'ITEM NO')
        ->setCellValue('C4', 'ITEM NAME')        
        ->setCellValue('D4', 'ITEM SPESIFICATION')
        ->setCellValue('E4', 'UOM')
        ->setCellValue('F4', 'WEIGHT BRUTO (Kg)')
        ->setCellValue('G4', 'WEIGHT NETTO (Kg)')
        ->setCellValue('H4', 'MOQ')        
        ->setCellValue('I4', 'MPQ')
        ->setCellValue('J4', 'LEADTIME');

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:J1');

$noUrut = 0;
$no = 5;
while ($row = mysqli_fetch_array($hasil)){
    $noUrut++;
    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $no, rtrim($noUrut))    
            ->setCellValueExplicit('B' . $no, rtrim($row['item_no']))
            ->setCellValue('C' . $no, rtrim($row['item_partname']))
            ->setCellValue('D' . $no, rtrim($row['item_spesification']))
            ->setCellValue('E' . $no, rtrim($row['uom_name']))
            ->setCellValue('F' . $no, rtrim($row['item_weight_bruto']))
            ->setCellValue('G' . $no, rtrim($row['item_weight_netto']))
            ->setCellValue('I' . $no, rtrim($row['moq']))
            ->setCellValue('J' . $no, rtrim($row['mpq']))
            ->setCellValue('K' . $no, rtrim($row['leadtime']));

    $sheet = $objPHPExcel->getActiveSheet();
    $no++;
}
for ($col = 'A'; $col !== 'L'; $col++) {
    $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
}

$headercol = array('A1', 'B4', 'C4', 'D4', 'E4', 'F4','G4','H4','I4','J4','K4');
foreach ($headercol as $value) {
    $objPHPExcel->getActiveSheet()
            ->getStyle($value)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
}

$objPHPExcel->getActiveSheet()->getStyle('A4:K4')->applyFromArray(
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
$objPHPExcel->getActiveSheet()->setTitle('Master Item');

// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);
// Menambahkan file gambar pada document excel pada kolom B2

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:K1');

$objPHPExcel->setActiveSheetIndex(0)->getStyle('A4:K4')->getfont()->setbold(true);
$objPHPExcel->setActiveSheetIndex(0)->getStyle('A1')->getfont()->setbold(true);

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save(str_replace('.php', '.xlsx', __FILE__));

// We'll be outputting an excel file
header('Content-type: application/vnd.ms-excel');

// It will be called file.xls
header('Content-Disposition: attachment; filename="master_item.xlsx"');

// Write file to the browser
$objWriter->save('php://output');

?>