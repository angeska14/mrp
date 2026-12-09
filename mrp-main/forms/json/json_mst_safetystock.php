<?php

/*
 * Edited indra
 */
session_start();
include("../../connect/koneksi.php");
header("Content-type: application/json");
$q = isset($_POST['q']) ? $_POST['q'] : '';

$sql = "select DISTINCT cust_name,cust_id from r_customer  where cust_name is not null order by cust_name";
$result = @pg_query($sql);
$arrData = array();
$arrNo = 0;
while ($row = pg_fetch_assoc($result)) {
    $arrData[$arrNo] = array(
        "cust_id" => rtrim($row['cust_id']),
        "cust_name" => rtrim($row['cust_name'])
    );
    $arrNo++;
}
echo json_encode($arrData);
?>