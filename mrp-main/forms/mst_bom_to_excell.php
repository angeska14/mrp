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

$rs = "select a.*,b.customer_name,d.uom_name,routing_name from mst_bom a 
left join mst_customer b on a.bom_customer_id = b.customer_id 
left join mst_item c on a.bom_item_no = c.item_no 
left join mst_uom d on a.bom_uom = d.uom_id 
left join mst_routing e on a.bom_routing_id = routing_id
order by a.bom_component_no";    
$hasil = mysqli_query($dbcon,$rs);
// Create new PHPExcel object
$objPHPExcel = new PHPExcel();

$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', "Master BOM")    
    ->setCellValue('A2', "Print By")
    ->setCellValue('B2', $user)
    ->setCellValue('A3', "Print Date")
    ->setCellValue('B3', date('d-m-Y'));

// Add Data in your file
$objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A4', 'NO')
        ->setCellValue('B4', 'CUSTOMER ID')
        ->setCellValue('C4', 'CUSTOMER NAME')
        ->setCellValue('D4', 'MASTER ITEM NO')
        ->setCellValue('E4', 'PART NAME')
        ->setCellValue('F4', 'PART SPESIFICATION')
        ->setCellValue('G4', 'LINE NO')
        ->setCellValue('H4', 'COMPONENT NO')        
        ->setCellValue('I4', 'SPESIFICATION')
        ->setCellValue('J4', 'ITEM NAME')
        ->setCellValue('K4', 'QPA')
        ->setCellValue('L4', 'UOM ISUE')
        ->setCellValue('M4', 'OPERATION NO');

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:M1');

$noUrut = 0;
$no = 5;
while ($row = mysqli_fetch_array($hasil)){
    $noUrut++;
    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $no, rtrim($noUrut))    
            ->setCellValueExplicit('B' . $no, rtrim($row['bom_customer_id']))
            ->setCellValue('C' . $no, rtrim($row['customer_name']))
            ->setCellValue('D' . $no, rtrim($row['bom_item_no']))
            ->setCellValue('E' . $no, rtrim($row['bom_part_name']))
            ->setCellValue('F' . $no, rtrim($row['bom_spesification']))
            ->setCellValue('G' . $no, rtrim($row['bom_line_no']))
            ->setCellValue('H' . $no, rtrim($row['bom_component_no']))
            ->setCellValue('I' . $no, rtrim($row['bom_item_spesification']))
            ->setCellValue('J' . $no, rtrim($row['bom_item_name']))
            ->setCellValue('K' . $no, rtrim($row['bom_qpa']))
            ->setCellValue('L' . $no, rtrim($row['bom_uom']))
            ->setCellValue('M' . $no, rtrim($row['bom_routing_id']));
    $sheet = $objPHPExcel->getActiveSheet();
    $no++;
}
for ($col = 'A'; $col !== 'M'; $col++) {
    $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
}

$headercol = array('A1', 'B4', 'C4', 'D4', 'E4', 'F4', 'G4', 'H4', 'I4', 'J4', 'K4', 'L4'
    , 'M4');
foreach ($headercol as $value) {
    $objPHPExcel->getActiveSheet()
            ->getStyle($value)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
}

$objPHPExcel->getActiveSheet()->getStyle('A4:M4')->applyFromArray(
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
$objPHPExcel->getActiveSheet()->setTitle('Master BOM');

// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);
// Menambahkan file gambar pada document excel pada kolom B2

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:M1');

$objPHPExcel->setActiveSheetIndex(0)->getStyle('A4:M4')->getfont()->setbold(true);
$objPHPExcel->setActiveSheetIndex(0)->getStyle('A1')->getfont()->setbold(true);

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save(str_replace('.php', '.xlsx', __FILE__));

// We'll be outputting an excel file
header('Content-type: application/vnd.ms-excel');

// It will be called file.xls
header('Content-Disposition: attachment; filename="master_bom.xlsx"');

// Write file to the browser
$objWriter->save('php://output');

?>