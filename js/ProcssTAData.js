Ext.onReady(function(){
	
	var date_format_string = 'd/m/Y';
	var curDate = new Date();
		
	var processData = new Ext.FormPanel({
        frame:true,
        title: PROCESS_DATA,
        bodyStyle:'padding:5px 5px 0',
        width: 230,
        renderTo:'processdata',
        items: [{
            xtype:'fieldset',
            title: GENERAL,
            autoHeight:true,
            labelWidth: 80,
            items :[{
	            	fieldLabel: FROM_DATE,
	    	        xtype:'datefield',
	    	        width: 100,
	    	        allowBlank: false,
	    			format: date_format_string,
	    			id: 'fromdate',
					value: curDate
                },{
	            	fieldLabel: TO_DATE,
	    	        xtype:'datefield',
	    	        width: 100,
	    	        allowBlank: false,
	    			format: date_format_string,
	    			id: 'todate',
					value: curDate
                }]
        },{
            xtype:'fieldset',
            title: PROCESS_BY,
            autoHeight:true,
            items :[{
	            	layout:'column',
	                items:[{
		                    columnWidth:.5,
		                    layout: 'form',
		                    labelWidth: 70,
		                    width:100,
		                    items: [{
								hideLabel: true,
								boxLabel : EMPLOYEE_ID,
								name : 'exportBy',
								xtype : 'radio',
								height : 20,
								id : 'exportByEmpId',
								inputValue : 'EmployeeID',
								listeners: {
									check: function(checkbox, checked){
										if (checked){
											processData.getForm().findField('byEmployeeID').setDisabled(false);
										}
									}
								}
							},{
								hideLabel: true,
								boxLabel : ALL,
								name : 'exportBy',
								id : 'exportByAll',
								xtype : 'radio',
								inputValue : 'All',
								checked: true,
								listeners: {
									check: function(checkbox, checked){
										if (checked){
											processData.getForm().findField('byEmployeeID').setDisabled(true);
										}
									}
								}
							}]
		                },{
		                    columnWidth:.5,
		                    layout: 'form',
		                    labelWidth: 34,
		                    bodyStyle: 'padding-top: 1px;',
		                    width:100,
		                    items: [{
			                    	hideLabel: true,
				                    xtype:'textfield',
				                    width: 93,				                    
				                    name: 'byEmployeeID',
				                    disabled: true
			                    }]
	                	}]
                }]
        },{
			xtype:'fieldset',
			title: 'Option',
			autoHeight:true,
			items :[{
				hideLabel: true,
				boxLabel : 'Lấy dữ liệu máy chấm công',
				name : 'checkreadfile',
				id : 'checkreadfile',
				xtype : 'checkbox',
				checked: false

			}]
		}],
        buttons: [{
            text: PROCESS,
            handler: function(){
        		
        		var fromDate = processData.getForm().findField('fromdate').getValue();
        		var toDate = processData.getForm().findField('todate').getValue();
				var checkreadfile = processData.getForm().findField('checkreadfile').getValue();

        		if (fromDate == ''){
        			Ext.Msg.alert(PROCESS, PLEASE_SELECT_FROM_DATE);
        			return;
        		}	
        		
        		if (toDate == ''){
        			Ext.Msg.alert(PROCESS, PLEASE_SELECT_TO_DATE);
        			return;
        		}
        		
        		fromDate = fromDate.dateFormat('Y-m-d');
        		toDate = toDate.dateFormat('Y-m-d');
        		
        		var processBy = '';
        		var ID = '';

        		if(processData.getForm().findField('exportByAll').checked){
        			
        			processBy = 'All';
        			
        		}else{
        			
        			processBy = 'Employee';
        			
        			var ID = processData.getForm().findField('byEmployeeID').getValue();
        			
        			if (ID == ''){
            			Ext.Msg.alert(PROCESS, PLEASE_INPUT_EMPLOYEE_ID);
            			return;
            		}
        			
        		}	
        		
        		var conn = new Ext.data.Connection();
        		Ext.Msg.wait(PROCESSING+' '+ PLEASE_WAIT_MINUTE, PROCESS_DATA);
	        	conn.request({
   					url: 'ProcssTAData_Data.php',
   					timeout: 3600000,
					params:{
   						ProcessBy: processBy,
   						ID: ID,
						FromDate: fromDate,
   						ToDate: toDate,
						checkreadfile: checkreadfile
   					},
   					success: function(resp, opt) {
   						
   						var result = Ext.util.JSON.decode(resp.responseText);
			   			if (result.success == true){
			   				msg(PROCESS_DATA, PROCESS_DATA_WAS_COMPLETED_SUCCESSFUL);
			   			} else {
			   				msg(PROCESS_DATA, result.message || result.msg || 'Error', Ext.Msg.ERROR);
			   			}
			   			
   					},
   					failure: function(resp,opt){
   						Ext.Msg.hide();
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

