<?php
session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$datenow = date('Y-m-d');
$file_name = 'mst_supplier.php'; 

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
        <div id="dlg" class="easyui-dialog" style="width:510px;height:375px;padding:10px 20px" closed="true" buttons="#dlg-buttons">
                <table border="0">
                    <tr>
                        <td style="font-weight: bold;">Supplier Id</td>
                        <td>
                            <input style="width:100px; height: 30px; border-radius:5px" name="s_supplier_id" 
                            id="s_supplier_id" onkeypress="cek_id(event)">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Supplier Name</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_supplier_name" 
                            id="s_supplier_name" type="text" class="easyui-textbox" 
                             >
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Address</td>
                        <td>
                            <input style="width:300px; height: 30px;" name="s_address" 
                            id="s_address" class="easyui-textbox"  >
                        </td>
                    </tr>  
                    <tr>
                        <td style="font-weight: bold;">Contact Person</td>
                        <td>
                            <input style="width:300px; height: 30px;" name="s_contact_person" 
                            id="s_contact_person" class="easyui-textbox"  >
                        </td>
                    </tr>                         
                    <tr>
                        <td style="font-weight: bold;">Phone</td>
                        <td>
                            <input style="width:150px; height: 30px; " name="s_phone" 
                            id="s_phone" type="text" class="easyui-textbox"  >
                        </td>
                    </tr>                    
                    <tr>
                        <td style="font-weight: bold;">Mobile</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_mobile" 
                            id="s_mobile" type="text" class="easyui-textbox"  >
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Email</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_email" 
                            id="s_email" type="text" class="easyui-textbox"  >
                        </td>
                    </tr>                                            
                    <tr>
                        <td style="font-weight: bold;">Website</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_website" 
                            id="s_website" type="text" class="easyui-textbox"  >
                        </td>
                    </tr>                                            
                </table>
                <div id="dlg-buttons">
                <a href="javascript:void(0)" class="easyui-linkbutton " iconCls="icon-ok" 
                onclick="saveData()" style="width:90px">Save</a>
                <a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg').dialog('close')" style="width:90px">Cancel</a>
            </div>
        </div>

        <div id="dlg-edit" class="easyui-dialog" style="width:510px;height:375px;padding:10px 20px" closed="true" buttons="#dlg-edit-buttons">
                <table border="0">
                    <tr>
                        <td style="font-weight: bold;">Supplier Id</td>
                        <td>
                            <input style="width:100px; height: 30px;" name="s_supplier_id_edit" 
                            id="s_supplier_id_edit" class="easyui-textbox"  disabled="true" >
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Supplier Name</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_supplier_name_edit" 
                            id="s_supplier_name_edit" type="text" class="easyui-textbox" 
                            >
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Address/td>
                        <td>
                            <input style="width:300px; height: 30px;" name="s_address_edit" 
                            id="s_address_edit" class="easyui-textbox" >
                        </td>
                    </tr>  
                    <tr>
                        <td style="font-weight: bold;">Contact Person</td>
                        <td>
                            <input style="width:300px; height: 30px;" name="s_contact_person_edit" 
                            id="s_contact_person_edit" class="easyui-textbox" >
                        </td>
                    </tr>                         
                    <tr>
                        <td style="font-weight: bold;">Phone</td>
                        <td>
                            <input style="width:150px; height: 30px; " name="s_phone_edit" 
                            id="s_phone_edit" type="text" class="easyui-textbox" >
                        </td>
                    </tr>                    
                    <tr>
                        <td style="font-weight: bold;">Mobile</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_mobile_edit" 
                            id="s_mobile_edit" type="text" class="easyui-textbox" >
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Email</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_email_edit" 
                            id="s_email_edit" type="text" class="easyui-textbox" >
                        </td>
                    </tr>                                            
                    <tr>
                        <td style="font-weight: bold;">Website</td>
                        <td>
                            <input style="width:300px; height: 30px; " name="s_website_edit" 
                            id="s_website_edit" type="text" class="easyui-textbox" >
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
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" class="easyui-linkbutton btnClass" onclick="Export_excel()" data-options="iconCls:'icon-excel'">Export Data TO Excell</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_insert == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Insert_data()" data-options="iconCls:'icon-generate'">Insert Master Supplier</a> 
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
                                        class="easyui-linkbutton btnClass" onclick="Edit_data()" data-options="iconCls:'icon-redo'">Edit Master Supplier</a> 
                                    </td>
                                    <td> <a href="javascript:void(0)" style="width: 200px; text-align: center;" 
                                        <?php
                                        if ( $mn_delete == '1')
                                        {?>enabled <?php
                                        } else {?>disabled <?php }
                                        ?>
                                        class="easyui-linkbutton btnClass" onclick="Delete_data()" data-options="iconCls:'icon-delete'">Delete Master Supplier</a> 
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
            var success_sup = 0;
            var failed_sup = 0;
            var arrayDataSup = new Array();
            var jsonArraySup;            

            // function gNumber() {
            //     $.ajax({
            //         url: "mst_supplier_get_code.php",
            //         dataType: 'json',
            //         success: function (gno) {
            //             $('#s_supplier_id').textbox('setValue', $.trim(gno.supplier_id));
            //         }
            //     });
            // }

            function enable_input(){
                $('#s_supplier_name').textbox('enable'); 
                $('#s_phone').textbox('enable'); 
                $('#s_address').textbox('enable');
                $('#s_contact_person').textbox('enable');
                $('#s_mobile').textbox('enable');
                $('#s_email').textbox('enable');
                $('#s_website').textbox('enable'); 
            }

            function disable_input(){
                $('#s_supplier_name').textbox('disable'); 
                $('#s_phone').textbox('disable'); 
                $('#s_address').textbox('disable');
                $('#s_contact_person').textbox('disable');
                $('#s_mobile').textbox('disable');
                $('#s_email').textbox('disable');
                $('#s_website').textbox('disable'); 
            }

            function cek_id(event) {
                if (event.keyCode == 13 || event.which == 13) {
                     var s_supplier_id = document.getElementById('s_supplier_id').value;
                     var datainput = {s_supplier_id: s_supplier_id}
                     if (s_supplier_id == "") {
                        messageNotif('Error', 'Harap Masukkan Id Supplier!');
                    } else {
                        var ajaxcekData = $.ajax({
                            type: 'POST',
                            url: "mst_supplier_get_code.php",
                            data: datainput,
                            dataType: 'json',
                            success: function (result) {
                                if (result.hasilcek == 'ada'){
                                    messageNotif('Data', 'Id Supplier sudah ada!');
                                    disable_input();
                                } else {
                                    enable_input();
                                } 
                            }
                        });    
                    } 
                }

            }

            function messageNotif(ttle, message) {
                $.messager.show({width: 250, height: 115, title: ttle, msg: '<div style="text-align:center;padding:1px;font-size:20px">' + message + '</div>', showType: 'fade', timeout: 2000, style: {right: '', top: '6', bottom: '6'}});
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
                $('#wip_tab').html('Information Upload');
                $('#dlg-upload').dialog('open').dialog('setTitle', 'FORM UPLOAD MASTER SUPPLIER');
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
                                url: "mst_supplier_cek.php",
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
                    supplier_id: objectUpload.supplier_id,
                    supplier_name: objectUpload.supplier_name,
                    address: objectUpload.address,
                    contact_person: objectUpload.contact_person,
                    phone: objectUpload.phone,
                    mobile: objectUpload.mobile,
                    email: objectUpload.email,
                    website: objectUpload.website,
                    act: 'upload_sup'
                };
                var requestUpload = $.ajax({
                    url: 'mst_supplier_act.php',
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

                            objData[0] = objectUpload.supplier_id;
                            objData[1] = resdataUpload.info;
                            arrayDataSup.push(objData);
                        }

                        $('#sukses_item').html(success_sup);
                        $('#failed_sup').html(failed_sup);
                                                    
                        var report = '<br>\nItem No. : ' + objectUpload.supplier_id + '<br>\nStatus : ' + resdataUpload.info + '<br>\n-----------------------';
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

            function Export_excel(){
                var total = $('#dg').datagrid('getRows');
                if (total != '') {
                    $.messager.alert('Please Wait..', 'Export will be show in few minutes..');
                    link_excel = "mst_supplier_to_excell.php";
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
                }
            }

            function Edit_data() {
                var rowData = $('#dg').datagrid('getSelected');
                var user_name = '<?php echo $user; ?>';
                if (rowData) {
                    $('#dlg-edit').dialog('open').dialog('setTitle', 'EDIT MASTER SUPPLIER');
                    $('#s_supplier_id_edit').textbox('setValue', $.trim(rowData.supplier_id));
                    $('#s_supplier_name_edit').textbox('setValue', $.trim(rowData.supplier_name));
                    $('#s_address_edit').textbox('setValue', $.trim(rowData.supplier_address));
                    $('#s_contact_person_edit').textbox('setValue', $.trim(rowData.supplier_contact_person));
                    $('#s_phone_edit').textbox('setValue', $.trim(rowData.supplier_phone));
                    $('#s_mobile_edit').textbox('setValue', $.trim(rowData.supplier_mobile));
                    $('#s_email_edit').textbox('setValue',$.trim(rowData.supplier_email));
                    $('#s_website_edit').textbox('setValue',$.trim(rowData.supplier_website));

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
                                    s_supplier_id: objectDelete.supplier_id
                                };
                                var requestDelete = $.ajax({
                                    url: 'mst_supplier_delete.php',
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
                // gNumber();
                $('#s_supplier_name').textbox('setValue',''); 
                var user_name = '<?php echo $user; ?>';
                $('#s_phone').textbox('setValue',''); 
                $('#s_address').textbox('setValue','');
                $('#s_contact_person').textbox('setValue','');
                $('#s_mobile').textbox('setValue','');
                $('#s_email').textbox('setValue','');
                $('#s_website').textbox('setValue','');                                
                $('#dlg').dialog('open').dialog('setTitle', 'INSERT MASTER SUPPLIER');
            }

            function saveEdit() {
                // var s_code_prodfam = kode_prodfam;
                var s_supplier_id = $('#s_supplier_id_edit').textbox('getValue'); 
                var s_supplier_name = $('#s_supplier_name_edit').textbox('getValue');   
                var s_address = $('#s_address_edit').textbox('getValue');
                var s_contact_person = $('#s_contact_person_edit').textbox('getValue');
                var s_phone = $('#s_phone_edit').textbox('getValue');
                var s_mobile = $('#s_mobile_edit').textbox('getValue');
                var s_email = $('#s_email_edit').textbox('getValue');
                var s_website = $('#s_website_edit').textbox('getValue');
                var datainput = {
                    s_supplier_id: s_supplier_id,
                    s_supplier_name: s_supplier_name,
                    s_address: s_address,
                    s_contact_person: s_contact_person,
                    s_phone: s_phone,
                    s_mobile: s_mobile,
                    s_email: s_email,
                    s_website: s_website
                };                    
                if ( s_supplier_id != '' && s_supplier_name != '' && s_address != '' && s_contact_person != '' && s_phone != '' && s_mobile != '' && s_email != '' && s_website != '') {
                    $.ajax({
                        url: 'mst_supplier_save.php',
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
                var s_supplier_id = document.getElementById('s_supplier_id').value;
                var s_supplier_name = $('#s_supplier_name').textbox('getValue');   
                var s_address = $('#s_address').textbox('getValue');
                var s_contact_person = $('#s_contact_person').textbox('getValue');
                var s_phone = $('#s_phone').textbox('getValue');
                var s_mobile = $('#s_mobile').textbox('getValue');
                var s_email = $('#s_email').textbox('getValue');
                var s_website = $('#s_website').textbox('getValue');
                var datainput = {
                    s_supplier_id: s_supplier_id,
                    s_supplier_name: s_supplier_name,
                    s_address: s_address,
                    s_contact_person: s_contact_person,
                    s_phone: s_phone,
                    s_mobile: s_mobile,
                    s_email: s_email,
                    s_website: s_website
                };                    
                if ( s_supplier_id != '' && s_supplier_name != '' && s_address != '' && s_contact_person != '' && s_phone != '' && s_mobile != '' && s_email != '' && s_website != '') {
                    $.ajax({
                        url: 'mst_supplier_save.php',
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
                disable_input();
                $('#dg').datagrid({
                    url: 'mst_supplier_get.php',
                    pagination: true,
                    rownumbers: true,
                    singleSelect: false,
                    selectOnCheck: true,
                    checkOnSelect: true,
                    toolbar: '#toolbar',
                    columns: [[
                        {field: 'ck', checkbox: true},
                        {field: 'supplier_id', halign: 'center', title: 'Supplier Id', width: 75, sortable: true},
                        {field: 'supplier_name', halign: 'center', title: 'Supplier Name', width: 275, sortable: true},
                        {field: 'supplier_address', halign: 'center', title: 'Address', width: 250, sortable: true},
                        {field: 'supplier_contact_person', halign: 'center', title: 'Contact Person', width: 100, sortable: true, align: 'right' },
                        {field: 'supplier_phone', halign: 'center', title: 'Phone', width: 100, sortable: true, align: 'right'},
                        {field: 'supplier_mobile', halign: 'center', title: 'Mobile', width: 100, sortable: true},
                        {field: 'supplier_email', halign: 'center', title: 'Email', width: 100, sortable: true},
                        {field: 'supplier_website', halign: 'center', title: 'Website', width: 100, sortable: true}                         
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