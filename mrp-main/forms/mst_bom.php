<?php
session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$datenow = date('Y-m-d');

$file_name = 'mst_bom.php'; 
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
        <div id="dlg" class="easyui-dialog" style="width:auto;height:auto;padding:10px 20px" closed="true" buttons="#dlg-buttons">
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
                        <td style="font-weight: bold;">Item No</td>
                        <td>
                            <select style="width:175px;height: 25px;padding-left: 5px;" name="s_item_no" id="s_item_no" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_item.php',method:'get',valueField:'item_partname',textField:'item_no',panelHeight:'150px;',  icons:[{
                                    iconCls:'icon-clear',
                                    handler: function(e){
                                    $(e.data.target).datetimespinner('clear');
                                    }
                                    }],onSelect: function(rec){
                                    temp_item_partname = rec.item_partname;
                                    $('#s_part_name').textbox('setValue', 
                                    temp_item_partname);
                                    $('#s_part_specification').textbox('setValue', 
                                    temp_item_partname);
                                    }">"</select> 
                        </td>
                    </tr>         
                    <tr>
                        <td style="font-weight: bold;">Part Name</td>
                        <td>
                            <input style="width:175px; height: 30px; " name="s_part_name" id="s_part_name" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>     
                    <tr>
                        <td style="font-weight: bold;">Part Specification</td>
                        <td>
                            <input style="width:175px; height: 30px; " name="s_part_specification"
                            id="s_part_specification" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>    
                    <tr>
                        <td style="font-weight: bold;">Line No</td>
                        <td>
                            <input style="width:175px; height: 30px; " 
                            name="s_line_no" id="s_line_no" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Customer</td>
                        <td>
                            <select style="width:300px;height: 25px;padding-left: 5px;" name="s_customer_id" id="s_customer_id" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_customer.php',method:'get',valueField:'customer_id',textField:'customer_name',panelHeight:'150',  icons:[{
                                    iconCls:'icon-clear',
                                    handler: function(e){
                                    $(e.data.target).datetimespinner('clear');
                                    }
                                    }]">"</select> 
                        </td>
                    </tr>                    
                                         
                    <tr>
                        <td style="font-weight: bold;">Component No</td>
                        <td>
                            <select style="width:175px;height: 25px;padding-left: 5px;" name="s_component_no" id="s_component_no" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_item.php',method:'get',valueField:'item_partname',textField:'item_no',panelHeight:'150px;',  icons:[{
                                    iconCls:'icon-clear',
                                    handler: function(e){
                                    $(e.data.target).datetimespinner('clear');
                                    }
                                    }],onSelect: function(rec){
                                    temp_item_partname = rec.item_partname;
                                    $('#s_item_name').textbox('setValue', 
                                    temp_item_partname);
                                    $('#s_item_specification').textbox('setValue', 
                                    temp_item_partname);                                    
                                    }">"</select> 
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Item Name</td>
                        <td>
                            <input style="width:175px; height: 30px; text-align: 
                            right;" name="s_item_name" id="s_item_name" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Item Specification</td>
                        <td>
                            <input style="width:175px; height: 30px; " name="s_item_specification"
                            id="s_item_specification" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>                      
                    <tr>
                        <td style="font-weight: bold;">QPA</td>
                        <td>
                            <input style="width:175px; height: 30px; text-align: right;" 
                            name="s_qpa" id="s_qpa" type="text" class="easyui-textbox" required="true">                      
                        </td>
                    </tr>                                                                
                    <tr>
                        <td style="font-weight: bold;">Uom Isue</td>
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
                        <td style="font-weight: bold;">Operation No</td>
                        <td>
                            <select style="width:175px;height: 25px;padding-left: 5px;" name="s_routing_id" id="s_routing_id" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_routing.php',method:'get',valueField:'routing_id',textField:'routing_name',panelHeight:'auto',  icons:[{
                                iconCls:'icon-clear',
                                handler: function(e){
                                $(e.data.target).datetimespinner('clear');
                                }
                            }]">"</select>                                
                        </td>
                    </tr>   
                </table>
                <div id="dlg-buttons">
                <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-ok" 
                onclick="saveData()" style="width:90px">Save</a>
                <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg').dialog('close')" style="width:90px">Cancel</a>
            </div>
        </div>

        <div id="dlg-edit" class="easyui-dialog" style="width:auto;height:auto;padding:10px 20px" closed="true" buttons="#dlg-edit-buttons">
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
                        <td style="font-weight: bold;">Item No</td>
                        <td>
                            <select style="width:175px;height: 25px;padding-left: 5px;" name="s_item_no_edit" id="s_item_no_edit" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_item.php',method:'get',valueField:'item_partname',textField:'item_no',panelHeight:'150px;',  icons:[{
                                    iconCls:'icon-clear',
                                    handler: function(e){
                                    $(e.data.target).datetimespinner('clear');
                                    }
                                    }],onSelect: function(rec){
                                    temp_item_partname = rec.item_partname;
                                    $('#s_part_name_edit').textbox('getValue', temp_item_partname);
                                    $('#s_part_specification_edit').textbox('getValue', temp_item_partname);                                    
                                    }">"</select> 
                        </td>
                    </tr>  
                    <tr>
                        <td style="font-weight: bold;">Part Name</td>
                        <td>
                            <input style="width:175px; height: 30px; " name="s_part_name_edit" id="s_part_name_edit" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>     
                    <tr>
                        <td style="font-weight: bold;">Part Specification</td>
                        <td>
                            <input style="width:175px; height: 30px; " 
                            name="s_part_specification_edit"
                            id="s_part_specification_edit" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>                                                           
                    <tr>
                        <td style="font-weight: bold;">Customer</td>
                        <td>
                            <select style="width:300px;height: 25px;padding-left: 5px;" name="s_customer_id_edit" id="s_customer_id_edit" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_customer.php',method:'get',valueField:'customer_id',textField:'customer_name',panelHeight:'150',  icons:[{
                                    iconCls:'icon-clear',
                                    handler: function(e){
                                    $(e.data.target).datetimespinner('clear');
                                    }
                                    }]">"</select> 
                        </td>
                    </tr>                    
                    <tr>
                        <td style="font-weight: bold;">Line No</td>
                        <td>
                            <input style="width:175px; height: 30px; " 
                            name="s_line_no_edit" id="s_line_no_edit" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>                          
                    <tr>
                        <td style="font-weight: bold;">Component No</td>
                        <td>
                            <select style="width:175px;height: 25px;padding-left: 5px;" name="s_component_no_edit" id="s_component_no_edit" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_item.php',method:'get',valueField:'item_partname',textField:'item_no',panelHeight:'150px;',  icons:[{
                                    iconCls:'icon-clear',
                                    handler: function(e){
                                    $(e.data.target).datetimespinner('clear');
                                    }
                                    }],onSelect: function(rec){
                                    temp_item_partname = rec.item_partname;
                                    $('#s_item_name_edit').textbox('getValue', temp_item_partname);
                                    $('#s_item_specification_edit').textbox('getValue', temp_item_partname);                                    
                                    }">"</select> 
                        </td>                        
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Item Name</td>
                        <td>
                            <input style="width:175px; height: 30px; text-align: 
                            right;" name="s_item_name_edit" id="s_item_name_edit" type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Item Specification</td>
                        <td>
                            <input style="width:175px; height: 30px; " name="s_item_specification_edit" id="s_item_specification_edit" 
                            type="text" class="easyui-textbox" required="true">
                        </td>
                    </tr>                     
                    <tr>
                        <td style="font-weight: bold;">QPA</td>
                        <td>
                            <input style="width:175px; height: 30px; text-align: right;" 
                            name="s_qpa_edit" id="s_qpa_edit" type="text" class="easyui-textbox" required="true">                      
                        </td>
                    </tr>                                                                
                    <tr>
                        <td style="font-weight: bold;">Uom Isue</td>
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
                        <td style="font-weight: bold;">Operation No</td>
                        <td>
                            <select style="width:175px;height: 25px;padding-left: 5px;" name="s_routing_id_edit" id="s_routing_id_edit" required="true" class="easyui-combobox" data-options=" url:'json/json_mst_r_routing.php',method:'get',valueField:'routing_id',textField:'routing_name',panelHeight:'auto',  icons:[{
                                iconCls:'icon-clear',
                                handler: function(e){
                                $(e.data.target).datetimespinner('clear');
                                }
                            }]">"</select> 

                        </td>
                    </tr>                                                                
                </table>
                <div id="dlg-edit-buttons">
                <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-ok" 
                onclick="saveEdit()" style="width:90px">Save</a>
                <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg-edit').dialog('close')" style="width:90px">Cancel</a>
            </div>
        </div>

        <table id="dg" title="Bill Of Material" style="width:auto;height:475px;"></table>
        <div id="toolbar">
            <table border="0" width="100%">
                <tr>
                    <td style="width:20%;">
                        <fieldset style="height:80px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend>Action</legend>
                            <table border="0" align="left">
                                <tr>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" class="easyui-linkbutton btnClass" onclick="Export_excel()"  data-options="iconCls:'icon-excel'" hidden="true">Export Data TO Excell</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_insert == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Insert_data()"  data-options="iconCls:'icon-generate'">Insert Bill Of Material</a> 
                                    </td>
                                    <td rowspan="2"> <a href="javascript:void(0)" style="width: 200px; text-align: center; height: 60px;" 

                                        <?php
                                        if ( $mn_download == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="UploadForm()" data-options="iconCls:'icon-upload'">Upload Master Bill of Material</a> 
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
                                        class="easyui-linkbutton btnClass" onclick="Edit_data()"  data-options="iconCls:'icon-redo'">Edit Bill Of Material</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_delete == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Delete_data()"  data-options="iconCls:'icon-delete'">Delete Bill Of Material</a> 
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
                        <td><a href="../forms/template/template_master_bom.xlsx" id="" class="easyui-linkbutton" iconCls="icon-excel">Download Template</a></td>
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
            var success_bom = 0;
            var failed_bom = 0;
            var arrayDataBom = new Array();
            var jsonArrayBom;
            var temp_item_partname = '';
            var totalData = 0;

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
                $('#dlg-upload').dialog('open').dialog('setTitle', 'FORM UPLOAD MASTER BILL of MATERIAL');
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
                            failed_bom = 0;
                            success_bom = 0;
                            var ajaxcekData = $.ajax({
                                url: "mst_bom_cek.php",
                                type: 'POST',
                                dataType: 'json',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function (resultDataUpload) {
                                    // console.log(resultDataUpload);
                                    if (resultDataUpload.total_data_bom == 'error_format') {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Report', 'Format File Error', 'error');
                                    } else if (resultDataUpload.total_data_bom == 0) {
                                        $('#dlg-scan').dialog('close');
                                        $.messager.alert('Error', 'No Data Found', 'error');
                                    } else if (resultDataUpload.total_data_bom > 0) {
                                        $('#dlg-scan').dialog('close');
                                        // $('#dlg-upload').dialog('close');
                                        var arrayUploadBom = resultDataUpload.data_bom;
                                         arrayDataBom = new Array();
                                        loopUploadBom(arrayUploadBom, 0, 1);
                                    } else {
                                        $.messager.alert('Error', 'Format Excel Error!', 'error');
                                    }
                                }
                            });



                        }                       
                    }
                });

            } 

            function loopUploadBom(dataUploadBom, indexUpload, totalDataMasukUpload)
            {
                var BATCH_SIZE = 200;
                var chunk = dataUploadBom.slice(indexUpload, indexUpload + BATCH_SIZE);
                var processedCount = indexUpload + chunk.length;

                $.ajax({
                    url: 'mst_bom_act.php',
                    type: 'POST',
                    data: { act: 'upload_batch', rows: JSON.stringify(chunk) },
                    dataType: 'json',
                    success: function (resdataUpload) {
                        var countProgresUpload = Math.round((processedCount / dataUploadBom.length) * 100);
                        $('#s_loading_excel').progressbar('setValue', countProgresUpload);
                        $('#dlg-try').dialog('close');

                        var reportHtml = '';
                        var results = resdataUpload.results || [];
                        for (var i = 0; i < results.length; i++) {
                            var r = results[i];
                            if ((r.hasilsave || '').trim() == "sukses") {
                                success_bom++;
                            } else {
                                failed_bom++;
                                arrayDataBom.push([r.item, r.info]);
                                reportHtml += '<br>\nItem No. : ' + r.item + '<br>\nStatus : ' + r.info + '<br>\n-----------------------';
                            }
                        }

                        $('#sukses_bom').html(success_bom);
                        $('#failed_bom').html(failed_bom);
                        if (reportHtml !== '') {
                            $('#wip_tab').append(reportHtml);
                        }

                        if (processedCount >= dataUploadBom.length) {
                            jsonArrayBom = JSON.stringify(arrayDataBom);
                            $('#s_file').filebox('clear');
                            $('#dlg-try').dialog('close');
                            $.messager.alert('Sukses', 'Sukses');
                            $('#dg').datagrid('reload');
                        } else {
                            loopUploadBom(dataUploadBom, processedCount, processedCount + 1);
                        }
                    },
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            loopUploadBom(dataUploadBom, indexUpload, totalDataMasukUpload);
                        }
                    }
                });
            }

            function Export_excel(){
                var total = $('#dg').datagrid('getRows');
                if (total != '') {
                    $.messager.alert('Please Wait..', 'Export will be show in few minutes..');
                    link_excel = "mst_bom_to_excell.php";
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
                }
            }

            function Edit_data() {
                var rowData = $('#dg').datagrid('getSelected');
                var user_name = '<?php echo $user; ?>';
                if (rowData) {
                    kode_prodfam = rowData.code_prodfam;
                    $('#dlg-edit').dialog('open').dialog('setTitle', 'EDIT BILL OF MATERIAL');
                    $('#s_part_specification_edit').textbox('setValue', $.trim(rowData.bom_spesification));
                    $('#s_entry_date_edit').datebox('setValue', $.trim(rowData.bom_create_date));
                    $('#s_entry_user_edit').textbox('setValue', $.trim(user_name));
                    $('#s_effective_date_edit').datebox('setValue', $.trim(rowData.bom_effective_date));
                    $('#s_item_no_edit').textbox('setValue', $.trim(rowData.bom_item_no));
                    $('#s_component_no_edit').textbox('setValue',$.trim(rowData.bom_component_no));
                    $('#s_uom_id_edit').combobox('setValue', $.trim(rowData.bom_uom));
                    $('#s_qpa_edit').textbox('setValue', $.trim(rowData.bom_qpa));
                    $('#s_line_no_edit').textbox('setValue', $.trim(rowData.bom_line_no));
                    $('#s_customer_id_edit').textbox('setValue', $.trim(rowData.customer_name));
                    $('#s_routing_id_edit').combobox('setValue', $.trim(rowData.bom_routing_id));
                    $('#s_part_name_edit').textbox('setValue', $.trim(rowData.bom_part_name));
                    $('#s_item_name_edit').textbox('setValue', $.trim(rowData.bom_item_name));
                    $('#s_item_specification_edit').textbox('setValue', $.trim(rowData.bom_item_spesification));                    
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
                                    s_customer_id: objectDelete.bom_customer_id,
                                    s_item_no: objectDelete.bom_item_no,
                                    s_component_no: objectDelete.bom_component_no
                                };
                                var requestDelete = $.ajax({
                                    url: 'mst_bom_delete.php',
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
                                url: 'mst_bom_delete.php',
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

            function Insert_data() {
                $('#s_entry_user').textbox('setValue','<?php echo $user; ?>'); 
                $('#s_item_no').combobox('setValue','');
                $('#s_customer_id').combobox('setValue','');
                $('#s_part_specification').textbox('setValue','');
                $('#s_routing_id').combobox('setValue','');   
                $('#s_component_no').textbox('setValue',''); 
                $('#s_qpa').textbox('setValue','');    
                $('#s_uom_id').combobox('setValue','');  
                $('#s_line_no').textbox('setValue','');
                $('#s_part_name').textbox('setValue','');
                $('#s_item_name').textbox('setValue','');
                $('#s_item_specification').textbox('setValue','');
                $('#dlg').dialog('open').dialog('setTitle', 'INSERT BILL OF MATERIAL');
            }

            function saveEdit() {
                // var s_code_prodfam = kode_prodfam;
                var s_item_no = $('#s_item_no_edit').combobox('getText');   
                var s_create_date = $('#s_entry_date_edit').datebox('getValue');
                var s_create_user = $('#s_entry_user_edit').textbox('getValue');
                var s_effective_date = $('#s_effective_date_edit').datebox('getValue');
                var s_customer_id = $('#s_customer_id_edit').combobox('getValue');
                var s_part_specification= $('#s_part_specification_edit').textbox('getValue');
                var s_routing_id = $('#s_routing_id_edit').combobox('getText');
                var s_component_no  =  $('#s_component_no_edit').textbox('getText');
                var s_qpa = $('#s_qpa_edit').textbox('getValue');
                var s_uom_id = $('#s_uom_id_edit').combobox('getText');
                var s_line_no= $('#s_line_no_edit').textbox('getValue');
                var s_part_name= $('#s_part_name_edit').textbox('getValue'); 
                var s_item_name= $('#s_item_name_edit').textbox('getValue'); 
                var s_item_specification= $('#s_item_specification_edit').textbox('getValue'); 
                var datainput = {
                    s_item_no: s_item_no,
                    s_create_date: s_create_date,
                    s_create_user: s_create_user,
                    s_effective_date: s_effective_date,
                    s_customer_id: s_customer_id,
                    s_part_specification: s_part_specification,
                    s_component_no: s_component_no,
                    s_qpa: s_qpa,
                    s_uom_id: s_uom_id,
                    s_line_no: s_line_no,
                    s_routing_id: s_routing_id,
                    s_part_name: s_part_name,
                    s_item_name: s_item_name,
                    s_item_specification: s_item_specification
                };                    
                if ( s_create_user != '' && s_item_no != '' && s_create_date != '' && s_effective_date != '' && s_customer_id != '' && s_part_specification != '' && s_component_no != '' && s_qpa != ''  && s_uom_id != '' && s_line_no != '' && s_routing_id != '' && s_part_name != '' && s_item_name != '' 
                    && s_item_specification != '' ) {
                    $.ajax({
                        url: 'mst_bom_save.php',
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
                var s_item_no = $('#s_item_no').combobox('getText');   
                var s_create_date = $('#s_entry_date').datebox('getValue');
                var s_create_user = $('#s_entry_user').textbox('getValue');
                var s_effective_date = $('#s_effective_date').datebox('getValue');
                var s_customer_id = $('#s_customer_id').combobox('getValue');
                var s_part_specification= $('#s_part_specification').textbox('getValue');
                var s_routing_id = $('#s_routing_id').combobox('getText');
                var s_component_no  =  $('#s_component_no').textbox('getText');
                var s_qpa = $('#s_qpa').textbox('getValue');
                var s_uom_id = $('#s_uom_id').combobox('getText');
                var s_line_no= $('#s_line_no').textbox('getValue');
                var s_part_name= $('#s_part_name').textbox('getValue');  
                var s_item_name= $('#s_item_name').textbox('getValue');
                var s_item_specification= $('#s_item_specification').textbox('getValue');                              
                var datainput = {
                    s_item_no: s_item_no,
                    s_create_date: s_create_date,
                    s_create_user: s_create_user,
                    s_effective_date: s_effective_date,
                    s_customer_id: s_customer_id,
                    s_part_specification: s_part_specification,
                    s_component_no: s_component_no,
                    s_qpa: s_qpa,
                    s_uom_id: s_uom_id,
                    s_line_no: s_line_no,
                    s_routing_id: s_routing_id,
                    s_part_name: s_part_name,
                    s_item_name: s_item_name,
                    s_item_specification: s_item_specification
                };                    
                if ( s_create_user != '' && s_item_no != '' && s_create_date != '' && s_effective_date != '' && s_customer_id != '' && s_part_specification != '' && s_component_no != '' && s_qpa != ''  && s_uom_id != '' && s_line_no != '' && s_routing_id != '' && s_part_name != '' && s_item_name != ''
                    && s_item_specification != '') {
                    $.ajax({
                        url: 'mst_bom_save.php',
                        type: 'POST',
                        data: datainput,
                        dataType: 'json',      
                        success: function (result) {
                            if (result.info == "sukses") {
                                $('#dlg').dialog('close');                                    
                                notifSukses('Success', 'Success..');
                                $('#dg').datagrid('reload');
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
                    url: 'mst_bom_get.php',
                    pagination: true,
                    rownumbers: true,
                    singleSelect: false,
                    selectOnCheck: true,
                    checkOnSelect: true,
                    toolbar: '#toolbar',
                    columns: [[
                        {field: 'ck', checkbox: true},
                        {field: 'bom_customer_id', halign: 'center', title: 'Customer Id', width: 100, sortable: true},
                        {field: 'customer_name', halign: 'center', title: 'Customer', width: 200, sortable: true},
                        {field: 'bom_item_no', halign: 'center', title: 'Master Item No', width: 100, sortable: true},
                        {field: 'bom_part_name', halign: 'center', title: 'Part Name', width: 150, sortable: true},                        
                        {field: 'bom_spesification', halign: 'center', title: 'Part Spesification', width: 150, sortable: true, align:'left'},
                        {field: 'bom_line_no', halign: 'center', title: 'Line No', width: 100, sortable: true},
                        {field: 'bom_component_no', halign: 'center', title: 'Component No', width: 100, sortable: true, align:'left'},
                        {field: 'bom_item_spesification', halign: 'center', title: 'Spesification', width: 100, sortable: true, align:'left'},
                        {field: 'bom_item_name', halign: 'center', title: 'Item Name', width: 100, sortable: true, align:'left'},
                        {field: 'bom_qpa', halign: 'center', title: 'QPA', width: 60, sortable: true, align: 'right'},
                        {field: 'bom_uom', halign: 'center', title: 'UOM Isue', width: 70, sortable: true},
                        {field: 'bom_routing_id', halign: 'center', title: 'Operation No', width: 80, sortable: true, align:'center'},                         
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
                }).datagrid('enableFilter');
                // .datagrid('hideColumn', 'bom_create_date').datagrid('hideColumn', 'bom_create_user').datagrid('hideColumn', 'bom_effective_date');
                $('#s_entry_date').datebox('setValue','<?= date('Y-m-d'); ?>');
                $('#s_effective_date').datebox('setValue','<?php echo $datenow; ?>');
                $('#s_trans_date_from').datebox('setValue','<?php echo $datenow; ?>');
                $('#s_trans_date_To').datebox('setValue','<?php echo $datenow; ?>');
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