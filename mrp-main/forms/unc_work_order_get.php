<?php

session_start();
error_reporting(0);
$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 10;
$sort = isset($_POST['sort']) ? strval($_POST['sort']) : 'wo_no';
$order = isset($_POST['order']) ? strval($_POST['order']) : 'asc';
$offset = ($page - 1) * $rows;
$result = array();
include("../connect/koneksi.php");
$result = array();
$act = $_REQUEST['act'];
if ($act == 'display') {
	$t_periode = $_REQUEST['t_periode'];
	$t_revision = $_REQUEST['t_revision'];		
	$q = "select a.*,item_spesification,item_partname from unc_work_order a 
	join mst_item b on a.assy_no = b.item_no 
	where qty > 0 and period = '$t_periode' and revision = '$t_revision'
	order by $sort $order";
	$hasil = mysqli_query($dbcon,$q);
	$items = array();
	while ($row = mysqli_fetch_object($hasil)) {
		array_push($items, $row);
	}
	$result["rows"] = $items;
	$result["total"] = count($items);
	echo json_encode($result);
} if ($act == 'periode') {
	$q = "SELECT distinct period FROM unc_work_order order by period desc";
	$result = mysqli_query($dbcon,$q);
	$arrData = array();
	$arrNo = 0;
	while ($row = mysqli_fetch_assoc($result)) {
	    $arrData[$arrNo] = array(
	        "periode" => rtrim($row['period'])	        
	    );
	    $arrNo++;
	}
	echo json_encode($arrData);
} if ($act == 'revision') {
	$q = "SELECT distinct revision FROM unc_work_order order by revision desc";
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
}

?>