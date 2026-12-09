<?php
set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
$result = array();
include("../connect/koneksi.php");
    $user = $_SESSION['logged_in'];
    $info = "failed";
    
    $periode = $_REQUEST['s_periode'];
    $revision = $_REQUEST['s_revision'];    
    $item_no = trim($_REQUEST['s_item_no']);
    $stock = isset($_REQUEST['s_stock']) ? $_REQUEST['s_stock']: 0 ;   
    $location = trim($_REQUEST['s_location']);
    $lot_no = trim($_REQUEST['s_lot_no']);

    $q_cek = mysqli_num_rows(mysqli_query($dbcon,"select * from raw_material_stock
    where trim(item_no) = '$item_no' and periode = '$periode' and revision = '$revision'"));
    if($q_cek > 0 ){
        $q = "UPDATE raw_material_stock SET last_upload=now(), upload_by='$user',
        stock = $stock,location = '$location' , lot_no = '$lot_no' where revision = $revision and trim(item_no) = '$item_no' 
        and periode = '$periode'";
        // die($q);
         $query = mysqli_query($dbcon,$q);
         if ($query) {
             $result = "sukses";
             $info = "sukses";
         } else {
             $result = "failed";
             $info = mysqli_connect_errno();
         }
    } else {
     $result = "failed";
     $info = "Data no Exist";
 }
    echo json_encode(array('info' => $info));    
?>