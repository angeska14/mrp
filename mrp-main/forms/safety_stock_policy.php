<?php
session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$datenow = date('Y-m-d');
$file_name = 'safety_stock_policy.php'; 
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
                        <td style="font-weight: bold;">Product Family</td>
                        <td>
                            <select style="width:175px;height: 25px;padding-left: 5px;" name="s_code_prodfam" id="s_code_prodfam" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_prodfam.php',method:'get',valueField:'code_prodfam',textField:'name_prodfam',panelHeight:'auto',  icons:[{
                                    iconCls:'icon-clear',
                                    handler: function(e){
                                    $(e.data.target).datetimespinner('clear');
                                    }
                                    }]">"</select> 
                        </td>
                    </tr>                    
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
                        <td style="font-weight: bold;">Leadtime</td>
                        <td>
                            <input style="width:150px; height: 30px; " name="s_leadtime" id="s_leadtime" type="text" class="easyui-numberbox" required="true">
                        </td>
                    </tr>                    
                    <tr>
                        <td style="font-weight: bold;">Safety Stock</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_safety_stock" id="s_safety_stock" type="text" class="easyui-numberbox" required="true">
                        </td>
                    </tr>                        
                </table>
                <div id="dlg-buttons">
                <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-ok" 
                onclick="saveData()" style="width:90px">Save</a>
                <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg').dialog('close')" style="width:90px">Cancel</a>
            </div>
        </div>

        <div id="dlg-edit" class="easyui-dialog" style="width:510px;height:310px;padding:10px 20px" closed="true" buttons="#dlg-edit-buttons">
                <table border="0">
                    <tr>
                        <td style="font-weight: bold;">Product Family</td>
