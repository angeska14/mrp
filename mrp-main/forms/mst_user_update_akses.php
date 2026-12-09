<?php
session_start();
include("../connect/koneksi.php");
$userentry = $_SESSION['logged_in'];
if (isset($_SESSION['logged_in'])){
	$username = trim(($_REQUEST['username']));
	$id_menu = trim($_REQUEST['kode_menu']);
	$mn_insert = trim($_REQUEST['mn_insert']);
	$mn_edit = trim($_REQUEST['mn_edit']);
	$mn_delete = trim($_REQUEST['mn_delete']);
	$mn_download = trim($_REQUEST['mn_download']);

	if ($mn_insert == 'TRUE') {
		$mn_insert = '1';
	} else {
		$mn_insert = '0';
	}

	if ($mn_edit == 'TRUE') {
		$mn_edit = '1';
	} else {
		$mn_edit = '0';
	}

	if ($mn_delete == 'TRUE') {
		$mn_delete = '1';
	} else {
		$mn_delete = '0';
	}

	if ($mn_download == 'TRUE') {
		$mn_download = '1';
	} else {
		$mn_download = '0';
	}			

	$src = mysqli_query($dbcon,"select count(id_menu) as jml from tb_users_access where id_menu='$id_menu' and username='$username'");

	$data = mysqli_fetch_array($src);

	if (intval($data['jml'])>0) {
		# code...
		$sql = "update tb_users_access set mn_insert='$mn_insert', mn_edit='$mn_edit',
		mn_download='$mn_download', mn_delete='$mn_delete', last_update=cast(now() as date),
		update_by='$userentry' where username='$username' and id_menu='$id_menu'";
	}
	else{
		$sql =  "insert into tb_users_access(username, id_menu, mn_insert, mn_edit,
		mn_download, mn_delete, last_update, update_by) 
		values('$username', '$id_menu', '$mn_insert', '$mn_edit', '$mn_download', '$mn_delete',
		'".date('Y-m-d')."', '$userentry')";
	}

	$result = mysqli_query($dbcon,$sql);
	if ($result){
		echo json_encode("Success");
	} else {
		echo json_encode(array('errorMsg'=>'Error'));
	}
}else{
	echo json_encode(array('errorMsg'=>'Session Expired'));
}
?>