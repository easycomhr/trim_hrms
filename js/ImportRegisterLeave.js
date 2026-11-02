Ext.onReady(function(){

	var FORM_URL = 'ImportRegisterLeave_Data.php';

	var fp = new Ext.FormPanel({
		url: FORM_URL,
		frame: true,
		fileUpload: true,
		width: '300px',
		title: 'Import Register Leave',
		renderTo: 'main-form',
		bodyStyle: 'padding:0;',

		items: {
			autoHeight: true,
			bodyStyle: 'padding:10 10px 0;',
			items: [{
				width:'100%',
				autoHeight: true,
				items:[{
					width: 268,
					xtype: 'fileuploadfield',
					id: 'fileupload',
					emptyText: 'Select a file',
					fieldLabel: 'Choose File',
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
			text: 'Import',
			handler: function(){
				var fileupload = fp.getForm().findField('fileupload').getValue();

				if(fileupload == ''){
					warning('Warning', 'Please select a file Excel');
					return;
				}else{
					var file_pat = /(.*?)\.(xls)$/
					if(!file_pat.test(fileupload)){
						warning('Warning', 'Please select file excel');
						return;
					}
				}

				try{
					fp.getForm().submit({
						method:'POST',
						waitTitle:'Import Woman Annual Leave',
						waitMsg:'Importing data...',
						timeout: 100000,
						success: function(f, a){
							var result = Ext.util.JSON.decode(a.response.responseText);
							msg('Import Woman Annual Leave','Importation was completed successful. Inserted ' + result.num_inserted + ', Updated '+result.num_updated+' record!', Ext.MessageBox.INFO);
						},
						failure: function(f, a){
							var obj = Ext.util.JSON.decode(a.response.responseText);
							msg('Error', obj.msg, Ext.MessageBox.ERROR);
						}
					});
				}
				catch(e){}
			}
		}, {
			text: 'Sample',
			handler: function(){
				window.location.href = 'tmp/import_sample/sample_import_register_leave.xls';
			}
		}, {
			text: 'Cancel',
			handler: function(){
				window.location.href = 'index.php';
			}
		}]
	});

	var msg = function(title, msg, icon){
		Ext.Msg.show({
			title: title,
			msg: msg,
			minWidth: 150,
			modal: true,
			icon: (icon != null) ? icon : Ext.Msg.INFO,
			buttons: Ext.Msg.OK
		});
	};
	var warning = function(title, message, icon){
		msg(title, message, Ext.MessageBox.WARNING)
	};
});