<?php

session_start();
error_reporting(0);
$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 10;
$sort = isset($_POST['sort']) ? strval($_POST['sort']) : 'periode';
$order = isset($_POST['order']) ? strval($_POST['order']) : 'asc';
$offset = ($page - 1) * $rows;
$result = array();
include("../connect/koneksi.php");
$result = array();
$act = $_REQUEST['act'];
if ($act == 'display') {
	$t_periode = $_REQUEST['t_periode'];
	$t_revision = $_REQUEST['t_revision'];	
	$q = "select distinct a.*,bom_item_name as item_partname ,
	bom_item_spesification as item_spesification from unconverted_pr a 
	join mst_bom b on a.component_no = b.bom_component_no 
	where periode = '$t_periode' and revision = '$t_revision' order by $sort $order";
	$hasil = mysqli_query($dbcon,$q);
	$items = array();
	while ($row = mysqli_fetch_object($hasil)) {
		array_push($items, $row);
	}
	$result["rows"] = $items;
	$result["total"] = count($items);
	echo json_encode($result);
} if ($act == 'periode') {
	$q = "SELECT distinct periode FROM unconverted_pr order by periode desc";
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
} if ($act == 'revision') {
	$q = "SELECT distinct revision FROM unconverted_pr order by revision desc";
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