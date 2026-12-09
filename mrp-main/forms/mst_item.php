<?php
session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$datenow = date('Y-m-d');

$file_name = 'mst_item.php'; 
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
            .parent { position: relative; }
            .centered-element {
              position: absolute;
              left: 50%;
              transform: translateX(-50%);            
            .window,.panel-title{
              color: yellow;
              background-color: #3366CC;
              /*text-align: center;*/
              font-weight: bold;
            }               
        </style>
    </head>
    <body>
        <div id="dlg-scan" class="easyui-dialog" title="Processing" style="width:150px;height:75px;padding:10px">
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

        <div id="dlg" class="easyui-dialog" style="width:510px;height:565px;padding:10px 20px; top: 25px;" closed="true" buttons="#dlg-buttons">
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
                        <td style="font-weight: bold;">Product Family</td>
                        <td>
                            <select style="width:175px;height: 25px;padding-left: 5px;" name="s_name_prodfam" id="s_name_prodfam" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_prodfam.php',method:'get',valueField:'code_prodfam',textField:'name_prodfam',panelHeight:'auto',  icons:[{
                                iconCls:'icon-clear',
                                handler: function(e){
                                $(e.data.target).datetimespinner('clear');
                                }
                            }]">"</select> 
                        </td>
                    </tr>                         
                    <tr>
                        <td style="font-weight: bold;">Item No</td>
                        <td>
                            <input style="width:200px; height: 30px; " name="s_item_no" id="s_item_no" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Part Name</td>
                        <td>
                            <input style="width:200px; height: 30px; " name="s_item_partname" id="s_item_partname" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>                          
                    <tr>
                        <td style="font-weight: bold;">Item Spesification</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_item_spesification" id="s_item_spesification" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">UOM Isue</td>
                        <td>
                            <select style="width:175px;height: 25px;padding-left: 5px;" name="s_uom_id" id="s_uom_id" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_uom.php',method:'get',valueField:'uom_id',textField:'uom_name',panelHeight:'auto',  icons:[{
                                iconCls:'icon-clear',
                                handler: function(e){
                                $(e.data.target).datetimespinner('clear');
                                }
                            }]">"</select> 
                        </td>
                    </tr>                                            
                    <tr>
                        <td style="font-weight: bold;">Weight Bruto</td>
                        <td>
                            <input style="width:75px; height: 30px; " name="s_weight_bruto" id="s_weight_bruto" type="text" class="easyui-numberbox" required="true">
                        </td>
                    </tr>                                            
                    <tr>
                        <td style="font-weight: bold;">Weight Netto</td>
                        <td>
                            <input style="width:75px; height: 30px; text-align: right;" name="s_weight_netto" id="s_weight_netto" type="text" class="easyui-numberbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">MOQ</td>
                        <td>
                            <input style="width:75px; height: 30px; text-align: right;" name="s_moq" id="s_moq" type="text" class="easyui-numberbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">MPQ</td>
                        <td>
                            <input style="width:75px; height: 30px; text-align: right;" name="s_mpq" id="s_mpq" type="text" class="easyui-numberbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Leadtime</td>
                        <td>
                            <input style="width:75px; height: 30px; text-align: right;" name="s_leadtime" id="s_leadtime" type="text" class="easyui-numberbox" required="true">
                        </td>
                    </tr>                                             
                    <tr>
                        <td style="font-weight: bold;">Status</td>
                        <td>
                          <select name="s_status_item" id="s_status_item" style="width: 150px; height: 30px;" required="true" class="easyui-combobox" data-options="panelHeight:'auto'">
                            <option value="Active" selected="selected">Active</option>
                            <option value="Non Active">Non Active</option>
                          </select>                            
                        </td>
                    </tr>                                                                
                </table>
                <div id="dlg-buttons">
                <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-ok" 
                onclick="saveData()" style="width:90px">Save</a>
                <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg').dialog('close')" style="width:90px">Cancel</a>
                </div>
        </div>

        <div id="dlg-edit" class="easyui-dialog" style="width:510px;height:565px;padding:10px 20px; top: 25px;" closed="true" buttons="#dlg-edit-buttons">
                <table border="0">
                    <tr>
                        <td style="font-weight: bold;">Entry Date</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_entry_date_edit" id="s_entry_date_edit" class="easyui-datebox" data-options="formatter:myformatter,parser:myparser" required="true">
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
                        <td style="font-weight: bold;">Product Family</td>
                        <td>
                            <select style="width:175px;height: 25px;padding-left: 5px;" name="s_name_prodfam_edit" id="s_name_prodfam_edit" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_prodfam.php',method:'get',valueField:'name_prodfam',textField:'name_prodfam',panelHeight:'auto',  icons:[{
                                iconCls:'icon-clear',
                                handler: function(e){
                                $(e.data.target).datetimespinner('clear');
                                }
                            }]">"</select> 
                        </td>
                    </tr>                                                           
                    <tr>
                        <td style="font-weight: bold;">Item No</td>
                        <td>
                            <input style="width:200px; height: 30px; " name="s_item_no_edit" id="s_item_no_edit" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>   
                    <tr>
                        <td style="font-weight: bold;">Part Name</td>
                        <td>
                            <input style="width:200px; height: 30px; " name="s_item_partname_edit" id="s_item_partname_edit" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>                                       
                    <tr>
                        <td style="font-weight: bold;">Item Spesification</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_item_spesification_edit" id="s_item_spesification_edit" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">UOM Isue</td>
                        <td>
                            <select style="width:175px;height: 25px;padding-left: 5px;" name="s_uom_id_edit" id="s_uom_id_edit" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_uom.php',method:'get',valueField:'uom_id',textField:'uom_name',panelHeight:'auto',  icons:[{
                                iconCls:'icon-clear',
                                handler: function(e){
                                $(e.data.target).datetimespinner('clear');
                                }
                            }]">"</select> 
                        </td>
                    </tr>                                            
                    <tr>
                        <td style="font-weight: bold;">Weight Bruto</td>
                        <td>
                            <input style="width:75px; height: 30px; " name="s_weight_bruto_edit" id="s_weight_bruto_edit" type="text" class="easyui-numberbox" required="true">
                        </td>
                    </tr>                                            
                    <tr>
                        <td style="font-weight: bold;">Weight Netto</td>
                        <td>
                            <input style="width:75px; height: 30px; " name="s_weight_netto_edit" id="s_weight_netto_edit" type="text" class="easyui-numberbox" required="true">
                        </td>
                    </tr> 
                    <tr>
                        <td style="font-weight: bold;">MOQ</td>
                        <td>
                            <input style="width:75px; height: 30px; text-align: right;" name="s_moq_edit" id="s_moq_edit" type="text" class="easyui-numberbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">MPQ</td>
                        <td>
                            <input style="width:75px; height: 30px; text-align: right;" name="s_mpq_edit" id="s_mpq_edit" type="text" class="easyui-numberbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Leadtime</td>
                        <td>
                            <input style="width:75px; height: 30px; text-align: right;" name="s_leadtime_edit" id="s_leadtime_edit" type="text" class="easyui-numberbox" required="true">
                        </td>
                    </tr>   
                    <tr>
                        <td style="font-weight: bold;">Status</td>
                        <td>
                          <select name="s_status_item_edit" id="s_status_item_edit" style="width: 150px; height: 30px;" required="true" class="easyui-combobox" data-options="panelHeight:'auto'">
                            <option value="Active" selected="selected">Active</option>
                            <option value="Non Active">Non Active</option>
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
                                    <td><a href="javascript:void(0)" style="width: 200px; text-align: center;" class="easyui-linkbutton btnClass" onclick="Export_excel()" data-options="iconCls:'icon-excel'">Export Data TO Excell</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_insert == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Insert_data()" data-options="iconCls:'icon-generate'">Insert Master Item</a> 
                                    </td>
                                    <td rowspan="2"> <a href="javascript:void(0)" style="width: 200px; text-align: center; height: 60px;" 
                                        <?php
                                        if ( $mn_download == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="UploadForm()" data-options="iconCls:'icon-upload'">Upload Master Item</a> 
                                    </td>        
                                    <td rowspan="2"> <a href="javascript:void(0)" style="width: 200px; text-align: center; height: 60px;" 
                                        <?php
                                        if ( $mn_delete == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="DeleteAll()" data-options="iconCls:'icon-delete'">Delete All</a> 
                                    </td>                                       
                                </tr>   
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_edit == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>

                                        class="easyui-linkbutton btnClass" onclick="Edit_data()" data-options="iconCls:'icon-redo'">Edit Master Item</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_delete == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Delete_data()" data-options="iconCls:'icon-delete'">Delete Master Item</a> 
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
                        <td><a href="../forms/template/template_master_item.xlsx" id="" class="easyui-linkbutton" iconCls="icon-excel">Download Template</a></td>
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

            var success_item = 0;
            var failed_item = 0;
            var totalData = 0;
            var arrayDataItem = new Array();
            var jsonArrayItem;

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

            function UploadForm(){
                $('#wip_tab').html('Information Upload');
                $('#dlg-upload').dialog('open').dialog('setTitle', 'FORM UPLOAD MASTER ITEM');
            }

            function Upload_data(){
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
                            failed_item = 0;
                            success_item = 0;
                            var ajaxcekData = $.ajax({
                                url: "mst_item_cek.php",
                                type: 'POST',
                                dataType: 'json',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function (resultDataUpload) {
                                    if (resultDataUpload.total_data_item == 'error_format') {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Report', 'Format File Error', 'error');
                                    } else if (resultDataUpload.total_data_item == 0) {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Error', 'No Data Found', 'error');
                                    } else if (resultDataUpload.total_data_item > 0) {
                                        $('#dlg-scan').dialog('close');
                                        // $('#dlg-upload').dialog('close');
                                        var arrayUploadItem = resultDataUpload.data_item;
                                         arrayDataItem = new Array();
                                        loopUploadItem(arrayUploadItem, 0, 1);
                                    } else {
                                        $.messager.alert('Error', 'Format Excel Error!', 'error');
                                    }
                                }
                            });



                        }                       
                    }
                });

            }

        function loopUploadItem(dataUploadItem, indexUpload, totalDataMasukUpload)
            {
                var objectUpload = dataUploadItem[indexUpload];

                var datainputUpload = {
                    item_no: objectUpload.item_no,
                    item_spesification: objectUpload.item_spesification,
                    uom: objectUpload.uom,
                    prodfam: objectUpload.prodfam,
                    weight_bruto: objectUpload.weight_bruto,
                    weight_netto: objectUpload.weight_netto,
                    status: objectUpload.status,
                    item_partname: objectUpload.item_partname,
                    moq: objectUpload.moq,
                    mpq: objectUpload.mpq,
                    leadtime: objectUpload.leadtime,
                    act: 'upload_item'
                };
                var requestUpload = $.ajax({
                    url: 'mst_item_act.php',
                    type: 'POST',
                    data: datainputUpload,
                    dataType: 'json',
                    success: function (resdataUpload) {
                        var countProgresUpload = Math.round((totalDataMasukUpload / dataUploadItem.length) * 100);
                        var setProgressBarUpload = $('#s_loading_excel').progressbar('setValue', countProgresUpload);
                        var valueProgresUpload = $('#s_loading_excel').progressbar('getValue');

                        $('#dlg-try').dialog('close');
                        var objData = new Array();

                        if(resdataUpload.hasilsave.trim() == "sukses"){
                            success_item++;
                        }else{
                            failed_item++;

                            objData[0] = objectUpload.item_no;
                            objData[1] = resdataUpload.info;
                            arrayDataItem.push(objData);
                        }

                        $('#sukses_item').html(success_item);
                        $('#failed_item').html(failed_item);
                                                    
                        var report = '<br>\nItem No. : ' + objectUpload.item_no + '<br>\nStatus : ' + resdataUpload.info + '<br>\n-----------------------';
                        $('#wip_tab').append(report);

                        if (totalDataMasukUpload == dataUploadItem.length) {

                            jsonArrayItem = JSON.stringify(arrayDataItem);
                            $('#s_file').filebox('clear');
                            $('#dlg-try').dialog('close');
                            $.messager.alert('Sukses', 'Sukses');
                            $('#dg').datagrid('reload');                            

                        } else {

                            loopUploadItem(dataUploadItem, ++indexUpload, ++totalDataMasukUpload);
                        }
                    },
                    // ERROR HANDLE
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            loopUploadItem(dataUploadItem, indexUpload, totalDataMasukUpload);
                        }
                    }
                });
            }


            function Edit_data() {
                Clear_data();
                var rowData = $('#dg').datagrid('getSelected');
                var user_name = '<?php echo $user; ?>';
                if (rowData) {
                    $('#dlg-edit').dialog('open').dialog('setTitle', 'EDIT MASTER ITEM');
                    $('#s_name_prodfam_edit').textbox('setValue', $.trim(rowData.name_prodfam));
                    $('#s_item_spesification_edit').textbox('setValue', $.trim(rowData.item_spesification));
                    $('#s_entry_date_edit').textbox('setValue', $.trim(rowData.item_create_date));
                    $('#s_entry_user_edit').textbox('setValue', $.trim(user_name));
                    $('#s_effective_date_edit').textbox('setValue', $.trim(rowData.item_effective_date));
                    $('#s_item_no_edit').textbox('setValue', $.trim(rowData.item_no));
                    $('#s_status_item_edit').combobox('setValue',$.trim(rowData.item_status));
                    $('#s_uom_id_edit').combobox('setValue',$.trim(rowData.uom_name));
                    $('#s_weight_bruto_edit').numberbox('setValue', $.trim(rowData.item_weight_bruto));
                    $('#s_weight_netto_edit').numberbox('setValue', $.trim(rowData.item_weight_netto));
                    $('#s_item_partname_edit').textbox('setValue', $.trim(rowData.item_partname));
                    $('#s_moq_edit').numberbox('setValue', $.trim(rowData.moq));
                    $('#s_mpq_edit').numberbox('setValue', $.trim(rowData.mpq));
                    $('#s_leadtime_edit').numberbox('setValue', $.trim(rowData.leadtime));                                                            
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
                                    s_item_no: objectDelete.item_no
                                };
                                var requestDelete = $.ajax({
                                    url: 'mst_item_delete.php',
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

            function DeleteAll() {
                $.messager.confirm('Confirm?', 'Are you sure will Delete All?', function (r) {
                    if (r) {
                        $('#dlg-scan').dialog('open');
                            var datainputDelete = {
                                act: 'delete all'
                                };
                            var requestDelete = $.ajax({
                                url: 'mst_item_delete.php',
                                type: 'POST',
                                data: datainputDelete,
                                dataType: 'json',
                                async: true,
                                success: function (resdataDelete) {
                                    if (resdataDelete == 'sukses') {
                                        $('#dlg-try').dialog('close');
                                        $.messager.alert('Sukses', 'Sukses');
                                        $('#dg').datagrid('reload');
                                        $('#dlg-scan').dialog('close');
                                        // clearList();
                                    } else {
                                        //
                                    }

                                }
                            });
                    }
                });
            }

            function Export_excel(){
                var total = $('#dg').datagrid('getRows');
                if (total != '') {
                    $.messager.alert('Please Wait..', 'Export will be show in few minutes..');
                    link_excel = "mst_item_to_excell.php";
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
                }
            }

            function Insert_data() {
                $('#s_item_spesification').textbox('setValue',''); 
                $('#s_entry_user').textbox('setValue','<?php echo $user; ?>'); 
                $('#s_item_no').textbox('setValue','');
                $('#s_weight_bruto').numberbox('setValue','');
                $('#s_weight_netto').numberbox('setValue','');
                $('#s_item_partname').textbox('setValue',''); 
                $('#s_moq').numberbox('setValue',''); 
                $('#s_mpq').numberbox('setValue',''); 
                $('#s_leadtime').numberbox('setValue','');                
                $('#dlg').dialog('open').dialog('setTitle', 'INSERT MASTER ITEM');
            }

            function Clear_data() {
                $('#s_item_spesification').textbox('setValue',''); 
                $('#s_entry_user_edit').textbox('setValue','<?php echo $user; ?>'); 
                $('#s_item_no_edit').textbox('setValue','');
                $('#s_weight_bruto_edit').numberbox('setValue','');
                $('#s_weight_netto_edit').numberbox('setValue','');
                $('#s_item_partname_edit').textbox('setValue','');   
                $('#s_moq').numberbox('setValue',''); 
                $('#s_mpq').numberbox('setValue','');  
                $('#s_leadtime').numberbox('setValue','');                               
            }            

            function saveEdit() {
                // var s_code_prodfam = kode_prodfam;
                var s_name_prodfam = $('#s_name_prodfam_edit').textbox('getValue'); 
                var s_item_spesification = $('#s_item_spesification_edit').textbox('getValue');   
                var s_entry_date = $('#s_entry_date_edit').textbox('getValue');
                var s_entry_user = $('#s_entry_user_edit').textbox('getValue');
                var s_effective_date = $('#s_effective_date_edit').textbox('getValue');
                var s_item_no = $('#s_item_no_edit').textbox('getValue');
                var s_uom_id = $('#s_uom_id_edit').combobox('getValue');
                var s_weight_bruto = $('#s_weight_bruto_edit').numberbox('getValue');
                var s_weight_netto = $('#s_weight_netto_edit').numberbox('getValue');
                var s_status_item = $('#s_status_item_edit').combobox('getValue');
                var s_item_partname = $('#s_item_partname_edit').textbox('getValue');
                var s_moq = $('#s_moq_edit').numberbox('getValue');
                var s_mpq = $('#s_mpq_edit').numberbox('getValue');
                var s_leadtime = $('#s_leadtime_edit').numberbox('getValue');                                                
                var datainput = {
                    s_name_prodfam: s_name_prodfam,
                    s_item_no: s_item_no,
                    s_create_date: s_entry_date,
                    s_create_user: s_entry_user,
                    s_effective_date: s_effective_date,
                    s_item_spesification: s_item_spesification,
                    s_status_item: s_status_item,
                    s_weight_netto: s_weight_netto,
                    s_weight_bruto: s_weight_bruto,
                    s_uom_id: s_uom_id,
                    s_item_partname: s_item_partname,
                    s_moq: s_moq,
                    s_mpq: s_mpq,
                    s_leadtime: s_leadtime,
                    act:'edit'
                };                    
                if ( s_item_spesification != '' && s_entry_user != '' && s_entry_date != '' && s_effective_date != '' && s_item_no != '' && s_status_item != '' && s_weight_bruto != '' && s_weight_netto != '' && s_uom_id != '' && s_status_item != '' && s_item_partname != '' && ( s_moq != '' || s_moq != null) && ( s_mpq != '' || s_mpq != null )  && ( s_leadtime != '' || s_leadtime != null )) {
                    $.ajax({
                        url: 'mst_item_save.php',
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
                } else {
                    notifGagal('Error', 'Blank Input Data Process..', 'error');
                }
            }

            function saveData() {
                var s_name_prodfam = $('#s_name_prodfam').combobox('getValue');
                var s_item_spesification = $('#s_item_spesification').textbox('getValue');   
                var s_create_date = $('#s_entry_date').textbox('getValue');
                var s_create_user = $('#s_entry_user').textbox('getValue');
                var s_effective_date = $('#s_effective_date').textbox('getValue');
                var s_item_no = $('#s_item_no').textbox('getValue');
                var s_weight_bruto = $('#s_weight_bruto').numberbox('getValue');
                var s_weight_netto= $('#s_weight_netto').numberbox('getValue');
                var s_uom_id = $('#s_uom_id').combobox('getValue');
                var s_status_item  = $('#s_status_item').combobox('getValue');
                var s_item_partname  = $('#s_item_partname').textbox('getValue');
                var s_moq = $('#s_moq').numberbox('getValue');
                var s_mpq= $('#s_mpq').numberbox('getValue');  
                var s_leadtime= $('#s_leadtime').numberbox('getValue');  

                var datainput = {
                    s_name_prodfam: s_name_prodfam,
                    s_item_no: s_item_no,
                    s_create_date: s_create_date,
                    s_create_user: s_create_user,
                    s_effective_date: s_effective_date,
                    s_item_spesification: s_item_spesification,
                    s_weight_bruto: s_weight_bruto,
                    s_weight_netto: s_weight_netto,
                    s_status_item: s_status_item,
                    s_uom_id: s_uom_id,
                    s_item_partname: s_item_partname,
                    s_moq: s_moq,
                    s_mpq: s_mpq,
                    s_leadtime: s_leadtime,
                    act:'save'
                };            
                if ( s_item_spesification != '' && s_create_user != '' && s_create_date != '' && s_effective_date != '' && s_item_no != '' && s_name_prodfam != '' && s_uom_id != '' && s_status_item != '' && s_weight_bruto != '' && s_weight_netto != '' && s_item_partname != '' && ( s_moq != '' || s_moq != null) && ( s_mpq != '' || s_mpq != null )  && ( s_leadtime != '' || s_leadtime != null )) {
                    $.ajax({
                        url: 'mst_item_save.php',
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
                    notifGagal('Error', 'Blank Input Data Process..', 'error');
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
                    url: 'mst_item_get.php',
                    pagination: true,
                    rownumbers: true,
                    singleSelect: false,
                    selectOnCheck: true,
                    checkOnSelect: true,
                    toolbar: '#toolbar',
                    columns: [[
                        {field: 'ck', checkbox: true},
                        {field: 'item_no', halign: 'center', title: 'Item No', width: 200, sortable: true},
                        {field: 'item_partname', halign: 'center', title: 'Part Name', width: 200, sortable: true},
                        {field: 'item_spesification', halign: 'center', title: 'Item Spesification', width: 200, sortable: true},
                        {field: 'uom_name', halign: 'center', title: 'UOM', width: 80, sortable: true},
                        {field: 'item_weight_bruto', halign: 'center', title: 'Weight Bruto (Kg)', width: 110, sortable: true, align: 'right' },
                        {field: 'item_weight_netto', halign: 'center', title: 'Weight Netto (Kg)', width: 110, sortable: true, align: 'right'},
                        {field: 'item_create_date', halign: 'center', title: 'Create Date', width: 100, sortable: true},
                        {field: 'item_create_user', halign: 'center', title: 'Create User', width: 100, sortable: true},
                        {field: 'item_status', halign: 'center', title: 'Item Status', width: 100, sortable: true},
                        {field: 'item_effective_date', halign: 'center', title: 'effective', width: 100, sortable: true},
                        {field: 'name_prodfam', halign: 'center', title: 'Name Prodfam', width: 100, sortable: true},
                        {field: 'moq', halign: 'center', title: 'MOQ', width: 70, sortable: true,align: 'right'},
                        {field: 'mpq', halign: 'center', title: 'MPQ', width: 70, sortable: true,align: 'right'}, 
                        {field: 'leadtime', halign: 'center', title: 'Leadtime', width: 70, sortable: true,align: 'right'},                         

                    ]],
                    onLoadSuccess: function (data) {
                        totalData = data.total;
                        if (data) {
                            $.each(data.rows, function (index, item) {
                                if (item.checked) {
                                    $('#dg').datagrid('checkRow', index);
                                }
                            });
                        }
                    }
                }).datagrid('enableFilter').datagrid('hideColumn', 'item_create_date').datagrid('hideColumn', 'item_create_user').datagrid('hideColumn', 'item_status').datagrid('hideColumn', 'item_effective_date').datagrid('hideColumn', 'name_prodfam');
                $('#s_entry_date').datebox('setValue','<?= date('Y-m-d'); ?>');
                $('#s_effective_date').datebox('setValue','<?php echo $datenow; ?>');
                $('#s_trans_date_from').datebox('setValue','<?php echo $datenow; ?>');
                $('#s_trans_date_To').datebox('setValue','<?php echo $datenow; ?>');
                $('#dlg-scan').dialog('close');
                $('#dlg-try').dialog('close');
                $('#dlg-progres').dialog('close');
            });
        </script>
    </body>
</html>