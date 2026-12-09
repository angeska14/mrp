<?php

	session_start();
	// error_reporting(0);
	include("../connect/koneksi.php");
	$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
	$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 10;
	$sort = isset($_POST['sort']) ? strval($_POST['sort']) : 'kode_menu';
	$order = isset($_POST['order']) ? strval($_POST['order']) : 'asc';
	$offset = ($page-1)*$rows;
	$result = array();
	$rs = "select a.kode_menu, a.parent, (select nama_menu from tb_menu where kode_menu = a.parent) as parent_name, a.nama_menu, a.link, a.urutan,a.icon from tb_menu a where kode_menu !='0' order by $sort $order";
	$hasil = mysqli_query($dbcon,$rs);
	$items = array();
	if ($hasil) {
		while($row = mysqli_fetch_object($hasil)){
			array_push($items, $row);
		}
	}
	$result["total"] = count($items);
	$result["rows"] = $items;

	echo json_encode($result);

?>