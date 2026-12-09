<?php
session_start();
if (isset($_SESSION['logged_in'])){
	$kode = htmlspecialchars($_REQUEST['kode']);

	include("../connect/koneksi.php");

	$sql_akses = mysqli_query($dbcon,"delete from tb_users_access where id_menu  = '$kode'");

	$sql = "delete from tb_menu where kode_menu ='$kode'";
	$result = mysqli_query($dbcon,$sql);
	if ($result && $sql_akses){
		echo json_encode(array('success'=>true));
	} else {
		echo json_encode(array('errorMsg'=>'Some errors occured.'));
	}
}else{
	echo json_encode(array('errorMsg'=>'Session Expired'));
}
?>