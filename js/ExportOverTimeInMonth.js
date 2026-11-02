Ext.onReady(function(){
	var currentDate = new Date();

	var storeDepartment = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results', // The property which contains the total dataset size (optional)
			root: "rows", // The property which contains an Array of row objects
			id: "id",  // The property within each row object that provides an ID for the record (optional)
			fields: ['id', 'departmentname']
		}),
		proxy: new Ext.data.HttpProxy({
			url: GET_MASTER_DATA_URL + '?action=getDepartment'
		}),
		autoLoad: true,
		sortInfo:{field:'departmentname', direction:'ASC'}
	});

	var fp_report = new Ext.FormPanel({
        frame:true,
        title: EXPORT_OVERTIME_IN_MONTH,
        width: 280,
        renderTo:'exportreport',
        items: [{
			xtype:'fieldset',
			title: 'General',
			autoHeight:true,
			labelWidth: 110,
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
			}]},{
			xtype:'fieldset',
			title: 'Options',
			autoHeight: true,
			labelWidth: 120,
			items :[{
				layout:'column',
				items:[{
					columnWidth:.44,
					layout: 'form',
					labelWidth: 60,
					width:100,
					items: [{
						hideLabel: true,
						boxLabel : 'Phòng ban',
						name : 'exportBy',
						xtype : 'radio',
						id : 'exportByDept',
						inputValue : 'Department',
						listeners: {
							check: function(checkbox, checked){
								if (checked){
									fp_report.getForm().findField('byDepartment').setDisabled(false);
								}
							}
						}
					},{
						hideLabel: true,
						boxLabel : 'All',
						name : 'exportBy',
						id : 'exportByAll',
						xtype : 'radio',
						inputValue : 'All',
						checked: true,
						listeners: {
							check: function(checkbox, checked){
								if (checked){
									fp_report.getForm().findField('byDepartment').setDisabled(true);
								}
							}
						}
					}]
				},{
					columnWidth:.56,
					layout: 'form',
					items: [{
						xtype : 'combo',
						width: 125,
						name : 'byDepartment',
						hideLabel  : true,
						store: storeDepartment,
						id: 'departmentid',
						valueField: 'id',
						displayField: 'departmentname',
						mode: 'local',
						minListWidth: '120',
						typeAhead: true,
						triggerAction: 'all',
						editable: false,
						disabled: true
					}]
				}]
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
				disabled: readOnly,
				style: 'margin: 5px;',
				id: 'export_button',
				handler : function() {
					var from = fp_report.getForm().findField('fromdate').getValue().dateFormat('Y-m-d');
					var to = fp_report.getForm().findField('todate').getValue().dateFormat('Y-m-d');

					var deptId = '';

					if(fp_report.getForm().findField('exportByDept').checked == true){
						deptId = fp_report.getForm().findField('departmentid').getValue();
					}

					window.location.href = 'ExportOverTimeInMonth_Data.php?from='+from+'&to='+to+'&department_id='+deptId;
				}
			}]
        }]
	});
});