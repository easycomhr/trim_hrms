Ext.onReady(function(){
	var FORM_URL = 'ImportAdditionDeduction_Data.php';

	var store_salary_periods = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: "rows",
			id: "id",
			fields: ['id', 'salaryperiodname', {name: 'fromdate', type:'date', dateFormat:'Y-m-d'}, {name: 'todate', type:'date', dateFormat: 'Y-m-d'}, 'standardworkingday']
		}),
		proxy: new Ext.data.HttpProxy({
			url: GET_MASTER_DATA_URL + '?action=getPeriod'
		}),
		autoLoad: true,
		sortInfo: {
			field: 'salaryperiodname',
			direction: 'DESC'
		}
	});

	var fp = new Ext.FormPanel({
		url: FORM_URL,
		frame: true,
		fileUpload: true,
		width: '300px',
		title: 'Import khoảng trừ',
		renderTo: 'importdeduction',
		bodyStyle: 'padding:0;',

		items: {
			autoHeight: true,
			bodyStyle: 'padding:10 10px 0;',
			items: [{
				xtype:'fieldset',
				labelWidth: 120,
				autoHeight:true,
				items :[{
					xtype: 'combo',
					store: store_salary_periods,
					displayField: 'salaryperiodname',
					valueField : 'salaryperiodname',
					typeAhead: true,
					mode: 'local',
					forceSelection: true,
					triggerAction: 'all',
					emptyText:'Salary Period',
					fieldLabel: 'Select Salary Period',
					editable: false,
					width:110,
					minListWidth: 87,
					id: 'salaryperiods',
					lazyRender:     true,
					hiddenName: 'salaryperiod_id',
					selectOnFocus:true,
					style: 'padding-left: 10px;',

				}]
			},{
				width:'100%',
				autoHeight: true,
				items:[{
					width: 268,
					xtype: 'fileuploadfield',
					id: 'fileupload',
					emptyText: SELECT_A_FILE,
					fieldLabel: CHOOSE_FILE,
					name: 'fileupload',
					buttonCfg: {
						text: '',
						iconCls: 'upload-icon'
					},
					anchor: '0'
				}]
			}]
		},

		buttons: [{
			text: UPDATE,
			handler: function(){

				var salaryperiod = fp.getForm().findField('salaryperiods').getValue();

				if(salaryperiod == ''){
					warning('Warning', 'Vui lòng chọn tháng');
					return;
				}

				var fileupload = fp.getForm().findField('fileupload').getValue();

				if(fileupload == ''){
					warning(WARNING, PLEASE_SELECT_FILE_EXCEL+' '+DEDUCTION);
					return;
				}else{
					var file_pat = /(.*?)\.(xls)$/
					if(!file_pat.test(fileupload)){
						warning(WARNING, PLEASE_SELECT_FILE_EXCEL);
						return;
					}
				}

				try{
					fp.getForm().submit({
						method:'POST',
						waitTitle:IMPORT_DEDUCTION,
						waitMsg:IMPORTING_DATA,
						timeout: 100000,
						success: function(f, a){
							var result = Ext.util.JSON.decode(a.response.responseText);
							if (result.success == true){
								msg('Import khoản trừ/cộng', IMPORT_WAS_COMPLETED_SUCCESSFUL+' '+ result.result + ' record.');
							}
						},
						failure: function(f, a){
							var obj = Ext.util.JSON.decode(a.response.responseText);
							msg('Error', obj.result, Ext.MessageBox.ERROR);
						}
					});
				}
				catch(e){}
			}
		},{
			text: 'Sample',
			handler: function(){
				window.location.href = 'tmp/import_sample/Import_khoan_cong_tru.xls';
			}
		}, {
			text: CANCEL,
			hidden: menuVertical == 'Yes'?true:false,
			handler: function(){
				window.location.href = 'index.php';
			}
		}]
	});

	var msg = function(title, msg, icon){
		Ext.Msg.show({
			title: title,
			msg: msg,
			minWidth: 250,
			modal: true,
			icon: (icon != null) ? icon : Ext.Msg.INFO,
			buttons: Ext.Msg.OK
		});
	};
	var warning = function(title, message, icon){
		msg(title, message, Ext.MessageBox.WARNING)
	};
});