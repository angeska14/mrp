<?php
session_start();
include("../connect/koneksi.php");
$user = $_SESSION['logged_in'];
$datenow = date('Y-m-d');
?>

<!DOCTYPE html>
    <html>
    <head>
    <meta charset="UTF-8">
    <title>Menu</title>
<!--     <link rel="stylesheet" type="text/css" href="../themes/default/easyui.css">
    <link rel="stylesheet" type="text/css" href="../themes/icon.css">
    <script type="text/javascript" src="../js/jquery-1.8.3.js"></script>
    <script type="text/javascript" src="../js/jquery.easyui.min.js"></script>
	<script type="text/javascript" src="../js/datagrid-filter.js"></script> -->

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
	h2 {
		font-size:18px;
		font-weight:bold;
		margin:0;
		margin-bottom:15px;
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
	</style>
    </head>
    <body>
		<table id="dg" title="Master Menu" class="easyui-datagrid" style="width:100%;"
                url="menu_get.php"
                toolbar="#toolbar" pagination="true"				
                rownumbers="true" singleSelect="true"
                sortName="kode_menu" sortOrder="asc">
       	</table>
		<div id="toolbar">
			<a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-add" plain="true" onclick="newMenu()">Add</a>
			<a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-edit" plain="true" onclick="editMenu()">Edit</a>
			<a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-remove" plain="true" onclick="destroyMenu()">Delete</a>
		</div>
		
		<div id="dlg" class="easyui-dialog" style="width:400px;height:270px;padding:10px 20px" closed="true" buttons="#dlg-buttons">
			<form id="fm" method="post" novalidate>
				<div class="fitem">
					<span style="width:100px;display:inline-block;">Code Menu</span>
					<input name="kode_menu" id="kode_menu" class="easyui-textbox" style="width:180px;" required="true">
				</div>
				<div class="fitem">
					<span style="width:100px;display:inline-block;">Parent</span>
					<select id="parent" name="parent" style="width:180px" class="easyui-combogrid" data-options="
					url: 'json/json_menu.php',
					method: 'get', 
                            idField:'kode_menu',
                            textField:'nama_menu',
                            panelWidth:290,
                            columns:[[
                                {field:'kode_menu',title:'Code',width:80},
                                {field:'nama_menu',title:'Name',width:180}
                            ]]"></select>
				</div>
				<div class="fitem">
					<span style="width:100px;display:inline-block;">Name</span>
					<input id="nama_menu" name="nama_menu" class="easyui-textbox" style="width:180px" required="true">
				</div>
				<div class="fitem">
					<span style="width:100px;display:inline-block;">Link Menu</span>
					<input name="link" id="link" class="easyui-textbox" style="width:180px;">
				</div>
                 <div class="fitem">
					<span style="width:100px;display:inline-block;">Icon</span>
					<input name="t_icon" id="t_icon" class="easyui-textbox" style="width:180px;">
				</div>				
                 <div class="fitem">
					<span style="width:100px;display:inline-block;">Urutan</span>
					<input name="urutan" id="urutan" class="easyui-textbox" style="width:180px;">
				</div>
			</form>
		</div>
		<div id="dlg-buttons">
			<a href="javascript:void(0)" class="easyui-linkbutton c6" iconCls="icon-ok" onclick="saveMenu()" style="width:90px">Save</a>
			<a href="javascript:void(0)" class="easyui-linkbutton" iconCls="icon-cancel" onclick="javascript:$('#dlg').dialog('close')" style="width:90px">Cancel</a>
		</div>
		<script type="text/javascript">
		
		var url;
		function newMenu(){
			//alert();
			$('#dlg').dialog('open').dialog('setTitle','Entry Menu');
			$('#fm').form('clear');
			$('#kode_menu').textbox('enable');
			url = 'menu_save.php';
		}

		function editMenu(){
			var row = $('#dg').datagrid('getSelected');
			if (row){
				$('#dlg').dialog('open').dialog('setTitle','Edit');
				$('#fm').form('load',row);	
				$('#kode_menu').textbox('disable');
				$('#parent').combogrid('setValue',$.trim(row.parent));
				url = 'menu_edit.php?kode_menu='+row.kode_menu;
			}
		}
		
		function destroyMenu(){
			var row = $('#dg').datagrid('getSelected');
			if (row){
				$.messager.confirm('Confirm','Are you sure you want to remove this Product?',function(r){
					if (r){
						$.post('menu_destroy.php',{kode:row.kode_menu},function(result){
							if (result.success){
								$('#dg').datagrid('reload');	// reload data
							} else {
								$.messager.alert('Equivalent','Error','warning');
							}
						},'json');
					}
				});
			}
		}
		
		function saveMenu(){
			$('#fm').form('submit',{
				url: url,
				onSubmit: function(){
					return $(this).form('validate');
				},
				success: function(result){
					// alert(result);
					var result = eval('('+result+')');
					
					if (result.errorMsg){
						$.messager.alert('Menu','Error','info');
						$.messager.show({
							title: 'Error',
							msg: result.errorMsg
						});
					} else {
						$('#dlg').dialog('close');		// close the dialog
						$('#dg').datagrid('reload');	// reload data
						$.messager.alert('Menu','Success','info');
						$('#parent').combogrid('reload');
					}
				}
			});
		}

		
		$('#dg').datagrid({
			columns: [[
					{field: 'kode_menu', title: 'Code Menu', width: 100, sortable: true},
					{field: 'parent', title: 'Parent', width: 100, sortable: true},
					{field: 'nama_menu', title: 'Name', width: 200, sortable: true},
					{field: 'link', title: 'Link', width: 200, sortable: true},
         			{field: 'urutan', title: 'Urutan', width: 100, sortable: true},
         			{field: 'icon', title: 'Icon', width: 100, sortable: true}
				]]
		});
			
		$(function(){
			var dg = $('#dg').datagrid();
			dg.datagrid('enableFilter');
		});
		</script>
    </body>
    </html>