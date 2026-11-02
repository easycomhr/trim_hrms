Ext.onReady(function(){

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


	var fp_report = new Ext.FormPanel({
        frame:true,
        title: 'Xuất báo cáo biến động BHXH',
        bodyStyle:'padding:5px 5px 0',
        width: 280,
        renderTo:'exportreport',
        items: [{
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
					var year = fp_report.getForm().findField('year').getValue();
					window.location.href = 'ExportInsYear_Data.php?year=' + year;
				}
			}]
        }]
	});
});
