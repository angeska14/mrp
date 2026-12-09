<?php
session_start();
error_reporting(0);
$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 10;
$sort = isset($_POST['sort']) ? strval($_POST['sort']) : 'a.bom_component_no';
$order = isset($_POST['order']) ? strval($_POST['order']) : 'asc';
$offset = ($page - 1) * $rows;
$result = array();
include("../connect/koneksi.php");
$result = array();
$q = "select a.*,b.customer_name,d.uom_name,routing_name from mst_bom a 
left join mst_customer b on a.bom_customer_id = b.customer_id 
left join mst_item c on a.bom_item_no = c.item_no 
left join mst_uom d on a.bom_uom = d.uom_id
left join mst_routing e on a.bom_routing_id = routing_id
order by $sort $order";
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