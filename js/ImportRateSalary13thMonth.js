Ext.onReady(function(){
	var FORM_URL = 'ImportRateSalary13thMonth_Data.php';

	var currentYear = new Date().format('Y');
	var arrayYear = new Array();
	var index = 0;

	for(var i = currentYear + 1; i >= currentYear - 3; i--){
		arrayYear[index++] = new Array(i, i);
	}

	var storeYear = new Ext.data.SimpleStore({
		fields: ['id', 'name'],
		data: arrayYear
	});

	var fp = new Ext.FormPanel({
		url: FORM_URL,
		frame: true,
		fileUpload: true,
		width: '300px',
		title: 'Import tỉ lệ',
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
					store: storeYear,
					id: 'year',
					fieldLabel: 'Năm',
					emptyText: 'Chọn năm...',
					displayField: 'name',
					valueField: 'id',
					triggerAction: 'all',
					typeAhead: true,
					mode: 'local',
					width: 140,
					minListWidth: 140,
					lazyRender: true,
					editable: false,
					value: currentYear,
					selectOnFocus: true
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

				var year = fp.getForm().findField('year').getValue();

				if(year == ''){
					warning('Warning', 'Vui lòng chọn năm');
					return;
				}

				var fileupload = fp.getForm().findField('fileupload').getValue();

				if(fileupload == ''){
					warning(WARNING, PLEASE_SELECT_FILE_EXCEL);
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
						waitTitle: 'Import tỉ lệ',
						waitMsg:IMPORTING_DATA,
						timeout: 100000,
						success: function(f, a){
							var result = Ext.util.JSON.decode(a.response.responseText);
							if (result.success == true){
								msg('Import tỉ lệ', IMPORT_WAS_COMPLETED_SUCCESSFUL+' '+ result.result + ' record.');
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
				window.location.href = 'tmp/import_sample/Import_ti_le.xls';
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