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
if($act == 'edit'){
	$q = "select a.*,name_prodfam,item_spesification from raw_material_stock a 
	left join mst_item b on b.item_no = a.item_no 
	left join mst_prodfam c on b.item_name_prodfam = c.code_prodfam  
	order by $sort $order";
	$hasil = mysqli_query($dbcon,$q);
	$items = array();
	while ($row = mysqli_fetch_object($hasil)) {
		array_push($items, $row);
	}
	$result["rows"] = $items;
	$result["total"] = count($items);
	echo json_encode($result);	
} else if($act == 'display'){
	$t_periode = $_REQUEST['t_periode'];
	$t_revision = $_REQUEST['t_revision'];
	$q = "select a.*,name_prodfam,item_spesification from raw_material_stock a 
	left join mst_item b on b.item_no = a.item_no 
	left join mst_prodfam c on b.item_name_prodfam = c.code_prodfam 
	where periode = '$t_periode' and revision = '$t_revision'";
	$hasil = mysqli_query($dbcon,$q);
	$items = array();
	while ($row = mysqli_fetch_object($hasil)) {
		array_push($items, $row);
	}
	$result["rows"] = $items;
	$result["total"] = count($items);
	echo json_encode($result);		
} else if ($act == 'periode' ){
	$q = "SELECT distinct periode FROM raw_material_stock order by periode desc";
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
	$q = "SELECT distinct revision FROM raw_material_stock order by revision desc";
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