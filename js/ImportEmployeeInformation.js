Ext.onReady(function(){
    var FORM_URL = 'ImportEmployeeInformation_Data.php';
    var fp = new Ext.FormPanel({
        url: FORM_URL,
        frame: true,
		fileUpload: true,
        width: '300px',
		title: IMPORT_EMPLOYEE_INFORMATION,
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
            text: IMPORT,
            handler: function(){
				var fileupload = fp.getForm().findField('fileupload').getValue();
				if(fileupload == ''){
					warning(WARNING, PLEASE_SELECT_FILE_EXCEL);
					return;
				}else{
					var file_pat = /\.(xls|xlsx)$/i;
					if(!file_pat.test(fileupload)){
						warning(WARNING, PLEASE_SELECT_FILE_EXCEL);
						return;
					}
				}
				try{
				fp.getForm().submit({
						method:'POST', 
                        waitTitle:UPDATE+' '+EMPLOYEE, 
                        waitMsg:UPDATING_DATA,
						timeout: 60000,
						success: function(f, a){
							
				   			var result = Ext.util.JSON.decode(a.response.responseText);
				   			if (result.success == true){
				   				
				   				msg(UPDATE+' '+EMPLOYEE, UPDATE_WAS_COMPLETED_SUCCESSFUL+' ' + result.result + ' '+RECORD);
				   			}else{
				   				
				   				msg(ERROR, result.msg, Ext.MessageBox.ERROR);
				   			}	
						},
						failure: function(f, a){
							var obj = Ext.util.JSON.decode(a.response.responseText);
							msg(ERROR, obj.msg, Ext.MessageBox.ERROR);
						}
					});
				}
				catch(e){if(window.console) console.error(e);}
            }
        },{
			text: 'Mẫu',
			handler: function(){
				window.location.href = 'tmp/ta_data/employees.xlsx';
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