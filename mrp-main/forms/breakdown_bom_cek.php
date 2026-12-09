<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");  
$periode = trim($_REQUEST['period']);
$revision = intval($_REQUEST['revision']);
$info = 'belum ada';
$q_cek = mysqli_num_rows(mysqli_query($dbcon,"select * from breakdown_bom 
where revision = $revision and trim(periode) = '$periode'"));
if($q_cek > 0 ){
     $info = "ada";
}
echo json_encode(array('info' => $info));   
?>