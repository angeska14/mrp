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
$rs = "select a.*,item_spesification,item_partname from unc_work_order a 
join mst_item b on a.assy_no = b.item_no 
where qty > 0 and period = '$t_periode' and revision = '$t_revision'
order by wo_no";    
$hasil = mysqli_query($dbcon,$rs);
// Create new PHPExcel object
$objPHPExcel = new PHPExcel();

$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', "UNC Work Order")    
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
        ->setCellValue('A4', 'No')
        ->setCellValue('B4', 'Periode')
        ->setCellValue('C4', 'Revision')
        ->setCellValue('D4', 'Work Order No')
        ->setCellValue('E4', 'Master Item No')
        ->setCellValue('F4', 'Part Name')
        ->setCellValue('G4', 'Item Spesification')                
        ->setCellValue('H4', 'Quantity');              

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:H1');

$noUrut = 0;
$no = 5;
while ($row = mysqli_fetch_array($hasil)){
    $noUrut++;
    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $no, rtrim($noUrut))    
            ->setCellValueExplicit('B' . $no, rtrim($row['period']))
            ->setCellValue('C' . $no, rtrim($row['revision']))
            ->setCellValue('D' . $no, rtrim($row['wo_no']))
            ->setCellValue('E' . $no, rtrim($row['assy_no']))
            ->setCellValue('F' . $no, rtrim($row['item_spesification']))
            ->setCellValue('G' . $no, rtrim($row['item_partname']))                        
            ->setCellValue('H' . $no, rtrim($row['qty']));
    $sheet = $objPHPExcel->getActiveSheet();
    $no++;
}
for ($col = 'A'; $col !== 'H'; $col++) {
    $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
}

$headercol = array('A1', 'B4', 'C4', 'D4','E4','F4','G4','H4');
foreach ($headercol as $value) {
    $objPHPExcel->getActiveSheet()
            ->getStyle($value)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
}

$objPHPExcel->getActiveSheet()->getStyle('A4:H4')->applyFromArray(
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
$objPHPExcel->getActiveSheet()->setTitle('UNC Work Order');

// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);
// Menambahkan file gambar pada document excel pada kolom B2

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:H1');

$objPHPExcel->setActiveSheetIndex(0)->getStyle('A4:H4')->getfont()->setbold(true);
$objPHPExcel->setActiveSheetIndex(0)->getStyle('A1')->getfont()->setbold(true);

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save(str_replace('.php', '.xlsx', __FILE__));

// We'll be outputting an excel file
header('Content-type: application/vnd.ms-excel');

// It will be called file.xls
header('Content-Disposition: attachment; filename="unc_work_order.xlsx"');

// Write file to the browser
$objWriter->save('php://output');

?>