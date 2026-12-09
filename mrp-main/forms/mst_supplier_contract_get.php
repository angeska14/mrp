<?php

session_start();
error_reporting(0);
$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 10;
$sort = isset($_POST['sort']) ? strval($_POST['sort']) : 'supplier_id';
$order = isset($_POST['order']) ? strval($_POST['order']) : 'asc';
$offset = ($page - 1) * $rows;
$result = array();
include("../connect/koneksi.php");
$result = array();
if (isset($_REQUEST['sup'])) {
	$q = "SELECT DISTINCT supplier_id,component_no, bom_item_name as component_name, 
	item_spesification as spesification, share_order 
	FROM mst_supplier_contract a 
	join mst_bom b on a.component_no = b.bom_component_no 
	join mst_item c on a.component_no = c.item_no
	WHERE supplier_id = '".$_REQUEST['sup']."' order by $sort $order";
} else {
	$q = "SELECT DISTINCT a.supplier_id, a.effective_date, a.contact_person, a.create_user, a.create_date, b.supplier_name FROM mst_supplier_contract a JOIN mst_supplier b ON a.supplier_id = b.supplier_id order by $sort $order";
}
$hasil = mysqli_query($dbcon,$q);
$items = array();
while ($row = mysqli_fetch_object($hasil)) {
	array_push($items, $row);
}
$result["rows"] = $items;
$result["total"] = count($items);
echo json_encode($result);
?>