<?php
/*
 * Edited Ahmad Saefulloh
 */

set_time_limit(0);
ini_set('memory_limit', -1);
session_start();
require_once("../class/Classes/PHPExcel.php");
include("../connect/koneksi.php");

$user = $_SESSION['logged_in'];

$revision = $_REQUEST['revision'];
$periode = $_REQUEST['period'];


$month = substr($periode, 4,2);
$year = substr($periode, 0,4);

// die(var_dump($month).''.var_dump($year));

$bln1= bulansesudahnya($month,$year,0);
$bln2=bulansesudahnya($month,$year,1);
$bln3=bulansesudahnya($month,$year,2);
$bln4=bulansesudahnya($month,$year,3);
$bln5=bulansesudahnya($month,$year,4);
$bln6=bulansesudahnya($month,$year,5);
$bln7=bulansesudahnya($month,$year,6);
$bln8=bulansesudahnya($month,$year,7);
$bln9=bulansesudahnya($month,$year,8);
$bln10=bulansesudahnya($month,$year,9);
$bln11=bulansesudahnya($month,$year,10);
$bln12=bulansesudahnya($month,$year,11);
$bln13=bulansesudahnya($month,$year,12);


$q = "SELECT a.periode,a.revision,a.component_no ,a.moq,
a.mpq,spesification, a.leadtime, supply_m3, supply_m2, supply_m1, unconverted_pr,
os_po,stock_whs, os_supply, need, need1, need2, need3,
need4, need5, need6, need7, need8, need9, need10, need11, need12, item_name_prodfam,
coalesce(c.safety_stock,0) as leadtime_safety_stock,d.name_prodfam 
FROM mrp_result a   
left join mst_item b on trim(a.component_no) = trim(b.item_no)
left join safety_stock c on b.item_name_prodfam = c.code_prodfam 
and a.leadtime = c.leadtime
left join mst_prodfam d on b.item_name_prodfam = d.code_prodfam
where periode = '$periode' AND revision = $revision 
group by periode,revision,item_no,spesification,a.moq,a.mpq,a.leadtime 
ORDER BY a.component_no";

$hasil = mysqli_query($dbcon,$q);
// Create new PHPExcel object
$objPHPExcel = new PHPExcel();

$objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A1', "MRP Result")    
    ->setCellValue('A2', "Print By")
    ->setCellValue('B2', $user)
    ->setCellValue('A3', "Print Date")
    ->setCellValue('B3', date('d-m-Y'))
    ->setCellValue('C2', "Periode")
    ->setCellValue('D2', $periode)
    ->setCellValue('C3', "Revision")    
    ->setCellValue('D3', $revision);

