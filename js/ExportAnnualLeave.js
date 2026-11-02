Ext.onReady(function(){
	var selected_salary;

	var currentYear = new Date().format('Y');
	var currentMonth = new Date().format('n');
	var array_year = new Array();
	var index = 0;

	for(var i = currentYear - 3; i <= currentYear + 1; i ++){
		array_year[index++] = new Array(i, i);
	}

	var storeYear = new Ext.data.SimpleStore({
        fields: ['id', 'name'],
        data : array_year
    });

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
	
	var annualLeave = new Ext.FormPanel({
        frame: true,
        title: 'Export Annual Leave',
        bodyStyle:'padding:5px 5px 0px 5px',
        width: 320,
        renderTo:'exportAnnualLeave',
        items: [{
            xtype:'fieldset',
            title: 'General',
            labelWidth: 150,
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
				width: 120,
				minListWidth: 87,
				id: 'salaryperiods',
				lazyRender:     true,
				hiddenName: 'salaryperiod_id',
				selectOnFocus:true
			}]
        },{
            xtype:'fieldset',
            title: 'Export By',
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
									boxLabel : 'Export by Employee ID',
									name : 'exportBy',
									xtype : 'radio',
									id : 'exportByEmpId',
									inputValue : 'EmployeeID',
									listeners: { 
		                    			check: function(checkbox, checked){ 
		                    				if (checked){
		                    					annualLeave.getForm().findField('byEmployeeID').setDisabled(false);
		                    				}
		                    			}
		                    		}
			                    },{
			                    	hideLabel: true,
									boxLabel : 'Export All',
									name : 'exportBy',
									id : 'exportByAll',
									xtype : 'radio',
									inputValue : 'All',
									checked: true,
									listeners: { 
		                    			check: function(checkbox, checked){ 
			                    			if (checked){
			                    				annualLeave.getForm().findField('byEmployeeID').setDisabled(true);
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
			                    }]
	                	}]
                }]
        }],

        buttons: [{
        	text: 'Export',
            handler: function(){
            	
            	var period = annualLeave.getForm().findField('salaryperiods').getValue();
        		if (period == ''){
        			Ext.Msg.alert('important', 'Please Select Period!');
        			return;
        		}	

	    		if (annualLeave.getForm().findField('exportByEmpId').checked){ 
        			if (annualLeave.getForm().findField('byEmployeeID').getValue()=='' || annualLeave.getForm().findField('byEmployeeID').getValue() == null){
        				Ext.Msg.alert('important', 'Please Input Employee ID!');
            			return;
        			}	
        			radioSelected = 'EmployeeID';
        			userid = annualLeave.getForm().findField('byEmployeeID').getValue(); 
        		}else if(annualLeave.getForm().findField('exportByAll').checked){
        			radioSelected = 'All';
        		}
	    		
	    		var message = '';
	    		if(radioSelected == 'All'){
	    			window.location.href='ExportAnnualLeave_Data.php?period='+period
	    		}else{
	    			window.location.href='ExportAnnualLeave_Data.php?period='+ period +'&userid='+ userid;
	    		}       
	    		
			}
        },{
            text: 'Cancel',
            hidden: menuVertical == 'Yes'?true:false,
            handler: function(){
        		window.location.href='index.php';
			}
        }]
    });

});