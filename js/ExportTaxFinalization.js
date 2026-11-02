Ext.onReady(function(){
	
	var selected_salary;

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

	var storeDepartment = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              root: "rows", // The property which contains an Array of row objects
			  id: "departmentid",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['departmentid', 'departmentname']
           }),
        proxy: new Ext.data.HttpProxy({
			url: GET_MASTER_DATA_URL+'?action=getDepartment'
		}),
		autoLoad: true,
		sortInfo:{field:'departmentname', direction:'ASC'}
    });

	var storeOffice = new Ext.data.SimpleStore({
		fields:['id', 'name'],
		data: [['1', 'Hà Nội'], ['2', 'TPHCM + VSIP']]
	});

	var payroll = new Ext.FormPanel({
        frame:true,
        title: EXPORT_PAYROLL,
        bodyStyle:'padding:5px 5px 0',
        width: 320,
        renderTo:'export-payroll',

        items: [{
            xtype:'fieldset',
            title: GENERAL,
            autoHeight:true,
            labelWidth: 130,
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
            xtype:'fieldset',
            title: EXPORT_BY,
			disabled: readOnly,
			hidden: readOnly,
            autoHeight:true,
            items :[{
	            	layout:'column',
	                items:[{
		                    columnWidth:.56,
		                    layout: 'form',
		                    labelWidth: 100,
		                    width:100,
		                    items: [{
		                    		hideLabel: true,
									boxLabel : EXPORT_BY+' '+EMPLOYEE_ID,
									name : 'exportBy',
									xtype : 'radio',
									id : 'exportByEmpId',
									inputValue : 'EmployeeID',
									listeners: {
		                    			check: function(checkbox, checked){ 
		                    				if (checked){
		                    					payroll.getForm().findField('byEmployeeID').setDisabled(false);
		                    					payroll.getForm().findField('byDepartment').setDisabled(true);
												payroll.getForm().findField('byOffice').setDisabled(true);
		                    				}
		                    			}
		                    		}
			                    },{
			                    	hideLabel: true,
									boxLabel : EXPORT_BY+' '+DEPARTMENT,
									name : 'exportBy',
									xtype : 'radio',
									id : 'exportByDept',
									inputValue : 'Department',
									listeners: {
		                    			check: function(checkbox, checked){
			                    			if (checked){
			                    				payroll.getForm().findField('byEmployeeID').setDisabled(true);
			                    				payroll.getForm().findField('byDepartment').setDisabled(false);
												payroll.getForm().findField('byOffice').setDisabled(true);
			                    			}
		                    			}
		                    		}
			                    },{
								hideLabel: true,
								boxLabel : EXPORT_BY+' khu vực',
								name : 'exportBy',
								xtype : 'radio',
								id : 'exportByOff',
								inputValue : 'KV',
								listeners: {
									check: function(checkbox, checked){
										if (checked){
											payroll.getForm().findField('byEmployeeID').setDisabled(true);
											payroll.getForm().findField('byDepartment').setDisabled(true);
											payroll.getForm().findField('byOffice').setDisabled(false);
										}
									}
								}
							},{
			                    	hideLabel: true,
									boxLabel : EXPORT_ALL,
									name : 'exportBy',
									id : 'exportByAll',
									xtype : 'radio',
									inputValue : 'All',
									checked: true,
									listeners: {
		                    			check: function(checkbox, checked){ 
			                    			if (checked){
			                    				payroll.getForm().findField('byEmployeeID').setDisabled(true);
			                    				payroll.getForm().findField('byDepartment').setDisabled(true);
												payroll.getForm().findField('byOffice').setDisabled(true);
			                    			}
		                    			}
		                    		}
			                    }]
		                },{
		                    columnWidth:.44,
		                    layout: 'form',
		                    labelWidth: 34,
		                    width:100,
		                    items: [{
			                    	hideLabel: true,
				                    xtype:'textfield',
				                    width: 120,
				                    name: 'byEmployeeID',
				                    disabled: true
			                    },{
			                    	xtype : 'combo',
				                	width: 120,
									name : 'byDepartment',
									hideLabel  : true,
									store: storeDepartment,
									valueField: 'departmentid',
									displayField: 'departmentname',
									mode: 'local',
									minListWidth: '120',
									typeAhead: true,
				       				triggerAction: 'all',
									editable: true,
									disabled: true
			                    },{
								xtype : 'combo',
								width: 120,
								name : 'byOffice',
								hideLabel  : true,
								store: storeOffice,
								valueField: 'id',
								displayField: 'name',
								mode: 'local',
								minListWidth: '120',
								typeAhead: true,
								triggerAction: 'all',
								editable: true,
								disabled: true
							}]
	                	}]
                }]
        }],
        buttons: [{
            text: EXPORT,
            handler: function(){

				var year = payroll.getForm().findField('year').getValue();
        		if (year == ''){
        			Ext.Msg.alert(IMPORTANT, PLEASE_SELECT+' năm');
        			return;
        		}

	    		var condition = '';

	    		condition += '&year=' + year;
        		if (payroll.getForm().findField('exportByEmpId').checked){
        			if (payroll.getForm().findField('byEmployeeID').getValue()=='' || payroll.getForm().findField('byEmployeeID').getValue() == null){
        				Ext.Msg.alert(IMPORTANT, PLEASE_INPUT_EMPLOYEE_ID);
            			return;
        			}	
        			radioSelected = 'EmployeeID';
        			condition += '&employeeID=' + payroll.getForm().findField('byEmployeeID').getValue(); 
        		}else if(payroll.getForm().findField('exportByDept').checked){
        			if (payroll.getForm().findField('byDepartment').getValue() == '' || payroll.getForm().findField('byDepartment').getValue() == null){
        				Ext.Msg.alert(IMPORTANT, PLEASE_SELECT+' '+GROUP);
            			return;
        			}	
        			radioSelected = 'Department';
        			condition += '&department=' + payroll.getForm().findField('byDepartment').getValue();
        		}else if(payroll.getForm().findField('exportByOff').checked){
					if (payroll.getForm().findField('byOffice').getValue() == '' || payroll.getForm().findField('byOffice').getValue() == null){
						Ext.Msg.alert(IMPORTANT, PLEASE_SELECT+' khu vực');
						return;
					}
					radioSelected = 'Office';
					condition += '&office=' + payroll.getForm().findField('byOffice').getValue();
				}else if(payroll.getForm().findField('exportByAll').checked){
        			radioSelected = 'All';
        		}

				window.location.href='ExportTaxFinalization_Data.php?exportBy='+radioSelected+condition;
        		
			}
        },{
            text: CANCEL,
            hidden: menuVertical == 'Yes'?true:false,
            handler: function(){
        		window.location.href='index.php';
			}
        }]
    });

});