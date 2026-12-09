<?php
session_start();
include("../connect/koneksi.php");
if (isset($_SESSION['logged_in'])){
	$kode_menu = htmlspecialchars($_REQUEST['kode_menu']);
	$parent = htmlspecialchars($_REQUEST['parent']);
	$nama_menu  = htmlspecialchars($_REQUEST['nama_menu']);
	$link  = htmlspecialchars($_REQUEST['link']);
	$icon  = htmlspecialchars($_REQUEST['t_icon']);	
    $urutan = htmlspecialchars($_REQUEST['urutan']);
     
	$userentry = $_SESSION['logged_in'];

	$sql_equ = mysqli_query($dbcon,"update tb_menu set parent='$parent', 
	nama_menu ='$nama_menu', link='$link', urutan='$urutan', 
	last_update='".date('Y-m-d')."', update_by='$userentry',icon = '$icon' 
	where kode_menu='$kode_menu'");
	
	$result = $sql_equ;
	if ($result){
		echo json_encode("Success");
	} else {
		echo json_encode(array('errorMsg'=>'Dupplicate Name'));
	}
}else{
	echo json_encode(array('errorMsg'=>'Session Expired'));
}
?>