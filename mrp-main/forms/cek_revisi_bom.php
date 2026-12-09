<?php
session_start();
include("../connect/koneksi.php");
$act = $_REQUEST['act'];
$periode = $_REQUEST['period'];
$result = array();
$hasilcombo = array();
$kode_wo = '';
if ($act == 'cek'){
  $max_code = "select max(revision) as revision from work_order where period = '$periode'";
	$qr_uom = mysqli_query($dbcon,$max_code);
	$qrdata = mysqli_fetch_array($qr_uom);
	if (! is_null($qrdata['revision'])) {
    	$kode_wo = $qrdata['revision'];
		$result['hasilcek_wo'] = $kode_wo;
		$result['textrevision'] = $kode_wo;
		$result['valuesrevision'] = $kode_wo;		
	} else {
		$result['hasilcek_wo'] = 'wo';
		$kode_wo = '';	
	}

	if ($kode_wo != ''){
		array_push($hasilcombo, $result);
	} 

	$max_code = "select revision from forecast_customer where periode = '$periode'";
	$qr_uom = mysqli_query($dbcon,$max_code);
	$qrdata = mysqli_fetch_array($qr_uom);
	if (! is_null($qrdata['revision'])) {
    	$kode_fc = $qrdata['revision'];
		$result['hasilcek_fc'] = $kode_fc;
		$result['textrevision'] = $kode_fc;
		$result['valuesrevision'] = $kode_fc;		
	} else {
		$result['hasilcek_fc'] = 'fc';
    	$kode_fc = '';		
	}

	if ( $kode_wo != $kode_fc && $kode_fc != '' && $kode_wo != '' ) {
		array_push($hasilcombo, $result);
	} 

	$max_code = "select revision from os_supplier where periode = '$periode'";
	$qr_uom = mysqli_query($dbcon,$max_code);
	$qrdata = mysqli_fetch_array($qr_uom);
	if (! is_null($qrdata['revision'])) {
    	$kode_os = $qrdata['revision'];
		$result['hasilcek_os'] = $kode_os;
		$result['textrevision'] = $kode_os;
		$result['valuesrevision'] = $kode_os;		
	} else {
		$result['hasilcek_os'] = 'os';
    	$kode_os = '';		
	}		

	if ( $kode_wo != $kode_os && $kode_os != '' && $kode_fc != '' && $kode_wo != '') {
		array_push($hasilcombo, $result);
	} 

	$count = count($hasilcombo);
	// echo json_encode($hasilcombo);
	echo json_encode(array('datacombo' => $hasilcombo, 'count' => $count));
} else if ($act == 'cek_revisi') {
	$revision = $_REQUEST['revision'];
	$max_code = "select max(revision) as revision from work_order where period = '$periode' 
	and revision = $revision ";
	$qr_uom = mysqli_query($dbcon,$max_code);
	$qrdata = mysqli_fetch_array($qr_uom);
	if (! is_null($qrdata['revision'])) {
    	$kode_wo = $qrdata['revision'];
		$result['hasilcek_wo'] = $kode_wo;
	} else {
		$result['hasilcek_wo'] = 'wo';
		$kode_wo = '';	
	}

	array_push($hasilcombo, $result);

	$max_code = "select revision from forecast_customer where periode = '$periode'
	and revision = $revision ";
	$qr_uom = mysqli_query($dbcon,$max_code);
	$qrdata = mysqli_fetch_array($qr_uom);
	if (! is_null($qrdata['revision'])) {
    	$kode_fc = $qrdata['revision'];
		$result['hasilcek_fc'] = $kode_fc;
	} else {
		$result['hasilcek_fc'] = 'fc';
    	$kode_fc = '';		
	}

	array_push($hasilcombo, $result);

	$max_code = "select revision from os_supplier where periode = '$periode'
	and revision = $revision";
	$qr_uom = mysqli_query($dbcon,$max_code);
	$qrdata = mysqli_fetch_array($qr_uom);
	if (! is_null($qrdata['revision'])) {
    	$kode_os = $qrdata['revision'];
		$result['hasilcek_os'] = $kode_os;
	} else {
		$result['hasilcek_os'] = 'os';
    	$kode_os = '';		
	}		

	array_push($hasilcombo, $result);

	$max_code = "select revision from raw_material_stock where periode = '$periode'
	and revision = $revision";
	$qr_uom = mysqli_query($dbcon,$max_code);
	$qrdata = mysqli_fetch_array($qr_uom);
	if (! is_null($qrdata['revision'])) {
    	$kode_rms = $qrdata['revision'];
		$result['hasilcek_rms'] = $kode_rms;
	} else {
		$result['hasilcek_rms'] = 'rms';
    	$kode_rms = '';		
	}		

	array_push($hasilcombo, $result);


	$max_code = "select revision from unconverted_pr where periode = '$periode'
	and revision = $revision";
	$qr_uom = mysqli_query($dbcon,$max_code);
	$qrdata = mysqli_fetch_array($qr_uom);
	if (! is_null($qrdata['revision'])) {
    	$kode_upr = $qrdata['revision'];
		$result['hasilcek_upr'] = $kode_upr;
	} else {
		$result['hasilcek_upr'] = 'upr';
    	$kode_upr = '';		
	}		

	array_push($hasilcombo, $result);	

	$max_code = "select revision from unc_work_order where period = '$periode'
	and revision = $revision";
	$qr_uom = mysqli_query($dbcon,$max_code);
	$qrdata = mysqli_fetch_array($qr_uom);
	if (! is_null($qrdata['revision'])) {
    	$kode_uwo = $qrdata['revision'];
		$result['hasilcek_uwo'] = $kode_uwo;
	} else {
		$result['hasilcek_uwo'] = 'uwo';
    	$kode_uwo = '';		
	}		

	array_push($hasilcombo, $result);		


	$max_code = "select revision from issued_component where period = '$periode'
	and revision = $revision";
	$qr_uom = mysqli_query($dbcon,$max_code);
	$qrdata = mysqli_fetch_array($qr_uom);
	if (! is_null($qrdata['revision'])) {
    	$kode_ic = $qrdata['revision'];
		$result['hasilcek_ic'] = $kode_ic;
	} else {
		$result['hasilcek_ic'] = 'ic';
    	$kode_ic = '';		
	}		

	array_push($hasilcombo, $result);		

	$count = count($hasilcombo);
	echo json_encode(array('datacombo' => $hasilcombo, 'count' => $count));
} else if ($act == 'result_revisi'){
	$qrevisi = "select distinct revision from mrp_result where periode = '$periode' 
	order by revision";
	$qr_rev = mysqli_query($dbcon,$qrevisi);

	$arrData = array();
	$arrNo = 0;
	while ($row = mysqli_fetch_assoc($qr_rev)) {
	    $arrData[$arrNo] = array(
	        "textrevision" => rtrim($row['revision']),
	        "valuesrevision" => rtrim($row['revision']),
	    );
	    $arrNo++;
	}
	echo json_encode($arrData);
}

?>