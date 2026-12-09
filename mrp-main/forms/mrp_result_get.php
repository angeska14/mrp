<?php

set_time_limit(0);
session_start();
//error_reporting(0);
ini_set('memory_limit', '1024M');
include("../connect/koneksi.php");

$result = array();
$act = isset($_REQUEST['act']) ? $_REQUEST['act'] : '';

if ($act == 'view') {
	$periode = base64_decode($_REQUEST['periode']);
	$revision = base64_decode($_REQUEST['revision']);
	$result['rows'] = array();

	// $q = "SELECT a.periode,a.revision,a.component_no ,a.moq,
	// a.mpq,spesification, a.leadtime, supply_m3, supply_m2, supply_m1, unconverted_pr,
	// os_po,stock_whs, cast(((25/100) * os_supply ) as int) as os_supply, need, need1,
	// need2, need3, need4, need5, need6, need7, need8, need9, need10, need11, need12,
	// item_name_prodfam, coalesce(c.safety_stock,0) as leadtime_safety_stock 
	// FROM mrp_result a 	
 //    left join mst_item b on trim(a.component_no) = trim(b.item_no)
	// left join safety_stock c on b.item_name_prodfam = c.code_prodfam 
	// and a.leadtime = c.leadtime
	// where periode = '$periode' AND revision = $revision
	// group by periode,revision,item_no,spesification,a.moq,a.mpq,a.leadtime 
	// ORDER BY a.component_no";

	$q = "SELECT a.periode,a.revision,a.component_no ,a.moq,
	a.mpq,spesification, a.leadtime, supply_m3, supply_m2, supply_m1, unconverted_pr,
	os_po,stock_whs, os_supply, need, need1,
	need2, need3, need4, need5, need6, need7, need8, need9, need10, need11, need12,
	item_name_prodfam, coalesce(c.safety_stock,0) as leadtime_safety_stock, d.name_prodfam  
	FROM mrp_result a 	
    left join mst_item b on trim(a.component_no) = trim(b.item_no)
	left join safety_stock c on b.item_name_prodfam = c.code_prodfam 
	and a.leadtime = c.leadtime
	left join mst_prodfam d on b.item_name_prodfam = d.code_prodfam
	where periode = '$periode' AND revision = $revision
	group by periode,revision,item_no,spesification,a.moq,a.mpq,a.leadtime 
	ORDER BY a.component_no";


	$rs = mysqli_query($dbcon,$q);
	while ($row = mysqli_fetch_object($rs)) { 
		$row->stock_whs = ((isset($row->stock_whs) ? $row->stock_whs : 0)) ;
		$row->os_po = ((isset($row->os_po) ? $row->os_po : 0)) ;
		$row->os_supply = ((isset($row->os_supply) ? $row->os_supply : 0)) ;
		$row->need = (isset($row->need) ? $row->need : 0) ;		
		$row->need1 = (isset($row->need1) ? $row->need1 : 0) ;
		$row->need2 = (isset($row->need2) ? $row->need2 : 0) ;
		$row->need3 = (isset($row->need3) ? $row->need3 : 0) ;
		$row->need4 = (isset($row->need4) ? $row->need4 : 0) ;
		$row->need5 = (isset($row->need5) ? $row->need5 : 0) ;
		$row->need6 = (isset($row->need6) ? $row->need6 : 0) ;
		$row->need7 = (isset($row->need7) ? $row->need7 : 0) ;
		$row->need8 = (isset($row->need8) ? $row->need8 : 0) ;
		$row->need9 = (isset($row->need9) ? $row->need9 : 0) ;
		$row->need10 = (isset($row->need10) ? $row->need10 : 0) ;
		$row->need11 = (isset($row->need11) ? $row->need11 : 0) ;
		$row->need12 = (isset($row->need12) ? $row->need12 : 0) ;
		$row->unconverted_pr = (isset($row->unconverted_pr) ? $row->unconverted_pr : 0) ;
		$row->leadtime_safety_stock = (isset($row->leadtime_safety_stock) ? $row->leadtime_safety_stock : 0) ;
		$row->supply_m3 = (isset($row->supply_m3) ? $row->supply_m3 : 0) ;
		$row->supply_m2 = (isset($row->supply_m2) ? $row->supply_m2 : 0) ;
		$row->supply_m1 = (isset($row->supply_m1) ? $row->supply_m1 : 0) ;				

		$balance =  (($row->stock_whs)-($row->os_supply)) ;
		$row->balance = $balance;
		
		$balneed =  (($balance)-($row->need)) ;		
		$row->balneed =  $balneed ;
		// die($balneed);

		$bal1 = (($balneed) - ($row->need1)) ;
		$row->bal1 = $bal1 ;

		$bal2 = (($bal1) - ($row->need2)) ;
		$row->bal2 = $bal2 ;

		$bal3 = (($bal2) - ($row->need3)) ;
		$row->bal3 = $bal3;


		$bal4 = (($bal3) - ($row->need4)) ;
		$row->bal4 = $bal4 ;


		$bal5 = (($bal4) - ($row->need5)) ;
		$row->bal5 = $bal5 ;

		$bal6 = (($bal5) - ($row->need6)) ;
		$row->bal6 = $bal6 ;

		$bal7 = (($bal6) - ($row->need7)) ;
		$row->bal7 = $bal7 ;

		$bal8 = (($bal7) - ($row->need8)) ;
		$row->bal8 = $bal8 ;

		$bal9 = (($bal8) - ($row->need9)) ;
		$row->bal9 = $bal9 ;

		$bal10 = (($bal9) - ($row->need10)) ;
		$row->bal10 = $bal10 ;

		$bal11 = (($bal10) - ($row->need11)) ;
		$row->bal11 = $bal11 ;

		$bal12 = (($bal11) - ($row->need12)) ;
		$row->bal12 = $bal12 ;

		$balprpo = (($bal12) + ($row->unconverted_pr)) ;
		$row->balprpo = $balprpo ;

		$row->persenSafety_stock = (($row->leadtime_safety_stock)) ;		
		$row->safety_stock = (round((($row->need1 + $row->need2 + $row->need3)/3)*($row->persenSafety_stock/100))) ;
		$row->balprsafety_stock = (($row->balprpo) + ((-1)*($row->safety_stock))) ;
		if (($row->need1) == 0 && ($row->need2) == 0 && ($row->need3) == 0) {
			$row->ito = 0;			
		} else {
			$rata = ($row->need1+$row->need2+$row->need3)/3;
			$row->ito = round(($row->stock_whs/$rata)*21);
		}

          if (($row->leadtime) <= 29 ){
                $row->blcforpolt = $bal1+($row->os_po);
          } elseif (($row->leadtime) <= 30 ){
                $row->blcforpolt = $bal2+($row->os_po);
          } elseif (($row->leadtime) <= 60 ){
                $row->blcforpolt = $bal3+($row->os_po);
          } elseif (($row->leadtime) <= 90 ){
                $row->blcforpolt = $bal4+($row->os_po);
          } elseif (($row->leadtime) <= 120 ){
                $row->blcforpolt = $bal5+($row->os_po);
	      } elseif (($row->leadtime) <= 150 ){
                $row->blcforpolt = $bal6+($row->os_po);
          } elseif (($row->leadtime) <= 180 ){
                $row->blcforpolt = $bal7+($row->os_po);
     	  } elseif (($row->leadtime) <= 210 ){
                $row->blcforpolt = $bal8+($row->os_po);
	      } elseif (($row->leadtime) <= 240 ){
                $row->blcforpolt = $bal9+($row->os_po);
          } elseif (($row->leadtime) <= 270 ){
                $row->blcforpolt = $bal10+($row->os_po);
	      } elseif (($row->leadtime) <= 300 ){
                $row->blcforpolt = $bal11+($row->os_po);
          } elseif (($row->leadtime) > 300 ){
                $row->blcforpolt = $bal12+($row->os_po);
          } else {
                $row->blcforpolt = 0;
          }

	    $moq =  ($row->moq);
	    $mpq =  ($row->mpq);	    
     
		if ($moq == 0 && $mpq == 0 ) {
	 		$row->create_po = (Round(Abs($row->blcforpolt)));
		} else {
	 		$row->create_po = (Round(tOrderFix(Abs($row->blcforpolt), ($moq), ($mpq))));

		}
		if ($row->blcforpolt > 0) {
			$row->create_po = (0);
		}

		array_push($result['rows'], $row);
	}
	$result['total'] = count($result['rows']);
} elseif ($act == '') {}

echo json_encode($result);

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
?>
