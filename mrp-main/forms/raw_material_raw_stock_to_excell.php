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
$t_periode = $_REQUEST['t_periode'];
$t_revision = $_REQUEST['t_revision'];
$rs = "select a.*,name_prodfam,item_spesification from raw_material_stock a 
    left join mst_item b on b.item_no = a.item_no 
    left join mst_prodfam c on b.item_name_prodfam = c.code_prodfam  
    where periode = '$t_periode' and revision = '$t_revision'";    
$hasil = mysqli_query($dbcon,$rs);
// Create new PHPExcel object
$objPHPExcel = new PHPExcel();

$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', "Raw Material Stock")    
    ->setCellValue('A2', "Print By")
    ->setCellValue('B2', $user)
    ->setCellValue('A3', "Print Date")
    ->setCellValue('B3', date('d-m-Y'))

    ->setCellValue('D2', "Periode")
    ->setCellValue('E2', $t_periode)
    ->setCellValue('D3', "Revision")
    ->setCellValue('E3', $t_revision);    

// Add Data in your file
$objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A4', 'NO')
        ->setCellValue('B4', 'PERIODE')        
        ->setCellValue('C4', 'REVISION')
        ->setCellValue('D4', 'PRODUCT FAMILY CODE')
        ->setCellValue('E4', 'PRODUCT FAMILY')
        ->setCellValue('F4', 'LAST UPLOAD')
        ->setCellValue('G4', 'UPLOAD BY')
        ->setCellValue('H4', 'ITEM NO')     
        ->setCellValue('I4', 'LOCATION')           
        ->setCellValue('J4', 'LOT NO')
        ->setCellValue('K4', 'ITEM SPESICIFATION')
        ->setCellValue('L4', 'INVENTORY STOCK');


$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:L1');

$noUrut = 0;
$no = 5;
while ($row = mysqli_fetch_array($hasil)){
    $noUrut++;
    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $no, rtrim($noUrut))    
            ->setCellValue('B' . $no, rtrim($row['periode']))
            ->setCellValue('C' . $no, rtrim($row['revision']))
            ->setCellValueExplicit('D' . $no, rtrim($row['prodfam_code']))
            ->setCellValue('E' . $no, rtrim($row['name_prodfam']))
            ->setCellValue('F' . $no, rtrim($row['last_upload']))
            ->setCellValue('G' . $no, rtrim($row['upload_by']))            
            ->setCellValue('H' . $no, rtrim($row['item_no']))
            ->setCellValue('I' . $no, rtrim($row['location']))  
            ->setCellValue('J' . $no, rtrim($row['lot_no']))                       
            ->setCellValue('K' . $no, rtrim($row['item_spesification']))
            ->setCellValue('L' . $no, rtrim($row['stock']));

    $sheet = $objPHPExcel->getActiveSheet();
    $no++;
}
for ($col = 'A'; $col !== 'M'; $col++) {
    $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
}

$headercol = array('A1', 'B4', 'C4', 'D4','E4','F4','G4','H4','I4','J4','K4','L4');
foreach ($headercol as $value) {
    $objPHPExcel->getActiveSheet()
            ->getStyle($value)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
}

$objPHPExcel->getActiveSheet()->getStyle('A4:L4')->applyFromArray(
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
$objPHPExcel->getActiveSheet()->setTitle('RAW MATERIAL STOCK');

// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);
// Menambahkan file gambar pada document excel pada kolom B2

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:L1');

$objPHPExcel->setActiveSheetIndex(0)->getStyle('A4:L4')->getfont()->setbold(true);
$objPHPExcel->setActiveSheetIndex(0)->getStyle('A1')->getfont()->setbold(true);

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save(str_replace('.php', '.xlsx', __FILE__));

// We'll be outputting an excel file
header('Content-type: application/vnd.ms-excel');

// It will be called file.xls
header('Content-Disposition: attachment; filename="raw_material_stock.xlsx"');

// Write file to the browser
$objWriter->save('php://output');

?>