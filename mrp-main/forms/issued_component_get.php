<?php

session_start();
error_reporting(0);
$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 10;
$sort = isset($_POST['sort']) ? strval($_POST['sort']) : 'period';
$order = isset($_POST['order']) ? strval($_POST['order']) : 'asc';
$offset = ($page - 1) * $rows;
$result = array();
include("../connect/koneksi.php");
$result = array();
$q = "select * from issued_component where qty_m3 > 0 or qty_m2 > 0 or qty_m1 > 0  
order by $sort $order";
$hasil = mysqli_query($dbcon,$q);
$items = array();
while ($row = mysqli_fetch_object($hasil)) {
	array_push($items, $row);
}
$result["rows"] = $items;
$result["total"] = count($items);
echo json_encode($result);
?>