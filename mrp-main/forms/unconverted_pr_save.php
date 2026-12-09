<?php

set_time_limit(0);
ini_set('memory_limit', '1024M');
session_start();
//error_reporting(0);
$result = array();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];

    $s_revision = $_REQUEST['s_revision']; 
    $s_periode = $_REQUEST['s_periode'];
    $s_pr_no = $_REQUEST['s_pr_no'];   
    $s_component_no = trim($_REQUEST['s_component_no']);
    $s_qty = $_REQUEST['s_qty'];
    $q_cek = mysqli_num_rows(mysqli_query($dbcon,"select * from unconverted_pr
        where pr_no = '$s_pr_no'and component_no = '$s_component_no' and periode = '$s_periode' 
        and revision = $s_revision "));
    if($q_cek > 0 ){
        $q = "UPDATE unconverted_pr SET pr_no ='$s_pr_no',
        component_no = '$s_component_no', qty = $s_qty, create_date = now(),create_user = '$user'
        WHERE pr_no='$s_pr_no' and periode = '$s_periode' and revision = $s_revision ";
    }else{
        $q ="INSERT INTO unconverted_pr(pr_no, pr_no, component_no, qty, create_date, create_user,
        periode, revision) VALUES ('$s_pr_no', '$s_pr_no', '$s_component_no', '$s_item_spec',
        $s_qty, now(),'$user' ,'$s_periode' ,$s_revision)";
    }
     $query = mysqli_query($dbcon,$q);
     if ($query) {
         $info = "sukses";
     } else {
         $info = mysqli_connect_errno();
     }
    echo json_encode(array('info' => $info));    


?>