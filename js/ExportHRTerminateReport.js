Ext.onReady(function(){
	
	var condition = '';
	var date_format_string = 'd/m/Y';
	function date_format(value){
		value = value ? value.dateFormat(date_format_string) : '';
		value = (value.dateFormat(date_format_string) != '31/12/1969') ? value : '';
		return value;
	};
	var type ='all';
	var pn = new Ext.FormPanel({
		frame:true,
        title: EXPORT_EMPLOYEE_TERMINATED,
        bodyStyle:'padding:5px 5px 0',
        width: 300,
        renderTo:'export-report',
        items: [{
        	xtype:'fieldset',
            title: EXPORT_BY,
            autoHeight:true,
            layout: 'form',
        	items :[{
        		hideLabel: true,
				boxLabel : EXPORT_BY_HIREDATE,
				name : 'exportBy',
				xtype : 'radio',
				id : 'byHiredate',
				checked: false,
				inputValue : 'hiredate',
				listeners: { 
        			check: function(checkbox, checked){ 
        				if (checked){
        					type = 'hiredate';
        					pn.getForm().findField('fromdate').setDisabled(false);
        					pn.getForm().findField('todate').setDisabled(false);
        				}
        			}
        		}
        	},{
				columnWidth:.7,
				height: Ext.isIE ? 26 : 25,
				items:[{
					layout: 'column',
    				defaults: {border: false},
    				items:[{
    					xtype:'fieldset',
    					columnWidth: .52,
    					height: Ext.isIE ? 30: 42,
    					labelWidth: 30,
    					items:[{
    						xtype:'datefield',
    						disabled: true,
    						width: 95,
    						fieldLabel: FROM,
    						id: 'fromdate',
    						format: date_format_string
    					}]
    				},{
    					xtype:'fieldset',
    					columnWidth:.48,
    					height: Ext.isIE ? 30: 42,
    					labelWidth: 20,
    					items:[{
    						xtype:'datefield',
    						disabled: true,
    						width: 95,
    						fieldLabel: TO,
    						format: date_format_string,
    						id: 'todate'
    					}]
    				}]
				}]
			},{
            	hideLabel: true,
				boxLabel : EXPORT_ALL,
				name : 'exportBy',
				xtype : 'radio',
				id : 'all',
				checked: true,
				listeners: { 
        			check: function(checkbox, checked){ 
        				if (checked){
        					type = 'all';
        					pn.getForm().findField('fromdate').setDisabled(true);
        					pn.getForm().findField('todate').setDisabled(true);
        				}
        			}
        		}
            }]
        }],
        buttons: [{
        	text: EXPORT,
        	disabled: readOnly,
        	handler: function(){
        		if(type == 'all'){ 
        			condition = 'type='+type;
        		}else if(type == 'hiredate'){
        			if (pn.getForm().findField('fromdate').getValue()==''){
	    				Ext.Msg.alert(IMPORTANT, PLEASE_SELECT_FROM_DATE);
	        			return;
	    			}	
        			if(pn.getForm().findField('todate').getValue() == ''){
        				Ext.Msg.alert(IMPORTANT, PLEASE_SELECT_TO_DATE);
	        			return;
        			}
        			
        			var fromdate = pn.getForm().findField('fromdate').getValue().dateFormat('Y-m-d');
        			var todate = pn.getForm().findField('todate').getValue().dateFormat('Y-m-d');
        			condition = 'type='+type+'&fromdate='+fromdate+'&todate='+todate;
        		}
        		window.location.href='ExportHRTerminateReport_Data.php?'+condition;
        	}
        },{
            text: CANCEL,
            handler: function(){
        		window.location.href='index.php';
			}
        }]
	});
});