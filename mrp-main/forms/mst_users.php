<?php
session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$datenow = date('Y-m-d');

$file_name = 'mst_users.php'; 
require_once("miss_function.php");

$get_menu = hak_akses($user,$file_name,$dbcon);
$mn_insert = $get_menu['mn_insert'];
$mn_edit = $get_menu['mn_edit'];
$mn_delete = $get_menu['mn_delete'];
$mn_download = $get_menu['mn_download'];
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
        <link rel="stylesheet" type="text/css" href="../themes/default/easyui.css"/>
        <link rel="stylesheet" type="text/css" href="../themes/icon.css"/>
        <link rel="stylesheet" type="text/css" href="../css/style.css">
        <script type="text/javascript" src="../js/jquery-1.8.3.js"></script>
        <script type="text/javascript" src="../js/jquery.easyui.min.js"></script>
        <script type="text/javascript" src="../js/jquery.easyui.patch.js"></script>
        <script type="text/javascript" src="../js/datagrid-filter.js"></script>
        <script type="text/javascript" src="../js/datagrid-detailview.js"></script>

        <style>
            *{
                font-size:12px;
            }
            body {
                font-family:verdana,helvetica,arial,sans-serif;
                padding:20px;
                font-size:12px;
                margin:0;
            }
            .style3 {
                font-size: 11px;
                color: #CC0000;
            }
            .demo-info{
                padding:0 0 12px 0;
            }
            .demo-tip{
                display:none;
            }
            .fitem{
                padding: 3px 0px;
            }
            .hide{
                display:none;
            }
            .textArea{
                font-size: 9px;
            }
            .btnClass {
                width:100px;
                background: #1597E5;
                color: #FBFF00;                
            }
            .window,.panel-title{
              color: yellow;
              background-color: #3366CC;
              /*text-align: center;*/
              font-weight: bold;
            }               
        </style>
    </head>
    <body>
        <div id="dlg-scan" class="easyui-dialog" title="Processing" style="width:350px;height:100px;padding:10px">
            <div id="loading"><center><img src="../themes/default/images/loading.gif"/><br><span class="popupStart"></span></center>
            </div>
        </div>
        <div id="dlg-try" class="easyui-dialog" title="Connection lost.." style="width:300px;height:100px;padding:10px">
            <div id="loading-reconnect"><center><img src="../themes/default/images/loading.gif"/><br>Connecting to server..</center>
            </div>
        </div>
        <div id="dlg-progres" class="easyui-dialog" title="Processing" style="width:300px;height:100px;padding:10px">
            <div id="progressbar" class="easyui-progressbar" style="width:270px;" data-options="value:0"></div>
        </div>
        <div id="dlg_print_pdf" class="easyui-dialog" title="Print Preview" data-options="modal:true, closed:true, iconCls:'icon-print', inline:true" style="width:900px;height:600px; padding:10px; top: 30px;">
            <fieldset style="width:98%; height: 500px; border:1px solid #d0d0d0; margin-bottom: 10px; border-radius:4px; float: left;"><legend><b>Print View</b></legend>
                <iframe style="width: 100%; height: 480px; border: 1;" src="" id="printout"></iframe>
            </fieldset>
        </div>
        <div id="w" class="easyui-window" title="Help" data-options="collapsible:true,minimizable:false,maximizable:false,closable:true,modal:true,closed:true,iconCls:'icon-help'" style="width:100px;height:700px;padding:10px;">
            <iframe src="" width="500" height="500"></iframe>
        </div>
        <div id="dlg" class="easyui-dialog" style="width:510px;height:auto;padding:10px 20px; margin-left: auto; margin-right: auto; " closed="true" buttons="#dlg-buttons">
                <table border="0">
                    <tr>
                        <td style="font-weight: bold;">Entry Date</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_entry_date" id="s_entry_date" class="easyui-datebox" data-options="formatter:myformatter,parser:myparser" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">User Entry</td>
                        <td>
                            <input style="width:250px; height: 30px; " name="s_entry_user" id="s_entry_user" type="text" class="easyui-textbox" readonly="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Effective Date</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_effective_date" id="s_effective_date" class="easyui-datebox" data-options="formatter:myformatter,parser:myparser" required="true">
                        </td>
                    </tr>  
                    <tr>
                        <td style="font-weight: bold;">User Name</td>
                        <td>
                            <input style="width:150px; height: 30px; " name="s_username" id="s_username" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>                    
                    <tr>
                        <td style="font-weight: bold;">Full Name</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_full_name" id="s_full_name" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Status</td>
                        <td>
                          <select name="s_status_users" id="s_status_users" style="width: 150px; height: 30px;" required="true" class="easyui-combobox" data-options="panelHeight:'auto'">
                            <option value="1" selected="selected">Active</option>
                            <option value="0">Non Active</option>
                          </select>                            
                        </td>
                    </tr>    
                    <tr>
                        <td style="font-weight: bold;">Password</td>
                        <td>
                            <input style="width:100px; height: 30px; " 
                            name="s_password" id="s_password" type="Password" class="easyui-textbox" required="true">
                        </td>
                    </tr>                                     
                </table>
                <div id="dlg-buttons">
                <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-ok" 
                onclick="saveData()" style="width:90px">Save</a>
                <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg').dialog('close')" style="width:90px">Cancel</a>
            </div>
        </div>

        <div id="dlg-edit" class="easyui-dialog" style="width:510px;height:auto;padding:10px 20px;margin-left: auto; margin-right: auto;" closed="true" 
        buttons="#dlg-edit-buttons">
                <table border="0">
                    <tr>
                        <td style="font-weight: bold;">Entry Date</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_entry_date_edit" id="s_entry_date_edit" class="easyui-datebox" data-options="formatter:myformatter,parser:myparser" required="true" readonly="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">User Entry</td>
                        <td>
                            <input style="width:250px; height: 30px; " name="s_entry_user_edit" id="s_entry_user_edit" type="text" class="easyui-textbox" readonly="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Effective Date</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_effective_date_edit" id="s_effective_date_edit" class="easyui-datebox" data-options="formatter:myformatter,parser:myparser" required="true">
                        </td>
                    </tr> 
                    <tr>
                        <td style="font-weight: bold;">User Name</td>
                        <td>
                            <input style="width:150px; height: 30px; " name="s_username_edit" id="s_username_edit" type="text" class="easyui-textbox" required="true" readonly="true">
                        </td>
                    </tr>                    
                    <tr>
                        <td style="font-weight: bold;">Full Name</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_full_name_edit" id="s_full_name_edit" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Status</td>
                        <td>
                          <select name="s_status_users_edit" id="s_status_users_edit" style="width: 150px; height: 30px;" required="true" class="easyui-combobox" data-options="panelHeight:'auto'">
                            <option value="1" selected="selected">Active</option>
                            <option value="0">Non Active</option>
                          </select>                            
                        </td>
                    </tr>   
                </table>
                <div id="dlg-edit-buttons">
                <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-ok" 
                onclick="saveEdit()" style="width:90px">Save</a>
                <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg-edit').dialog('close')" style="width:90px">Cancel</a>
            </div>
        </div>

        <table id="dg" style="width:auto;height:475px;"></table>
        <div id="toolbar">
            <table border="0" width="100%">
                <tr>
                    <td style="width:20%;">
                        <fieldset style="height:80px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend>Action</legend>
                            <table border="0" align="left">
                                <tr>
                                    <td><a href="javascript:void(0)" style="width: 210px; text-align: center;" class="easyui-linkbutton btnClass" onclick="Export_excel()" data-options="iconCls:'icon-excel'">Export Data TO Excell</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 210px; text-align: center;" 
                                        <?php
                                        if ( $mn_insert == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Insert_data()" data-options="iconCls:'icon-generate'">Insert Master Users</a> 
                                    </td>
                                </tr>   
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 210px; text-align: center;" 
                                        <?php
                                        if ( $mn_edit == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Edit_data()" data-options="iconCls:'icon-redo'">Edit Master Users</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 210px; text-align: center;" 
                                        <?php
                                        if ( $mn_delete == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Delete_data()" data-options="iconCls:'icon-delete'">Delete Master Users</a> 
                                    </td>
                                </tr>                                                                        
                            </table>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>
        <script type="text/javascript">
            var url;
            var xls_url = '';
            var kode_prodfam='';

            function notifGagal(title, description, status) {
                $.messager.alert(title, description, status);
            }

            function notifSukses(title, description) {
                $.messager.alert(title, description);
            }

            function notifSelect(title, msg) {
                $.messager.show({
                    title: title,
                    msg: msg
                });
            }

            function Export_excel(){
                var total = $('#dg').datagrid('getRows');
                if (total != '') {
                    $.messager.alert('Please Wait..', 'Export will be show in few minutes..');
                    link_excel = "mst_users_excell.php";
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
                }
            }

            function Edit_data() {
                var rowData = $('#dg').datagrid('getSelected');
                var user_name = '<?php echo $user; ?>';
                if (rowData) {
                    kode_prodfam = rowData.uom_id;
                    $('#dlg-edit').dialog('open').dialog('setTitle', 'EDIT USERS');
                    $('#s_username_edit').textbox('setValue', $.trim(rowData.username));
                    $('#s_full_name_edit').textbox('setValue', $.trim(rowData.fullname));
                    $('#s_entry_date_edit').textbox('setValue', $.trim($('#s_entry_date').datebox('getValue')));
                    $('#s_entry_user_edit').textbox('setValue', $.trim(user_name));
                    $('#s_effective_date_edit').datebox('setValue', $.trim(rowData.effective_date));
                } else {
                    notifSelect('Error', 'Please select data from table if you want to update..');
                }
            }

            function Delete_data() {
                $.messager.confirm('Confirm?', 'Are you sure will Delete?', function (r) {
                    if (r) {
                        $('#dlg-scan').dialog('open');
                        var rows = $('#dg').datagrid('getChecked');
                        if (rows.length <= 0) {
                            $('#dlg-scan').dialog('close');
                            $.messager.show({
                                title: 'Info',
                                msg: 'Please Select data from table',
                                showType: 'show'
                            });
                        } else {
                            var arrayDelete = rows;
                            loopDeleteMstItem(arrayDelete, 0, 1);
                            function loopDeleteMstItem(dataDelete, indexDelete, totalDataDelete)
                            {
                                var objectDelete = dataDelete[indexDelete];
                                var datainputDelete = {
                                    act: 'delete',
                                    s_username: objectDelete.username
                                };
                                var requestDelete = $.ajax({
                                    url: 'mst_users_delete.php',
                                    type: 'POST',
                                    data: datainputDelete,
                                    dataType: 'json',
                                    async: true,
                                    success: function (resdataDelete) {
                                        if (resdataDelete == 'sukses') {
                                            $('#dlg-try').dialog('close');
                                            if (totalDataDelete == dataDelete.length) {
                                                $('#dlg-scan').dialog('close');
                                                $('#dlg-progres').dialog('close');
                                                $.messager.alert('Sukses', 'Sukses');
                                                $('#dg').datagrid('reload');
                                            } else {
                                                loopDeleteMstItem(dataDelete, ++indexDelete, ++totalDataDelete);
                                            }                                               
                                            // clearList();
                                        } else {
                                            //
                                        }

                                    }
                                });
                            }
                        }
                    }
                });
            }

            function Insert_data() {
                // gNumber();
                var user_name = '<?php echo $user; ?>';
                $('#s_entry_user').textbox('setValue',user_name); 
                $('#s_full_name').textbox('setValue','');                 
                $('#dlg').dialog('open').dialog('setTitle', 'INSERT UNIT USERS');
            }

            function saveEdit() {
                var s_full_name = $('#s_full_name_edit').textbox('getValue'); 
                var s_entry_date = $('#s_entry_date_edit').datebox('getValue');
                var s_entry_user = $('#s_entry_user_edit').textbox('getValue');
                var s_effective_date = $('#s_effective_date_edit').datebox('getValue');
                var s_status_users = $('#s_status_users_edit').textbox('getValue');
                var s_username = $('#s_username_edit').textbox('getValue');
                var datainput = {
                    s_full_name: s_full_name,
                    s_create_date: s_entry_date,
                    s_create_user: s_entry_date,
                    s_effective_date: s_effective_date,
                    s_status_users: s_status_users,
                    s_username: s_username,
                    act: 'edit'
                };                    
                if ( s_full_name != '' &&  s_entry_date != '' 
                    && s_entry_user != '' && s_effective_date != '') {
                    $.ajax({
                        url: 'mst_users_save.php',
                        type: 'POST',
                        data: datainput,
                        dataType: 'json',      
                        success: function (result) {
                            if (result.info == "sukses") {
                                $('#dg').datagrid('reload');
                                $('#dlg-edit').dialog('close');
                                notifSukses('Success', 'Success..');
                            } else {
                                notifGagal('Error', 'Failed to save Master Process..', 'error');
                            }

                        }
                    });
                }
            }

            function saveData() {
                var s_full_name = $('#s_full_name').textbox('getValue');   
                var s_create_date = $('#s_entry_date').datebox('getValue');
                var s_create_user = $('#s_entry_user').textbox('getValue');
                var s_effective_date = $('#s_effective_date').datebox('getValue');
                var s_status_users = $('#s_status_users').textbox('getValue');
                var s_username = $('#s_username').textbox('getValue');
                var s_password = $('#s_password').textbox('getValue');
                var datainput = {
                    s_full_name: s_full_name,
                    s_create_date: s_create_date,
                    s_create_user: s_create_user,
                    s_effective_date: s_effective_date,
                    s_status_users: s_status_users,
                    s_password: window.btoa(s_password),
                    s_username: s_username,
                    act:'save'
                };            
                if ( s_full_name != '' && s_create_date != '' && s_status_users != '' 
                    && s_create_user != '' && s_effective_date != '' && s_password != '' && s_username != '') {
                    $.ajax({
                        url: 'mst_users_save.php',
                        type: 'POST',
                        data: datainput,
                        dataType: 'json',      
                        success: function (result) {
                            if (result.info == "sukses") {
                                $('#dg').datagrid('reload');
                                $('#dlg').dialog('close');                                    
                                notifSukses('Success', 'Success..');
                            } else {
                                notifGagal('Error', 'Failed to save Master Process..', 'error');
                            }

                        }
                    });
                }
            }

            function helpPart() { $('#w').window('open'); }

            function myformatter(date) {
                var y = date.getFullYear();
                var m = date.getMonth() + 1;
                var d = date.getDate();
                return y + '-' + (m < 10 ? ('0' + m) : m) + '-' + (d < 10 ? ('0' + d) : d);
            }
            function myparser(s) {
                if (!s)
                    return new Date();
                var ss = (s.split('-'));
                var y = parseInt(ss[0], 10);
                var m = parseInt(ss[1], 10);
                var d = parseInt(ss[2], 10);
                if (!isNaN(y) && !isNaN(m) && !isNaN(d)) {
                    return new Date(y, m - 1, d);
                } else {
                    return new Date();
                }
            }

            $(function () {
                $('#dg').datagrid({
                    url: 'mst_users_get.php',
                    pagination: true,
                    rownumbers: true,
                    singleSelect: false,
                    selectOnCheck: true,
                    checkOnSelect: true,
                    toolbar: '#toolbar',
                    columns: [[
                        {field: 'ck', checkbox: true},
                        {field: 'username', halign: 'center', title: 'User Name ', width: 100, sortable: true},
                        {field: 'fullname', halign: 'center', title: 'Full Name', width: 200, sortable: true},
                        {field: 'effective_date', halign: 'center', title: 'Effective Date', width: 100, sortable: true},
                        {field: 'status_active', halign: 'center', title: 'Status Users', width: 100, sortable: true}
                    ]],
                    onLoadSuccess: function (data) {
                        if (data) {
                            $.each(data.rows, function (index, item) {
                                if (item.checked) {
                                    $('#dg').datagrid('checkRow', index);
                                }
                            });
                        }
                    }
                }).datagrid('enableFilter');
                $('#s_entry_date').datebox('setValue','<?= date('Y-m-d'); ?>');
                $('#s_effective_date').datebox('setValue','<?php echo $datenow; ?>');
                $('#dlg-scan').dialog('close');
                $('#dlg-try').dialog('close');
                $('#dlg-progres').dialog('close');
            });
        </script>
    </body>
</html>