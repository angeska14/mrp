<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$supplier_id = trim($_REQUEST['s_supplier_id']);
$component_no = trim($_REQUEST['s_item_no']);
$periode = $_REQUEST['s_periode'];
$revision = $_REQUEST['s_revision'];
$quantity_os = intval($_REQUEST['s_ospo']);

$info = "failed";

$qsupplier = mysqli_fetch_array(mysqli_query($dbcon,"select supplier_id,supplier_name 
from mst_supplier where trim(supplier_name)= '$supplier_id'"));

$supplier_id =  trim($qsupplier['supplier_id']);
$supplier_name  =  trim($qsupplier['supplier_name']);

if ($supplier_id != '' || $supplier_name != '') {

	$qitem = mysqli_fetch_array(mysqli_query($dbcon,"select item_no,item_spesification 
	from mst_item where trim(item_no) = '$component_no'"));

	$comp_no =  trim($qitem['item_no']);
	$item_spesification =  trim($qitem['item_spesification']);
	if ($comp_no != '' || $item_spesification != '' ) {	
		$q = "UPDATE os_supplier SET quantity_os=$quantity_os,create_date=now(),
		create_user='$user' WHERE periode = '$periode' and trim(supplier_id) = '$supplier_id'
		and trim(component_no) = '$component_no'";

		$query = mysqli_query($dbcon,$q);
		if ($query) {
             $info = "sukses";
         } else {
             $info = mysqli_connect_errno();
         }		
	} else {
		$info = "failed, Code Compomnent Not exist in Master Item "; 
	}
} else {
	$info = "failed, Code Supplier Not exist in Master Supplier"; 
}		

echo json_encode(array('info' => $info));   
?>