Ext.onReady(function(){
	var currentDate = new Date();
	var currentYear = currentDate.format('Y');
	var currentMonth = currentDate.format('n');
	var fp_report = new Ext.FormPanel({
        frame:true,
        title: WRONG_SHIFT_REPORT,
        bodyStyle:'padding:5px 5px 0',
        width: 220,
        renderTo:'exportreport',
        items: [{
            layout: 'form',
    		labelWidth: 50,
    		width: 240,
    		items: [{
    	       	fieldLabel: DATE,
    	        xtype:'datefield',
    	        width: 140,
    	        name: 'date',
    	        allowBlank: false,
    			format: date_format_string,
    			id: 'date',
    			value: currentDate
    		}]
        },{
        	layout: 'form',
			labelWidth: 80,
			width: 240,
			bodyStyle: 'padding-left:70px;',
			items: [{
				xtype: 'button',
				value: 'Export',					
				text: EXPORT,
				style: 'margin: 5px;',
				disabled: readOnly,
				id: 'export_button',
				handler : function() {
					var date = fp_report.getForm().findField('date').getValue().dateFormat('Y-m-d');
					window.location.href = 'ExportWrongShiftReport_Data.php?date='+date;
				}
			}]
        }]
	});
});