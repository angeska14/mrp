<?php
session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$file_name = 'mst_customer_contract.php'; 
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
        <div id="dlg" class="easyui-dialog" title="Master Customer Contract" style="width:800px;height:auto;padding:10px; top: 100px;" data-options="closed:true,modal:true,border:'thin'"  buttons="#dlg-buttons">        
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
                        <td style="font-weight: bold;">Customer Name</td>
                        <td>
                            <select style="width:300px;height: 25px;padding-left: 5px;" name="s_customer_id_" id="s_customer_id" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_customer.php',method:'get',valueField:'customer_id',textField:'customer_name',panelHeight:'150px',  icons:[{
                                    iconCls:'icon-clear',
                                    handler: function(e){
                                    $(e.data.target).datetimespinner('clear');
                                    }
                                    }]">"</select> 
                        </td>
                    </tr> 
                </table>
                <fieldset style="width:600; border-radius:8px; border:1px solid #d0d0d0;"><legend>Display Customer Contract</legend>
                    <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-add" 
                    onclick="addData()" style="width:90px" id="add_f">Add</a>
                    <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-delete" 
                    onclick="removeData()" style="width:90px" id="remove_f">Remove</a>
                    <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-save" 
                    onclick="dataSave()" style="width:90px">Save</a>
                    <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg').dialog('close')" style="width:90px">Cancel</a>
                    <br><br>                         
                    <table id="dg_detail" class="easyui-datagrid" style="width:750px;height:250px;" pagination="true" rownumbers="true" singleSelect="true" sortOrder="asc" fitColoumns="true">
                        <thead>
                            <tr>
                                <th data-options= "field:'cc_item_no',width:'200',halign:'center',
                                editor:{
                                   type:'combogrid',
                                    options:{
                                            panelWidth:450,
                                            idField:'item_no',
                                            textField:'item_no',
                                            method:'get',
                                            url:'json/json_mst_item_cc.php',
                                            columns:[[
                                                {field:'item_no',title:'Item No',width:120},
                                                {field:'item_partname', title:'Item Name',width:200},
                                                {field:'item_spesification', title:'Item Spesifications',width:100}
                                            ]],
                                            onSelect: onSelectGrid
                                }
                                }">Item No</th>
                                <th data-options="field:'cc_item_name',width:'250', halign:'center'">Item Name</th>
                                <th data-options= "field:'cc_item_spesification',width:'250',halign:'center'">Item Spesifications</th>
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
                                        class="easyui-linkbutton btnClass" onclick="Insert_data()"  data-options="iconCls:'icon-generate'">Insert Customer Contract</a> 
                                    </td>
                                </tr>   
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_download == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="UploadForm()"  data-options="iconCls:'icon-upload'">Upload Customer Contract</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_edit == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Edit_data()"  data-options="iconCls:'icon-redo'">Edit Customer Contract</a> 
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2"> <a href="javascript:void(0)" style="width: 405px; text-align: center;" 
                                        <?php
                                        if ( $mn_delete == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Delete_data()"  data-options="iconCls:'icon-delete'">Delete Customer Contract</a> 
                                    </td>
                                </tr>                                                                        
                            </table>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>
        <div id="dlg-upload" class="easyui-dialog" style="width:600px;height:440px;padding:10px 20px" closed="true">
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
                        <td><a href="../forms/template/template_customer_contract.xlsx" id="" class="easyui-linkbutton" iconCls="icon-excel">Download Template</a></td>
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
            var success_cc = 0;
            var failed_cc = 0;
            var arrayDataCC = new Array();
            var jsonArrayCC;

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
                    link_excel = "mst_customer_contract_to_excell.php";
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
                }
            }

            function UploadForm(){
                $('#wip_tab').html('Information Upload');                
                $('#dlg-upload').dialog('open').dialog('setTitle', 'FORM UPLOAD CUSTOMER CONTRACT');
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
                            failed_cc = 0;
                            success_cc = 0;
                            var ajaxcekData = $.ajax({
                                url: "mst_customer_contract_cek.php",
                                type: 'POST',
                                dataType: 'json',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function (resultDataUpload) {
                                    // console.log(resultDataUpload);
                                    if (resultDataUpload.total_data_cc == 'error_format') {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Report', 'Format File Error', 'error');
                                    } else if (resultDataUpload.total_data_cc == 0) {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Error', 'No Data Found', 'error');
                                    } else if (resultDataUpload.total_data_cc > 0) {
                                        $('#dlg-scan').dialog('close');
                                        // $('#dlg-upload').dialog('close');
                                        var arrayUploadCC = resultDataUpload.data_cc;
                                         arrayDataCC = new Array();
                                        loopUploadCC(arrayUploadCC, 0, 1);
                                    } else {
                                        $.messager.alert('Error', 'Format Excel Error!', 'error');
                                    }
                                }
                            });
                        }                       
                    }
                });

            }

        function loopUploadCC(dataUploadCC, indexUpload, totalDataMasukUpload)
            {
                var objectUpload = dataUploadCC[indexUpload];
                var datainputUpload = {
                    customer_id: objectUpload.customer_id,
                    customer: objectUpload.customer,
                    item_no: objectUpload.item_no,
                    part_no_customer: objectUpload.part_no_customer,
                    item_spesification: objectUpload.item_spesification,
                    act: 'upload_cc'
                };
                var requestUpload = $.ajax({
                    url: 'mst_customer_contract_act.php',
                    type: 'POST',
                    data: datainputUpload,
                    dataType: 'json',
                    success: function (resdataUpload) {
                        var countProgresUpload = Math.round((totalDataMasukUpload / dataUploadCC.length) * 100);
                        var setProgressBarUpload = $('#s_loading_excel').progressbar('setValue', countProgresUpload);
                        var valueProgresUpload = $('#s_loading_excel').progressbar('getValue');

                        $('#dlg-try').dialog('close');
                        var objData = new Array();

                        if(resdataUpload.hasilsave.trim() == "sukses"){
                            success_cc++;
                        }else{
                            failed_cc++;

                            objData[0] = objectUpload.item_no;
                            objData[1] = resdataUpload.info;
                            arrayDataCC.push(objData);
                        }

                        $('#success_cc').html(success_cc);
                        $('#failed_cc').html(failed_cc);
                                                    
                        var report = '<br>\nItem No. : ' + objectUpload.item_no + '<br>\nStatus : ' + resdataUpload.info + '<br>\n-----------------------';
                        $('#wip_tab').append(report);

                        if (totalDataMasukUpload == dataUploadCC.length) {

                            jsonArrayCC = JSON.stringify(arrayDataCC);
                            $('#s_file').filebox('clear');
                            $('#dlg-try').dialog('close');
                            $.messager.alert('Sukses', 'Sukses');
                            $('#dg').datagrid('reload');                            

                        } else {

                            loopUploadCC(dataUploadCC, ++indexUpload, ++totalDataMasukUpload);
                        }
                    },
                    // ERROR HANDLE
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            loopUploadCC(dataUploadCC, indexUpload, totalDataMasukUpload);
                        }
                        //                                                    console.log('xhr.responseText :' + xhr.responseText + ', xhr :' + xhr + ', textStatus :' + textStatus + ', xhr.status :' + xhr.status);
                    }
                });
            }

            var editIndex = undefined;
            function onClickRow(index){
                // if (editIndex != index){
                    if (endEditing()){
                        $('#dg_detail').datagrid('selectRow', index).datagrid('beginEdit',index);
                        editIndex = index;
                    } 
                    else {
                        $('#dg_detail').datagrid('selectRow', editIndex);
                    }
                // }
            }

            function dataSave(){
                var rows = $('#dg_detail').datagrid('getRows');
                var s_entry_date =  $('#s_entry_date').datebox('getValue');
                var s_user_entry =  $('#s_user_entry').textbox('getValue');
                var s_efective_date =  $('#s_efective_date').datebox('getValue');
                var s_customer_id =  $('#s_customer_id').combobox('getValue');
                var s_customer_name =  $('#s_customer_id').combobox('getText');                
                var data = true;
                var insData = Array();
                insData[0] = {
                    s_create_date:s_entry_date,
                    s_create_user:s_user_entry,
                    s_efective_date:s_efective_date,
                    s_customer_id:s_customer_id,
                    s_customer_name:s_customer_name,
                    count:$('#dg_detail').datagrid('getRows').length,
                    act:'insert'
                };
                var jmlRow = $('#dg_detail').datagrid('getRows').length;
                // console.log(insData[0]);
                if (jmlRow > 0 ){
                    for (var i = 0; i < $('#dg_detail').datagrid('getRows').length; i++) {
                        if ($('#dg_detail').datagrid('getRows')[i].cc_item_no =='' ||
                            $('#dg_detail').datagrid('getRows')[i].cc_item_no == null ||
                            $('#dg_detail').datagrid('getRows')[i].cc_item_name == '' ||
                            $('#dg_detail').datagrid('getRows')[i].cc_item_name == null ||
                            $('#dg_detail').datagrid('getRows')[i].cc_item_spesification == '' ||
                            $('#dg_detail').datagrid('getRows')[i].cc_item_spesification == null ) {
                            data = false;
                        } else {
                            data = true;
                            insData[(i+1)] = {
                                cc_item_no:$('#dg_detail').datagrid('getRows')[i].cc_item_no,
                                cc_item_name:$('#dg_detail').datagrid('getRows')[i].cc_item_name,
                                cc_item_spesification:$('#dg_detail').datagrid('getRows')[i].cc_item_spesification
                            };
                        }
                    }
                    // console.log(insData);
                    if (data == true){
                        $('#dlg-scan').dialog('open');
                         $.ajax({
                            url: 'mst_customer_contract_save.php',
                            type: 'POST',
                            dataType: 'json',
                            data: {form:insData},
                            success: function (result) {
                                // console.log(result);
                                if (result.info == "sukses") {
                                    notifSukses('Success', 'Success..');
                                    $('#dlg-scan').dialog('close');
                                    $('#dg').datagrid('reload');
                                    $('#dlg').dialog('close');
                                } else {
                                    notifGagal('Failed to save Master Proses..', result, 'error');
                                    $('#dlg-scan').dialog('close');
                                }
                                // console.log(result);
                            }
                        });                          
                    } else {
                        notifGagal('Failed to save Master Proses..', 'No item Select ', 'error');
                    }
                } else {
                    notifGagal('Failed to save Master Proses..', 'No item Select ', 'error');
                }

            }

            function refresh(){
                $('#s_entry_date').datebox('setValue','');
                $('#s_efective_date').datebox('setValue','');
                $('#s_user_entry').textbox('setValue','<?php echo $user; ?>');
                $('#s_customer_id').textbox('setValue','');
                $('#dg_detail').datagrid('loadData', []);
            }        

            function endEditing(){
                if (editIndex == undefined){return true}
                else if (editIndex != undefined){
                    $('#dg_detail').datagrid('getEditor', {index:editIndex, field:'cc_item_no'});
                    //var productname = $(ed.target).combobox('getText');
                    $('#dg_detail').datagrid('getRows')[editIndex]['cc_item_no'];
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
                    if ($('#dg_detail').datagrid('getRows')[i].cc_item_no==record.cc_item_no) notif = 'data already exist!';
                }                
                if (notif =='') {
                    $('#dg_detail').datagrid('updateRow',{
                        index:editIndex,
                        row: {
                            cc_item_no: record.item_no,
                            cc_item_name: record.item_partname,
                            cc_item_spesification: record.item_spesification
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
                 var s_customer_id = $('#s_customer_id').combobox('getValue');
                 if (s_customer_id != ''){
                     var rows = $('#dg_detail').datagrid('getRows');
                     var lastIndex = rows.length -1
                     $('#dg_detail').datagrid('insertRow', {
                        index: lastIndex + 1,
                        row:{
                           cc_item_no: '',
                           cc_item_name: '', 
                           cc_item_spesification: ''
                        }
                     });                                         
                 } else {
                    notifSelect('Error', 'Please select data from Supplier..');
                }
            }

            function Edit_data() {
                var rowData = $('#dg').datagrid('getSelections');
                if (rowData.length == 1) {
                    var row = rowData[0];
                    $.ajax({
                        url:'mst_customer_contract_get.php',
                        type: 'POST',
                        data: {cc:row.customer_contract_id},
                        dataType: 'json',      
                        success: function (result) {
                            $('#dg_detail').datagrid('loadData',result);
                            $('#s_user_entry').textbox('setValue','<?= $user ?>');
                            $('#s_customer_id').combobox('setValue',row.customer_contract_id);
                            $('#dlg').dialog('open').dialog('setTitle', 'EDIT CUSTOMER CONTRACT');
                            $('#add_f').linkbutton('disable');
                            $('#remove_f').linkbutton('disable');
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
                            var arrayDelete = rows;
                            loopDeleteMstItem(arrayDelete, 0, 1);
                            function loopDeleteMstItem(dataDelete, indexDelete, totalDataDelete)
                            {
                                var objectDelete = dataDelete[indexDelete];
                                var datainputDelete = {
                                    act: 'delete',
                                    cc_item_no: $('#dg').datagrid('getRowDetail', indexDelete).find('table.ddv').datagrid('getChecked')[0].cc_item_no,
                                    customer_contract_id: objectDelete.customer_contract_id
                                };
                                var requestDelete = $.ajax({
                                    url: 'mst_customer_contract_delete.php',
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
                $('#s_name_prodfam').combobox('setValue','');
                $('#s_safety_stock').textbox('setValue',''); 
                $('#s_user_entry').textbox('setValue','<?php echo $user; ?>'); 
                $('#s_leadtime').textbox('setValue','');                
                $('#dlg').dialog('open').dialog('setTitle', 'INSERT CUSTOMER CONTRACT');
                $('#add_f').linkbutton('enable');
                $('#remove_f').linkbutton('enable');                
            }

            function saveEdit() {
                var s_code_prodfam = kode_prodfam;
                var s_safety_stock = $('#s_safety_stock_edit').textbox('getValue');   
                var s_create_date = $('#s_entry_date_edit').textbox('getValue');
                var s_create_user = $('#s_user_entry_edit').textbox('getValue');
                var s_efective_date = $('#s_efective_date_edit').textbox('getValue');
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
                    url: 'mst_customer_contract_get.php',
                    pagination: true,
                    rownumbers: true,
                    singleSelect: false,
                    selectOnCheck: true,
                    checkOnSelect: true,
                    toolbar: '#toolbar',
                    view: detailview,
                    columns: [[
                        {field: 'ck', checkbox: true},
                        {field: 'customer_contract_id', halign: 'center', title: 'Customer Id', width: 100, sortable: true},
                        {field: 'cc_name_customer', halign: 'center', title: 'Customer Name', width: 300, sortable: true},
                        {field: 'cc_effective_date', halign: 'center', title: 'Effective Date', width: 100, sortable: true},
                        {field: 'cc_contact_person', halign: 'center', title: 'Contact Person', width: 150, sortable: true},                        
                        {field: 'cc_create_user', halign: 'center', title: 'Input By', width: 100, sortable: true},
                        {field: 'cc_create_date', halign: 'center', title: 'Last Update', width: 100, sortable: true} 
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
                        return'<div style="padding:2px"><table class="ddv" id="'+rowData.customer_contract_id+'"></table></div>'; 
                    },
                    onExpandRow: function (index, row) {
                        var ddv = $(this).datagrid('getRowDetail', index).find('table.ddv');
                    ddv.datagrid({
                        url: 'mst_customer_contract_get.php?cc='+row.customer_contract_id,
                        singleSelect: true,
                        title: 'Detail ( Customer ID '+ row.customer_contract_id + ')',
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
                            {field: 'cc_item_no', halign: 'center', align: 'left', title: 'Item No', width: 150,sortable: true},
                            {field: 'cc_item_name', halign: 'center', align: 'right', title: 'Item Name', width: 200, sortable: true},
                            {field: 'cc_item_spesification', halign: 'center', align: 'right', title: 'Item Spesification', width: 200, sortable: true}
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