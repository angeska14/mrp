<?php
session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$datenow = date('Y-m-d');
$year_now = date('Y');

$file_name = 'os_supplier.php'; 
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
        <div id="dlg" class="easyui-dialog" style="width:600px;height:435px;padding:10px 20px; top: 50px; " closed="true" buttons="#dlg-buttons">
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
                        <td><a href="../forms/template/template_os_supplier.xlsx" id="" class="easyui-linkbutton" iconCls="icon-excel">Download Template</a></td>                        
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

        <div id="dlg-edit" class="easyui-dialog" title="SOC" style="width:500px;height:auto;padding:10px; top: 50px;" data-options="closed:true,modal:true,border:'thin'"  buttons="#dlg-buttons">        
                <table border="0">
                    <tr>
                        <td style="font-weight: bold;">Periode</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_periode_edit" 
                            id="s_periode_edit" class="easyui-textbox" disabled="true" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Revision</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_revision_edit" 
                            id="s_revision_edit" class="easyui-textbox" disabled="true" required="true">
                        </td>
                    </tr>                    
                    <tr>
                        <td style="font-weight: bold;">Entry Date</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_entry_date_edit" id="s_entry_date_edit" class="easyui-datebox" data-options="formatter:myformatter,parser:myparser" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">User Entry</td>
                        <td>
                            <input style="width:250px; height: 30px; " name="s_user_entry_edit" id="s_user_entry_edit" type="text" class="easyui-textbox" readonly="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Supplier Name</td>
                        <td>
                            <input style="width:250px; height: 30px; " name="s_supplier_id_edit" 
                            id="s_supplier_id_edit" type="text" class="easyui-textbox" readonly="true">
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
                        <td style="font-weight: bold;">Outstanding PO</td>
                        <td>
                            <input style="width:70px; height: 30px; vertical-align: right;" name="s_ospo_edit" 
                            id="s_ospo_edit" type="text" class="easyui-numberbox" >
                        </td>
                    </tr>                    
                </table>
                <div id="dlg-buttons">
                    <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-ok" 
                    onclick="saveEdit()" style="width:90px">Save</a>
                    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg-edit').dialog('close')" style="width:90px">Cancel</a>
                    <br><br>                         
                </div>
            </div>
        </div>

        <table id="dg" style="width:auto;height:475px;"></table>
        <div id="toolbar">
            <table border="0" width="30%">
                <tr>
                    <td width="250">
                        <fieldset style="width: 250px; height:80px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend>Filter</legend>
                            <table border="0" align="left">
                                <tr>
                                    <td style="font-weight: bold;">Periode</td>
                                    <td>
                                    <select style="width:100px;height: 25px;padding-left: 5px;" name="t_periode" id="t_periode" required="true" class="easyui-combobox" data-options=" url:'os_supplier_get.php?act='+'periode',method:'get',valueField:'periode',textField:'periode',panelHeight:'auto'">"</select> 
                                    </td>
                                    <td rowspan="2" >
                                        <a href="javascript:void(0)" style="width: 100px; text-align: center; height: 60px;" class="easyui-linkbutton btnClass" onclick="btn_display()">Display</a> 
                                    </td>
                                </tr> 
                                <tr>
                                    <td style="font-weight: bold;">Revision</td>
                                    <td>
                                        <select style="width:75px;height: 25px;padding-left: 5px;" name="t_revision" id="t_revision" required="true" class="easyui-combobox" data-options=" url:'os_supplier_get.php?act='+'revision',method:'get',valueField:'revision',textField:'revision',panelHeight:'auto'">"</select> 
                                    </td>
                                </tr>                                                                        
                            </table>  
                        </fieldset>                                                
                    </td>                    
                    <td style="width:30%;" >
                        <fieldset style="height:80px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend>Action</legend>
                            <table border="0" align="left">
                                <tr>
                                    <td><a href="javascript:void(0)" style="width: 220px; text-align: center;" class="easyui-linkbutton btnClass" onclick="Export_excel()" data-options="iconCls:'icon-excel'">Export Data TO Excell</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 220px; text-align: center;" 
                                        <?php
                                        if ( $mn_download == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Insert_data()" data-options="iconCls:'icon-generate'">Upload OS Supplier</a> 
                                    </td>
                                    <td rowspan="2" >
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
                                    <td> <a href="javascript:void(0)" style="width: 220px; text-align: center;" 
                                        <?php
                                        if ( $mn_edit == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Edit_data()" data-options="iconCls:'icon-redo'">Edit OS Supplier</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 220px; text-align: center;" 
                                        <?php
                                        if ( $mn_delete == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Delete_data()" data-options="iconCls:'icon-delete'">Delete OS Supplier</a> 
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
            var success_os = 0;
            var failed_os = 0;
            var arrayDataOS = new Array();
            var jsonArrayOS;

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

            function endEditing(){
                if (editIndex == undefined){return true}
                else if (editIndex != undefined){
                    $('#dg_detail').datagrid('getEditor', {index:editIndex, field:'component_no'});
                    //var productname = $(ed.target).combobox('getText');
                    $('#dg_detail').datagrid('getRows')[editIndex]['component_no'];
                    $('#dg_detail').datagrid('endEdit', editIndex);
                    editIndex = undefined;
                    return true;
                } else {
                    return false;
                }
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
                            failed_os = 0;
                            success_os = 0;
                            var ajaxcekData = $.ajax({
                                url: "os_supplier_cek.php",
                                type: 'POST',
                                dataType: 'json',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function (resultDataUpload) {
                                    if (resultDataUpload.total_data_os == 'error_format') {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Report', 'Format File Error', 'error');
                                    } else if (resultDataUpload.total_data_os == 0) {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Error', 'No Data Found', 'error');
                                    } else if (resultDataUpload.total_data_os > 0) {
                                        $('#dlg-scan').dialog('close');
                                        $('#dlg-upload').dialog('close');
                                        var arrayUploadOS = resultDataUpload.data_os;
                                         arrayDataOS = new Array();
                                        loopUploadOS(arrayUploadOS, 0, 1);
                                    } else {
                                        $.messager.alert('Error', 'Format Excel Error!', 'error');
                                    }
                                }
                            });
                        }                       
                    }
                });

            }

        function loopUploadOS(dataUploadOS, indexUpload, totalDataMasukUpload)
            {
                var BATCH_SIZE = 200;
                var chunk = dataUploadOS.slice(indexUpload, indexUpload + BATCH_SIZE);
                var processedCount = indexUpload + chunk.length;

                $.ajax({
                    url: 'os_supplier_act.php',
                    type: 'POST',
                    data: { act: 'upload_batch', rows: JSON.stringify(chunk) },
                    dataType: 'json',
                    success: function (resdataUpload) {
                        var countProgresUpload = Math.round((processedCount / dataUploadOS.length) * 100);
                        $('#s_loading_excel').progressbar('setValue', countProgresUpload);
                        $('#dlg-try').dialog('close');

                        var reportHtml = '';
                        var results = resdataUpload.results || [];
                        for (var i = 0; i < results.length; i++) {
                            var r = results[i];
                            if ((r.hasilsave || '').trim() == "sukses") {
                                success_os++;
                            } else {
                                failed_os++;
                                arrayDataOS.push([r.item, r.info]);
                                reportHtml += '<br>\nItem No. : ' + r.item + '<br>\nStatus : ' + r.info + '<br>\n-----------------------';
                            }
                        }

                        $('#sukses_wo').html(success_os);
                        $('#failed_os').html(failed_os);
                        if (reportHtml !== '') {
                            $('#wip_tab').append(reportHtml);
                        }

                        if (processedCount >= dataUploadOS.length) {
                            jsonArrayOS = JSON.stringify(arrayDataOS);
                            $('#s_file').filebox('clear');
                            $('#dlg-try').dialog('close');
                            $.messager.alert('Sukses', 'Sukses');
                            $('#dg').datagrid('reload');
                        } else {
                            loopUploadOS(dataUploadOS, processedCount, processedCount + 1);
                        }
                    },
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            loopUploadOS(dataUploadOS, indexUpload, totalDataMasukUpload);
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
                    link_excel = 'os_supplier_to_excell.php?t_periode='+ t_periode +'&t_revision='+ t_revision;
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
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
                            item_name_prodfam: record.item_name_prodfam,
                            item_spesification: record.item_spesification
                        }
                    });
                    $(this).closest('.combo-panel').panel("close");
                } else {
                    notifGagal("Error",notif,"error");
                }
            }

            function removeData(){
                $('#dg_detail').datagrid('deleteRow', editIndex);
                editIndex = undefined;
            }

            function addData() {
                 var s_supplier_name = $('#s_supplier_name').combobox('getValue');
                 if (s_supplier_name != ''){
                     var rows = $('#dg_detail').datagrid('getRows');
                     var lastIndex = rows.length -1
                     $('#dg_detail').datagrid('insertRow', {
                        index: lastIndex + 1,
                        row:{
                           item_no: '',
                           item_name_prodfam: '', 
                           item_spesification: ''
                        }
                     });                                         
                 } else {
                    notifSelect('Error', 'Please select data from Supplier..');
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

            function Edit_data() {
                var rowData = $('#dg').datagrid('getSelections');
                if (rowData) {
                    $('#s_periode_edit').textbox('setValue', $.trim(rowData[0].periode));
                    $('#s_revision_edit').textbox('setValue', $.trim(rowData[0].revision));
                    $('#s_user_entry_edit').textbox('setValue', $.trim(rowData[0].create_user));
                    $('#s_supplier_id_edit').textbox('setValue', $.trim(rowData[0].supplier_name))
                    $('#s_item_no_edit').textbox('setValue', $.trim(rowData[0].component_no));
                    $('#s_ospo_edit').numberbox('setValue', $.trim(rowData[0].quantity_os));
                    $('#dlg-edit').dialog('open').dialog('setTitle', 'EDIT OS SUPPLIER');
                } else {
                    notifSelect('Error', 'Please select data from table if you want to update, only one row.');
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
                                url: 'os_supplier_delete.php',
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
                                    po_no: objectDelete.po_no,
                                    component_no: objectDelete.component_no, 
                                    supplier_id: objectDelete.supplier_id,
                                    periode: objectDelete.periode, 
                                    revision: objectDelete.revision                                    
                                };
                                var requestDelete = $.ajax({
                                    url: 'os_supplier_delete.php',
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
                $('#s_item_spesification').textbox('setValue',''); 
                var user_name = '<?php echo $user; ?>';
                $('#s_entry_user').textbox('setValue',user_name); 
                $('#s_item_no').textbox('setValue','');
                $('#s_weight_bruto').textbox('setValue','');
                $('#s_weight_netto').textbox('setValue','');
                $('#dlg').dialog('open').dialog('setTitle', 'INSERT OS SUPPLIER');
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
                    $('#dg_detail').datagrid('getEditor', {index:editIndex, field:'supplier_id'});
                    $('#dg_detail').datagrid('getRows')[editIndex]['supplier_id'];
                    $('#dg_detail').datagrid('endEdit', editIndex);
                    editIndex = undefined;
                    return true;
                } else {
                    return false;
                }
            }

            function saveEdit() {
                var s_supplier_id = $('#s_supplier_id_edit').textbox('getValue'); 
                var s_item_no = $('#s_item_no_edit').textbox('getValue');
                var s_ospo = $('#s_ospo_edit').textbox('getValue');
                var s_periode = $('#s_periode_edit').textbox('getValue');
                var s_revision = $('#s_revision_edit').textbox('getValue');
                var datainput = {
                    s_periode: s_periode,
                    s_revision: s_revision,
                    s_supplier_id: s_supplier_id,
                    s_item_no: s_item_no,
                    s_ospo: s_ospo,
                    act: 'save'
                };                    
                if ( s_supplier_id != '' && s_item_no != '' && s_ospo != '' && s_periode != '' && s_revision != '' ) {
                    $.ajax({
                        url: 'os_supplier_save_edit.php',
                        type: 'POST',
                        data: datainput,
                        dataType: 'json',      
                        success: function (result) {
                            if (result.info == "sukses") {
                                $('#dg').datagrid('reload');
                                $('#dlg-edit').dialog('close');                                    
                                notifSukses('Success', 'Success..');
                            } else {
                                notifGagal('Error', 'Failed to save Process..', 'error');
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
                        url: 'os_supplier_get.php',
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
                        {field: 'periode', halign: 'center', title: 'Periode', width: 55, sortable: true},
                        {field: 'revision', halign: 'center', title: 'Revision', width: 55, sortable: true},                        
                        {field: 'po_no', halign: 'center', title: 'PO Number', width: 110, sortable: true},                        
                        {field: 'supplier_id', halign: 'center', title: 'Supplier ID', width: 70, sortable: true},
                        {field: 'supplier_name', halign: 'center', title: 'Supplier Name', width: 275, sortable: true},
                        {field: 'component_no', halign: 'center', align: 'left', title: 'Item No', width: 150,sortable: true},
                        {field: 'item_spesification', halign: 'center', align: 'left', title: 'Item Spesification', width: 300, sortable: true},
                        {field: 'quantity_os', halign: 'center', align: 'right', title: 'Outstanding PO', width: 100, sortable: true},
                        {field: 'create_date', halign: 'center', title: 'Last Upload', width: 80, sortable: true, align: 'left' },                        
                        {field: 'create_user', halign: 'center', title: 'Upload By', width: 100, sortable: true, align: 'right'}                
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
                $('#s_entry_date_edit').datebox('setValue','<?= date('Y-m-d'); ?>');
                $('#s_month').combobox('setValue','<?= date('m'); ?>');
                $('#dlg-scan').dialog('close');
                $('#dlg-try').dialog('close');
                $('#dlg-progres').dialog('close');            
            });
        </script>
    </body>
</html>