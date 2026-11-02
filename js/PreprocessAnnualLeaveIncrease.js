Ext.onReady(function(){

	var salaryPeriodStore = new Ext.data.Store({
		// the return will be XML, so lets set up a reader
		reader: new Ext.data.JsonReader({
			totalProperty: 'results', // The property which contains the total dataset size (optional)
			root: "rows", // The property which contains an Array of row objects
			id: "id", // The property within each row object that provides an ID for the record (optional)
			fields: ['id', 'salaryperiodname', {name: 'fromdate', type:'date', dateFormat:'Y-m-d'}, {name: 'todate', type:'date', dateFormat: 'Y-m-d'}, 'standardworkingday']
		}),
		proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=salaryperiods'
		}),
		autoLoad: true,
		sortInfo: {
			field: 'salaryperiodname',
			direction: 'DESC'
		}
	});

	var date_format_string = 'd/m/Y';
	var curDate = new Date();
		
	var processData = new Ext.FormPanel({
        frame:true,
        title: 'Xử Lý Dữ Liệu Phép Năm Tăng Trong Tháng',
        bodyStyle:'padding:5px 5px 0',
        width: 300,
        renderTo:'processdata',
        items: [{
            xtype:'fieldset',
            title: GENERAL,
            autoHeight:true,
            labelWidth: 120,
            items :[{
				xtype : 'combo',
				width: 140,
				name : 'period',
				id : 'period',
				fieldLabel  : "Tháng",
				store: salaryPeriodStore,
				valueField: 'id',
				displayField: 'salaryperiodname',
				mode: 'local',
				allowBlank: false,
				minListWidth: '120',
				typeAhead: true,
				triggerAction: 'all',
				editable: false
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
		                    width:160,
		                    items: [{
			                    	hideLabel: true,
				                    xtype:'textfield',
				                    width: 125,
				                    name: 'byEmployeeID',
				                    disabled: true
			                    }]
	                	}]
                }]
        }],
        buttons: [{
            text: PROCESS,
            handler: function(){
        		
        		var period = processData.getForm().findField('period').getValue();

        		if (period == ''){
        			Ext.Msg.alert(PROCESS, "Vui lòng chọn tháng để process data");
        			return;
        		}	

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
   					url: 'PreprocessAnnualLeaveIncrease_Data.php',
   					timeout: 3600000,
					params:{
   						ProcessBy: processBy,
   						ID: ID,
						SalaryPeriod: period
   					},
   					success: function(resp, opt) {
   						
   						var result = Ext.util.JSON.decode(resp.responseText);
			   			if (result.success == true){
			   				msg(PROCESS_DATA, result.count+ ' records đã được xử lý! ');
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