<?php
$result = array();
include("../connect/koneksi.php");
function hak_akses($user,$namafile,$dbcon){
    $results = array();
    $data = array();
    $sql = ("SELECT username, nama_menu, id_menu, mn_insert, mn_delete, mn_edit, mn_download,link,parent FROM tb_users_access a join tb_menu b on a.id_menu = b.kode_menu where b.parent <> '-no parent-' and username = '$user' and link like '%$namafile' and ( mn_insert = true or mn_delete = true or mn_edit = true or mn_download = true )");
    $row = mysqli_query($dbcon,$sql);
    $total = mysqli_num_rows($row);
    $row1 = mysqli_fetch_object($row);
    if ($total != 0){
        $result['data_akses'] = $row1->link;
        $result['mn_insert'] = $row1->mn_insert;
        $result['mn_delete'] = $row1->mn_delete;
        $result['mn_edit'] = $row1->mn_edit;
        $result['mn_download'] = $row1->mn_download;
    } else {
        $result['data_akses'] = '0';
        $result['mn_insert'] = '0';
        $result['mn_delete'] = '0';
        $result['mn_edit'] = '0';
        $result['mn_download'] = '0';    
    }
    return $result;
}

?>