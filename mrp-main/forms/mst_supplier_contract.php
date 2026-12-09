<?php
session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$datenow = date('Y-m-d');
$file_name = 'mst_supplier_contract.php'; 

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

        <div id="dlg" class="easyui-dialog" title="Supplier Contract" style="width:1075px;height:auto;padding:10px; left: 50px; top: 50px;" data-options="closed:true,modal:true,border:'thin'" buttons="#dlg-buttons">        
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
                        <td style="font-weight: bold;">Supplier Name</td>
                        <td>
                            <select style="width:300px;height: 25px;padding-left: 5px;" name="s_supplier_name" id="s_supplier_name" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_supplier.php',method:'get',valueField:'supplier_id',textField:'supplier_name',panelHeight:'150px',  icons:[{
                                    iconCls:'icon-clear',
                                    handler: function(e){
                                    $(e.data.target).datetimespinner('clear');
                                    }
                                    }]">"</select> 
                        </td>
                    </tr> 
                </table>
                <fieldset style="width:1025; border-radius:8px; border:1px solid #d0d0d0;"><legend>Detail Supplier Contract</legend>
                    <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-add" 
                    onclick="addData()" style="width:90px" id="add_f">Add</a>
                    <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-delete" 
                    onclick="removeData()" style="width:90px" id="remove_f">Remove</a>
                    <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-save" 
                    onclick="dataSave()" style="width:90px">Save</a>
                    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg').dialog('close')" style="width:90px">Cancel</a>
                    <br><br>                         
                    <table id="dg_detail" class="easyui-datagrid" style="width:1025px;height:250px;" pagination="true" rownumbers="true" sortOrder="asc" fitColoumns="true">
                        <thead>
                            <tr>
                                <th data-options= "field:'component_no',width:'200',halign:'center', 
                                editor:{
                                    type:'combogrid',
                                    options:{
                                            panelWidth:450,
                                            idField:'item_no',
                                            textField:'item_no',
                                            method:'get',
                                            url:'json/json_mst_item_supplier_contract.php',
                                            columns:[[
                                                {field:'item_no',title:'Item No',width:120},
                                                {field:'item_name', title:'Item Name',width:200},
                                                {field:'item_spec', title:'Item Spesifications',width:100}
                                            ]],
                                            onSelect: onSelectGrid
                                    }
                                }">Item No</th>
                                <th data-options="field:'component_name',width:'250', halign:'center'">Item Name</th>
                                <th data-options= "field:'spesification',width:'250',halign:'center'">Item Spesifications</th>
                                <th data-options= "field:'share_order',width:'100',halign:'center', 
                                editor:{ type:'textbox' }">Share Order</th>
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
                    <td style="width:20%;">
                        <fieldset style="height:100px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend>Action</legend>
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
                                        class="easyui-linkbutton btnClass" onclick="Insert_data()"  data-options="iconCls:'icon-generate'">Insert Supplier Contract</a> 
                                    </td>
                                </tr>   
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_download == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="UploadForm()"  data-options="iconCls:'icon-upload'">Upload Supplier Contract</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_edit == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Edit_data()"  data-options="iconCls:'icon-redo'">Edit Supplier Contract</a> 
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2"> <a href="javascript:void(0)" style="width: 405px; text-align: center;" 
                                        <?php
                                        if ( $mn_delete == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Delete_data()"  data-options="iconCls:'icon-delete'">Delete Supplier Contract</a> 
                                    </td>
                                </tr>                                                                        
                            </table>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>
       <div id="dlg-upload" class="easyui-dialog" style="width:600px;height:440px;padding:10px 20px; top:75px;" closed="true">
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
                        <td><a href="../forms/template/template_supplier_contract.xlsx" id="" class="easyui-linkbutton" iconCls="icon-excel">Download Template</a></td>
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
            var add_up = true;
            var success_sc = 0;
            var failed_sc = 0;
            var arrayDataSC = new Array();
            var jsonArraySC;            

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

            var editIndex = -1;
            function onClickRow(index){
                console.log(editIndex);
                if (endEditing()){
                    $('#dg_detail').datagrid('beginEdit', index);
                    editIndex = index;
                } else {
                    $('#dg_detail').datagrid('selectRow', editIndex);
                }
            }

            function UploadForm(){
                $('#dlg-upload').dialog('open').dialog('setTitle', 'FORM UPLOAD SUPPLIER CONTRACT');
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
                            failed_sc = 0;
                            success_sc = 0;
                            var ajaxcekData = $.ajax({
                                url: "mst_supplier_contract_cek.php",
                                type: 'POST',
                                dataType: 'json',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function (resultDataUpload) {
                                    if (resultDataUpload.total_data_sc == 'error_format') {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Report', 'Format File Error', 'error');
                                    } else if (resultDataUpload.total_data_sc == 0) {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Error', 'No Data Found', 'error');
                                    } else if (resultDataUpload.total_data_sc > 0) {
                                        $('#dlg-scan').dialog('close');
                                        // $('#dlg-upload').dialog('close');
                                        var arrayUploadSC = resultDataUpload.data_sc;
                                         arrayDataSC = new Array();
                                        loopUploadSC(arrayUploadSC, 0, 1);
                                    } else {
                                        $.messager.alert('Error', 'Format Excel Error!', 'error');
                                    }
                                }
                            });
                        }                       
                    }
                });

            }

        function loopUploadSC(dataUploadSC, indexUpload, totalDataMasukUpload)
            {
                var objectUpload = dataUploadSC[indexUpload];
                var datainputUpload = {
                    supplier_id: objectUpload.supplier_id,
                    component_no: objectUpload.component_no,
                    share_order: objectUpload.share_order,
                    act: 'upload_sc'
                };
                var requestUpload = $.ajax({
                    url: 'mst_supplier_contract_act.php',
                    type: 'POST',
                    data: datainputUpload,
                    dataType: 'json',
                    success: function (resdataUpload) {
                        var countProgresUpload = Math.round((totalDataMasukUpload / dataUploadSC.length) * 100);
                        var setProgressBarUpload = $('#s_loading_excel').progressbar('setValue', countProgresUpload);
                        var valueProgresUpload = $('#s_loading_excel').progressbar('getValue');

                        $('#dlg-try').dialog('close');
                        var objData = new Array();

                        if(resdataUpload.hasilsave.trim() == "sukses"){
                            success_sc++;
                        }else{
                            failed_sc++;

                            objData[0] = objectUpload.component_no;
                            objData[1] = resdataUpload.info;
                            arrayDataSC.push(objData);
                        }

                        $('#success_sc').html(success_sc);
                        $('#failed_sc').html(failed_sc);
                                                    
                        var report = '<br>\nComponent No. : ' + objectUpload.component_no + '<br>\nStatus : ' + resdataUpload.info + '<br>\n-----------------------';
                        $('#wip_tab').append(report);

                        if (totalDataMasukUpload == dataUploadSC.length) {
                            jsonArraySC = JSON.stringify(arrayDataSC);
                            $('#s_file').filebox('clear');
                            $('#dlg-try').dialog('close');
                            $.messager.alert('Sukses', 'Sukses');
                            $('#dg').datagrid('reload');                            

                        } else {

                            loopUploadSC(dataUploadSC, ++indexUpload, ++totalDataMasukUpload);
                        }
                    },
                    // ERROR HANDLE
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            loopUploadSC(dataUploadSC, indexUpload, totalDataMasukUpload);
                        }
                        //                                                    console.log('xhr.responseText :' + xhr.responseText + ', xhr :' + xhr + ', textStatus :' + textStatus + ', xhr.status :' + xhr.status);
                    }
                });
            }            

            function dataSave(){
                var rows = $('#dg_detail').datagrid('getRows');
                var s_entry_date =  $('#s_entry_date').datebox('getValue');
                var s_user_entry =  $('#s_user_entry').textbox('getValue');
                var s_efective_date =  $('#s_efective_date').datebox('getValue');
                var s_supplier_name =  $('#s_supplier_name').combobox('getValue');
                var data = true;
                var insData = Array();
                insData[0] = {
                    s_create_date:s_entry_date,
                    s_create_user:s_user_entry,
                    s_efective_date:s_efective_date,
                    s_supplier_id:s_supplier_name,
                    count:rows.length,
                    act:'insert'
                };
                var jmlRow = rows.length;
                if (jmlRow > 0 ){
                    for (var i = 0; i < rows.length; i++) {
                        if (rows[i].component_no =='' ||
                            rows[i].component_no == null ||
                            rows[i].component_name == '' ||
                            rows[i].component_name == null ||
                            rows[i].spesification == '' ||
                            rows[i].spesification == null ||
                            rows[i].share_order == '' ||
                            rows[i].share_order == null ) {
                            data = false;
                        } else {
                            data = true;
                            insData[(i+1)] = {
                                component_no:rows[i].component_no,
                                component_name:rows[i].component_name,
                                spesification:rows[i].spesification,
                                share_order:rows[i].share_order
                            };
                        }
                    }
                    // console.log(insData);
                    if (data == true){
                        $('#dlg-scan').dialog('open');
                        $.ajax({
                            url: 'mst_supplier_contract_save.php',
                            type: 'POST',
                            dataType: 'json',
                            data: {form:insData},
                            success: function (result) {
                                if (result.info == "sukses") {
                                    notifSukses('Success', 'Success..');
                                    $('#dlg-scan').dialog('close');
                                    $('#dg').datagrid('reload');
                                    $('#dlg').dialog('close');
                                } else {
                                    notifGagal('Failed to save Master Proses..', result.info, 'error');
                                    $('#dlg-scan').dialog('close');
                                }
                                // console.log(result);
                            }
                        });                          
                    } else {
                        notifGagal('Failed to save Master Proses..', 'No item Select !!', 'error');
                    }
                } else {
                    notifGagal('Failed to save Master Proses..', 'No item Select !', 'error');
                }

            }

            function Export_excel(){
                var total = $('#dg').datagrid('getRows');
                if (total != '') {
                    $.messager.alert('Please Wait..', 'Export will be show in few minutes..');
                    link_excel = "mst_supplier_contract_to_excell.php";
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
                }
            }

            function refresh(){
                $('#s_entry_date').datebox('setValue','');
                $('#s_efective_date').datebox('setValue','');
                $('#s_user_entry').textbox('setValue','<?php echo $user; ?>');
                $('#s_supplier_name').textbox('setValue','');
                $('#dg_detail').datagrid('loadData', []);
                $('#dg').datagrid('reload');
            }            
            function endEditing(){
                if (editIndex != -1) {
                    $('#dg_detail').datagrid('endEdit', editIndex);
                    editIndex = -1;
                    return false;
                } else { return true; }
            }

            function onSelectGrid(index,record) {
                var notif = '';
                for (var i = 0; i < $('#dg_detail').datagrid('getRows').length; i++) {
                    if ($('#dg_detail').datagrid('getRows')[i].component_no==record.component_no) notif = 'data already exist!';
                }                
                if (notif =='') {
                    $('#dg_detail').datagrid('updateRow',{
                        index:editIndex,
                        row: {
                            component_no: record.item_no,
                            component_name: record.item_name,
                            spesification: record.item_spec
                        }
                    });
                    $(this).closest('.combo-panel').panel("close");
                    endEditing();
                } else {
                    notifGagal("Error",notif,"error");
                }
            }

            function removeData(){
                $('#dg_detail').datagrid('deleteRow', editIndex);
                editIndex = -1;
            }

            function addData() {
                 var s_supplier_name = $('#s_supplier_name').combobox('getValue');
                 if (s_supplier_name != ''){
                     var rows = $('#dg_detail').datagrid('getRows');
                     var lastIndex = rows.length -1
                     $('#dg_detail').datagrid('insertRow', {
                        index: lastIndex + 1,
                        row:{
                           component_no: '',
                           item_name: '', 
                           item_spec: '',
                           share_order: ''
                        }
                     });                                         
                 } else {
                    notifSelect('Error', 'Please select data from Supplier..');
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
                                    s_component_no: $('#dg').datagrid('getRowDetail', indexDelete).find('table.ddv').datagrid('getChecked')[0].component_no,
                                    s_supplier_id: objectDelete.supplier_id
                                };
                                var requestDelete = $.ajax({
                                    url: 'mst_supplier_contract_delete.php',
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
                $('#dg_detail').datagrid('loadData',[]);
                $('#s_user_entry').textbox('setValue','<?= $user ?>');
                $('#s_supplier_name').combobox('clear');
                $('#dlg').dialog('open').dialog('setTitle', 'INSERT SUPPLIER CONTRACT');
                // add_up = true;
                $('#add_f').linkbutton('enable');
                $('#remove_f').linkbutton('enable');
            }

            function Edit_data() {
                var rowData = $('#dg').datagrid('getSelections');
                if (rowData.length == 1) {
                    var row = rowData[0];
                    $.ajax({
                        url:'mst_supplier_contract_get.php',
                        type: 'POST',
                        data: {sup:row.supplier_id},
                        dataType: 'json',      
                        success: function (result) {
                            $('#dg_detail').datagrid('loadData',result);
                            $('#s_user_entry').textbox('setValue','<?= $user ?>');
                            $('#s_supplier_name').combobox('setValue',row.supplier_id);
                            $('#dlg').dialog('open').dialog('setTitle', 'EDIT SUPPLIER CONTRACT');
                            $('#add_f').linkbutton('disable');
                            $('#remove_f').linkbutton('disable');
                        }
                    });
                } else {
                    notifSelect('Error', 'Please select data from table if you want to update, only one row.');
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
                    url: 'mst_supplier_contract_get.php',
                    pagination: true,
                    rownumbers: true,
                    singleSelect: false,
                    selectOnCheck: true,
                    checkOnSelect: true,
                    toolbar: '#toolbar',
                    view: detailview,
                    columns: [[
                        {field: 'ck', checkbox: true},
                        {field: 'supplier_id', halign: 'center', title: 'Supplier ID', width: 75, sortable: true},
                        {field: 'supplier_name', halign: 'center', title: 'Supplier Name', width: 300, sortable: true},
                        {field: 'effective_date', halign: 'center', title: 'Effective Date', width: 100, sortable: true},
                        {field: 'contact_person', halign: 'center', title: 'Contact Person', width: 100, sortable: true},                        
                        {field: 'create_user', halign: 'center', title: 'Input By', width: 100, sortable: true},
                        {field: 'create_date', halign: 'center', title: 'Last Update', width: 100, sortable: true} 
                    ]],
                    onLoadSuccess: function (data) {
                        if (data) {
                            $.each(data.rows, function (index, item) {
                                if (item.checked) {
                                    $('#dg').datagrid('checkRow', index);
                                }
                            });
                        }
                    },
                    detailFormatter: function (rowIndex, rowData){
                       return'<div style="padding:2px"><table class="ddv" id="'+rowData.component_no+'"></table></div>';  
                    },
                    onExpandRow: function (index, row) {
                        var ddv = $(this).datagrid('getRowDetail', index).find('table.ddv');
                    ddv.datagrid({
                        url: 'mst_supplier_contract_get.php?sup='+row.supplier_id,
                        singleSelect: true,
                        title: 'Detail ( Supplier ID '+ row.supplier_id + ')',
                        toolbar: '#tbdetail' + index,
                        rownumbers: true,
                        pagination: true,
                        height: 350,
                        width: "auto",
                        // toolbar: '#toolbar',
                        loadMsg: 'Please Wait. .',
                        // fitColumns: true,
                        columns: [[
                            {field: 'ck', checkbox: true},
                            {field: 'component_no', halign: 'center', align: 'left', title: 'Component No', width: 150,sortable: true},
                            {field: 'component_name', halign: 'center', align: 'left', title: 'Component Name', width: 150,sortable: true},
                            {field: 'spesification', halign: 'center', align: 'left', title: 'Component Spesification', width: 150, sortable: true},
                            {field: 'share_order', halign: 'center', align: 'right', title: 'Share Order', width: 100, sortable: true}
                        ]],
                        onResize: function() { $('#dg').datagrid('fixDetailRowHeight', index); },
                        onLoadSuccess: function (){
                            setTimeout(function (){
                               $('#dg').datagrid('fixDetailRowHeight', index);
                            }, 0);
                        },
                     });
                }
                }).datagrid('enableFilter');
                // .datagrid('hideColumn', 'create_date').datagrid('hideColumn', 'create_user').datagrid('hideColumn', 'effective_date').datagrid('hideColumn', 'code_prodfam');

                $('#dg_detail').datagrid({
                    onClickRow:onClickRow
                });

                $('#s_entry_date').datebox('setValue','<?= date('Y-m-d'); ?>');
                $('#s_efective_date').datebox('setValue','<?= date('Y-m-d'); ?>');                
                $('#dlg-scan').dialog('close');
                $('#dlg-try').dialog('close');
                $('#dlg-progres').dialog('close');
                $('#dlg').dialog('close');                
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