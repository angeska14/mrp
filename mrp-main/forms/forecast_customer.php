<?php

session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$datenow = date('Y-m-d');
$file_name = 'forecast_customer.php'; 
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
        <div id="dlg-scan" class="easyui-dialog" title="Processing" style="width:200px;height:100px;padding:10px">
            <div id="loading"><center><img src="../themes/default/images/loading.gif"/><br>Please Wait....</center>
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
        <div id="dlg" class="easyui-dialog" style="width:600px;height:435px;padding:10px 20px;top: 100px;" closed="true" buttons="#dlg-buttons">
                <table border="0">
                    <tr>
                        <td>
                            <form id="upd-file" method="post" enctype="multipart/form-data" novalidate>
                                <input class="easyui-filebox" name="s_file" id="s_file"  data-options="prompt:'Choose a file...'" style="width:250px; ">
                            </form> 
                        </td>                        
                        <td>
                            <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-upload" 
                            onclick="uploadData()" style="width:120px">Upload Data</a>
                        </td>
                        <td><a href="../forms/template/template_forecast_customer.xlsx" id="" class="easyui-linkbutton" iconCls="icon-excel">Download Template</a></td>                        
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

        <div id="dlg-edit" class="easyui-dialog" title="Supplier Contract" style="width:auto; height:auto; padding:10px; left: 20px; top: 50px; left: 2px;" data-options="closed:true,modal:true,border:'thin'" buttons="#dlg-buttons">        
                <table border="0">
                    <tr>
                        <td style="font-weight: bold;">Entry Date</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_entry_date_edit" 
                            id="s_entry_date_edit" class="easyui-datebox" data-options="formatter:myformatter,parser:myparser" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">User Entry</td>
                        <td>
                            <input style="width:250px; height: 30px; " name="s_user_entry_edit" id="s_user_entry_edit" type="text" class="easyui-textbox" readonly="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Item No</td>
                        <td>
                            <input style="width:250px; height: 30px; " name="s_item_no_edit" 
                            id="s_item_no_edit" type="text" class="easyui-textbox" readonly="true">
                        </td>
                    </tr>                    

                    <tr>
                        <td style="font-weight: bold;">Forecast ID</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_forecast_id_edit" 
                            id="s_forecast_id_edit" class="easyui-textbox" data-options="formatter:myformatter,parser:myparser" required="true">
                        </td>
                    </tr>      
                </table>
                <fieldset style="width:1025; border-radius:8px; border:1px solid #d0d0d0;"><legend>Detail Forecast Customer</legend>
                    <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-add" 
                    onclick="addData()" style="width:90px" id="add_f">Add</a>
                    <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-delete" 
                    onclick="removeData()" style="width:90px" id="remove_f">Remove</a>
                    <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-save" 
                    onclick="dataSave()" style="width:90px">Save</a>
                    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg-edit').dialog('close')" style="width:90px">Cancel</a>
                    <br><br>                         
                    <table id="dg_detail" class="easyui-datagrid" style="width:1180px;height:250px;" pagination="true" rownumbers="true" sortOrder="asc" >
                        <thead>
                            <tr>
                                <th data-options= "field:'customer_contract_id'">Customer id</th>
                                <th data-options= "field:'cc_name_customer',width:'200',halign:'center'">Customer Name</th>
                                <th data-options="field:'item_no',width:'170', halign:'center'">Item No</th>
                                <th data-options= "field:'item_spesification',width:'170',halign:'center'">Item Spesifications</th>
                                <th data-options= "field:'fc1',width:'50',halign:'center', 
                                editor:{ type:'numberbox', options:{ precision:2 } }">FC1</th>
                                <th data-options= "field:'fc2',width:'50',halign:'center', 
                                editor:{ type:'numberbox', options:{ precision:2 } }">FC2</th>
                                <th data-options= "field:'fc3',width:'50',halign:'center', 
                                editor:{ type:'numberbox', options:{ precision:2 } }">FC3</th>
                                <th data-options= "field:'fc4',width:'50',halign:'center', 
                                editor:{ type:'numberbox', options:{ precision:2 } }">FC4</th>
                                <th data-options= "field:'fc5',width:'50',halign:'center', 
                                editor:{ type:'numberbox', options:{ precision:2 } }">FC5</th>
                                <th data-options= "field:'fc6',width:'50',halign:'center', 
                                editor:{ type:'numberbox', options:{ precision:2 } }">FC6</th>
                                <th data-options= "field:'fc7',width:'50',halign:'center', 
                                editor:{ type:'numberbox', options:{ precision:2 } }">FC7</th>
                                <th data-options= "field:'fc8',width:'50',halign:'center', 
                                editor:{ type:'numberbox', options:{ precision:2 } }">FC8</th>
                                <th data-options= "field:'fc9',width:'50',halign:'center', 
                                editor:{ type:'numberbox', options:{ precision:2 } }">FC9</th>
                                <th data-options= "field:'fc10',width:'50',halign:'center', 
                                editor:{ type:'numberbox', options:{ precision:2 } }">FC10</th>
                                <th data-options= "field:'fc11',width:'50',halign:'center', 
                                editor:{ type:'numberbox', options:{ precision:2 } }">FC11</th>
                                <th data-options= "field:'fc12',width:'50',halign:'center', 
                                editor:{ type:'numberbox', options:{ precision:2 } }">FC12</th>
                            </tr>
                        </thead>
                    </table>
                </fieldset>
                <div id="dlg-buttons">
            </div>
        </div>

        <table id="dg" style="width:auto;height:475px;"></table>
            <div id="toolbar">
            <table border="0" width="100%">
                <tr>
                    <td width="250">
                        <fieldset style="width: 250px; height:80px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend>Filter</legend>
                            <table border="0" align="left">
                                <tr>
                                    <td style="font-weight: bold;">Periode</td>
                                    <td>
                                    <select style="width:100px;height: 25px;padding-left: 5px;" name="t_periode" id="t_periode" required="true" class="easyui-combobox" data-options=" url:'forecast_customer_get.php?act='+'periode',method:'get',valueField:'periode',textField:'periode',panelHeight:'auto'">"</select> 
                                    </td>
                                    <td rowspan="2" >
                                        <a href="javascript:void(0)" style="width: 100px; text-align: center; height: 60px;" class="easyui-linkbutton btnClass" onclick="btn_display()">Display</a> 
                                    </td>
                                </tr> 
                                <tr>
                                    <td style="font-weight: bold;">Revision</td>
                                    <td>
                                        <select style="width:75px;height: 25px;padding-left: 5px;" name="t_revision" id="t_revision" required="true" class="easyui-combobox" data-options=" url:'forecast_customer_get.php?act='+'revision',method:'get',valueField:'revision',textField:'revision',panelHeight:'auto'">"</select> 
                                    </td>
                                </tr>                                                                        
                            </table>  
                        </fieldset>                                                
                    </td>
                    <td style="width:auto;">
                        <fieldset style="width: auto; height:80px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend>Action</legend>
                            <table border="0" align="left">
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" class="easyui-linkbutton btnClass" onclick="Export_excel()" data-options="iconCls:'icon-excel'">Export Data TO Excell</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                    <?php
                                    if ( $mn_download == '1')
                                    {?>enabled <?php
                                    } else {?>disabled <?php }
                                    ?>
                                    class="easyui-linkbutton btnClass" onclick="Insert_data()" data-options="iconCls:'icon-generate'">Upload Forecast Customer</a> 
                                    </td>
                                    <td rowspan="2">
                                         <a href="javascript:void(0)" style="width: 100px; text-align: center; height: 60px;" 
                                        <?php
                                        if ( $mn_delete == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                         class="easyui-linkbutton btnClass" onclick="btn_delete_all()">Delete All</a>
                                    </td>                                     
                                </tr>   
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                    <?php
                                    if ( $mn_edit == '1')
                                    {?>enabled <?php
                                    } else {?>disabled <?php }
                                    ?>
                                    class="easyui-linkbutton btnClass" onclick="Edit_data()" data-options="iconCls:'icon-redo'">Edit Forecast Customer</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                    <?php
                                    if ( $mn_delete == '1')
                                    {?>enabled <?php
                                    } else {?>disabled <?php }
                                    ?>
                                    class="easyui-linkbutton btnClass" onclick="Delete_data()" data-options="iconCls:'icon-delete'">Delete Forecast Customer</a> 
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
            var success_fc = 0;
            var failed_fc = 0;
            var arrayDataFC = new Array();
            var jsonArrayFC;            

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
                var t_periode = $('#t_periode').combobox('getValue');
                var t_revision = $('#t_revision').combobox('getValue');  
                if (total != '') {
                    $.messager.alert('Please Wait..', 'Export will be show in few minutes..');
                    link_excel = 'forecast_customer_to_excell.php?t_periode='+ t_periode +'&t_revision='+ t_revision;
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
                }
            }

            function btn_delete_all() {
                var t_periode = $('#t_periode').combobox('getValue');
                var t_revision = $('#t_revision').combobox('getValue');  
                $.messager.confirm('Confirm?', 'Are you sure will Delete All?', function (r) {
                    if (r) {
                        $('#dlg-scan').dialog('open');
                            var datainputDelete = {
                                s_periode: t_periode,
                                s_revision: t_revision,
                                act: 'delete all'
                                };
                            var requestDelete = $.ajax({
                                url: 'forecast_customer_delete.php',
                                type: 'POST',
                                data: datainputDelete,
                                dataType: 'json',
                                async: true,
                                success: function (resdataDelete) {
                                    if (resdataDelete == 'sukses') {
                                        $('#dlg-try').dialog('close');
                                        $.messager.alert('Sukses', 'Sukses');
                                        $('#dlg-scan').dialog('close');
                                        btn_display();
                                        $('#t_revision').combobox('setValue',''); 
                                        $('#t_periode').combobox('setValue','');
                                        // clearList();
                                    } else {
                                        // $('#dlg-try').dialog('close');
                                        // $.messager.alert('Gagal Delete All', 'Gagal');
                                        // $('#dlg-scan').dialog('close');
                                    }

                                }
                            });
                    }
                });
            }

            function uploadData(){
                $('#wip_tab').html('Information Upload');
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
                            failed_fc = 0;
                            success_fc = 0;
                            var ajaxcekData = $.ajax({
                                url: "forecast_customer_cek.php",
                                type: 'POST',
                                dataType: 'json',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function (resultDataUpload) {
                                    if (resultDataUpload.total_data_fc == 'error_format') {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Report', 'Format File Error', 'error');
                                    } else if (resultDataUpload.total_data_fc == 0) {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Error', 'No Data Found', 'error');
                                    } else if (resultDataUpload.total_data_fc > 0) {
                                        $('#dlg-scan').dialog('close');
                                        $('#dlg-upload').dialog('close');
                                        var arrayUploadFC = resultDataUpload.data_fc;
                                         arrayDataFC = new Array();
                                        arloopUploadFC(arrayUploadFC, 0, 1);
                                    } else {
                                        $.messager.alert('Error', 'Format Excel Error!', 'error');
                                    }
                                }
                            });



                        }                       
                    }
                });

            }

        function arloopUploadFC(dataUploadFC, indexUpload, totalDataMasukUpload)
            {
                var BATCH_SIZE = 200;
                var chunk = dataUploadFC.slice(indexUpload, indexUpload + BATCH_SIZE);
                var processedCount = indexUpload + chunk.length;

                $.ajax({
                    url: 'forecast_customer_act.php',
                    type: 'POST',
                    data: { act: 'upload_batch', rows: JSON.stringify(chunk) },
                    dataType: 'json',
                    success: function (resdataUpload) {
                        var countProgresUpload = Math.round((processedCount / dataUploadFC.length) * 100);
                        $('#s_loading_excel').progressbar('setValue', countProgresUpload);
                        $('#dlg-try').dialog('close');

                        var reportHtml = '';
                        var results = resdataUpload.results || [];
                        for (var i = 0; i < results.length; i++) {
                            var r = results[i];
                            if ((r.hasilsave || '').trim() == "sukses") {
                                success_fc++;
                            } else {
                                failed_fc++;
                                arrayDataFC.push([r.item, r.info]);
                                reportHtml += '<br>\nItem No. : ' + r.item + '<br>\nStatus : ' + r.info + '<br>\n-----------------------';
                            }
                        }

                        $('#sukses_wo').html(success_fc);
                        $('#failed_fc').html(failed_fc);
                        if (reportHtml !== '') {
                            $('#wip_tab').append(reportHtml);
                        }

                        if (processedCount >= dataUploadFC.length) {
                            jsonArrayFC = JSON.stringify(arrayDataFC);
                            $('#s_file').filebox('clear');
                            $('#dlg-try').dialog('close');
                            $.messager.alert('Sukses', 'Sukses');
                            btn_display();
                        } else {
                            arloopUploadFC(dataUploadFC, processedCount, processedCount + 1);
                        }
                    },
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            arloopUploadFC(dataUploadFC, indexUpload, totalDataMasukUpload);
                        }
                    }
                });
            }

            function Edit_data() {
                var rowData = $('#dg').datagrid('getSelections');
                if (rowData.length == 1) {
                    var row = rowData[0];
                    $.ajax({
                        url:'forecast_customer_get.php',
                        type: 'POST',
                        data: {
                            forecast:row.forecast_id,
                            item_no:row.item_no,
                            revision:row.revision,
                            periode:row.periode, 
                            act:'edit'
                            },
                        dataType: 'json',      
                        success: function (result) {
                            $('#dg_detail').datagrid('loadData',result);
                            $('#s_forecast_id_edit').textbox('setValue',row.forecast_id);
                            $('#s_item_no_edit').textbox('setValue',row.item_no);
                            $('#s_user_entry_edit').textbox('setValue',row.upload_by);
                            $('#s_entry_date_edit').datebox('setValue',row.last_upload);
                            $('#dlg-edit').dialog('open').dialog('setTitle', 'EDIT CUSTOMER CONTRACT');
                            $('#add_f').linkbutton('disable');
                            $('#remove_f').linkbutton('disable');
                        }
                    });
                } else {
                    notifSelect('Error', 'Please select data from table if you want to update, only one row.');
                }                
            }

            var editIndex = undefined;
            function onClickRow(index){
                if (endEditing()){
                    $('#dg_detail').datagrid('selectRow', index).datagrid('beginEdit', index);
                    editIndex = index;
                } else {
                    $('#dg_detail').datagrid('selectRow', editIndex);
                }
            }

            function endEditing(){
                if (editIndex == undefined){return true}
                else if (editIndex != undefined){
                    $('#dg_detail').datagrid('getEditor', {index:editIndex, field:'item_no'});
                    //var productname = $(ed.target).combobox('getText');
                    $('#dg_detail').datagrid('getRows')[editIndex]['item_no'];
                    $('#dg_detail').datagrid('endEdit', editIndex);
                    editIndex = undefined;
                    return true;
                } else {
                    return false;
                }
            }

            function onSelectGrid(index,record) {
                var notif = '';
                for (var i = 0; i < $('#dg_detail').datagrid('getRows').length; i++) {
                    if ($('#dg_detail').datagrid('getRows')[i].item_no==record.item_no) notif = 'data already exist!';
                }                
                if (notif =='') {
                    $('#dg_detail').datagrid('updateRow',{
                        index:editIndex,
                        row: {
                            item_no: record.item_no,
                            item_partname: record.item_partname,
                            item_spesification: record.item_spesification
                        }
                    });
                    $(this).closest('.combo-panel').panel("close");
                } else {
                    notifGagal("Error",notif,"error");
                }
            }            


              function Delete_data() {
                $.messager.confirm('Confirm?', 'Are you sure will Delete?', function (r) {
                    if (r) {
                        var rows = $('#dg').datagrid('getChecked');
                        if (rows.length <= 0) {
                            $.messager.show({
                                title: 'Info',
                                msg: 'Please Select data from table',
                                showType: 'show'
                            });
                        } else {
                            $('#dlg-scan').dialog('close');
                            $('#dlg-progres').dialog('open');
                            $('#progressbar').progressbar('setValue', '0');
                            var arrayDelete = rows;
                            loopDelete(arrayDelete, 0, 1);
                            function loopDelete(dataDelete, indexDelete, totalDataDelete)
                            {
                                var objectDelete = dataDelete[indexDelete];
                                var datainputDelete = {
                                    act: 'delete',
                                    s_forecast_id: objectDelete.forecast_id,
                                    s_item_no: objectDelete.item_no,
                                    s_revision: objectDelete.revision,
                                    s_periode: objectDelete.periode  
                                };
                                var requestDelete = $.ajax({
                                    url: 'forecast_customer_delete.php',
                                    type: 'POST',
                                    data: datainputDelete,
                                    dataType: 'json',
                                    async: true,
                                    success: function (resdataDelete) {
                                        if (resdataDelete == 'sukses') {
                                            $('#dlg-try').dialog('close');
                                            var countProgresDelete = Math.round((totalDataDelete / dataDelete.length) * 100);
                                            var setProgressBarDelete = $('#progressbar').progressbar('setValue', countProgresDelete);
                                            var valueProgresDelete = $('#progressbar').progressbar('getValue');
                                            if (totalDataDelete == dataDelete.length) {
                                                $('#dlg-progres').dialog('close');
                                                btn_display();
                                                $.messager.alert('Sukses', 'Sukses');
                                            } else {
                                                loopDelete(dataDelete, ++indexDelete, ++totalDataDelete);
                                            }
                                        } else {
                                        }
                                    },
                                    // ERROR HANDLE
                                    error: function (xhr, textStatus, errorThrown) {
                                        if (xhr.status === 0 && textStatus !== 'abort') {
                                            $('#dlg-try').dialog('open');
                                            loopDelete(dataDelete, indexDelete, totalDataDelete);
                                        }
                                        // console.log('xhr.responseText :' + xhr.responseText + ', xhr :' + xhr + ', textStatus :' + textStatus + ', xhr.status :' + xhr.status);
                                    }
                                });
                            }
                        }
                    }

                });
            }

            function Insert_data() {
                $('#s_customer_name_').textbox('setValue',''); 
                var user_name = '<?php echo $user; ?>';
                $('#s_phone').textbox('setValue',''); 
                $('#s_address').textbox('setValue','');
                $('#s_contact_person').textbox('setValue','');
                $('#s_mobile').textbox('setValue','');
                $('#s_email').textbox('setValue','');
                $('#s_website').textbox('setValue','');                                
                $('#dlg').dialog('open').dialog('setTitle', 'UPLOAD FORECAST CUSTOMER');
            }

            function dataSave(){
                var rows = $('#dg_detail').datagrid('getRows');
                var s_forecast_id =  $('#s_forecast_id_edit').textbox('getValue');
                var data = true;
                var insData = Array();
                var jmlRow = $('#dg_detail').datagrid('getRows').length;
                if (jmlRow > 0 ){
                    for (var i = 0; i < $('#dg_detail').datagrid('getRows').length; i++) {
                        if ($('#dg_detail').datagrid('getRows')[i].fc1 =='' ||
                            $('#dg_detail').datagrid('getRows')[i].fc1 == null ||
                            $('#dg_detail').datagrid('getRows')[i].fc2 == '' ||
                            $('#dg_detail').datagrid('getRows')[i].fc2 == null ||
                            $('#dg_detail').datagrid('getRows')[i].fc3 == '' ||
                            $('#dg_detail').datagrid('getRows')[i].fc3 == null ||
                            $('#dg_detail').datagrid('getRows')[i].fc4 == '' ||
                            $('#dg_detail').datagrid('getRows')[i].fc4 == null ||
                            $('#dg_detail').datagrid('getRows')[i].fc5 == '' ||
                            $('#dg_detail').datagrid('getRows')[i].fc5 == null ||
                            $('#dg_detail').datagrid('getRows')[i].fc6 == '' ||
                            $('#dg_detail').datagrid('getRows')[i].fc6 == null ||
                            $('#dg_detail').datagrid('getRows')[i].fc7 == '' ||
                            $('#dg_detail').datagrid('getRows')[i].fc7 == null ||
                            $('#dg_detail').datagrid('getRows')[i].fc8 == '' ||
                            $('#dg_detail').datagrid('getRows')[i].fc8 == null ||
                            $('#dg_detail').datagrid('getRows')[i].fc9 == '' ||
                            $('#dg_detail').datagrid('getRows')[i].fc9 == null ||
                            $('#dg_detail').datagrid('getRows')[i].fc10 == '' ||
                            $('#dg_detail').datagrid('getRows')[i].fc10 == null ||
                            $('#dg_detail').datagrid('getRows')[i].fc11 == '' ||
                            $('#dg_detail').datagrid('getRows')[i].fc11 == null ||
                            $('#dg_detail').datagrid('getRows')[i].fc12 == '' ||
                            $('#dg_detail').datagrid('getRows')[i].fc12 == null ) {
                            data = false;
                        } else {
                            data = true;
                            insData[i] = {
                                item_no: $('#dg_detail').datagrid('getRows')[i].item_no,
                                fc1: $('#dg_detail').datagrid('getRows')[i].fc1,
                                fc2: $('#dg_detail').datagrid('getRows')[i].fc2,
                                fc3: $('#dg_detail').datagrid('getRows')[i].fc3,
                                fc4: $('#dg_detail').datagrid('getRows')[i].fc4,
                                fc5: $('#dg_detail').datagrid('getRows')[i].fc5,
                                fc6: $('#dg_detail').datagrid('getRows')[i].fc6,
                                fc7: $('#dg_detail').datagrid('getRows')[i].fc7,
                                fc8: $('#dg_detail').datagrid('getRows')[i].fc8,
                                fc9: $('#dg_detail').datagrid('getRows')[i].fc9,
                                fc10: $('#dg_detail').datagrid('getRows')[i].fc10,
                                fc11: $('#dg_detail').datagrid('getRows')[i].fc11,
                                fc12: $('#dg_detail').datagrid('getRows')[i].fc12
                            };
                        }
                    }
                    if (data == true){
                        $('#dlg-scan').dialog('open');
                         $.ajax({
                            url: 'forecast_customer_save_edit.php',
                            type: 'POST',
                            dataType: 'json',
                            data: { s_forecast_id:s_forecast_id, form:insData },
                            success: function (result) {
                                if (result.info == "sukses") {
                                    notifSukses('Success', 'Success..');
                                    $('#dlg-scan').dialog('close');
                                    btn_display();
                                    $('#dlg-edit').dialog('close');
                                } else {
                                    notifGagal('Failed to save Forecast Customer Proses..', result, 'error');
                                    $('#dlg-scan').dialog('close');
                                }
                                // console.log(result);
                            }
                        });                          
                    } else {
                        notifGagal('Failed to save Forecast Customer Proses..', 'No item Select !!', 'error');
                    }
                } else {
                    notifGagal('Failed to save Forecast Customer Proses..', 'No item Select !', 'error');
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

            function btn_display(){
                $('#dlg-scan').dialog('open');
                var t_periode = $('#t_periode').combobox('getValue');
                var t_revision = $('#t_revision').combobox('getValue');          
                var datainput = {t_periode: t_periode,t_revision:t_revision,act:'display'};
                if (t_periode == '' || t_revision == ''  ){
                        $.messager.show({
                        title: 'Info',
                        msg: 'Please Select data',
                        showType: 'show'
                         });
                } else {
                    $.ajax({
                        url: 'forecast_customer_get.php',
                        type: 'POST',
                        data: {
                            t_periode: t_periode,t_revision:t_revision,act:'display'
                        },
                        dataType: 'json',
                        success: function (result) {
                            if (result.rows.length > 0 ) {
                                $('#dg').datagrid('loadData',result);
                                $('#dlg-scan').dialog('close');
                            } else {
                                $('#dg').datagrid('loadData',[]);
                                $.messager.show({
                                    title: 'Info',
                                    msg: 'Data blank',
                                    showType: 'show'
                                 });
                                $('#dlg-scan').dialog('close');                                
                            }
                        } 
                    });
                }
            }  

            $(function () {
                $('#dg').datagrid({
                    // url: 'forecast_customer_get.php',
                    url:'',
                    pagination: true,
                    rownumbers: true,
                    singleSelect: false,
                    selectOnCheck: true,
                    checkOnSelect: true,
                    width: "auto",
                    toolbar: '#toolbar',
                    // view: detailview,
                    frozenColumns:[[
                        {field: 'ck', checkbox: true},
                        {field: 'forecast_id', halign: 'center', title: 'Forecast Id', width: 120, sortable: true},
                        {field: 'periode', halign: 'center', title: 'Periode', width: 60, sortable: true},
                        {field: 'revision', halign: 'center', title: 'Revision', width: 60, sortable: true},
                        {field: 'customer_contract_id', halign: 'center', align: 'left', title: 'Customer ID', width: 100,sortable: true},                        
                        {field: 'cc_name_customer', halign: 'center', align: 'left', title: 'Customer', width: 200,sortable: true},
                        {field: 'item_no', halign: 'center', align: 'left', title: 'Item No', width: 150,sortable: true}
                    ]],                    
                    columns: [[
                         {field: 'item_spesification', halign: 'center', align: 'left', title: 'Item Spesification', width: 150, sortable: true},
                        {field: 'item_partname', halign: 'center', align: 'left', title: 'Item Part Name', width: 150, sortable: true},
                        {field: 'upload_by', halign: 'center', title: 'Upload By', width: 100, sortable: true},
                        {field: 'last_upload', halign: 'center', title: 'Last Upload', width: 80, sortable: true, align: 'right' },
                        {field: 'fc1', halign: 'center', align: 'right', title: 'FC1', width: 50, sortable: true},
                        {field: 'fc2', halign: 'center', align: 'right', title: 'FC2', width: 50, sortable: true},
                        {field: 'fc3', halign: 'center', align: 'right', title: 'FC3', width: 50, sortable: true},
                        {field: 'fc4', halign: 'center', align: 'right', title: 'FC4', width: 50, sortable: true},
                        {field: 'fc5', halign: 'center', align: 'right', title: 'FC5', width: 50, sortable: true},
                        {field: 'fc6', halign: 'center', align: 'right', title: 'FC6', width: 50, sortable: true},
                        {field: 'fc7', halign: 'center', align: 'right', title: 'FC7', width: 50, sortable: true},
                        {field: 'fc8', halign: 'center', align: 'right', title: 'FC8', width: 50, sortable: true},
                        {field: 'fc9', halign: 'center', align: 'right', title: 'FC9', width: 50, sortable: true},
                        {field: 'fc10', halign: 'center', align: 'right', title: 'FC10', width: 50, sortable: true},
                        {field: 'fc11', halign: 'center', align: 'right', title: 'FC11', width: 50, sortable: true},
                        {field: 'fc12', halign: 'center', align: 'right', title: 'FC12', width: 50, sortable: true}                        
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
                $('#dg_detail').datagrid({ onClickRow:onClickRow });
                $('#dlg-scan').dialog('close');
                $('#dlg-try').dialog('close');
                $('#dlg-progres').dialog('close');
        });
        </script>
    </body>
</html>