<?php

set_time_limit(0);
session_start();
ini_set('memory_limit', '1024M');
include("../connect/koneksi.php");
$act = isset($_REQUEST['act']) ? $_REQUEST['act'] : '';
$user = $_SESSION['logged_in'];
$result = "failed";
$info = '';
if ($act == 'mrp'){
      $revision = $_REQUEST['revision'];
      $periode = $_REQUEST['period'];
      $bom_item_no = $_REQUEST['bom_item_no'];
      $bom_component_no = $_REQUEST['bom_component_no'];
      $bom_qpa = $_REQUEST['bom_qpa'];
      $result = $_REQUEST['result']; 
      $q = "INSERT INTO breakdown_bom(periode, revision, master_item_no, componen_no, qpa,
      result, operation, generate_date, generate_by) VALUES ('$periode','$revision',
       '$bom_item_no','$bom_component_no',$bom_qpa,'$result','Work Order',
       now(),'$user')";
       if (mysqli_query($dbcon,$q)) {
           $result = "sukses";
           $info = "sukses";
       } else {
           $result = "failed";
           $info =  mysqli_errno();
       }
} elseif ($act == 'fc'){
      $revision = $_REQUEST['revision'];
      $periode = $_REQUEST['period'];
      $bom_component_no = $_REQUEST['bom_component_no'];
      $need1 = $_REQUEST['need1'];
      $need2 = $_REQUEST['need2'];
      $need3 = $_REQUEST['need3'];
      $need4 = $_REQUEST['need4'];
      $need5 = $_REQUEST['need5'];
      $need6 = $_REQUEST['need6'];
      $need7 = $_REQUEST['need7'];
      $need8 = $_REQUEST['need8'];
      $need9 = $_REQUEST['need9'];
      $need10 = $_REQUEST['need10'];
      $need11 = $_REQUEST['need11'];
      $need12 = $_REQUEST['need12'];
      // $bom_uom = $_REQUEST['bom_uom'];
      $q = "INSERT INTO breakdown_fc(periode, revision, component_no,
      need1,need2,need3,need4,need5, need6,need7,need8,need9,need10,need11,need12, 
      generate_date, generate_by) 
      VALUES ('$periode','$revision', '$bom_component_no',$need1,$need2,$need3,$need4,
      $need5,$need6,$need7,$need8,$need9,$need10,$need11,$need12, now(),'$user')";
      // die($q);
       $query = mysqli_query($dbcon,$q);
       if ($query) {
           $result = "sukses";
           $info = "sukses";
       } 
       else {
           $result = "failed";
           $info =  mysqli_errno();
       }
       
} elseif ($act == 'ic'){
      $revision = $_REQUEST['revision'];
      $periode = $_REQUEST['period'];
      $bom_item_no = $_REQUEST['bom_item_no'];
      $bom_component_no = $_REQUEST['bom_component_no'];
      $bom_qpa = $_REQUEST['bom_qpa'];
      $qty = $_REQUEST['qty'];
      $bom_uom = $_REQUEST['bom_uom'];
      $q = "INSERT INTO breakdown_unconvertwo  (periode, revision, master_item_no,component_no, 
      qpa, result,generate_date, generate_by,operation) VALUES ('$periode','$revision',
       '$bom_item_no','$bom_component_no',$bom_qpa,$qty,now(),'$user','Unconverted WO')";
       $query = mysqli_query($dbcon,$q);
       if ($query) {
           $result = "sukses";
           $info = "sukses";
       } 
       else {
           $result = "failed";
           $info =  mysqli_errno();
       }
} elseif ($act == 'cal'){
      $revision = $_REQUEST['revision'];
      $periode = $_REQUEST['period'];
      $bom_component_no = $_REQUEST['bom_component_no'];
      $moq = $_REQUEST['moq'];
      $mpq = $_REQUEST['mpq'];      
      $item_spesification = $_REQUEST['item_spesification'];
      $leadtime = $_REQUEST['leadtime'];

      $os_po = $_REQUEST['quantity_os'];
      $stock = $_REQUEST['stock'];
      $os_supply = $_REQUEST['os_supply'];
      $need = $_REQUEST['need'];
      $need1 = $_REQUEST['need1'];
      $need2 = $_REQUEST['need2'];
      $need3 = $_REQUEST['need3'];
      $need4 = $_REQUEST['need4'];
      $need5 = $_REQUEST['need5'];
      $need6 = $_REQUEST['need6'];
      $need7 = $_REQUEST['need7'];
      $need8 = $_REQUEST['need8'];
      $need9 = $_REQUEST['need9'];
      $need10 = $_REQUEST['need10'];
      $need11 = $_REQUEST['need11'];
      $need12 = $_REQUEST['need12'];
      $qty_m1 = $_REQUEST['qty_m1'];
      $qty_m2 = $_REQUEST['qty_m2'];
      $qty_m3 = $_REQUEST['qty_m3'];
      $qty_unconverted_pr = $_REQUEST['qty_unconverted_pr'];

      $q = "INSERT INTO mrp_result(periode, revision, component_no, spesification, moq, mpq,
      leadtime, supply_m3, supply_m2, supply_m1, unconverted_pr, os_po, stock_whs, os_supply,
      need, need1, need2, need3, need4,need5, need6, need7, need8, need9, need10, need11, need12) 
      VALUES ('$periode', $revision , '$bom_component_no', '$item_spesification', $moq, $mpq, 
      $leadtime, $qty_m3,$qty_m2, $qty_m1, $qty_unconverted_pr, $os_po, $stock, $os_supply, 
      $need, $need1, $need2, $need3, $need4, $need5, $need6, $need7, $need8, $need9, $need10, 
      $need11, $need12)";
      // die($q);
       $query = mysqli_query($dbcon,$q);
       if ($query) {
           $result = "sukses";
           $info = "sukses";
       } 
       else {
           $result = "failed";
           $info =  mysqli_errno();
       }
}

echo json_encode(array('hasilsave' => $result, 'info' => $info));
?>
