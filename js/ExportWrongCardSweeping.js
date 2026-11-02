Ext.onReady(function(){
	var yesterday= new Date();
	yesterday.setDate(yesterday.getDate()-1);
	var currentYear = yesterday.format('Y');
	var currentMonth = yesterday.format('n');
	var fp_report = new Ext.FormPanel({
        frame:true,
        title: REPORT_WRONG_CARD_SWEEPING,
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
    			value: yesterday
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
				value: yesterday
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
				disabled: readOnly,
				handler : function() {
					var from = fp_report.getForm().findField('fromdate').getValue().dateFormat('Y-m-d');
					var to = fp_report.getForm().findField('todate').getValue().dateFormat('Y-m-d');
					window.location.href = 'ExportWrongCardSweeping_Data.php?fromdate='+from+'&todate='+to;
//					alert('ExportWrongCardSweeping_Data.php?fromdate='+from+'&todate='+to);
				}
			}]
        }]
	});
});