Ext.onReady(function(){

	var URL = 'ProcessTimesheetSummary_Data.php';
	var selected_salary = null;

	var storeSalaryPeriods = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: 'rows',
			id: 'id',
			fields: [
				'id',
				'salaryperiodname',
				{name: 'fromdate', type: 'date', dateFormat: 'Y-m-d'},
				{name: 'todate', type: 'date', dateFormat: 'Y-m-d'},
				'standardworkingday',
				'is_lock'
			]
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

	var storeDepartment = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			root: 'rows',
			id: 'id',
			fields: ['id', 'departmentname']
		}),
		proxy: new Ext.data.HttpProxy({
			url: URL + '?action=department'
		}),
		autoLoad: true
	});

	var processData = new Ext.FormPanel({
		frame: true,
		title: PROCESS_DATA,
		bodyStyle: 'padding:5px 5px 0px 0px',
		width: 280,
		renderTo: 'processdata',
		items: [{
			xtype: 'fieldset',
			title: GENERAL,
			autoHeight: true,
			labelWidth: 100,
			style: 'margin-left: 4px;',
			items: [{
				xtype: 'combo',
				store: storeSalaryPeriods,
				displayField: 'salaryperiodname',
				valueField: 'id',
				mode: 'local',
				triggerAction: 'all',
				emptyText: SALARY_PERIOD,
				fieldLabel: SALARY_PERIOD,
				editable: false,
				width: 117,
				id: 'salaryperiods',
				hiddenName: 'salaryperiod_id',
				listeners: {
					select: function(combo, record, index) {
						Ext.get('FromDate').dom.innerHTML = FROM_DATE + ": " + record.data.fromdate.dateFormat('d/m/Y');
						Ext.get('Todate').dom.innerHTML = TO_DATE + ": " + record.data.todate.dateFormat('d/m/Y');
						Ext.get('StandardWorkingDay').dom.innerHTML = STANDARD_WORKING_DAY + ":    " + record.data.standardworkingday;
						selected_salary = record.data;
					}
				}
			},{
				xtype: 'label',
				name: 'FromDate',
				height: 20,
				id: 'FromDate',
				cls: 'x-form-item-label x-form-item',
				text: FROM_DATE + ':'
			},{
				xtype: 'label',
				name: 'Todate',
				height: 20,
				id: 'Todate',
				cls: 'x-form-item-label x-form-item',
				text: TO_DATE + ':'
			},{
				xtype: 'label',
				height: 16,
				name: 'StandardWorkingDay',
				id: 'StandardWorkingDay',
				cls: 'x-form-item-label x-form-item',
				text: STANDARD_WORKING_DAY + ':'
			}]
		},{
			xtype: 'fieldset',
			title: PROCESS_BY,
			autoHeight: true,
			style: 'margin-left: 4px;',
			items: [{
				layout: 'column',
				items: [{
					columnWidth: .44,
					layout: 'form',
					labelWidth: 60,
					width: 100,
					items: [{
						hideLabel: true,
						boxLabel: EMPLOYEE_ID,
						name: 'exportBy',
						xtype: 'radio',
						id: 'exportByEmpId',
						inputValue: 'EmployeeID',
						listeners: {
							check: function(checkbox, checked){
								if (checked){
									processData.getForm().findField('byEmployeeID').setDisabled(false);
									processData.getForm().findField('byDepartment').setDisabled(true);
								}
							}
						}
					},{
						hideLabel: true,
						boxLabel: DEPARTMENT,
						name: 'exportBy',
						xtype: 'radio',
						id: 'exportByDept',
						inputValue: 'Department',
						listeners: {
							check: function(checkbox, checked){
								if (checked){
									processData.getForm().findField('byEmployeeID').setDisabled(true);
									processData.getForm().findField('byDepartment').setDisabled(false);
								}
							}
						}
					},{
						hideLabel: true,
						boxLabel: ALL,
						name: 'exportBy',
						id: 'exportByAll',
						xtype: 'radio',
						inputValue: 'All',
						checked: true,
						listeners: {
							check: function(checkbox, checked){
								if (checked){
									processData.getForm().findField('byEmployeeID').setDisabled(true);
									processData.getForm().findField('byDepartment').setDisabled(true);
								}
							}
						}
					}]
				},{
					columnWidth: .56,
					layout: 'form',
					labelWidth: 34,
					bodyStyle: 'padding-top: 1px;',
					items: [{
						hideLabel: true,
						xtype: 'textfield',
						width: 122,
						name: 'byEmployeeID',
						emptyText: EMPLOYEE_ID,
						disabled: true
					},{
						hideLabel: true,
						xtype: 'combo',
						width: 122,
						name: 'byDepartment',
						store: storeDepartment,
						displayField: 'departmentname',
						valueField: 'id',
						mode: 'local',
						triggerAction: 'all',
						editable: false,
						emptyText: DEPARTMENT,
						disabled: true
					}]
				}]
			}]
		}],
		buttons: [{
			text: PROCESS,
			disabled: read_only,
			handler: function(){
				var salaryPeriodId = processData.getForm().findField('salaryperiods').getValue();
				if (salaryPeriodId == ''){
					Ext.Msg.alert(PROCESS, PLEASE_SELECT + ' ' + SALARY_PERIOD);
					return;
				}

				var fromDate = (selected_salary && selected_salary.fromdate) ? selected_salary.fromdate.dateFormat('Y-m-d') : '';
				var toDate = (selected_salary && selected_salary.todate) ? selected_salary.todate.dateFormat('Y-m-d') : '';

				var processBy = 'All';
				var ID = '';
				var departmentID = '';

				if (processData.getForm().findField('exportByEmpId').checked){
					processBy = 'Employee';
					ID = processData.getForm().findField('byEmployeeID').getValue();
					if (ID == ''){
						Ext.Msg.alert(PROCESS, PLEASE_INPUT_EMPLOYEE_ID);
						return;
					}
				} else if (processData.getForm().findField('exportByDept').checked){
					processBy = 'Department';
					departmentID = processData.getForm().findField('byDepartment').getValue();
					if (departmentID == ''){
						Ext.Msg.alert(PROCESS, PLEASE_SELECT + ' ' + DEPARTMENT);
						return;
					}
				}

				var conn = new Ext.data.Connection();
				Ext.Msg.wait(PROCESSING + ' ' + PLEASE_WAIT_MINUTE, PROCESS_DATA);
				conn.request({
					url: URL,
					timeout: 3600000,
					params: {
						action: 'process',
						ProcessBy: processBy,
						ID: ID,
						DepartmentID: departmentID,
						SalaryPeriodID: salaryPeriodId,
						FromDate: fromDate,
						ToDate: toDate
					},
					success: function(resp) {
						var result = Ext.util.JSON.decode(resp.responseText);
						if (result.success == true){
							msg(PROCESS_DATA, PROCESS_DATA_WAS_COMPLETED_SUCCESSFUL);
						} else {
							msg(PROCESS_DATA, result.message || result.msg || 'Error', Ext.Msg.ERROR);
						}
					},
					failure: function(){
						Ext.Msg.hide();
					}
				});
			}
		},{
			text: CANCEL,
			hidden: menuVertical == 'Yes' ? true : false,
			handler: function(){
				window.location.href = 'index.php';
			}
		}]
	});

	var msg = function(title, msgText, icon){
		Ext.Msg.show({
			title: title,
			msg: msgText,
			minWidth: 200,
			modal: true,
			icon: (icon != null) ? icon : Ext.Msg.INFO,
			buttons: Ext.Msg.OK
		});
	};

});
