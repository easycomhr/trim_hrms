Ext.onReady(function(){
    var FORM_URL = 'Tool_data.php';
    var fp = new Ext.FormPanel({
        url: FORM_URL,
        frame: true,
		fileUpload: true,
        width: '300px',
		title: 'Import Employee',
        renderTo: 'importuser',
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
                        waitTitle:'Update Employee', 
                        waitMsg:'Updating data...',
						timeout: 10000,
						success: function(f, a){
				   			var result = Ext.util.JSON.decode(a.response.responseText);
				   			if (result.success == true){
				   				msg('Update Employee', 'Update was completed successful! Updated ' + result.result + ' record.');
				   			}	
						},
						failure: function(f, a){
							msg('Error', obj.msg, Ext.MessageBox.ERROR);
						}
					});
				}catch(Exception){
					
				}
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