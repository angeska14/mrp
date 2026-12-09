<?php

set_time_limit(0);
ini_set("memory_limit", -1);
session_start();
include("../connect/koneksi.php");
// $user = $_SESSION['logged_in'];
$datenow = date('Y-m-d');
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
        <div id="dlg-scan" class="easyui-dialog" title="Processing" style="width:150px;height:90px;padding:10px">
            <div id="loading"><center><img src="../themes/default/images/loading.gif"/><br><span class="popupStart">Please Wait</span></center>
            </div>
        </div>
        <div id="dlg-try" class="easyui-dialog" title="Connection lost.." style="width:300px;height:100px;padding:10px">
            <div id="loading-reconnect"><center><img src="../themes/default/images/loading.gif"/><br>Connecting to server..</center>
            </div>
        </div>
        <div id="dlg-progres" class="easyui-dialog" title="Processing" style="width:300px;height:100px;padding:10px">
            <div id="progressbar" class="easyui-progressbar" style="width:270px;" data-options="value:0"></div>
        </div>
        <table id="dgg" title="Generate MRP" style="width:auto;" url="" toolbar="#toolbar"></table>
        <div  id="toolbar">
            <fieldset style="height: 590px;">
                <table border="0" width="100%">
                    <tr>
                        <td style="width:50%;">
                            <fieldset style="height:80px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend style="color: blue; font-weight: bold;">Generate MRP</legend>
                                <table border="0" align="left">
                                    <tr>
                                        <td style="width: 150px;">MRP Periode</td>
                                        <td><select style="width:150px; height: 30px;" name="s_month" id="s_month" class="easyui-combobox"></select>
                                        </td>
                                        <td><input style="width:50px; height: 30px; background-color: red;" name="s_year" 
                                            id="s_year" type="text" class="easyui-numberbox">
                                        </td>                                        
                                        <td rowspan="2">
                                             <a href="javascript:void(0)" id="s_clear" class="easyui-linkbutton" onclick="btnGenerate()" style="width: 150px; height:65px;">Generate MRP</a>
                                        </td>
                                    </tr>   
                                    <tr>
                                        <td>MRP Revised</td>
                                        <td colspan="2"> <input style="width:75px; height: 30px;" 
                                            name="s_revised" id="s_revised" type="text" class="easyui-combobox" data-options= "panelHeight:'auto'" >
                                        </td>
                                    </tr>               
                                </table>
                            </fieldset>
                        </td>
                        <td style="width:50%;">
                            <fieldset style="height:80px; margin-bottom:4px; border-radius:8px;
                            border:1px solid #d0d0d0;"><legend style="color: blue; font-weight: bold;">MRP Parameters Period :&nbsp;<span id="s_mrp_periode" style="font-weight: bold;color: blue;">0</span></legend>
                                <table border="0" align="left">
                                    <tr>
                                        <td>
                                            <input id="ck_forecast_customer" type="checkbox" 
                                            name="ck_forecast_customer" value="true">
                                            Forecast Customer
                                        </td>
                                        <td>
                                            <input id="ck_stock_rm" type="checkbox" 
                                            name="ck_stock_rm" value="true">
                                            <label for="ck_stock_rm" class="textbox-label">Data Stock RM </label>
                                        </td>                                        
                                    </tr>   
                                    <tr>
                                        <td>
                                            <input id="ck_work_order" type="checkbox" name="ck_work_order" value="true">
                                            <label for="ck_work_order" class="textbox-label">Work Order</label>
                                        </td>
                                        <td>
                                            <input id="ck_unconverted_pr" type="checkbox" 
                                            name="ck_unconverted_pr" value="true">
                                            <label for="ck_unconverted_pr" class="textbox-label">Data Unconverted PR </label>
                                        </td>                                    
                                    </tr>
                                    <tr>
                                        <td>
                                            <input id="ck_outtanding_po" type="checkbox" 
                                            name="ck_outtanding_po" value="true">
                                            <label for="ck_outtanding_po" class="textbox-label">Outstanding PO</label>
                                        </td>
                                        <td>
                                            <input id="ck_transfer_wo" type="checkbox" 
                                            name="ck_transfer_wo" value="true">
                                            <label for="ck_transfer_wo" class="textbox-label">Untransfer Work Order</label>
                                        </td>              
                                        <td>
                                            <input id="ck_issued_component" type="checkbox" 
                                            name="ck_issued_component" value="true">
                                            <label for="ck_issued_component" class="textbox-label">Issued Component</label>
                                        </td>
                                    </tr>
                                </table>
                            </fieldset>
                        </td>                    
                    </tr>
                </table>
                <table border="0" width="100%">
                    <tr>
                        <td style="width:50%;">
                            <fieldset style="height:70px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend style="color: blue; font-weight: bold;">Generate MRP Status : </legend>
                                <table border="0" align="left">
                                    <tr>
                                        <td style="width: 150px;"><span 
                                        id = "s_judul_breakdown" style="color: blue;">Breakdown BOM</span></td>
                                        <td><div id="s_progres_bom" class="easyui-progressbar" style="width:500px;height: 20px;background-color: #BFFFFF;"></div>
                                        </td>
                                        <td>Total Item Process :</td>
                                        <td><span id="s_start_breakdown">0</span></td>
                                        <td><span>of</span></td>
                                        <td><span id="s_ttl_breakdown">0</span></td>
                                        <td></td>
                                        <td style="color: blue;">Success :</td>
                                        <td><span id="s_ttl_breakdown_success">0</span></td>
                                        <td><span>Failed</span></td>
                                        <td><span id="s_ttl_breakdown_failed">0</span></td>
                                    </tr>   
                                    <tr>
                                        <td>Claculating MRP</td>
                                        <td><div id="s_progres_calculating" class="easyui-progressbar" style="width:500px;height: 20px;background-color: #BFFFFF;"></div>
                                        </td>
                                        <td>Total Item Process :</td>
                                        <td><span id="s_start_calculating">0</span></td>
                                        <td><span>of</span></td>
                                        <td><span id="s_ttl_calculating">0</span></td>
                                        <td></td>
                                        <td style="color: blue;">Success :</td>
                                        <td><span id="s_ttl_calculating_success">0</span></td>
                                        <td><span>Failed</span></td>
                                        <td><span id="s_ttl_calculating_failed">0</span></td>                                        
                                    </tr>
                                </table>
                            </fieldset>
                        </td>
                    </tr>
                </table>     
                <fieldset style="height:380px; margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend style="color: blue; font-weight: bold;">MRP Result</legend>
                    <div style="bottom: 5xp;">
                        <a href="javascript:void(0)" id="s_clear" class="easyui-linkbutton" onclick="btnView()" style="width: 150px; height:30px;">View Data</a><br><br>
                    </div>
                   <table id="dg_1" style="width:100%; height: 320px;">
                      <thead>
                         <tr>
                            <th rowspan="2" data-options="field:'periode',halign:'center'">Periode</th>
                            <th rowspan="2" data-options="field:'revision',halign:'center',align:'right'">Revision</th>
                            <th rowspan="2" data-options="field:'component_no',halign:'center'">Component No</th>
                            <th rowspan="2" data-options="field:'name_prodfam',halign:'center'">Prod Fam</th>                            
                            <th rowspan="2" data-options="field:'spesification',halign:'center'">Spesifictaion</th>
                            <th rowspan="2" data-options="field:'moq',halign:'center',align:'right'">MOQ</th>
                            <th rowspan="2" data-options="field:'mpq',halign:'center',align:'right'">MPQ</th>
                            <th rowspan="2" data-options="field:'leadtime',halign:'center',align:'right'">Leadtime</th>
                            <th colspan="3">ISSUED</th>
                            <th rowspan="2" data-options="field:'unconverted_pr',halign:'center',align:'right'">Unconverted PR</th>
                            <th rowspan="2" data-options="field:'os_po', halign:'center', align:'right'">OS Supplier</th>
                            <th rowspan="2" data-options="field:'stock_whs',halign:'center',align:'right'">Stock</th>
                            <th rowspan="2" data-options="field:'os_supply',halign:'center',align:'right'">OS Supply</th>
                            <th rowspan="2" data-options="field:'balance',halign:'center',align:'right'">Balance</th>
                            <th rowspan="2" data-options="field:'need',halign:'center',align:'right'">
                                <span class= "bln1"></span></th>
                            <th rowspan="2" data-options="field:'balneed',halign:'center',align:'right'">
                                Bal<span class= "bln1"></span>
                            </th>
                            <th rowspan="2" data-options="field:'need1',halign:'center',align:'right'">
                                <span class= "bln2"></span></th>
                            <th rowspan="2" data-options="field:'bal1',halign:'center',align:'right'">
                                Bal<span class= "bln2"></span></th>
                            <th rowspan="2" data-options="field:'need2',halign:'center',align:'right'">
                                <span class= "bln3"></span></th>
                            <th rowspan="2" data-options="field:'bal2',halign:'center',align:'right'">
                                Bal<span class= "bln3"></span>
                            </th>
                            <th rowspan="2" data-options="field:'need3',halign:'center',align:'right'">
                                <span class= "bln4"></span></th>
                            <th rowspan="2" data-options="field:'bal3',halign:'center',align:'right'">
                                Bal<span class= "bln4"></span>
                            </th>                            
                            <th rowspan="2" data-options="field:'need4',halign:'center',align:'right'">
                                <span class= "bln5"></span></th>
                            <th rowspan="2" data-options="field:'bal4',halign:'center',align:'right'">
                                Bal<span class= "bln5"></span></th>                            
                            <th rowspan="2" data-options="field:'need5',halign:'center',align:'right'">
                                <span class= "bln6"></span></th>
                            <th rowspan="2" data-options="field:'bal5',halign:'center',align:'right'">
                                Bal<span class= "bln6"></span>
                            </th>                            
                            <th rowspan="2" data-options="field:'need6',halign:'center',align:'right'">
                                <span class= "bln7"></span></th>
                            <th rowspan="2" data-options="field:'bal6',halign:'center',align:'right'">
                                Bal<span class= "bln7"></span>
                            </th>                            
                            <th rowspan="2" data-options="field:'need7',halign:'center',align:'right'">
                                <span class= "bln8"></span></th>
                            <th rowspan="2" data-options="field:'bal7',halign:'center',align:'right'">
                                Bal<span class= "bln8"></span>
                            </th>                            
                            <th rowspan="2" data-options="field:'need8',halign:'center',align:'right'">
                                <span class= "bln9"></span></th>
                            <th rowspan="2" data-options="field:'bal8',halign:'center',align:'right'">
                                Bal<span class= "bln9"></span>
                            </th>                            
                            <th rowspan="2" data-options="field:'need9',halign:'center',align:'right'">
                                <span class= "bln10"></span></th>
                            <th rowspan="2" data-options="field:'bal9',halign:'center',align:'right'">
                                Bal<span class= "bln10"></span>
                            </th>

                            <th rowspan="2" data-options="field:'need10',halign:'center',align:'right'">
                                <span class= "bln11"></span>
                            </th>
                            <th rowspan="2" data-options="field:'bal10',halign:'center',align:'right'">
                                Bal<span class= "bln11"></span>
                            </th>                            
                            <th rowspan="2" data-options="field:'need11',halign:'center',align:'right'">
                                <span class= "bln12"></span>
                            </th>
                            <th rowspan="2" data-options="field:'bal11',halign:'center',align:'right'">
                                Bal<span class= "bln12"></span>
                            </th>                            
                            <th rowspan="2" data-options="field:'need12',halign:'center',align:'right'">
                                <span class= "bln13"></span></th>
                            <th rowspan="2" data-options="field:'bal12',halign:'center',align:'right'">
                                Bal<span class= "bln13"></span>
                            </th>

                            <th rowspan="2" data-options="field:'balprpo',halign:'center',align:'right'">Bal PR (PO)</th>

                            <th rowspan="2" data-options="field:'persenSafety_stock',halign:'center',align:'right'">% Safety Stock</th>

                            <th rowspan="2" data-options="field:'safety_stock',halign:'center',align:'right'">Safety Stock</th>

                            <th rowspan="2" data-options="field:'balprsafety_stock',halign:'center',align:'right'">Bal. PR Safety Stock</th>

                            <th rowspan="2" data-options="field:'ito',halign:'center',align:'right'">ITO</th>

                            <th rowspan="2" data-options="field:'blcforpolt',halign:'center',align:'right'">BLC FOR PO L/T</th>

                            <th rowspan="2" data-options="field:'create_po',halign:'center',align:'right'">CREATE PO (MOQ)</th>                                                            
                         </tr>
                         <tr>
                            <th data-options="field:'supply_m3',halign:'center',align:'right'">OUT N-3</th>
                            <th data-options="field:'supply_m2',halign:'center',align:'right'">OUT N-2</th>
                            <th data-options="field:'supply_m1',halign:'center',align:'right'">OUT N-1</th>
                        </tr>
                      </thead>
                   </table>
                </fieldset>
            </fieldset>
        </div>   

        <script type="text/javascript">
            var url;
            var tMonth;
            var tPeriode;
            var xls_url = '';
            var tRevision = '';
            var success_mrp = 0;
            var failed_mrp = 0;   
            var ttl_success_mrp = 0;
            var ttl_failed_mrp = 0;                 
            var jsonArrayMrp;
            var ttlMrp = 0;
            var ttlFc = 0;
            var ttlIc = 0; 
            var arrayDataMrp = new Array();
            var arrayDataFc = new Array();
            var arrayDataIc = new Array();   
            var statusFC = false;
            var statusWO = false;
            var statusOSPO = false;
            var statusStockRM = false;
            var statusUPR = false;
            var statusUWO = false;
            var statusIC = false;         

            function bulansesudahnya(bulan,tahun,after){
                bulan = parseInt(bulan) + parseInt(after);

                // console.log("bulan :"+ bulan);

                if(bulan > 12 ){
                   bulan = bulan - 12; 
                   tahun++;
                }

                var b = bulanx(bulan);
                var nama_bulan = ' '+b +' '+tahun;
                return nama_bulan;
            }                       

            function bulanx(val) {
                var months = {
                    '-6': 'Jun',
                    '-5': 'Jul',
                    '-4': 'Aug',
                    '-3': 'Sep',
                    '-2': 'Oct',
                    '-1': 'Nov',
                    '0': 'Dec',
                    '1': 'Jan',
                    '2': 'Feb',
                    '3': 'Mar',
                    '4': 'Apr',
                    '5': 'May',
                    '6': 'Jun',
                    '7': 'Jul',
                    '8': 'Aug',
                    '9': 'Sep',
                    '10': 'Oct',
                    '11': 'Nov',
                    '12': 'Dec',
                    '13': 'Jan',
                    '14': 'Feb',
                    '15': 'Mar',
                    '16': 'Apr',
                    '17': 'May',
                    '18': 'Jun',
                    '19': 'Jul'
                }
                return months[val];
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


            function btnGenerate(){
                $('#dlg-scan').dialog('open');
                var s_month = $('#s_month').combobox('getValue');
                var s_year = $('#s_year').textbox('getValue');
                $('#s_progres_bom').progressbar('setValue', 0);
                $('#s_progres_calculating').progressbar('setValue', 0);               
                $('#s_start_breakdown').html('0');
                $('#s_ttl_breakdown').html('0');
                if (tRevision != '' && s_month != '' && s_year != ''
                    && statusFC == true
                    && statusWO == true
                    && statusOSPO == true
                    && statusStockRM == true
                    && statusUPR == true
                    && statusUWO == true
                    && statusIC == true ) {
                    $.ajax({
                        url: 'breakdown_bom_cek.php?period='+tPeriode+'&revision='+tRevision,
                        type: 'POST',
                    dataType: 'json',
                        success: function (result) {
                            $('#dlg-scan').dialog('close');
                            if(result.info == 'ada'){
                                $.messager.confirm('Confirm?', 'Data sudah di generate. Apakah anda akan generate ulang ?', function (r) {
                                        if (r) {
                                            choiceGenerate(tPeriode,tRevision);
                                        }
                                    });
                             } else {
                                choiceGenerate(tPeriode,tRevision);
                             }
                        }
                    });
                } else {
                     $('#dlg-scan').dialog('close');
                     $.messager.alert('Information', 'Please data not complete', 'data');
                }
            }

            function choiceGenerate(tPeriode,tRevision){
                $('#dlg-scan').dialog('open');
                var generateMrp = $.ajax({
                    url: 'breakdown_bom.php?period='+tPeriode+'&revision='+tRevision+'&act='+'generate',
                    type: 'POST',
                    dataType: 'json',
                    success: function (resultData) {
                        // console.log(resultData);
                        if (resultData != 'periode kosong') {
                            var arrayUploadMrp = resultData.data_mrp;
                            var arrayUploadFc = resultData.data_fc;
                            var arrayUploadIc = resultData.data_ic;

                            ttlMrp = resultData.total_data_mrp;
                            ttlFc = resultData.total_data_fc;
                            ttlIc = resultData.total_data_ic;

                            arrayDataMrp = new Array();
                            loopUploadBom(arrayUploadMrp,arrayUploadFc,arrayUploadIc, 0, 1,tPeriode);
                        } else {
                            $('#dlg-scan').dialog('close');
                            allNotChecked();
                            $('#s_mrp_periode').html(0);                            
                            $.messager.alert('Information','Sory, Revision Periode kosong', 'Warning');
                        }
                    }
                });
            }   


        function loopUploadBom(dataUploadMrp,dataUploadFc,dataUploadIc,indexUpload, totalDataMasukUpload,periode_doc)
            {
                var objectUpload = dataUploadMrp[indexUpload];
                var datainputUpload = {
                     act:'mrp',
                     period: periode_doc,
                     revision: objectUpload.revision,
                     bom_item_no: objectUpload.bom_item_no,
                     bom_component_no: objectUpload.bom_component_no,
                     bom_qpa: objectUpload.bom_qpa,
                     bom_uom: objectUpload.bom_uom,
                     result: objectUpload.result
                };
                $.ajax({
                    url: 'generate_brekdown_bom.php',
                    type: 'POST',
                    data: datainputUpload,
                    dataType: 'json',
                    success: function (resdataUpload) {
                        $('#s_judul_breakdown').html('Breakdown Bom');
                        var countProgresUpload = Math.round((totalDataMasukUpload / dataUploadMrp.length) * 100);
                        $('#s_progres_bom').progressbar('setValue', countProgresUpload);
                        var valueProgresUpload = $('#s_progres_bom').progressbar('getValue');

                        var objData = new Array();
                        if(resdataUpload.hasilsave.trim() == "sukses"){
                            success_mrp++;
                        }else{
                            failed_mrp++;
                            objData[0] = objectUpload.bom_item_no;
                            objData[1] = resdataUpload.info.substr(0,40);
                            arrayDataMrp.push(objData);
                        }

                        $('#s_start_breakdown').html(success_mrp);
                        $('#s_ttl_breakdown').html(ttlMrp);
                        ttl_success_mrp = success_mrp;
                        ttl_failed_mrp = failed_mrp;
                        if (totalDataMasukUpload == dataUploadMrp.length) {
                            jsonArrayMrp = JSON.stringify(arrayDataMrp);
                            $('#s_ttl_breakdown').html(success_mrp);
                            $('#s_ttl_breakdown_success').html(ttl_success_mrp);
                            $('#s_ttl_breakdown_failed').html(ttl_failed_mrp);
                            $('#s_progres_bom').progressbar('setValue', 0);
                            if (ttlFc != 0){
                                success_mrp = 0;
                                failed_mrp = 0;
                                loopUploadFc(dataUploadFc,dataUploadIc, 0, 1,
                                tPeriode);
                            } else if (ttlIc != 0){
                                loopUploadIc(dataUploadIc, 0, 1,tPeriode);
                            } 
                        } else {
                            loopUploadBom(dataUploadMrp,dataUploadFc,dataUploadIc,++indexUpload, ++totalDataMasukUpload,periode_doc);
                        }
                    },
                    // ERROR HANDLE
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            loopUploadBom(dataUploadMrp,dataUploadFc,dataUploadIc, indexUpload, totalDataMasukUpload,periode_doc);
                        }
                    }
                });
            }  

            function loopUploadFc(dataUploadFc,dataUploadIc,indexUpload, totalDataMasukUpload,periode_doc)
            {
                var objectUpload = dataUploadFc[indexUpload];

                var datainputUpload = {
                     act:'fc',
                     period: objectUpload.period,
                     revision: objectUpload.revision,
                     bom_item_no: objectUpload.bom_item_no,
                     bom_component_no: objectUpload.bom_component_no,
                     need1: objectUpload.need1,
                     need2: objectUpload.need2,
                     need3: objectUpload.need3,
                     need4: objectUpload.need4,
                     need5: objectUpload.need5,
                     need6: objectUpload.need6,
                     need7: objectUpload.need7,
                     need8: objectUpload.need8,
                     need9: objectUpload.need9,
                     need10: objectUpload.need10,
                     need11: objectUpload.need11,
                     need12: objectUpload.need12,
                     bom_uom: objectUpload.bom_uom
                };
                // console.log('testing '+datainputUpload.date_cut_off);
                $.ajax({
                    url: 'generate_brekdown_bom.php',
                    type: 'POST',
                    data: datainputUpload,
                    dataType: 'json',
                    success: function (resdataUpload) {
                        $('#s_judul_breakdown').html('Forecast Customer');
                        var countProgresUpload = Math.round((totalDataMasukUpload / dataUploadFc.length) * 100);
                        var setProgressBarUpload = $('#s_progres_bom').progressbar('setValue', countProgresUpload);
                        var valueProgresUpload = $('#s_progres_bom').progressbar('getValue');

                        var objData = new Array();
                        if(resdataUpload.hasilsave.trim() == "sukses"){
                            success_mrp++;
                        }else{
                            failed_mrp++;
                            objData[0] = objectUpload.bom_component_no;
                            objData[1] = resdataUpload.info.substr(0,40);
                            arrayDataFc.push(objData);
                        }

                        $('#s_start_breakdown').html(success_mrp);
                        $('#s_ttl_breakdown').html(ttlFc);

                        if (totalDataMasukUpload == dataUploadFc.length) {
                            jsonArrayMrp = JSON.stringify(arrayDataFc);
                            ttl_success_mrp = ttl_success_mrp + success_mrp;
                            ttl_failed_mrp = ttl_failed_mrp + failed_mrp;
                            $('#s_ttl_breakdown').html(success_mrp);
                            $('#s_ttl_breakdown_success').html(ttl_success_mrp);
                            $('#s_ttl_breakdown_failed').html(ttl_failed_mrp);
                            $('#s_progres_bom').progressbar('setValue', 0);
                            if (ttlIc != 0){
                                success_mrp = 0;
                                loopUploadIc(dataUploadIc, 0, 1,tPeriode);
                            } 
                        } else {
                            loopUploadFc(dataUploadFc,dataUploadIc,++indexUpload, ++totalDataMasukUpload,periode_doc);
                        }
                    },
                    // ERROR HANDLE
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            loopUploadFc(dataUploadFc,dataUploadIc, indexUpload, totalDataMasukUpload,periode_doc);
                        }
                    }
                });
            }   

            function loopUploadIc(dataUploadIc,indexUpload, totalDataMasukUpload,periode_doc)
            {
                var objectUpload = dataUploadIc[indexUpload];
                var datainputUpload = {
                    act:'ic',
                    period: objectUpload.period,
                    revision: objectUpload.revision,
                    bom_item_no: objectUpload.bom_item_no,
                    bom_component_no: objectUpload.bom_component_no,
                    bom_qpa: objectUpload.bom_qpa,
                    qty: objectUpload.qty,
                    bom_uom: objectUpload.bom_uom
                };
                // console.log('testing '+datainputUpload.date_cut_off);
                $.ajax({
                    url: 'generate_brekdown_bom.php',
                    type: 'POST',
                    data: datainputUpload,
                    dataType: 'json',
                    success: function (resdataUpload) {
                        $('#s_judul_breakdown').html('Unconverted WO');
                        var countProgresUpload = Math.round((totalDataMasukUpload / dataUploadIc.length) * 100);
                        $('#s_progres_bom').progressbar('setValue', countProgresUpload);
                        var valueProgresUpload = $('#s_progres_bom').progressbar('getValue');

                        var objData = new Array();
                        if(resdataUpload.hasilsave.trim() == "sukses"){
                            success_mrp++;
                        }else{
                            failed_mrp++;
                            objData[0] = objectUpload.bom_component_no;
                            objData[1] = resdataUpload.info.substr(0,40);
                            arrayDataIc.push(objData);
                        }

                        $('#s_start_breakdown').html(success_mrp);
                        $('#s_ttl_breakdown').html(ttlIc);
                        if (totalDataMasukUpload == dataUploadIc.length) {
                            jsonArrayMrp = JSON.stringify(arrayDataIc);
                            ttl_success_mrp = ttl_success_mrp + success_mrp;
                            ttl_failed_mrp = ttl_failed_mrp + failed_mrp;                        
                            $('#s_start_breakdown').html('0');
                            $('#s_ttl_breakdown').html('0');  
                            $('#s_ttl_breakdown_success').html(ttl_success_mrp);
                            $('#s_ttl_breakdown_failed').html(ttl_failed_mrp);
                            $('#s_progres_bom').progressbar('setValue', 0);
                            calculatingMrp(tPeriode,tRevision);
                        } else {
                            loopUploadIc(dataUploadIc,++indexUpload, ++totalDataMasukUpload,periode_doc);
                        }
                    },
                    // ERROR HANDLE
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            loopUploadIc(dataUploadIc, indexUpload, totalDataMasukUpload,periode_doc);
                        }
                    }
                });
            }                                     

            function calculatingMrp(tPeriode,tRevision){
                success_mrp = 0;
                failed_mrp = 0;
                ttl_success_mrp = 0;
                ttl_failed_mrp = 0;
                var generateMrp = $.ajax({
                    url: 'breakdown_bom.php?period='+tPeriode+'&revision='+tRevision+'&act='+'calculating',
                    type: 'POST',
                    dataType: 'json',
                    success: function (resultData) {
                        $('#dlg-scan').dialog('open');
                        if (resultData != 'periode kosong') {
                            var arrayUploadCal = resultData.data_Cal;

                            ttlCal = resultData.total_data_Cal;

                            arrayDataCal = new Array();
                            loopUploadCal(arrayUploadCal, 0, 1,tPeriode);
                        } else {
                            allNotChecked();
                            $('#s_mrp_periode').html(0);                            
                            $.messager.alert('Information','Sory, Revision Periode kosong', 'Warning');
                        }
                    }
                });
            }

            function loopUploadCal(dataUploadCal,indexUpload, totalDataMasukUpload,periode_doc)
            {
                var objectUpload = dataUploadCal[indexUpload];
                var datainputUpload = {
                     act:'cal',
                     period: objectUpload.period,
                     revision: objectUpload.revision,
                     bom_component_no: objectUpload.component_no,
                     moq: objectUpload.moq,
                     mpq: objectUpload.mpq,
                     item_spesification: objectUpload.item_spesification,
                     leadtime: objectUpload.leadtime,
                     quantity_os: objectUpload.quantity_os,
                     stock: objectUpload.stock,
                     os_supply: objectUpload.os_supply,
                     need: objectUpload.need,
                     need1: objectUpload.need1,
                     need2: objectUpload.need2,
                     need3: objectUpload.need3,
                     need4: objectUpload.need4,
                     need5: objectUpload.need5,
                     need6: objectUpload.need6,
                     need7: objectUpload.need7,
                     need8: objectUpload.need8,
                     need9: objectUpload.need9,
                     need10: objectUpload.need10,
                     need11: objectUpload.need11,
                     need12: objectUpload.need12,
                     qty_m1: objectUpload.qty_m1,
                     qty_m2: objectUpload.qty_m2,
                     qty_m3: objectUpload.qty_m3,
                     qty_unconverted_pr: objectUpload.qty_unconverted_pr
                };
                // console.log('testing '+datainputUpload.date_cut_off);
                $.ajax({
                    url: 'generate_brekdown_bom.php',
                    type: 'POST',
                    data: datainputUpload,
                    dataType: 'json',
                    success: function (resdataUpload) {
                        var countProgresUpload = Math.round((totalDataMasukUpload / dataUploadCal.length) * 100);
                        var setProgressBarUpload = $('#s_progres_calculating').progressbar('setValue', countProgresUpload);
                        var valueProgresUpload = $('#s_progres_calculating').progressbar('getValue');

                        var objData = new Array();
                        if(resdataUpload.hasilsave.trim() == "sukses"){
                            success_mrp++;
                        }else{
                            failed_mrp++;
                            objData[0] = objectUpload.bom_component_no;
                            objData[1] = resdataUpload.info.substr(0,40);
                            arrayDataCal.push(objData);
                        }

                        $('#s_start_calculating').html(success_mrp);
                        $('#s_ttl_calculating').html(ttlCal);
                        if (totalDataMasukUpload == dataUploadCal.length) {
                            jsonArrayMrp = JSON.stringify(arrayDataCal);
                            $('#s_start_breakdown').html('0');
                            $('#s_ttl_breakdown').html('0');                             
                            $('#s_ttl_calculating').html('0');
                            $('#s_start_calculating').html('0');
                            $('#s_ttl_calculating_success').html(success_mrp);
                            $('#s_ttl_calculating_failed').html(failed_mrp);
                            $('#s_progres_calculating').progressbar('setValue', 0);
                            $('#dlg-scan').dialog('close');
                            $.messager.alert('Information','Process Finish ', 'Finish');
                        } else {
                            loopUploadCal(dataUploadCal,++indexUpload, ++totalDataMasukUpload,periode_doc);
                        }
                    },
                    // ERROR HANDLE
                    error: function (xhr, textStatus, errorThrown) {
                        if (xhr.status === 0 && textStatus !== 'abort') {
                            $('#dlg-try').dialog('open');
                            loopUploadCal(dataUploadCal, indexUpload, totalDataMasukUpload,periode_doc);
                        }
                    }
                });
            }         

            function btnView() {
                var month = $('#s_month').combobox('getValue');
                var year = $('#s_year').textbox('getValue');
                // console.log(month+' '+year);
                if (tPeriode != '' && tRevision != '') {

                    $('.bln1').text(bulansesudahnya(month,year,0));
                    $('.bln2').text(bulansesudahnya(month,year,1));
                    $('.bln3').text(bulansesudahnya(month,year,2));
                    $('.bln4').text(bulansesudahnya(month,year,3));
                    $('.bln5').text(bulansesudahnya(month,year,4));
                    $('.bln6').text(bulansesudahnya(month,year,5));
                    $('.bln7').text(bulansesudahnya(month,year,6));
                    $('.bln8').text(bulansesudahnya(month,year,7));
                    $('.bln9').text(bulansesudahnya(month,year,8));
                    $('.bln10').text(bulansesudahnya(month,year,9));
                    $('.bln11').text(bulansesudahnya(month,year,10));
                    $('.bln12').text(bulansesudahnya(month,year,11));
                    $('.bln13').text(bulansesudahnya(month,year,12));

                    $('#dg_1').datagrid('loading');
                    $.ajax({
                        url: 'mrp_result_get.php',
                        type: 'POST',
                        data:{
                            act:'view',
                            periode:window.btoa(tPeriode),
                            revision:window.btoa(tRevision)
                        },
                        dataType: 'json',
                        success: function (result) {
                            $('#dg_1')
                                .datagrid('loadData',result)
                                .datagrid('loaded');
                        }
                    });              
                } else { $.messager.alert('Error', 'Please data not complete', 'error'); }
            }

            function Export_excel(){
                var total = $('#dg_1').datagrid('getRows');
                if (total != '' && tPeriode != '' && tRevision != '') {
                    $.messager.alert('Please Wait..', 'Export will be show in few minutes..');
                    link_excel = 'mrp_result_to_excell.php?period='+tPeriode+'&revision='+tRevision;
                    window.location.assign(link_excel);                
                } else {
                    $.messager.alert('Error', 'Please data not complete', 'error');
                }
            }

            function Year_now() {
              var d = new Date();
              var n = d.getFullYear();
              $('#s_year').textbox('setValue',$.trim(n));              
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

            function allChecked(){
                $("#ck_forecast_customer").prop("checked", true);
                $("#ck_work_order").prop("checked", true);
                $("#ck_outtanding_po").prop("checked", true);
                $("#ck_stock_rm").prop("checked", true);
                $("#ck_unconverted_pr").prop("checked", true);
                $("#ck_transfer_wo").prop("checked", true);
                $("#ck_issued_component").prop("checked", true);
            }

            function allNotChecked(){
                $("#ck_forecast_customer").prop("checked", false);
                $("#ck_work_order").prop("checked", false);
                $("#ck_outtanding_po").prop("checked", false);
                $("#ck_stock_rm").prop("checked", false);
                $("#ck_unconverted_pr").prop("checked", false);
                $("#ck_transfer_wo").prop("checked", false);
                $("#ck_issued_component").prop("checked", false);                
            }            

            $(function () {
                $("#dg_1").datagrid({
                    rownumbers: true,
                    fitColumns: true,
                    pagination: true
                }).datagrid('enableFilter');
                tRevision = '';  
                $('#s_revised').combobox('setValue',tRevision); 
                Year_now();
                $('#dlg-scan').dialog('close');
                $('#dlg-try').dialog('close');
                $('#dlg-progres').dialog('close');
                $('#s_month').combobox({
                    url:'json/json_month.json',
                    method:'get',
                    valueField:'id',
                    textField:'month',
                    panelHeight:'150',
                    icons:[{
                        iconCls:'icon-clear',
                        handler: function(e){
                            $(e.data.target).datetimespinner('clear');
                        }
                    }],
                    onSelect: function(rec){
                        $('#s_revised').combobox('setValue','');
                        allNotChecked();
                        tPeriode = $('#s_year').numberbox('getValue')+''+rec.id;
                        $('#s_mrp_periode').html(tPeriode);
                        // allChecked();
                        if (rec.id != ''){
                            $.ajax({
                                url: 'cek_revisi_bom.php?period='+tPeriode+'&act='+'cek',
                                type: 'POST',
                                dataType: 'json',
                                success: function (result) {
                                    var data;
                                    data = [];
                                    for (var i = 0; i < result.datacombo.length; i++) {
                                      data.push({ "text": result.datacombo[i].textrevision, "id": result.datacombo[i].valuesrevision });
                                    }
                                    $("#s_revised").combobox("loadData", data);
                                        
                                }
                            });
                        } 
                    }
                });
                $('#s_revised').combobox({
                    valueField:'id',
                    textField:'text',
                    icons:[{
                        iconCls:'icon-clear',
                        handler: function(e){
                            $(e.data.target).datetimespinner('clear');
                        }
                    }],
                    onSelect: function(value){
                        var data = $('#s_revised').combobox('getData');
                        tRevision = value.id;
                        if (tRevision != '') {
                            $.ajax({
                                url: 'cek_revisi_bom.php?period='+tPeriode+'&revision='+tRevision+'&act='+'cek_revisi',
                                type: 'POST',
                                dataType: 'json',
                                success: function (result) {
                                    if(result.datacombo[result.count-1].hasilcek_fc == 'fc' ){
                                        $("#ck_forecast_customer").prop("checked", false);
                                        statusFC = false;
                                    } else if(result.datacombo[result.count-1].hasilcek_fc == tRevision){
                                        statusFC = true;
                                        $("#ck_forecast_customer").prop("checked", true);
                                    }

                                    if(result.datacombo[result.count-1].hasilcek_wo == 'wo' ){
                                        statusWO = false;
                                        $("#ck_work_order").prop("checked", false);
                                    } else if(result.datacombo[result.count-1].hasilcek_wo == tRevision){
                                        statusWO = true;
                                        $("#ck_work_order").prop("checked", true);
                                    }

                                    if(result.datacombo[result.count-1].hasilcek_os == 'os' ){
                                        statusOSPO = false;
                                        $("#ck_outtanding_po").prop("checked", false);
                                    } else if(result.datacombo[result.count-1].hasilcek_os == tRevision){
                                        statusOSPO = true;
                                        $("#ck_outtanding_po").prop("checked", true);
                                    }            

                                    if(result.datacombo[result.count-1].hasilcek_rms == 'rms' ){
                                        statusStockRM = false;
                                        $("#ck_stock_rm").prop("checked", false);
                                    } else if(result.datacombo[result.count-1].hasilcek_rms == tRevision){
                                        statusStockRM = true;
                                        $("#ck_stock_rm").prop("checked", true);
                                    }

                                    if(result.datacombo[result.count-1].hasilcek_upr == 'upr' ){
                                        statusUPR = false;
                                        $("#ck_unconverted_pr").prop("checked", false);
                                    } else if(result.datacombo[result.count-1].hasilcek_upr == tRevision){
                                        statusUPR = true;
                                        $("#ck_unconverted_pr").prop("checked", true);
                                    }                                                             

                                    if(result.datacombo[result.count-1].hasilcek_upr == 'uwo' ){
                                        statusUWO = false;
                                        $("#ck_transfer_wo").prop("checked", false);
                                    } else if(result.datacombo[result.count-1].hasilcek_ic == tRevision){
                                        statusUWO = true;
                                        $("#ck_transfer_wo").prop("checked", true);
                                    } 

                                    if(result.datacombo[result.count-1].hasilcek_upr == 'ic' ){
                                        statusIC = false;
                                        $("#ck_issued_component").prop("checked", false);
                                    } else if(result.datacombo[result.count-1].hasilcek_ic == tRevision){
                                        statusIC = true;
                                        $("#ck_issued_component").prop("checked", true);
                                    }                   
                                }
                            })
                        }
                    }

                })
                allNotChecked()            
            });
        </script>
    </body>
</html>