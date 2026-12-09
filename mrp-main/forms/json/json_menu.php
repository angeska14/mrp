<?php
	session_start();
	// error_reporting(0);
	include("../../connect/koneksi.php");
	header("Content-type: application/json");
	$sql = "select * from tb_menu order by kode_menu";
	$result = mysqli_query($dbcon,$sql);
	$arrData = array();
	$arrNo = 0;
	while ($row=mysqli_fetch_assoc($result)){
		$arrData[$arrNo] = array(
			"kode_menu" => rtrim($row['kode_menu']),
			"nama_menu" => rtrim($row['nama_menu'])
		);
		$arrNo++;
	}
	echo json_encode($arrData);
?>