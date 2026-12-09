<?php

session_start();
error_reporting(0);
$page = isset($_POST['page']) ? intval($_POST['page']) : 1;
$rows = isset($_POST['rows']) ? intval($_POST['rows']) : 10;
$sort = isset($_POST['sort']) ? strval($_POST['sort']) : '';
$order = isset($_POST['order']) ? strval($_POST['order']) : 'asc';
$offset = ($page - 1) * $rows;
$result = array();
include("../connect/koneksi.php");
$result = array();
$act = trim($_REQUEST['act']);
$st = trim($_REQUEST['st']);
if ($act == 'akses' && $st == 'awal'){
	$q = "select distinct b.username,a.kode_menu, a.parent as parentcode, 
	coalesce((select nama_menu
	from tb_menu where kode_menu=a.parent) , a.parent) as parent_name, a.nama_menu, 
	'FALSE' mn_insert, 'FALSE' mn_delete, 'FALSE' mn_edit, 'FALSE' mn_download,
	fullname from tb_menu a 
	left join tb_users_access b on a.kode_menu = b.id_menu 
	left join tb_users_detail c on b.username = c.username
	where kode_menu !='0' order by a.kode_menu";
	$hasil = mysqli_query($dbcon,$q);
	$items = array();
	while ($row = mysqli_fetch_object($hasil)) {
		array_push($items, $row);
	}
	$result["rows"] = $items;
	$result["total"] = count($items);	
	echo json_encode($result);
} else if ($act == 'user' && $st == 'data user'){
	$q = "SELECT * FROM tb_users_detail order by fullname";
	$hasil = mysqli_query($dbcon,$q);
	$items = array();
	while ($row = mysqli_fetch_object($hasil)) {
		array_push($items, $row);
	}
	$result["rows"] = $items;
	$result["total"] = count($items);	
	echo json_encode($result);
} else if ($act != '' && $st == 'sesuai nama' ){
	$q = "select distinct b.username,a.kode_menu, a.parent as parentcode, 
	coalesce((select nama_menu
	from tb_menu where kode_menu=a.parent) , a.parent) as parent_name, a.nama_menu, 
	case when mn_insert = '1' then 'TRUE' else 'FALSE' end mn_insert, 
	case when mn_delete = '1' then 'TRUE' else 'FALSE' end mn_delete,
	case when mn_edit = '1' then 'TRUE' else 'FALSE' end mn_edit,
	case when mn_download = '1' then 'TRUE' else 'FALSE' end mn_download,fullname
	from tb_menu a 
	left join tb_users_access b on a.kode_menu = b.id_menu and b.username = '$act'
	left join tb_users_detail c on b.username = c.username
	where a.kode_menu !='0'  order by a.kode_menu";
	$hasil = mysqli_query($dbcon,$q);
	$items = array();
	while ($row = mysqli_fetch_object($hasil)) {
		array_push($items, $row);
	}
	$result["rows"] = $items;
	$result["total"] = count($items);	
	echo json_encode($result);
} else if ($act != '' && $st == 'full'){
	$q = "select distinct b.username,a.kode_menu, a.parent as parentcode, 
	coalesce((select nama_menu
	from tb_menu where kode_menu=a.parent) , a.parent) as parent_name, a.nama_menu, 
	'TRUE' as mn_insert, 'TRUE' as mn_delete, 'TRUE' as mn_edit, 'TRUE' as mn_download,
	fullname from tb_menu a 
	left join tb_users_access b on a.kode_menu = b.id_menu and b.username = '$act'
	left join tb_users_detail c on b.username = c.username
	where a.kode_menu !='0' order by a.kode_menu";
	$hasil = mysqli_query($dbcon,$q);
	$items = array();
	while ($row = mysqli_fetch_object($hasil)) {
		array_push($items, $row);
	}
	$result["rows"] = $items;
	$result["total"] = count($items);	
	echo json_encode($result);
} else if ($act != '' && $st == 'lim'){
	$q = "select distinct b.username,a.kode_menu, a.parent as parentcode, 
	coalesce((select nama_menu
	from tb_menu where kode_menu=a.parent) , a.parent) as parent_name, a.nama_menu, 
	'FALSE' as mn_insert, 
	'FALSE' as mn_delete,
	'FALSE' as mn_edit,
	'FALSE' as mn_download,fullname
	from tb_menu a 
	left join tb_users_access b on a.kode_menu = b.id_menu and b.username = '$act'
	left join tb_users_detail c on b.username = c.username
	where a.kode_menu !='0'  order by a.kode_menu";
	$hasil = mysqli_query($dbcon,$q);
	$items = array();
	while ($row = mysqli_fetch_object($hasil)) {
		array_push($items, $row);
	}
	$result["rows"] = $items;
	$result["total"] = count($items);	
	echo json_encode($result);
}
?>