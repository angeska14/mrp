<?php
session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];

$file_name = 'mst_product_family.php'; 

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
        <div id="dlg" class="easyui-dialog" style="width:510px;height:310px;padding:10px 20px" closed="true" buttons="#dlg-buttons">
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
                            <input style="width:250px; height: 30px; " name="s_user_entry" id="s_user_entry" type="text" class="easyui-textbox" readonly="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Efective Date</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_efective_date" id="s_efective_date" class="easyui-datebox" data-options="formatter:myformatter,parser:myparser" required="true">
                        </td>
                    </tr>                                        
                    <tr>
                        <td style="font-weight: bold;">Code Product Family</td>
                        <td>
                            <input style="width:50px; height: 30px; " name="s_code_prodfam" id="s_code_prodfam" type="text" class="easyui-textbox" readonly="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Product Family</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_name_prodfam" id="s_name_prodfam" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Remarks</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_remark" id="s_remark" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>                        
                </table>
                <div id="dlg-buttons">
                <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-ok" id="saveEdit" onclick="saveData()" style="width:90px">Save</a>
                <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg').dialog('close')" style="width:90px">Cancel</a>
            </div>
        </div>
        <table id="dg" style="width:auto;height:475px;"></table>
        <div id="toolbar">
            <table border="0" width="100%">
                <tr>
                    <td style="width:40%;">
                        <fieldset style="height:80px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend>Action</legend>
                            <table border="0">
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" class="easyui-linkbutton btnClass" onclick="Export_excel()" data-options="iconCls:'icon-excel'">Export Data TO Excell</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_insert == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Insert_data()"  data-options="iconCls:'icon-generate'">Insert Product Family</a> 
                                    </td>
                                </tr>   
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_edit == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Edit_data()"  data-options="iconCls:'icon-redo'">Edit Product Family</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_delete == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Delete_data()"  data-options="iconCls:'icon-delete'">Delete Product Family</a> 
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
            var kode_prodfam = '';
            var s_boolean = false;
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
                    link_excel = "mst_product_family_to_excell.php";
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
                }
            }

            function Edit_data() {
                var rowData = $('#dg').datagrid('getSelected');
                var user_name = '<?php echo $user; ?>';
                if (rowData) {
                    $('#dlg').dialog('open').dialog('setTitle', 'EDIT PRODUCT FAMILY');
                    kode_prodfam = $.trim(rowData.code_prodfam);
                    $('#s_code_prodfam').textbox('setValue', $.trim(rowData.code_prodfam));
                    $('#s_name_prodfam').textbox('setValue', $.trim(rowData.name_prodfam));
                    $('#s_remark').textbox('setValue', $.trim(rowData.remark));
                    $('#s_entry_date').textbox('setValue', $.trim(rowData.create_date));
                    $('#s_user_entry').textbox('setValue', $.trim(user_name));
                    $('#s_efective_date').textbox('setValue', $.trim(rowData.efective_date));
                    s_boolean = true;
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
                                    s_code_prodfam: objectDelete.code_prodfam
                                };
                                var requestDelete = $.ajax({
                                    url: 'mst_product_family_delete.php',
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
                gNumber();
                s_boolean = false;
                var user_name = '<?php echo $user; ?>';
                $('#s_name_prodfam').textbox('setValue','');
                $('#s_remark').textbox('setValue',''); 
                $('#s_user_entry').textbox('setValue',$.trim(user_name)); 
                $('#dlg').dialog('open').dialog('setTitle', 'INSERT PRODUCT FAMILY');
            }

            function saveData() {
                if (s_boolean == true){
                    var s_code_prodfam = kode_prodfam;
                } else if (s_boolean == false){
                    var s_code_prodfam = $('#s_code_prodfam').textbox('getValue');
                }
                var s_name_prodfam = $('#s_name_prodfam').textbox('getValue');
                var s_remark = $('#s_remark').textbox('getValue');   
                var s_create_date = $('#s_entry_date').textbox('getValue');
                var s_create_user = $('#s_user_entry').textbox('getValue');
                var s_efective_date = $('#s_efective_date').textbox('getValue');
                var datainput = {
                    s_code_prodfam: s_code_prodfam,
                    s_name_prodfam: s_name_prodfam,
                    s_remark: s_remark,
                    s_create_date: s_create_date,
                    s_create_user: s_create_user,
                    s_efective_date: s_efective_date
                };                    
                if ( s_code_prodfam != '' && s_name_prodfam != '' && s_remark != '' && s_create_user != '' && s_create_date != '' && s_efective_date != '') {
                    $.ajax({
                        url: 'mst_product_family_save.php',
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
                } else {
                    notifGagal('Error', 'Input not Blank to save Master Process..', 'error');
                }
            }

            function gNumber() {
                $.ajax({
                    url: "mst_product_family_get_code.php",
                    dataType: 'json',
                    success: function (gno) {
                        $('#s_code_prodfam').textbox('setValue', $.trim(gno.code_prodfam));
                    }
                });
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
                    url: 'mst_product_family_get.php',
                    pagination: true,
                    rownumbers: true,
                    singleSelect: false,
                    selectOnCheck: true,
                    checkOnSelect: true,
                    toolbar: '#toolbar',
                    columns: [[
                        {field: 'ck', checkbox: true},
                        {field: 'code_prodfam', halign: 'center', title: 'Code', width: 50, sortable: true},
                        {field: 'name_prodfam', halign: 'center', title: 'Product Family', width: 300, sortable: true},
                        {field: 'remark', halign: 'center', title: 'Remark', width: 200, sortable: true},
                        {field: 'create_date', halign: 'center', title: 'Create Date', width: 100, sortable: true},
                        {field: 'create_user', halign: 'center', title: 'Create User', width: 100, sortable: true},
                        {field: 'efective_date', halign: 'center', title: 'Efective Date', width: 100, sortable: true} 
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
                }).datagrid('enableFilter').datagrid('hideColumn', 'create_date').datagrid('hideColumn', 'create_user').datagrid('hideColumn', 'efective_date');
                $('#s_entry_date').datebox('setValue','<?= date('Y-m-d'); ?>');
                $('#s_efective_date').datebox('setValue','<?= date('Y-m-d'); ?>');
                $('#dlg-scan').dialog('close');
                $('#dlg-try').dialog('close');
                $('#dlg-progres').dialog('close');
                $('#hak_downtime').combobox({
                  panelHeight:'auto',
                  panelMinHeight:50,
                  panelMaxHeight:75
                });
                $('#hak_downtime_edit').combobox({
                  panelHeight:'auto',
                  panelMinHeight:50,
                  panelMaxHeight:75
                });
            });
        </script>
    </body>
</html>