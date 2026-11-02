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

	var fp_report = new Ext.FormPanel({
        frame:true,
        title: 'Export tạm ứng chuyển ngân hàng',
        bodyStyle:'padding:5px 5px 0',
        width: 280,
        renderTo:'exportreport',
        items: [{
        	layout: 'form',
			labelWidth: 100,
			width: 300,
			items: [{
	        	xtype : 'combo',
	        	width: 140,
	        	name : 'period',
	        	id : 'period',
	        	fieldLabel  : SALARY_PERIOD,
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
        	layout: 'form',
			labelWidth: 80,
			width: 240,
			bodyStyle: 'padding-left:95px;',
			items: [{
				xtype: 'button',
				value: 'Export',					
				text: EXPORT,
				style: 'margin: 5px;',
				id: 'export_button',
				handler : function() {
					var period = fp_report.getForm().findField('period').getValue();
					window.location.href = 'ExportAdvanceToBank_Data.php?period=' + period;
				}
			}]
        }]
	});
});
