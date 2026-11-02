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

	var storeOffice = new Ext.data.SimpleStore({
		fields:['id', 'name'],
		data: [['0', 'Tất cả'], ['1', 'Hà Nội'], ['2', 'TPHCM + VSIP']]
	});

	var fp_report = new Ext.FormPanel({
        frame:true,
        title: EXPORT_SALARY_TO_BANK,
        bodyStyle:'padding:5px 5px 0',
        width: 280,
        renderTo:'exportreport',
        items: [{
			xtype:'fieldset',
			autoHeight:true,
			labelWidth: 130,
			items :[{
				xtype : 'combo',
				width: 100,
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
			},{
				xtype : 'combo',
				width: 100,
				name : 'byOffice',
				fieldLabel  : 'Khu vực',
				store: storeOffice,
				valueField: 'id',
				displayField: 'name',
				mode: 'local',
				minListWidth: '120',
				typeAhead: true,
				triggerAction: 'all',
				editable: true,
				value: 0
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
					var officeId = fp_report.getForm().findField('byOffice').getValue();
					window.location.href = 'ExportSalaryToBank_Data.php?period=' + period + '&office=' + officeId;
				}
			}]
        }]
	});
});