<!--                         <td>
                            <select style="width:175px;height: 25px;padding-left: 5px;" name="s_code_prodfam_edit" id="s_code_prodfam_edit" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_prodfam.php',method:'get',valueField:'code_prodfam',textField:'name_prodfam',panelHeight:'auto',  icons:[{
                                    iconCls:'icon-clear',
                                    handler: function(e){
                                    $(e.data.target).datetimespinner('clear');
                                    }
                                    }]">"</select> 
                        </td>   -->                                             
                        <td>
                            <input style="width:175px; height: 30px;" name="s_code_prodfam_edit" id="s_code_prodfam_edit" class="easyui-textbox" required="true" readonly="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Entry Date</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_entry_date_edit" id="s_entry_date_edit" class="easyui-datebox" data-options="formatter:myformatter,parser:myparser" readonly="true" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">User Entry</td>
                        <td>
                            <input style="width:250px; height: 30px; " name="s_user_entry_edit" id="s_user_entry_edit" type="text" class="easyui-textbox" readonly="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Efective Date</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_efective_date_edit" id="s_efective_date_edit" class="easyui-datebox" data-options="formatter:myformatter,parser:myparser" required="true" readonly="true">
                        </td>
                    </tr>                                        
                    <tr>
                        <td style="font-weight: bold;">Leadtime</td>
                        <td>
                            <input style="width:150px; height: 30px; " name="s_leadtime_edit" id="s_leadtime_edit" type="text" class="easyui-numberbox" required="true" readonly="true">
                        </td>
                    </tr>                    
                    <tr>
                        <td style="font-weight: bold;">Safety Stock</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_safety_stock_edit" id="s_safety_stock_edit" type="text" class="easyui-numberbox" required="true">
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
                            <table border="0">
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" class="easyui-linkbutton btnClass" onclick="Export_excel()"  data-options="iconCls:'icon-excel'">Export Data TO Excell</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_insert == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Insert_data()"  data-options="iconCls:'icon-generate'">Insert Safety Stock</a> 
                                    </td>
                                    <td rowspan="2"> <a href="javascript:void(0)" style="width: 200px; text-align: center; height: 60px;" 
                                        <?php
                                        if ( $mn_download == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="UploadForm()" data-options="iconCls:'icon-upload'">Upload Master Supplier</a> 
                                    </td>                                      
                                </tr>   
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_edit == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Edit_data()"  data-options="iconCls:'icon-redo'">Edit Safety Stock</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_delete == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Delete_data()"  data-options="iconCls:'icon-delete'">Delete Safety Stock</a> 
                                    </td>
                                </tr>                                                                        
                            </table>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>
        <div id="dlg-upload" class="easyui-dialog" style="width:600px;height:440px;padding:10px 20px; top: 50px;" closed="true">
                <table border="0">
                    <tr>
                        <td>
                            <form id="upd-file" method="post" enctype="multipart/form-data" novalidate>
                                <input class="easyui-filebox" name="s_file" id="s_file"  data-options="prompt:'Choose a file...'" style="width:250px; ">
                            </form> 
                        </td>                        
                        <td>
                            <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-upload" 
                            onclick="Upload_data()" style="width:120px">Upload Data</a>
                        </td>
                        <td><a href="../forms/template/template_master_supplier.xlsx" id="" class="easyui-linkbutton" iconCls="icon-excel">Download Template</a></td>
                    </tr>
                    <tr>
                        <td colspan="3"><div id="s_loading_excel" class="easyui-progressbar" style="width:535px;height: 25px;background-color: #BFFFFF;"></div></td>
                    </tr>
                    <tr>
                        <td colspan="3">          
                        <textarea id="wip_tab" class="easyui-validatebox" style="width: 98%; height:300px;font-size: 10px; resize: none; border-radius: 1px; border: 2px threedface solid; " readonly="readonly">Information Upload</textarea>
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

            function UploadForm(){
                $('#wip_tab').html('Information Upload');
                $('#dlg-upload').dialog('open').dialog('setTitle', 'FORM UPLOAD MASTER SUPPLIER');
            }

            function Export_excel(){
                var total = $('#dg').datagrid('getRows');
                if (total != '') {
                    $.messager.alert('Please Wait..', 'Export will be show in few minutes..');
                    link_excel = "safety_stock_to_excell.php";
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
                }
            }

            function Upload_data(){
                $('#s_loading_excel').progressbar('setValue', 0);
                $.messager.confirm('Confirm?', 'Are you sure will Upload?', function (r) {
                    if (r) {
                        // $('#dlg-scan').dialog('open');
                        var file = $('#s_file').filebox('getValue');
                        var cek_extensi = file.split('.').pop().toLowerCase();
                        if ($.inArray(cek_extensi, ['xls', 'xlsx']) == -1) {
                            // $('#dlg-scan').dialog('close');
                            $.messager.alert('Error', 'Upload fields must be xls or xlsx extension', 'warning');
                        } else {
                            var form = $('#upd-file')[0];
                            var formData = new FormData(form);
                            failed_sup = 0;
                            success_sup = 0;
                            var ajaxcekData = $.ajax({
                                url: "safety_stock_policy_cek.php",
                                type: 'POST',
                                dataType: 'json',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function (resultDataUpload) {
                                    // console.log(resultDataUpload);
                                    if (resultDataUpload.total_data_sup == 'error_format') {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Report', 'Format File Error', 'error');
                                    } else if (resultDataUpload.total_data_sup == 0) {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Error', 'No Data Found', 'error');
                                    } else if (resultDataUpload.total_data_sup > 0) {
                                        $('#dlg-scan').dialog('close');
                                        // $('#dlg-upload').dialog('close');
                                        var arrayUploadSup = resultDataUpload.data_sup;
                                         arrayDataSup = new Array();
                                        loopUploadSup(arrayUploadSup, 0, 1);
                                    } else {
                                        $.messager.alert('Error', 'Format Excel Error!', 'error');
                                    }
                                }
                            });



                        }                       
                    }
                });

            } 

            function loopUploadSup(dataUploadSup, indexUpload, totalDataMasukUpload)
            {
                var objectUpload = dataUploadSup[indexUpload];

                var datainputUpload = {
                    prodfam: objectUpload.prodfam,
                    leadtime: objectUpload.leadtime,
                    safety_stock: objectUpload.safety_stock,
                    act: 'upload_sup'
                };
                var requestUpload = $.ajax({
                    url: 'safety_stock_policy_act.php',
                    type: 'POST',
                    data: datainputUpload,
                    dataType: 'json',
                    success: function (resdataUpload) {
                        var countProgresUpload = Math.round((totalDataMasukUpload / dataUploadSup.length) * 100);
                        var setProgressBarUpload = $('#s_loading_excel').progressbar('setValue', countProgresUpload);
                        var valueProgresUpload = $('#s_loading_excel').progressbar('getValue');

                        $('#dlg-try').dialog('close');
                        var objData = new Array();

                        if(resdataUpload.hasilsave.trim() == "sukses"){
                            success_sup++;
                        }else{
                            failed_sup++;

                            objData[0] = objectUpload.prodfam;
                            objData[1] = resdataUpload.info;
                            arrayDataSup.push(objData);
                        }

                        $('#sukses_item').html(success_sup);
                        $('#failed_sup').html(failed_sup);
                                                    
                        var report = '<br>\nItem No. : ' + objectUpload.prodfam + '<br>\nStatus : ' + resdataUpload.info + '<br>\n-----------------------';
                        $('#wip_tab').append(report);

                        if (totalDataMasukUpload == dataUploadSup.length) {

                            jsonArraySup = JSON.stringify(arrayDataSup);
                            $('#s_file').filebox('clear');
                            $('#dlg-try').dialog('close');
                            $.messager.alert('Sukses', 'Sukses');
                            $('#dg').datagrid('reload');                            

                        } else {

                            loopUploadSup(dataUploadSup, ++indexUpload, ++totalDataMasukUpload);
                        }
                    },
                    // ERROR HANDLE
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            loopUploadSup(dataUploadSup, indexUpload, totalDataMasukUpload);
                        }
                        //                                                    console.log('xhr.responseText :' + xhr.responseText + ', xhr :' + xhr + ', textStatus :' + textStatus + ', xhr.status :' + xhr.status);
                    }
                });
            }

            function Edit_data() {
                var rowData = $('#dg').datagrid('getSelected');
                var user_name = '<?php echo $user; ?>';
                if (rowData) {
                    kode_prodfam = rowData.code_prodfam;
                    $('#dlg-edit').dialog('open').dialog('setTitle', 'EDIT SAFETY STOCK');
                    $('#s_code_prodfam_edit').textbox('setValue', $.trim(rowData.name_prodfam));
                    $('#s_safety_stock_edit').textbox('setValue', $.trim(rowData.safety_stock));
                    $('#s_entry_date_edit').textbox('setValue', $.trim(rowData.entry_date));
                    $('#s_user_entry_edit').textbox('setValue', $.trim(user_name));
                    $('#s_efective_date_edit').textbox('setValue', $.trim(rowData.effective_date));
                    $('#s_leadtime_edit').textbox('setValue', $.trim(rowData.leadtime));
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
                                    url: 'safety_stock_policy_delete.php',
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
                $('#s_name_prodfam').combobox('setValue','');
                $('#s_safety_stock').textbox('setValue',''); 
                var user_name = '<?php echo $user; ?>';
                $('#s_user_entry').textbox('setValue',user_name); 
                $('#s_leadtime').textbox('setValue','');                
                $('#dlg').dialog('open').dialog('setTitle', 'INSERT SAFETY STOCK');
            }

            function saveEdit() {
                var s_code_prodfam = kode_prodfam;
                var s_safety_stock = $('#s_safety_stock_edit').textbox('getValue');   
                var s_create_date = $('#s_entry_date_edit').datebox('getValue');
                var s_create_user = $('#s_user_entry_edit').textbox('getValue');
                var s_efective_date = $('#s_efective_date_edit').datebox('getValue');
                var s_leadtime = $('#s_leadtime_edit').textbox('getValue');
                var datainput = {
                    s_code_prodfam: s_code_prodfam,
                    s_leadtime: s_leadtime,
                    s_create_date: s_create_date,
                    s_create_user: s_create_user,
                    s_efective_date: s_efective_date,
                    s_safety_stock: s_safety_stock
                };                    
                if ( s_safety_stock != '' && s_create_user != '' && s_create_date != '' && s_efective_date != '' && s_leadtime != '') {
                    $.ajax({
                        url: 'safety_stock_policy_save.php',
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
                var s_code_prodfam = $('#s_code_prodfam').textbox('getValue');
                var s_safety_stock = $('#s_safety_stock').textbox('getValue');   
                var s_create_date = $('#s_entry_date').textbox('getValue');
                var s_create_user = $('#s_user_entry').textbox('getValue');
                var s_efective_date = $('#s_efective_date').textbox('getValue');
                var s_leadtime = $('#s_leadtime').textbox('getValue');
                var datainput = {
                    s_code_prodfam: s_code_prodfam,
                    s_leadtime: s_leadtime,
                    s_create_date: s_create_date,
                    s_create_user: s_create_user,
                    s_efective_date: s_efective_date,
                    s_safety_stock: s_safety_stock
                };                    
                if ( s_safety_stock != '' && s_create_user != '' && s_create_date != '' && s_efective_date != '' && s_leadtime != '') {
                    $.ajax({
                        url: 'safety_stock_policy_save.php',
                        type: 'POST',
                        data: datainput,
                        dataType: 'json',      
                        success: function (result) {
                            if (result.info == "sukses") {
                                $('#dg').datagrid('reload');
                                $('#dlg').dialog('close');                                    
                                notifSukses('Success', 'Success..');
                            } else {
                                notifGagal('Error', 'Data with the same qty <br> already exists', 'error');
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
                    url: 'safety_stock_policy_get.php',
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
                        {field: 'leadtime', halign: 'center', title: 'Leadtime', width: 100, sortable: true},
                        {field: 'safety_stock', halign: 'center', title: 'Safety Stock', width: 100, sortable: true},                        
                        {field: 'create_date', halign: 'center', title: 'Create Date', width: 100, sortable: true},
                        {field: 'create_user', halign: 'center', title: 'Create User', width: 100, sortable: true},
                        {field: 'effective_date', halign: 'center', title: 'Efective Date', width: 100, sortable: true} 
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
                }).datagrid('enableFilter').datagrid('hideColumn', 'create_date').datagrid('hideColumn', 'create_user').datagrid('hideColumn', 'effective_date').datagrid('hideColumn', 'code_prodfam');
                $('#s_entry_date').datebox('setValue','<?php echo $datenow; ?>');
                $('#s_efective_date').datebox('setValue','<?php echo $datenow; ?>');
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