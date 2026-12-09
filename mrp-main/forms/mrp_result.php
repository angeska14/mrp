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
        
        <div  id="toolbar">
            <fieldset style="height: 480px;">
                <fieldset style="margin-bottom:4px; border-radius:8px; border:1px solid #d0d0d0;"><legend style="color: blue; font-weight: bold;">MRP Result</legend>
                    <table>
                        <tr>
                            <td style="width:90px;">MRP Periode</td>
                            <td style="width:150px;"><select style="width:150px; height: 30px;" name="s_month" id="s_month" class="easyui-combobox"></select>
                            </td>
                            <td style="width:50px;"><input style="width:50px; height: 30px; background-color: red;" name="s_year" id="s_year" type="text" class="easyui-numberbox">
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>MRP Revised</td>
                            <td colspan="3">
                                <input style="width:75px; height: 30px;" id="s_revised" class="easyui-combobox" >&nbsp;
                                <a href="javascript:void(0)" class="easyui-linkbutton" onclick="btnView()" style="width: 130px; height: 30px;">View Data</a>&nbsp;
                                <a href="javascript:void(0)" class="easyui-linkbutton" onclick="Export_excel()" style="width: 130px; height: 30px;">Export Data</a>
                            </td>
                        </tr>
                    </table>
                    <table id="dg" style="width:100%; height: 380px;">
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
            var tMonth = '';
            var tPeriode = '';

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


            function btnView() {
                var month = $('#s_month').combobox('getValue');
                var year = $('#s_year').textbox('getValue');                
                tRevision = $('#s_revised').combobox('getValue');
                // console.log(tRevision);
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

                    $('#dg').datagrid('loading');
                    $.ajax({
                        url: 'mrp_result_view_get.php',
                        type: 'POST',
                        data:{
                            act:'view',
                            periode:window.btoa(tPeriode),
                            revision:window.btoa(tRevision)
                        },
                        dataType: 'json',
                        success: function (result) {
                            $('#dg')
                                .datagrid('loadData',result)
                                .datagrid('loaded');
                        }
                    });              
                } else { $.messager.alert('Error', 'Please data not complete', 'error'); }
            }

            function Export_excel(){
                var total = $('#dg').datagrid('getRows');
                if (total != '' && tPeriode != '' && tRevision != '') {
                    $.messager.alert('Please Wait..', 'Export will be show in few minutes..');
                    window.location.assign(
                        'mrp_result_to_excell.php'+
                        '?period='+tPeriode+
                        '&revision='+tRevision
                    );
                } else { $.messager.alert('Error', 'Please data not complete', 'error'); }
            }

            $(function () {
                $("#dg").datagrid({
                    rownumbers: true,
                    fitColumns: true,
                    pagination: true
                }).datagrid('enableFilter');

                $('#s_revised').combobox('setValue','');
                $('#s_year').textbox('setValue',$.trim((new Date()).getFullYear()));
                $('#s_month').combobox({
                    url:'json/json_month.json',
                    method:'get',
                    valueField:'id',
                    textField:'month',
                    panelHeight:'150',
                    icons:[{
                        iconCls:'icon-clear',
                        handler: function(e){ $(e.data.target).datetimespinner('clear'); }
                    }],
                    onSelect: function(rec){
                        tPeriode = $('#s_year').numberbox('getValue')+''+rec.id;
                        $('#s_mrp_periode').html(tPeriode);
                        $.ajax({
                            url: 'cek_revisi_bom.php?period='+tPeriode+'&act='+'result_revisi',
                            type: 'POST',
                            dataType: 'json',
                            success: function (result) {
                                var data;
                                data = [];
                                for (var i = 0; i < result.length; i++) {
                                  data.push({ "text": result[i].textrevision, 
                                  "id": result[i].tvaluesrevision });
                                }
                                $("#s_revised").combobox({panelHeight:"auto", textField:"text",valueField:"text",data:data});
                            }
                        });
                        
                    }
                });           
            });
        </script>
    </body>
</html>