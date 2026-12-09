<?php
session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$datenow = date('Y-m-d');
$file_name = 'unconverted_pr.php'; 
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
        <div id="dlg-scan" class="easyui-dialog" title="Processing" style="width:250px;height:100px;padding:10px">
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
        <div id="dlg-edit" class="easyui-dialog" style="width:510px;height:375px;padding:10px 20px" closed="true" buttons="#dlg-edit-buttons">
                <table border="0">
                    <tr>
                        <td style="font-weight: bold;">Periode</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_periode_edit" 
                            id="s_periode_edit" class="easyui-textbox" required="true" disabled="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Revision</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_revision_edit" 
                            id="s_revision_edit" class="easyui-numberbox" required="true" disabled="true">
                        </td>
                    </tr>                    
                    <tr>
                        <td style="font-weight: bold;">PR No</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_pr_no_edit" 
                            id="s_pr_no_edit" type="text" class="easyui-textbox" 
                            required="true" disabled="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Component No</td>
                        <td>
                            <input style="width:300px; height: 30px;" name="s_item_no_edit" 
                            id="s_item_no_edit" class="easyui-textbox" required="true">
                        </td>
                    </tr>  
                    <tr>
                        <td style="font-weight: bold;">Item Spesifikasi</td>
                        <td>
                            <input style="width:300px; height: 30px;" name="s_item_spec_edit" 
                            id="s_item_spec_edit" class="easyui-textbox" required="true">
                        </td>
                    </tr>                         
                    <tr>
                        <td style="font-weight: bold;">Quantity</td>
                        <td>
                            <input style="width:50px; height: 30px;" name="s_quantity_edit" 
                            id="s_quantity_edit" type="text" class="easyui-numberbox" required="true">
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
                    <td width="250">
                        <fieldset style="width: 250px; height:80px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend>Filter</legend>
                            <table border="0" align="left">
                                <tr>
                                    <td style="font-weight: bold;">Periode</td>
                                    <td>
                                    <select style="width:100px;height: 25px;padding-left: 5px;" name="t_periode" id="t_periode" required="true" class="easyui-combobox" data-options=" url:'unconverted_pr_get.php?act='+'periode',method:'get',valueField:'periode',textField:'periode',panelHeight:'auto'">"</select> 
                                    </td>
                                    <td rowspan="2" >
                                        <a href="javascript:void(0)" style="width: 100px; text-align: center; height: 60px;" class="easyui-linkbutton btnClass" onclick="btn_display()">Display</a> 
                                    </td>
                                </tr> 
                                <tr>
                                    <td style="font-weight: bold;">Revision</td>
                                    <td>
                                        <select style="width:75px;height: 25px;padding-left: 5px;" name="t_revision" id="t_revision" required="true" class="easyui-combobox" data-options=" url:'unconverted_pr_get.php?act='+'revision',method:'get',valueField:'revision',textField:'revision',panelHeight:'auto'">"</select> 
                                    </td>
                                </tr>                                                                        
                            </table>  
                        </fieldset>                                                
                    </td>                       
                    <td style="width:auto;">
                        <fieldset style="height:80px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend>Action</legend>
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
                                        class="easyui-linkbutton btnClass" onclick="UploadForm()" data-options="iconCls:'icon-upload'">Upload Unconverted PR</a> 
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
                                        class="easyui-linkbutton btnClass" onclick="Edit_data()" data-options="iconCls:'icon-redo'">Edit Unconverted PR</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_delete == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Delete_data()" data-options="iconCls:'icon-delete'">Delete Unconverted PR</a> 
                                    </td>
                                </tr>                                                                        
                            </table>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>

        <div id="dlg-upload" class="easyui-dialog" style="width:600px;height:440px;padding:10px 20px;top: 50px;" closed="true">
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
                        <td><a href="../forms/template/template_unconverted_pr.xlsx" id="" class="easyui-linkbutton" iconCls="icon-excel">Download Template</a></td>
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
            var success_pr = 0;
            var failed_pr = 0;
            var arrayDataPr = new Array();
            var jsonArrayPr;                

            function gNumber() {
                $.ajax({
                    url: "mst_customer_get_code.php",
                    dataType: 'json',
                    success: function (gno) {
                        $('#s_item_id').textbox('setValue', $.trim(gno.item_id));
                    }
                });
            }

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
                $('#dlg-upload').dialog('open').dialog('setTitle', 'FORM UPLOAD UNCONVERTED PR');
            }

            function Upload_data(){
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
                            failed_pr = 0;
                            success_pr = 0;
                            var ajaxcekData = $.ajax({
                                url: "unconverted_pr_cek.php",
                                type: 'POST',
                                dataType: 'json',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function (resultDataUpload) {
                                    if (resultDataUpload.total_data_pr == 'error_format') {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Report', 'Format File Error', 'error');
                                    } else if (resultDataUpload.total_data_pr == 0) {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Error', 'No Data Found', 'error');
                                    } else if (resultDataUpload.total_data_pr > 0) {
                                        $('#dlg-scan').dialog('close');
                                        // $('#dlg-upload').dialog('close');
                                        var arrayUploadPr = resultDataUpload.data_pr;
                                         arrayDataPr = new Array();
                                        loopUploadPr(arrayUploadPr, 0, 1);
                                    } else {
                                        $.messager.alert('Error', 'Format Excel Error!', 'error');
                                    }
                                }
                            });



                        }                       
                    }
                });

            } 

            function loopUploadPr(dataUploadPr, indexUpload, totalDataMasukUpload)
            {
                var BATCH_SIZE = 200;
                var chunk = dataUploadPr.slice(indexUpload, indexUpload + BATCH_SIZE);
                var processedCount = indexUpload + chunk.length;

                $.ajax({
                    url: 'unconverted_pr_act.php',
                    type: 'POST',
                    data: { act: 'upload_batch', rows: JSON.stringify(chunk) },
                    dataType: 'json',
                    success: function (resdataUpload) {
                        var countProgresUpload = Math.round((processedCount / dataUploadPr.length) * 100);
                        $('#s_loading_excel').progressbar('setValue', countProgresUpload);
                        $('#dlg-try').dialog('close');

                        var reportHtml = '';
                        var results = resdataUpload.results || [];
                        for (var i = 0; i < results.length; i++) {
                            var r = results[i];
                            if ((r.hasilsave || '').trim() == "sukses") {
                                success_pr++;
                            } else {
                                failed_pr++;
                                arrayDataPr.push([r.item, r.info]);
                                reportHtml += '<br>\nItem No. : ' + r.item + '<br>\nStatus : ' + r.info + '<br>\n-----------------------';
                            }
                        }

                        $('#sukses_item').html(success_pr);
                        $('#failed_pr').html(failed_pr);
                        if (reportHtml !== '') {
                            $('#wip_tab').append(reportHtml);
                        }

                        if (processedCount >= dataUploadPr.length) {
                            jsonArrayPr = JSON.stringify(arrayDataPr);
                            $('#s_file').filebox('clear');
                            $('#dlg-try').dialog('close');
                            $.messager.alert('Sukses', 'Sukses');
                            $('#dg').datagrid('reload');
                        } else {
                            loopUploadPr(dataUploadPr, processedCount, processedCount + 1);
                        }
                    },
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            loopUploadPr(dataUploadPr, indexUpload, totalDataMasukUpload);
                        }
                    }
                });
            }

            function Export_excel(){
                var total = $('#dg').datagrid('getRows');
                var t_periode = $('#t_periode').combobox('getValue');
                var t_revision = $('#t_revision').combobox('getValue');                  
                if (total != '') {
                    $.messager.alert('Please Wait..', 'Export will be show in few minutes..');
                    link_excel = 'unconverted_pr_to_excell.php?t_periode='+ t_periode +'&t_revision='+ t_revision;
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
                }
            }

            function Edit_data() {
                var rowData = $('#dg').datagrid('getSelected');
                var user_name = '<?php echo $user; ?>';
                if (rowData) {
                    $('#dlg-edit').dialog('open').dialog('setTitle', 'EDIT UNCONVERTED PR');
                    $('#s_periode_edit').textbox('setValue', $.trim(rowData.periode));
                    $('#s_revision_edit').textbox('setValue', $.trim(rowData.revision));
                    $('#s_pr_no_edit').textbox('setValue', $.trim(rowData.pr_no));
                    $('#s_item_no_edit').textbox('setValue', $.trim(rowData.component_no));
                    $('#s_item_spec_edit').textbox('setValue', $.trim(rowData.item_spesification));
                    $('#s_quantity_edit').textbox('setValue', $.trim(rowData.qty));

                } else {
                    notifSelect('Error', 'Please select data from table if you want to update..');
                }
            }

            function btn_delete_all() {
                var t_periode = $('#t_periode').combobox('getValue');
                var t_revision = $('#t_revision').combobox('getValue');  
                $.messager.confirm('Confirm?', 'Are you sure will Delete All?', function (r) {
                    if (r) {
                        $('#dlg-scan').dialog('open');
                            var datainputDelete = {
                                periode: t_periode,
                                revision: t_revision,
                                act: 'delete all'
                                };
                            var requestDelete = $.ajax({
                                url: 'unconverted_pr_delete.php',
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
                                        // clearList();
                                    } else {
                                        //
                                    }

                                }
                            });
                    }
                });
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
                                    periode: objectDelete.periode,
                                    component_no: objectDelete.component_no,
                                    revision: objectDelete.revision
                                };
                                var requestDelete = $.ajax({
                                    url: 'unconverted_pr_delete.php',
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
                                                btn_display();
                                            } else {
                                                loopDeleteMstItem(dataDelete, ++indexDelete, ++totalDataDelete);
                                            }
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

            // function reload() {
            //     $('#dg').datagrid('load', {
            //         act: 'get'
            //     });
            // }

            function Insert_data() {
                gNumber();
                $('#s_customer_name_').textbox('setValue',''); 
                var user_name = '<?php echo $user; ?>';
                $('#s_phone').textbox('setValue',''); 
                $('#s_address').textbox('setValue','');
                $('#s_contact_person').textbox('setValue','');
                $('#s_mobile').textbox('setValue','');
                $('#s_email').textbox('setValue','');
                $('#s_website').textbox('setValue','');                                
                $('#dlg').dialog('open').dialog('setTitle', 'INSERT UNCONVERTED PR');
            }

            function saveEdit() {
                // var s_code_prodfam = kode_prodfam;
                var s_periode = $('#s_periode_edit').textbox('getValue');
                var s_revision = $('#s_revision_edit').textbox('getValue');                 
                var s_pr_no = $('#s_pr_no_edit').textbox('getValue');   
                var s_component_no = $('#s_item_no_edit').textbox('getValue');
                var s_item_spec = $('#s_item_spec_edit').textbox('getValue');
                var s_qty = $('#s_quantity_edit').textbox('getValue');
                var datainput = {
                    s_periode: s_periode,
                    s_revision: s_revision,
                    s_pr_no: s_pr_no,
                    s_component_no: s_component_no,
                    s_item_spec: s_item_spec,
                    s_qty: s_qty
                };                    
                if ( s_periode != '' && s_pr_no != '' && s_component_no != '' && s_item_spec != '' 
                    && s_qty != '' && s_revision != '' ) {
                    $.ajax({
                        url: 'unconverted_pr_save.php',
                        type: 'POST',
                        data: datainput,
                        dataType: 'json',      
                        success: function (result) {
                            if (result.info == "sukses") {
                                $('#dg').datagrid('reload');
                                $('#dlg-edit').dialog('close');                                    
                                notifSukses('Success', 'Success..');
                            } else {
                                notifGagal('Error', 'Failed to save Data Process..', 'error');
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
                        url: 'unconverted_pr_get.php',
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
                            }
                        } 
                    });
                    $('#dlg-scan').dialog('close');                                
                }
            }  

            $(function () {
                $('#dg').datagrid({
                    url: '',
                    pagination: true,
                    rownumbers: true,
                    singleSelect: false,
                    selectOnCheck: true,
                    checkOnSelect: true,
                    toolbar: '#toolbar',
                    columns: [[
                        {field: 'ck', checkbox: true},
                        {field: 'periode', halign: 'center', title: 'Periode', width: 80, sortable: true},
                        {field: 'revision', halign: 'center', title: 'Revision', width: 60, sortable: true},                        
                        {field: 'pr_no', halign: 'center', title: 'PR No', width: 200, sortable: true},
                        {field: 'component_no', halign: 'center', title: 'Component No', width: 200, sortable: true},
                        {field: 'item_partname', halign: 'center', title: 'Item Name', width: 150, sortable: true, align: 'left' },                        
                        {field: 'item_spesification', halign: 'center', title: 'Item Spesification', width: 250, sortable: true, align: 'left' },
                        {field: 'qty', halign: 'center', title: 'Quantity', width: 75, sortable: true, align: 'right'}                       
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