<?php

session_start();
error_reporting(0);
$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 10;
$sort = isset($_POST['sort']) ? strval($_POST['sort']) : 'customer_contract_id';
$order = isset($_POST['order']) ? strval($_POST['order']) : 'asc';
$offset = ($page - 1) * $rows;
$result = array();
include("../connect/koneksi.php");
$result = array();
if (isset($_REQUEST['cc'])) {
	$q = "SELECT * FROM mst_customer_contract WHERE customer_contract_id = '".$_REQUEST['cc']."' order by $sort $order";
} else {
	$q = "SELECT distinct customer_contract_id,cc_name_customer,cc_effective_date,cc_create_user,
	cc_contact_person,cc_create_date FROM mst_customer_contract order by $sort $order";
}
// die($q);
$hasil = mysqli_query($dbcon,$q);
$items = array();
while ($row = mysqli_fetch_object($hasil)) {
	array_push($items, $row);
}
$result["rows"] = $items;
$result["total"] = count($items);
echo json_encode($result);
?>