Ext.onReady(function(){
	
	var date_format_string = 'd/m/Y';
	var curDate = new Date();
		
	var processData = new Ext.FormPanel({
        frame:true,
        title: 'Thay đổi mã NV',
        bodyStyle:'padding:5px 5px 0',
        width: 230,
        renderTo:'processdata',
        items: [{
            xtype:'fieldset',
            title: GENERAL,
            autoHeight:true,
            labelWidth: 80,
            items :[{
	            	fieldLabel: 'Ngày vào',
	    	        xtype:'datefield',
	    	        width: 100,
	    	        allowBlank: false,
	    			format: date_format_string,
	    			id: 'on_date',
					value: curDate
                }]
        },{
            xtype:'fieldset',
            title: PROCESS_BY,
            autoHeight:true,
            items :[{
	            	layout:'column',
	                items:[{
		                    columnWidth:.45,
		                    layout: 'form',
		                    labelWidth: 60,
		                    width: 80,
		                    items: [{
								xtype: 'tbtext',
								text: 'Mã NV'
							}]
		                },{
		                    columnWidth:.54,
		                    layout: 'form',
		                    labelWidth: 34,
		                    bodyStyle: 'padding-top: 1px;',
		                    width:100,
		                    items: [{
			                    	hideLabel: true,
				                    xtype:'textfield',
				                    width: 100,
				                    name: 'byEmployeeID'
			                    }]
	                	}]
                }]
        }],
        buttons: [{
            text: PROCESS,
            handler: function(){
        		
        		var onDate = processData.getForm().findField('on_date').getValue();

        		if (onDate == ''){
        			Ext.Msg.alert('Error', 'Vui lòng chọn ngày vào!');
        			return;
        		}

				onDate = onDate.dateFormat('Y-m-d');

				var employeeCode = processData.getForm().findField('byEmployeeID').getValue();

				if (employeeCode == ''){
					Ext.Msg.alert('Error', PLEASE_INPUT_EMPLOYEE_ID);
					return;
				}
        		
        		var conn = new Ext.data.Connection();
        		Ext.Msg.wait(PROCESSING+' '+ PLEASE_WAIT_MINUTE, PROCESS_DATA);
	        	conn.request({
   					url: 'ChangeEmployeeCode_Data.php',
   					timeout: 3600000,
					params:{
   						employee_code: employeeCode,
						on_date: onDate
   					},
   					success: function(resp, opt) {
   						
   						var result = Ext.util.JSON.decode(resp.responseText);
			   			if (result.success == true){
			   				msg(PROCESS_DATA, 'Mã NV đã được thay đổi thành công!');
			   			}
			   			
   					},
   					failure: function(resp,opt){
   						//do notthing
   					}
   				});

			}
        },{
            text: CANCEL,
            hidden: menuVertical == 'Yes'?true:false,
            handler: function(){
        		window.location.href='index.php';
			}
        }]
    });
	
	var msg = function(title, msg, icon){
	    Ext.Msg.show({
	        title: title, 
	        msg: msg,
	        minWidth: 200,
	        modal: true,
	        icon: (icon != null) ? icon : Ext.Msg.INFO,
	        buttons: Ext.Msg.OK
	    });
	};

});