Ext.onReady(function(){
//	var salaryPeriodStore = new Ext.data.Store({
//		 reader: new Ext.data.JsonReader({
//           root: "rows", 
//			  id: "id", 
//			  fields: ['id', 'salaryperiodname']
//        }),
//        proxy: new Ext.data.HttpProxy({
//			url: 'ExportReport_Data.php?action=get&type=period'
//        }),
//        autoLoad: true,
//        sortInfo:{field:'salaryperiodname', direction:'ASC'}
//	});
//	
	var currentDate = new Date();
	var currentYear = currentDate.format('Y');
	var currentMonth = currentDate.format('n');
	var currentPeriod = currentYear + '/' + currentMonth;
	
	var fp_report = new Ext.FormPanel({
        frame:true,
        title: REPORT_MONTH_IN_LEAVE,
        bodyStyle:'padding:5px 5px 0',
        width: 250,
        renderTo:'exportreport',
        items: [{
            layout: 'form',
    		labelWidth: 80,
    		width: 240,
    		items: [{
    	       	fieldLabel: FROM_DATE,
    	        xtype:'datefield',
    	        width: 140,
    	        name: 'fromdate',
    	        allowBlank: false,
    			format: date_format_string,
    			id: 'fromdate',
    			value: currentDate
    		}]
        },{
        	layout: 'form',
			labelWidth: 80,
			width: 240,
			items: [{
	        	fieldLabel: TO_DATE,
	            xtype:'datefield',
	            width: 140,
	            name: 'todate',
				allowBlank: false,
				format: date_format_string,
				id: 'todate',
				value: currentDate
			}]
        },{
        	layout: 'form',
			labelWidth: 80,
			width: 240,
			bodyStyle: 'padding-left:80px;',
			items: [{
				xtype: 'button',
				value: 'Export',					
				text: EXPORT,
				style: 'margin: 5px;',
				id: 'export_button',
				handler : function() {
					var from = fp_report.getForm().findField('fromdate').getValue().dateFormat('Y-m-d');
					var to = fp_report.getForm().findField('todate').getValue().dateFormat('Y-m-d');
					window.location.href = 'ExportMonthInLeave_Data.php?from='+from+'&to='+to;
				}
			}]
        }]
	});
});