// Add Data in your file
$objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A4', 'No')
        ->setCellValue('B4', 'Periode')
        ->setCellValue('C4', 'Revision')
        ->setCellValue('D4', 'Component NO')

        ->setCellValue('E4', 'Prod Fam')

        ->setCellValue('F4', 'spesification')
        ->setCellValue('G4', 'MOQ')
        ->setCellValue('H4', 'MPQ')        
        ->setCellValue('I5', 'Leadtime')

        ->setCellValue('J4', 'Issued') 
        ->setCellValue('J5', 'Out N-3') 
        ->setCellValue('K5', 'Out N-2')
        ->setCellValue('L5', 'Out N-1')

        ->setCellValue('M4', 'Unconverted PR')
        ->setCellValue('N4', 'OS Supplier')
        ->setCellValue('O4', 'Stock WHS')
        ->setCellValue('P4', 'OS Supply')

        ->setCellValue('Q4', 'Balance')

        ->setCellValue('R4', $bln1)

        ->setCellValue('S4', 'Bal'.$bln1)

        ->setCellValue('T4', $bln2)
        ->setCellValue('U4', 'Bal'.$bln2)

        ->setCellValue('V4', $bln3)
        ->setCellValue('W4', 'Bal'.$bln3)

        ->setCellValue('X4', $bln4)
        ->setCellValue('Y4', 'Bal'.$bln4)

        ->setCellValue('Z4', $bln5)
        ->setCellValue('AA4', 'Bal'.$bln5)

        ->setCellValue('AB4', $bln6)
        ->setCellValue('AC4', 'Bal'.$bln6)

        ->setCellValue('AD4', $bln7)
        ->setCellValue('AE4', 'Bal'.$bln7)

        ->setCellValue('AF4', $bln8)
        ->setCellValue('AG4', 'BA'.$bln8)

        ->setCellValue('AH4', $bln9)
        ->setCellValue('AI4', 'Bal'.$bln9)

        ->setCellValue('AJ4', $bln10)
        ->setCellValue('AK4', 'Bal'.$bln10)

        ->setCellValue('AL4', $bln11)
        ->setCellValue('AM4', 'Bal'.$bln11)

        ->setCellValue('AN4', $bln12)
        ->setCellValue('AO4', 'Bal'.$bln12)

        ->setCellValue('AP4', $bln13)
        ->setCellValue('AQ4', 'Bal'.$bln13)

        ->setCellValue('AR4', 'Bal PR (PO)')
        ->setCellValue('AS4', '% Safety Stock')

        ->setCellValue('AT4', 'Safety Stock')
        ->setCellValue('AU4', 'Bal. PR Safety Stock')

        ->setCellValue('AV4', 'ITO')

        ->setCellValue('AW4', 'Blc For PO L/T')       
        ->setCellValue('AX4', 'Create PO (MOQ)');        

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:AA1');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A4:A5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('B4:B5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('C4:C5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('D4:D5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('E4:E5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('F4:F5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('G4:G5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('H4:H5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('J4:L4');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('M4:M5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('N4:N5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('O4:O5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('P4:P5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('Q4:Q5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('R4:R5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('S4:S5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('T4:T5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('U4:U5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('V4:V5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('W4:W5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('X4:X5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('Y4:Y5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('Z4:Z5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AA4:AA5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AB4:AB5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AC4:AC5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AD4:AD5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AE4:AE5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AF4:AF5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AG4:AG5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AH4:AH5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AI4:AI5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AJ4:AJ5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AK4:AK5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AL4:AL5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AM4:AM5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AN4:AN5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AO4:AO5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AP4:AP5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AQ4:AQ5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AR4:AR5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AS4:AS5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AT4:AT5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AU4:AU5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AV4:AV5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AW4:AW5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AX4:AX5');
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('AY4:AY5');

$noUrut = 0;
$brs = 6;
while ($row = mysqli_fetch_array($hasil)){
    $noUrut++;
    $row['stock_whs'] = isset($row['stock_whs']) ? $row['stock_whs'] : 0 ;
    $row['os_po'] = isset($row['os_po']) ? $row['os_po'] : 0 ;
    $row['os_supply'] = isset($row['os_supply']) ? $row['os_supply'] : 0 ;
    $row['need'] = isset($row['need']) ? $row['need'] : 0 ;    
    $row['need1'] = isset($row['need1']) ? $row['need1'] : 0 ;
    $row['need2'] = isset($row['need2']) ? $row['need2'] : 0 ;
    $row['need3'] = isset($row['need3']) ? $row['need3'] : 0 ;
    $row['need4'] = isset($row['need4']) ? $row['need4'] : 0 ;
    $row['need5'] = isset($row['need5']) ? $row['need5'] : 0 ;
    $row['need6'] = isset($row['need6']) ? $row['need6'] : 0 ;
    $row['need7'] = isset($row['need7']) ? $row['need7'] : 0 ;
    $row['need8'] = isset($row['need8']) ? $row['need8'] : 0 ;
    $row['need9'] = isset($row['need9']) ? $row['need9'] : 0 ;
    $row['need10'] = isset($row['need10']) ? $row['need10'] : 0 ;
    $row['need11'] = isset($row['need11']) ? $row['need11'] : 0 ;
    $row['need12'] = isset($row['need12']) ? $row['need12'] : 0 ;
    $row['unconverted_pr'] = isset($row['unconverted_pr']) ? $row['unconverted_pr'] : 0 ;
    $row['leadtime_safety_stock'] = isset($row['leadtime_safety_stock']) ? $row['leadtime_safety_stock'] : 0 ;
    $row['supply_m3'] = isset($row['supply_m3']) ? $row['supply_m3'] : 0 ;
    $row['supply_m2'] = isset($row['supply_m2']) ? $row['supply_m2'] : 0 ;
    $row['supply_m1'] = isset($row['supply_m1']) ? $row['supply_m1'] : 0 ;  

    $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A' . $brs, rtrim($noUrut))    
            ->setCellValueExplicit('B' . $brs, rtrim($row['periode']))
            ->setCellValue('C' . $brs, rtrim($row['revision']))
            ->setCellValue('D' . $brs, rtrim($row['component_no']))
            ->setCellValue('E' . $brs, rtrim($row['name_prodfam']))            
            ->setCellValue('F' . $brs, rtrim($row['spesification']))            
            ->setCellValue('G' . $brs, rtrim($row['moq']))
            ->setCellValue('H' . $brs, rtrim($row['mpq']))            
            ->setCellValue('I' . $brs, rtrim($row['leadtime']))            
            ->setCellValue('J' . $brs, rtrim(($row['supply_m3'])))
            ->setCellValue('K' . $brs, rtrim(($row['supply_m2'])))
            ->setCellValue('L' . $brs, rtrim(($row['supply_m1'])))
            ->setCellValue('M' . $brs, rtrim(($row['unconverted_pr'])))
            ->setCellValue('N' . $brs, rtrim(($row['os_po'])))
            ->setCellValue('O' . $brs, rtrim(($row['stock_whs'])))
            ->setCellValue('P' . $brs, rtrim(($row['os_supply'])));

            $balance = ($row['stock_whs'])- ($row['os_supply']);
            $balneed = $balance- ($row['need']);   
            // die($balneed.'=='.$row['need']);
            $need = ($row['need']);                     
            $bal1 = ($balneed) - ($row['need1']);

            $bal2 = ($bal1) - ($row['need2']);
            $bal3 = ($bal2) - ($row['need3']);
            $bal4 = ($bal3) - ($row['need4']);
            $bal5 = ($bal4) - ($row['need5']);
            $bal6 = ($bal5) - ($row['need6']);
            $bal7 = ($bal6) - ($row['need7']);
            $bal8 = ($bal7) - ($row['need8']);
            $bal9 = ($bal8) - ($row['need9']);
            $bal10 = ($bal9) - ($row['need10']);
            $bal11 = ($bal10) - ($row['need11']);
            $bal12 = ($bal11) - ($row['need12']);
            $balprpo = ($bal12) + ($row['unconverted_pr']);
            $persenSafety_stock = ($row['leadtime_safety_stock']);
            $safety_stock = round((($row['need1']+$row['need2']+$row['need3'])/3)*($persenSafety_stock/100));
            $balprsafety_stock = ($balprpo) + ((-1)*($safety_stock));
            if (($row['need1']) == 0 && ($row['need2']) == 0 && ($row['need3']) == 0  ) {
                $ito = 0;          
            } else {
                $rata = ($row['need1']+$row['need2']+$row['need3'])/3;
                $ito = round(($row['stock_whs']/$rata)*21);
            }

          if (($row['leadtime']) <= 29 ){
                $blcforpolt = $bal1+($row['os_po']);
          } elseif (($row['leadtime']) <= 30 ){
                $blcforpolt = $bal2+($row['os_po']);
          } elseif (($row['leadtime']) <= 60 ){
                $blcforpolt = $bal3+($row['os_po']);
          } elseif (($row['leadtime']) <= 90 ){
                $blcforpolt = $bal4+($row['os_po']);
          } elseif (($row['leadtime']) <= 120 ){
                $blcforpolt = $bal5+($row['os_po']);
	      } elseif (($row['leadtime']) <= 150 ){
                $blcforpolt = $bal6+($row['os_po']);
          } elseif (($row['leadtime']) <= 180 ){
                $blcforpolt = $bal7+($row['os_po']);
     	  } elseif (($row['leadtime']) <= 210 ){
                $blcforpolt = $bal8+($row['os_po']);
	      } elseif (($row['leadtime']) <= 240 ){
                $blcforpolt = $bal9+($row['os_po']);
          } elseif (($row['leadtime']) <= 270 ){
                $blcforpolt = $bal10+($row['os_po']);
	      } elseif (($row['leadtime']) <= 300 ){
                $blcforpolt = $bal11+($row['os_po']);
          } elseif (($row['leadtime']) > 300 ){
                $blcforpolt = $bal12+($row['os_po']);
          } else {
                $blcforpolt = 0;
          }

        $moq =  ($row['moq']);
        $mpq =  ($row['mpq']);      
     
        if ($moq == 0 && $mpq == 0 ) {
            $create_po = Round(Abs($blcforpolt));
        } else {
            $create_po = Round(tOrderFix(Abs($blcforpolt), ($moq), ($mpq)));
        }

        if ($blcforpolt > 0) {
            $create_po = 0;
        }

        $objPHPExcel->setActiveSheetIndex(0)

            ->setCellValue('Q' . $brs, rtrim($balance))
            ->setCellValue('R' . $brs, rtrim($need))
            ->setCellValue('S' . $brs, rtrim($balneed))

            ->setCellValue('T' . $brs, rtrim($row['need1']))
            ->setCellValue('U' . $brs, rtrim($bal1))            

            ->setCellValue('V' . $brs, rtrim($row['need2']))
            ->setCellValue('W' . $brs, rtrim($bal2))

            ->setCellValue('X' . $brs, rtrim($row['need3']))
            ->setCellValue('Y' . $brs, rtrim($bal3))

            ->setCellValue('Z' . $brs, rtrim($row['need4']))
            ->setCellValue('AA' . $brs, rtrim($bal4))

            ->setCellValue('AB' . $brs, rtrim($row['need5']))
            ->setCellValue('AC' . $brs, rtrim($bal5))

            ->setCellValue('AD' . $brs, rtrim($row['need6']))
            ->setCellValue('AE' . $brs, rtrim($bal6))

            ->setCellValue('AF' . $brs, rtrim($row['need7']))
            ->setCellValue('AG' . $brs, rtrim($bal7))

            ->setCellValue('AH' . $brs, rtrim($row['need8']))
            ->setCellValue('AI' . $brs, rtrim($bal8))

            ->setCellValue('AJ' . $brs, rtrim($row['need9']))
            ->setCellValue('AK' . $brs, rtrim($bal9))

            ->setCellValue('AL' . $brs, rtrim($row['need10']))
            ->setCellValue('AM' . $brs, rtrim($bal10))

            ->setCellValue('AN' . $brs, rtrim($row['need11']))
            ->setCellValue('AO' . $brs, rtrim($bal11))

            ->setCellValue('AP' . $brs, rtrim($row['need12']))
            ->setCellValue('AQ' . $brs, rtrim($bal12))

            ->setCellValue('AR' . $brs, rtrim($balprpo))  

            ->setCellValue('AS' . $brs, rtrim($persenSafety_stock)) 
            ->setCellValue('AT' . $brs, rtrim($safety_stock)) 
            ->setCellValue('AU' . $brs, rtrim($balprsafety_stock)) 
            ->setCellValue('AV' . $brs, rtrim($ito))
            ->setCellValue('AW' . $brs, rtrim($blcforpolt))
            ->setCellValue('AX' . $brs, rtrim($create_po));

    $sheet = $objPHPExcel->getActiveSheet();
    $brs++;
}
for ($col = 'A'; $col !== 'AY'; $col++) {
    $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
}

$headercol = array('A1', 'B4', 'C4', 'D4','E4','F4','G4','H4','I4','J4','K4','L4','M4',
'N4', 'O4','P4', 'Q4','R4','S4','T4','U4','V4','W4','X4','Y4','Z4','AA4','AB4','AC4','AD4',
'AE4','AF4','AG4','AH4','AI4','AJ4','AK4','AL4','AM4','AN4','AO4','AP4','AQ4','AR4','AS4',
'AT4','AU4','AV4','AW4','AX4');
foreach ($headercol as $value) {
    $objPHPExcel->getActiveSheet()
            ->getStyle($value)
            ->getAlignment()
            ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
}

$objPHPExcel->getActiveSheet()->getStyle('A4:AX5')->applyFromArray(
        array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => '4bd2fe'),
            )
        )
);

$objPHPExcel->getActiveSheet()->getStyle('G6:AX'.$brs)->applyFromArray(
        array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT,
            )
        )
);

$objPHPExcel->getActiveSheet()->getStyle('J6:AX'.$brs)->getNumberFormat()->setFormatCode('###,###,###,##0.000');
$objPHPExcel->getDefaultStyle()
        ->getNumberFormat()
        ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

// Rename worksheet
$objPHPExcel->getActiveSheet()->setTitle('MRP Result');

// Set active sheet index to the first sheet, so Excel opens this as the first sheet
$objPHPExcel->setActiveSheetIndex(0);
// Menambahkan file gambar pada document excel pada kolom B2

$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:AX1');

$objPHPExcel->setActiveSheetIndex(0)->getStyle('A4:AX5')->getfont()->setbold(true);
$objPHPExcel->setActiveSheetIndex(0)->getStyle('A1')->getfont()->setbold(true);

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save(str_replace('.php', '.xlsx', __FILE__));

// We'll be outputting an excel file
header('Content-type: application/vnd.ms-excel');

// It will be called file.xls
header('Content-Disposition: attachment; filename="mrp_result.xls"');

// Write file to the browser
$objWriter->save('php://output');

function tOrderFix($tOrder, $tMoq, $tMpq)
{
  $Total = 0;
  $sisa = 0;
  $tOrderFix = 0;
  if ( $tMoq == 0 || $tMpq == 0 ) {
    $tOrderFix = $tOrder;
  } else if ($tOrder == 0) {
    $tOrderFix = 0;  
  } else if ($tOrder <= $tMoq) {
    $tOrderFix = $tMoq;
  } else if (($tOrder % $tMoq) == 0) {
    $tOrderFix = $tOrder;
  } else if ($tOrder > $tMoq) {
      $Total = intval($tOrder /$tMpq)*$tMpq;
      $sisa = $tOrder - $Total;
      if ($sisa <= $tMpq) {
            $sisa = $tMpq;
        } else {
            $sisa = (intval($sisa / $tMpq) + 1) * $tMpq;
        }
     $tOrderFix = $Total + $sisa;  
   }
  return $tOrderFix;
}


function bulansesudahnya($bulan,$tahun,$after){
    $bulan = intval($bulan) + intval($after);

    if($bulan > 12 ){
       $bulan = $bulan - 12; 
       $tahun++;
    }

    $b = bulanx($bulan);
    $nama_bulan = ' '.$b .' '.$tahun;
    return $nama_bulan;
}                       

function bulanx($val) {
    $months = [
        '-6' => 'Jun',
        '-5' => 'Jul',
        '-4' => 'Aug',
        '-3' => 'Sep',
        '-2' => 'Oct',
        '-1' => 'Nov',
        '0' => 'Dec',
        '1' => 'Jan',
        '2' => 'Feb',
        '3' => 'Mar',
        '4' => 'Apr',
        '5' => 'May',
        '6' => 'Jun',
        '7' => 'Jul',
        '8' => 'Aug',
        '9' => 'Sep',
        '10' => 'Oct',
        '11' => 'Nov',
        '12' => 'Dec',
        '13' => 'Jan',
        '14' => 'Feb',
        '15' => 'Mar',
        '16' => 'Apr',
        '17' => 'May',
        '18' => 'Jun',
        '19' => 'Jul'
    ];
    return $months[$val];
}

?>