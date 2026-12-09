<?php

session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$datenow = date('Y-m-d');
$year_now = date('Y');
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
        <div id="dlg" class="easyui-dialog" style="width:600px;height:435px;padding:10px 20px;top: 50px;" closed="true" buttons="#dlg-buttons">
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
                        <td><a href="../forms/template/template_issued_component.xlsx" id="" class="easyui-linkbutton" iconCls="icon-excel">Download Template</a></td>                        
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

        <div id="dlg-edit" class="easyui-dialog" title="ISSUED COMPONENT" style="width:400px;height:auto;padding:10px;top: 100px;" data-options="closed:true,modal:true,border:'thin'"  buttons="#dlg-buttons">
                <table border="0">
                    <tr>
                        <td style="font-weight: bold;">Periode</td>
                        <td>
                            <input style="width:60px; height: 30px; " name="s_periode_edit" id="s_periode_edit" type="text" class="easyui-textbox" readonly="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Revision</td>
                        <td>
                            <input style="width:60px; height: 30px; " name="s_revision_edit" id="s_revision_edit" type="text" class="easyui-textbox" readonly="true">
                        </td>
                    </tr> 
                    <tr>
                        <td style="font-weight: bold;">Component No</td>
                        <td>
                            <input style="width:250px; height: 30px; " name="s_component_no_edit" id="s_component_no_edit" type="text" class="easyui-textbox" readonly="true">
                        </td>
                    </tr>                    
                    <tr>
                        <td style="font-weight: bold;">UoM</td>
                        <td>
                            <select style="width:250px;height: 30px;padding-left: 5px;" name="s_uom_edit" id="s_uom_edit" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_uom.php',method:'get',valueField:'uom_id',textField:'uom_name',panelHeight:'150',  icons:[{
                                    iconCls:'icon-clear',
                                    handler: function(e){
                                    $(e.data.target).datetimespinner('clear');
                                    }
                                    }]">"</select> 
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Qty M3</td>
                        <td>
                            <input style="width:60px; height: 30px; " name="s_qty_m3_edit" id="s_qty_m3_edit" type="text" class="easyui-numberbox">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Qty M2</td>
                        <td>
                            <input style="width:60px; height: 30px; " name="s_qty_m2_edit" id="s_qty_m2_edit" type="text" class="easyui-numberbox">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Qty M1</td>
                        <td>
                            <input style="width:60px; height: 30px; " name="s_qty_m1_edit" id="s_qty_m1_edit" type="text" class="easyui-numberbox">
                        </td>
                    </tr>                                                             
                </table>
                <div id="dlg-buttons">
                <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-ok" 
                onclick="saveEdit()" style="width:90px">Save</a>
                <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg-edit').dialog('close')" style="width:90px">Cancel</a>
            </div>                
        </div>

        <table id="dg" style="width:auto;height:475px;"></table>
        <div id="toolbar">
            <table border="0" width="30%">
                <tr>
                    <td style="width:30%;" >
                        <fieldset style="height:140px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend>Action</legend>
                            <table border="0" align="left">
                                <tr>
                                    <td><a href="javascript:void(0)" style="width: 220px; text-align: center;" class="easyui-linkbutton btnClass" onclick="Export_excel()" data-options="iconCls:'icon-excel'">Export Data TO Excell</a> 
                                    </td>
                                </tr>
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 220px; text-align: center;" class="easyui-linkbutton btnClass" onclick="Insert_data()" data-options="iconCls:'icon-generate'">Uppload Issued Component</a> 
                                    </td>
                                </tr>   
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 220px; text-align: center;" class="easyui-linkbutton btnClass" onclick="Edit_data()" data-options="iconCls:'icon-redo'">Edit Issued Component</a> 
                                    </td>
                                </tr>
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 220px; text-align: center;" class="easyui-linkbutton btnClass" onclick="Delete_data()" data-options="iconCls:'icon-delete'">Delete Issued Component</a> 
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
            var success_wo = 0;
            var failed_wo = 0;
            var arrayDataWO = new Array();
            var jsonArrayWO;

            var arrayUpdateFail = new Array();
            var jsonArrayUpdate;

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
                    link_excel = "issued_component_excell.php";
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
                }
            }


            function uploadData(){
                $('#wip_tab').html('Information Upload');
                $('#s_loading_excel').progressbar('setValue', 0);
                $.messager.confirm('Confirm?', 'Are you sure will Upload?', function (r) {
                    if (r) {
                        var file = $('#s_file').filebox('getValue');
                        var cek_extensi = file.split('.').pop().toLowerCase();
                        if ($.inArray(cek_extensi, ['xls', 'xlsx']) == -1) {
                            $.messager.alert('Error', 'Upload fields must be xls or xlsx extension', 'warning');
                        } else {
                            var form = $('#upd-file')[0];
                            var formData = new FormData(form);
                            failed_wo = 0;
                            success_wo = 0;
                            var ajaxcekData = $.ajax({
                                url: "issued_component_cek.php",
                                type: 'POST',
                                dataType: 'json',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function (resultDataUpload) {
                                    // console.log(resultDataUpload);
                                    if (resultDataUpload.total_data_wo == 'error_format') {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Report', 'Format File Error', 'error');
                                    } else if (resultDataUpload.total_data_wo == 0) {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Error', 'No Data Found', 'error');
                                    } else if (resultDataUpload.total_data_wo > 0) {
                                        $('#dlg-scan').dialog('close');
                                        $('#dlg-upload').dialog('close');
                                        var arrayUploadWO = resultDataUpload.data_wo;
                                         arrayDataWO = new Array();
                                        loopUploadWO(arrayUploadWO, 0, 1);
                                    } else {
                                        $.messager.alert('Error', 'Format Excel Error!', 'error');
                                    }
                                }
                            });



                        }                       
                    }
                });

            }

        function loopUploadWO(dataUploadWO, indexUpload, totalDataMasukUpload)
            {
                var BATCH_SIZE = 200;
                var chunk = dataUploadWO.slice(indexUpload, indexUpload + BATCH_SIZE);
                var processedCount = indexUpload + chunk.length;

                $.ajax({
                    url: 'issued_component_act.php',
                    type: 'POST',
                    data: { act: 'upload_batch', rows: JSON.stringify(chunk) },
                    dataType: 'json',
                    success: function (resdataUpload) {
                        var countProgresUpload = Math.round((processedCount / dataUploadWO.length) * 100);
                        $('#s_loading_excel').progressbar('setValue', countProgresUpload);
                        $('#dlg-try').dialog('close');

                        var reportHtml = '';
                        var results = resdataUpload.results || [];
                        for (var i = 0; i < results.length; i++) {
                            var r = results[i];
                            if ((r.hasilsave || '').trim() == "sukses") {
                                success_wo++;
                            } else {
                                failed_wo++;
                                arrayDataWO.push([r.item, r.info]);
                                reportHtml += '<br>\nAssy No. : ' + r.item + '<br>\nStatus : ' + r.info + '<br>\n-----------------------';
                            }
                        }

                        $('#sukses_wo').html(success_wo);
                        $('#failed_wo').html(failed_wo);
                        if (reportHtml !== '') {
                            $('#wip_tab').append(reportHtml);
                        }

                        if (processedCount >= dataUploadWO.length) {
                            jsonArrayWO = JSON.stringify(arrayDataWO);
                            $('#s_file').filebox('clear');
                            $('#dlg-try').dialog('close');
                            $.messager.alert('Sukses', 'Sukses');
                            $('#dg').datagrid('reload');
                        } else {
                            loopUploadWO(dataUploadWO, processedCount, processedCount + 1);
                        }
                    },
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            loopUploadWO(dataUploadWO, indexUpload, totalDataMasukUpload);
                        }
                    }
                });
            }

            function saveEdit() {
                var s_periode = $('#s_periode_edit').textbox('getValue'); 
                var s_revision = $('#s_revision_edit').textbox('getValue');
                var s_component_no = $('#s_component_no_edit').textbox('getValue'); 
                var s_uom = $('#s_uom_edit').combobox('getText');   
                var s_qty_m3 = $('#s_qty_m3_edit').numberbox('getValue');
                var s_qty_m2 = $('#s_qty_m2_edit').numberbox('getValue');
                var s_qty_m1 = $('#s_qty_m1_edit').numberbox('getValue');
                var datainput = {
                    s_periode: s_periode,
                    s_revision: s_revision,                                        
                    s_component_no: s_component_no,
                    s_uom: s_uom,
                    s_qty_m3: s_qty_m3,
                    s_qty_m2: s_qty_m2,
                    s_qty_m1: s_qty_m1
                };                    
                if ( s_component_no != '' && s_uom != '' && s_qty_m3 != '' && s_qty_m2 != ''
                    && s_periode != '' && s_revision != '' && s_qty_m1!= '' ) {
                    $.ajax({
                        url: 'issued_component_save_edit.php',
                        type: 'POST',
                        data: datainput,
                        dataType: 'json',      
                        success: function (result) {
                            console.log(result);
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

            function bulanx(val) {
                var months = {
                    '1': 'JANUARY',
                    '2': 'FEBRUARY',
                    '3': 'MARCH',
                    '4': 'APRIL',
                    '5': 'MAY',
                    '6': 'JUNE',
                    '7': 'JULY',
                    '8': 'AUGUST',
                    '9': 'SEPTEMBER',
                    '10': 'OCTOBER',
                    '11': 'NOVEMBER',
                    '12': 'DECEMBER'
                }
                return months[val];
            }

            function Insert_data() {
                $('#s_uom_edit').combobox('setValue',''); 
                $('#s_qty_m3_edit').numberbox('setValue','');
                $('#s_component_no_edit').textbox('setValue','');
                $('#s_periode_edit').textbox('setValue','');
                $('#s_revision_edit').textbox('setValue','');                
                $('#s_qty_m2_edit').numberbox('setValue','');
                $('#s_qty_m1_edit').numberbox('setValue','');
                $('#dlg').dialog('open').dialog('setTitle','FORM ISSUED COMPONENT');
            }

            function Edit_data() {
                var rowData = $('#dg').datagrid('getSelections');
                if (rowData.length == 1) {
                    var row = rowData[0];
                    $.ajax({
                        url:'issued_component_get.php',
                        type: 'POST',
                        data: {wo:row.period},
                        dataType: 'json',      
                        success: function (result) {
                            $('#dg').datagrid('loadData',result);
                            $('#s_periode_edit').textbox('setValue',row.period);
                            $('#s_revision_edit').textbox('setValue',row.revision);
                            $('#s_component_no_edit').textbox('setValue',row.component_no);
                            $('#s_uom_edit').combobox('setValue',row.uom);
                            $('#s_qty_m3_edit').numberbox('setValue',row.qty_m3);
                            $('#s_qty_m2_edit').numberbox('setValue',row.qty_m2);
                            $('#s_qty_m1_edit').numberbox('setValue',row.qty_m1);
                            $('#dlg-edit').dialog('open').dialog('setTitle', 'EDIT ISSUED COMPONENT');
                        }
                    });
                } else {
                    notifSelect('Error', 'Please select data from table if you want to update, only one row.');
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
                            $('#dlg-scan').dialog('close');
                            var arrayDelete = rows;
                            loopDeleteMstItem(arrayDelete, 0, 1);
                            function loopDeleteMstItem(dataDelete, indexDelete, totalDataDelete)
                            {
                                var objectDelete = dataDelete[indexDelete];
                                var datainputDelete = {
                                    act: 'delete',
                                    component_no : objectDelete.component_no,
                                    revision: objectDelete.revision,
                                    period: objectDelete.period
                                };
                                var requestDelete = $.ajax({
                                    url: 'issued_component_delete.php',
                                    type: 'POST',
                                    data: datainputDelete,
                                    dataType: 'json',
                                    async: true,
                                    success: function (resdataDelete) {
                                        if (resdataDelete == 'sukses') {
                                            $('#dlg-try').dialog('close');
                                            $.messager.alert('Sukses', 'Sukses');
                                            $('#dg').datagrid('reload');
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
                    url: 'issued_component_get.php',
                    pagination: true,
                    rownumbers: true,
                    singleSelect: false,
                    selectOnCheck: true,
                    checkOnSelect: true,
                    toolbar: '#toolbar',
                    columns: [[
                        {field: 'ck', checkbox: true},
                        {field: 'period', halign: 'center', title: 'Periode', width: 75, sortable: true},
                        {field: 'revision', halign: 'center', title: 'Revision', width: 75, sortable: true}, 
                        {field: 'component_no', halign: 'center', title: 'Component No ', width: 200, sortable: true},
                        {field: 'uom', halign: 'center', title: 'UoM', width: 100, sortable: true, align: 'right' },
                        {field: 'qty_m3', halign: 'center', title: 'QTY M-3', width: 100, sortable: true, align: 'right' },
                        {field: 'qty_m2', halign: 'center', title: 'QTY M-2', width: 100, sortable: true, align: 'right' },
                        {field: 'qty_m1', halign: 'center', title: 'QTY M-1', width: 100, sortable: true, align: 'right' }                                                                                       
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
                $('#s_year').textbox('setValue','<?= date('Y'); ?>');
                $('#s_entry_date').datebox('setValue','<?= date('Y-m-d'); ?>');
                $('#s_month').combobox('setValue','<?= date('m'); ?>');
                $('#dlg-scan').dialog('close');
                $('#dlg-try').dialog('close');
                $('#dlg-progres').dialog('close');            
            });
        </script>
    </body>
</html>