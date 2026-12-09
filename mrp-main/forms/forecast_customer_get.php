<?php

session_start();
error_reporting(0);
$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 10;
$sort = isset($_POST['sort']) ? strval($_POST['sort']) : 'forecast_id';
$order = isset($_POST['order']) ? strval($_POST['order']) : 'asc';
$offset = ($page - 1) * $rows;
$result = array();
include("../connect/koneksi.php");
$result = array();
$act = $_REQUEST['act'];
// die("masuk".$act);
if ($act == 'edit' ) {
	$forecast = $_REQUEST['forecast'];
	$item_no = trim($_REQUEST['item_no']);
	$revision = $_REQUEST['revision'];
	$periode = $_REQUEST['periode'];		
	$q = "SELECT a.*,b.item_partname,b.item_spesification,c.customer_contract_id, c.cc_name_customer
	FROM forecast_customer a 
	join mst_item b on a.item_no = b.item_no
	left join mst_customer_contract c on c.cc_item_no = b.item_no 
	where trim(a.item_no) = '$item_no' and forecast_id = '$forecast' and periode = '$periode' 
	and revision = '$revision'";
	$hasil = mysqli_query($dbcon,$q);
	$items = array();
	while ($row = mysqli_fetch_object($hasil)) {
		array_push($items, $row);
	}
	$result["rows"] = $items;
	$result["total"] = count($items);	
	echo json_encode($result);
} else if ($act == 'periode' ){
	$q = "SELECT distinct periode FROM forecast_customer order by periode desc";
	$result = mysqli_query($dbcon,$q);
	$arrData = array();
	$arrNo = 0;
	while ($row = mysqli_fetch_assoc($result)) {
	    $arrData[$arrNo] = array(
	        "periode" => rtrim($row['periode'])	        
	    );
	    $arrNo++;
	}
	echo json_encode($arrData);
} else if ($act == 'revision' ){
	$q = "SELECT distinct revision FROM forecast_customer order by revision desc";
	$result = mysqli_query($dbcon,$q);
	$arrData = array();
	$arrNo = 0;
	while ($row = mysqli_fetch_assoc($result)) {
	    $arrData[$arrNo] = array(
	        "revision" => rtrim($row['revision'])	        
	    );
	    $arrNo++;
	}
	echo json_encode($arrData);
} else if ($act == 'display' ){
	$t_periode = $_REQUEST['t_periode'];
	$t_revision = $_REQUEST['t_revision'];
	$q = "SELECT a.*,b.item_partname,b.item_spesification,c.customer_contract_id, c.cc_name_customer
	FROM forecast_customer a 
	join mst_item b on a.item_no = b.item_no
	left join mst_customer_contract c on c.cc_item_no = b.item_no 
	where periode = '$t_periode' and revision = '$t_revision'";
	// die($q);
	$hasil = mysqli_query($dbcon,$q);
	$items = array();
	while ($row = mysqli_fetch_object($hasil)) {
		array_push($items, $row);
	}
	$result["rows"] = $items;
	$result["total"] = count($items);
	echo json_encode($result);
}
?>