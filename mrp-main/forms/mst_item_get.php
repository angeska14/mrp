<?php

session_start();
error_reporting(0);
$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 10;
$sort = isset($_POST['sort']) ? strval($_POST['sort']) : 'item_name_prodfam';
$order = isset($_POST['order']) ? strval($_POST['order']) : 'asc';
$offset = ($page - 1) * $rows;
$result = array();
include("../connect/koneksi.php");
$result = array();
$q = "select a.*,uom_name,name_prodfam from mst_item a 
left join mst_uom b on b.uom_id = a.item_uom_id
left join mst_prodfam c on c.code_prodfam = a.item_name_prodfam 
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