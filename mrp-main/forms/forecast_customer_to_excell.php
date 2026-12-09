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

$rs = "SELECT a.*,b.item_partname,b.item_spesification,c.customer_contract_id, c.cc_name_customer
    FROM forecast_customer a 
    join mst_item b on a.item_no = b.item_no
    left join mst_customer_contract c on c.cc_item_no = b.item_no 
    where periode = '$t_periode' and revision = '$t_revision'";
$hasil = mysqli_query($dbcon,$rs);
// Create new PHPExcel object
$objPHPExcel = new PHPExcel();

$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', "Forecast Customer")    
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
        ->setCellValue('B4', 'FORECAST ID')
        ->setCellValue('C4', 'PERIODE')
        ->setCellValue('D4', 'REVISION')
        ->setCellValue('E4', 'CUSTOMER ID')
        ->setCellValue('F4', 'CUSTOMER NAME')
        ->setCellValue('G4', 'ITEM PART NAME')        
        ->setCellValue('H4', 'ITEM NO')
        ->setCellValue('I4', 'ITEM SPESIFICATION') 
        ->setCellValue('J4', 'UPLOAD BY')
        ->setCellValue('K4', 'LAST UPLOAD')
        ->setCellValue('L4', 'FC1')
        ->setCellValue('M4', 'FC2')
        ->setCellValue('N4', 'FC3')
        ->setCellValue('O4', 'FC4')
        ->setCellValue('P4', 'FC5')
        ->setCellValue('Q4', 'FC6')
        ->setCellValue('R4', 'FC7')
        ->setCellValue('S4', 'FC8')
        ->setCellValue('T4', 'FC9')
        ->setCellValue('U4', 'FC10')
        ->setCellValue('V4', 'FC11')
        ->setCellValue('W4', 'FC12');

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:W1');

$noUrut = 0;
$no = 5;
while ($row = mysqli_fetch_array($hasil)){
    $noUrut++;
    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $no, rtrim($noUrut))    
            ->setCellValueExplicit('B' . $no, rtrim($row['forecast_id']))
            ->setCellValue('C' . $no, rtrim($row['periode']))
            ->setCellValue('D' . $no, rtrim($row['revision']))     
            ->setCellValue('E' . $no, rtrim($row['customer_contract_id']))                   
            ->setCellValue('F' . $no, rtrim($row['cc_name_customer']))
            ->setCellValue('G' . $no, rtrim($row['item_no']))
            ->setCellValue('H' . $no, rtrim($row['item_spesification']))            
            ->setCellValue('I' . $no, rtrim($row['item_partname']))            
            ->setCellValue('J' . $no, rtrim($row['upload_by']))
            ->setCellValue('K' . $no, rtrim($row['last_upload']))            
            ->setCellValue('L' . $no, rtrim($row['fc1']))
            ->setCellValue('M' . $no, rtrim($row['fc2']))
            ->setCellValue('N' . $no, rtrim($row['fc3']))
            ->setCellValue('O' . $no, rtrim($row['fc4']))
            ->setCellValue('P' . $no, rtrim($row['fc5']))
            ->setCellValue('Q' . $no, rtrim($row['fc6']))
            ->setCellValue('R' . $no, rtrim($row['fc7']))
            ->setCellValue('S' . $no, rtrim($row['fc8']))
            ->setCellValue('T' . $no, rtrim($row['fc9']))
            ->setCellValue('U' . $no, rtrim($row['fc10']))
            ->setCellValue('V' . $no, rtrim($row['fc11']))
            ->setCellValue('W' . $no, rtrim($row['fc12']));
    $sheet = $objPHPExcel->getActiveSheet();
    $no++;
}
for ($col = 'A'; $col !== 'W'; $col++) {
    $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
}

$headercol = array('A1', 'B4', 'C4', 'D4','E4','F4','G4','H4','I4','J4','K4','L4','M4','N4','O4',
'P4','Q4','R4','S4','T4','U4','V4','W4');
foreach ($headercol as $value) {
    $objPHPExcel->getActiveSheet()
            ->getStyle($value)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
}

$objPHPExcel->getActiveSheet()->getStyle('A4:W4')->applyFromArray(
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
$objPHPExcel->getActiveSheet()->setTitle('Forecast Customer');

// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);
// Menambahkan file gambar pada document excel pada kolom B2

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:W1');

$objPHPExcel->setActiveSheetIndex(0)->getStyle('A4:W4')->getfont()->setbold(true);
$objPHPExcel->setActiveSheetIndex(0)->getStyle('A1')->getfont()->setbold(true);

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save(str_replace('.php', '.xlsx', __FILE__));

// We'll be outputting an excel file
header('Content-type: application/vnd.ms-excel');

// It will be called file.xls
header('Content-Disposition: attachment; filename="forecast_customer.xlsx"');

// Write file to the browser
$objWriter->save('php://output');

?>