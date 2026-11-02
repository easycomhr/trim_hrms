Ext.onReady(function(){
	var FORM_URL = 'ImportTimeRecorderLog_Data.php';

	var fp = new Ext.FormPanel({
		url: FORM_URL,
		frame: true,
		fileUpload: true,
		width: '300px',
		title: 'Import giờ công',
		renderTo: 'importtimerecorderlog',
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
					emptyText: 'Chọn file',
					fieldLabel: 'Chọn file',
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
					warning('Lỗi', 'Vui lòng chọn file Excel');
					return;
				}else{
					var file_pat = /(.*?)\.(xls)$/
					if(!file_pat.test(fileupload)){
						warning('Lỗi', 'Vui lòng chọn file Excel');
						return;
					}
				}

				try{
					fp.getForm().submit({
						method:'POST',
						waitTitle: 'Import giờ công',
						waitMsg: 'Đang import dữ liệu',
						timeout: 100000,
						success: function(f, a){
							var result = Ext.util.JSON.decode(a.response.responseText);
							msg('Import giờ công', 'Import thành công'+' '+ result.result + ' record.', Ext.MessageBox.INFO);
						},
						failure: function(f, a){
							//var obj = Ext.util.JSON.decode(a.response.responseText);
							msg('Lỗi', obj.msg, Ext.MessageBox.ERROR);
						}
					});
				}
				catch(e){}
			}
		},{
			text: 'Mẫu',
			handler: function(){
				window.location.href = 'tmp/import_sample/Import_gio_cong.xls';
			}
		}, {
			text: 'Cancel',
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