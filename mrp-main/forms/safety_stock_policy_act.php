<?php

/*
 * Author : Ahmad Saefulloh , IT-Dept PT Kinenta

 */
// error_reporting(0);
set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$act = $_REQUEST['act'];
$info = "sukses";

if ($act == "upload_sup") {
    $prodfam = trim($_REQUEST['prodfam']);
    $leadtime = $_REQUEST['leadtime'];
    $safety_stock = $_REQUEST['safety_stock'];

    if($prodfam != '' && $prodfam != null){
        $q_ada = mysqli_query($dbcon,"SELECT * FROM mst_prodfam 
            where trim(code_prodfam) = '$prodfam'");
        if(mysqli_num_rows($q_ada) > 0 ){
            $qexist = mysqli_query($dbcon,"select * from safety_stock
            where code_prodfam = '$prodfam' and leadtime = $leadtime and
            safety_stock = $safety_stock");
            if(mysqli_num_rows($qexist) == 0 ){
                $q ="INSERT INTO safety_stock(code_prodfam, safety_stock,leadtime,entry_date,entry_user,
                effective_date) VALUES ('$prodfam',$safety_stock,$leadtime,now(),'$user',now())";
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
                $info = "failed, Code prodfam Already exist";            
            }
        } else {
            $result = "failed";
            $info = "failed, Code prodfam Not exist";               
        } 
    }else{
        $result = "failed";
        $info = "failed, Code prodfam is Blank, at customer";
    }
}
echo json_encode(array('hasilsave' => $result, 'info' => $info));

?>