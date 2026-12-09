<?php

session_start();
include("../connect/koneksi.php");

if (isset($_SESSION['logged_in'])) {
    $kode_menu = $_REQUEST['kode_menu'];

    if ($_REQUEST['parent'] == '0' or $_REQUEST['parent'] == '') {
        $parent = '-no parent-';    
    } else {
        $parent = $_REQUEST['parent'];
    }

    $nama_menu = $_REQUEST['nama_menu'];
    $link = $_REQUEST['link'];
    $icon = $_REQUEST['t_icon'];
    $urutan = $_REQUEST['urutan'];

    $userentry = $_SESSION['logged_in'];

    $sql_equ = mysqli_query($dbcon,"insert into tb_menu(kode_menu, parent, nama_menu, link,
    urutan, last_update, update_by,icon)
	values('$kode_menu', '$parent','$nama_menu', '$link', '$urutan','" . date('Y-m-d') . "',
    '$userentry','$icon')");
    
    $sqlmenuaccess = mysqli_query($dbcon,"insert into tb_users_access (username, id_menu,
    mn_download,mn_edit,mn_insert,mn_view,last_update,update_by,type_access)
    values ('$userentry','$kode_menu',true,true,true,true,now(),'$userentry',true)");

    $result = $sql_equ;
    $akses = $sqlmenuaccess;

    if ($result && $akses) {
        echo json_encode("Success");
    } else {
        echo json_encode(array('errorMsg' => 'Dupplicate Name'));
    }
} else {
    echo json_encode(array('errorMsg' => 'Session Expired'));
}
?>