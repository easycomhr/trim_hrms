Ext.onReady(function(){
	var selected_salary;

	var date_format_string = 'd/m/Y';
	function formatDate(value){
		try{
			return value ? ( (value.dateFormat(date_format_string) != '01/01/1970') ? value.dateFormat(date_format_string):'' ) : '';
		}catch(e){}
	};

	var storeDepartment = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: "rows",
			id: "departmentid",
			fields: ['departmentid', 'departmentname']
		}),
		proxy: new Ext.data.HttpProxy({
			url: 'CalculateSalary_Data.php?store=YES'
		}),
		autoLoad: true,
		sortInfo:{field:'departmentname', direction:'ASC'}
	});

	var currentYear = new Date().format('Y');
	var currentMonth = new Date().format('n');
	var array_year = new Array();
	var index = 0;
	for(i = currentYear - 5; i <= currentYear; i ++){
		array_year[index++] = new Array(i, i);
	}

	var years = new Ext.data.SimpleStore({
		fields: ['id', 'name'],
		data : array_year
	});
	var months = new Ext.data.SimpleStore({
		fields: ['id', 'name'],
		data : [['1','1'],['2','2'],['3','3'],['4','4'],['5','5'],['6','6'],['7','7'],['8','8'],['9','9'],['10','10'],['11','11'],['12','12']]
	});

	var storeTypes = new Ext.data.SimpleStore({
		fields: ['id', 'name'],
		data : [['1', FINAL_PROCESSED_TIMESHEET],['2', CALCULATE_SALARY]]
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
			direction: 'ASC'
		}
	});

	var payroll = new Ext.FormPanel({
		frame:true,
		title: CALCULATE_MANAGEMENT,
		bodyStyle: 'padding:5px 5px 0px 0px',
		width: 280,
		renderTo:'approveOTLeave',

		items: [{
			xtype:'fieldset',
			title: OPTION,
			autoHeight:true,
			labelWidth: 100,
			style:'margin-left: 4px;',
			items :[{
				xtype: 'combo',
				store: storeTypes,
				displayField: 'name',
				valueField : 'id',
				mode: 'local',
				triggerAction: 'all',
				emptyText: CALCULATE_TYPE,
				fieldLabel: CALCULATE_TYPE,
				editable: true,
				width: 117,
				id: 'typeId',
				hiddenName: 'type_id'
			},{
				xtype: 'combo',
				store: store_salary_periods,
				displayField: 'salaryperiodname',
				valueField : 'id',
				mode: 'local',
				triggerAction: 'all',
				emptyText: SALARY_PERIOD,
				fieldLabel: SALARY_PERIOD,
				editable: false,
				width: 117,
				id: 'salaryperiods',
				hiddenName: 'salaryperiod_id',
				listeners: {
					select: function(combo, record, index){
						Ext.get('FromDate').dom.innerHTML = FROM_DATE+": " + record.data.fromdate.dateFormat('d/m/Y');
						Ext.get('Todate').dom.innerHTML = TO_DATE+": " + record.data.todate.dateFormat('d/m/Y');
						Ext.get('StandardWorkingDay').dom.innerHTML = STANDARD_WORKING_DAY+":    " + record.data.standardworkingday;
						selected_salary = record.data;
					}
				}
			},{
				xtype: 'label',
				name: 'FromDate',
				height: 20,
				id: 'FromDate',
				cls: 'x-form-item-label x-form-item',
				text: FROM_DATE+':'
			},{
				xtype: 'label',
				name: 'Todate',
				height: 20,
				id: 'Todate',
				cls: 'x-form-item-label x-form-item',
				text: TO_DATE+':'
			},{
				xtype: 'label',
				height: 16,
				name: 'StandardWorkingDay',
				id: 'StandardWorkingDay',
				cls: 'x-form-item-label x-form-item',
				text: STANDARD_WORKING_DAY+':'
			}]
		},{
			xtype:'fieldset',
			title: APPROVE_BY,
			autoHeight:true,
			style:'margin-left: 4px;',
			items :[{
				layout:'column',
				items:[{
					columnWidth:.44,
					layout: 'form',
					labelWidth: 60,
					width:100,
					items: [{
						hideLabel: true,
						boxLabel : EMPLOYEE_ID,
						name : 'exportBy',
						xtype : 'radio',
						id : 'exportByEmpId',
						inputValue : 'EmployeeID',
						listeners: {
							check: function(checkbox, checked){
								if (checked){
									payroll.getForm().findField('byEmployeeID').setDisabled(false);
									payroll.getForm().findField('byDepartment').setDisabled(true);
								}
							}
						}
					},{

						hideLabel: true,
						boxLabel : DEPARTMENT,
						name : 'exportBy',
						xtype : 'radio',
						id : 'exportByDept',
						inputValue : 'Department',
						listeners: {
							check: function(checkbox, checked){
								if (checked){
									payroll.getForm().findField('byEmployeeID').setDisabled(true);
									payroll.getForm().findField('byDepartment').setDisabled(false);
								}
							}
						}
					},{
						hideLabel: true,
						boxLabel : ALL,
						name : 'exportBy',
						id : 'exportByAll',
						xtype : 'radio',
						inputValue : 'All',
						checked: true,
						listeners: {
							check: function(checkbox, checked){
								if (checked){
									payroll.getForm().findField('byEmployeeID').setDisabled(true);
									payroll.getForm().findField('byDepartment').setDisabled(true);
								}
							}
						}
					}]
				},{
					columnWidth:.56,
					layout: 'form',
					width:100,
					items: [{
						hideLabel: true,
						xtype:'textfield',
						width: 117,
						name: 'byEmployeeID',
						disabled: true
					},{
						xtype : 'combo',
						width: 117,
						name : 'byDepartment',
						hideLabel  : true,
						store: storeDepartment,
						valueField: 'departmentid',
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
		}],

		buttons: [{
			text: MAKE,
			id: 'Make',
			disabled: false,
			handler: function(){

				var salPeriod = payroll.getForm().findField('salaryperiods').getValue();
				var types = payroll.getForm().findField('typeId').getValue();

				var condition = '';

				if(types == ''){

					Ext.Msg.show({
						title: IMPORTANT,
						msg: PLEASE_SELECT + ' ' + CALCULATE_TYPE,
						minWidth: 230,
						modal: true,
						icon: Ext.Msg.INFO,
						buttons: Ext.Msg.OK
					});

					return;

				}else if(salPeriod == null || salPeriod == '' || salPeriod == 'Sal Periods'){

					Ext.Msg.show({
						title: IMPORTANT,
						msg: PLEASE_SELECT + ' ' + SALARY_PERIOD,
						minWidth: 230,
						modal: true,
						icon: Ext.Msg.INFO,
						buttons: Ext.Msg.OK
					});

					return;

				}else if (payroll.getForm().findField('exportByEmpId').checked){
					if (payroll.getForm().findField('byEmployeeID').getValue()=='' || payroll.getForm().findField('byEmployeeID').getValue() == null){
						Ext.Msg.show({
							title: IMPORTANT,
							msg: PLEASE_INPUT_EMPLOYEE_ID,
							minWidth: 230,
							modal: true,
							icon: Ext.Msg.INFO,
							buttons: Ext.Msg.OK
						});
						return;
					}
					radioSelected = 'EmployeeID';
					condition = '&EmployeeID=' + payroll.getForm().findField('byEmployeeID').getValue();
				}else if(payroll.getForm().findField('exportByDept').checked){
					if (payroll.getForm().findField('byDepartment').getValue() == '' || payroll.getForm().findField('byDepartment').getValue() == null){
						Ext.Msg.show({
							title: IMPORTANT,
							msg: PLEASE_SELECT+' '+DEPARTMENT,
							minWidth: 200,
							modal: true,
							icon: Ext.Msg.INFO,
							buttons: Ext.Msg.OK
						});
						return;
					}
					radioSelected = 'Department';
					condition = '&department=' + payroll.getForm().findField('byDepartment').getValue();
				}else if(payroll.getForm().findField('exportByAll').checked){
					radioSelected = 'All';
				}

				var url = '';
				var title = '';
				var msg = '';

				if(types == 1){
					url = 'ProcessedTimesheet_Data.php?ApproveBy=' + radioSelected + condition;
					title = FINAL_PROCESSED_TIMESHEET;
					msg = FINAL_PROCESSED_TIMESHEET+' '+SUCCESSFUL;
				}else{
					url = 'CalculateSalary_Data.php?ApproveBy=' + radioSelected + condition;
					title = CALCULATE_SALARY;
					msg = CALCULATE_SALARY+' '+SUCCESSFUL;
				}

				Ext.Msg.wait(PLEASE_WAIT_MINUTE,PROCESSING);
				var conn = new Ext.data.Connection();
				conn.request({
					url: url,
					timeout: 3600000,
					params:{
						action: 'update',
						salPeriod: salPeriod
					},//save success
					success: function(resp,opt) {

						var success = Ext.util.JSON.decode(resp.responseText).success;
						if (success == true){

							Ext.Msg.show({
								title: title,
								msg: msg,
								minWidth: 250,
								modal: true,
								icon: Ext.Msg.INFO,
								buttons: Ext.Msg.OK,
								fn: function(btn){
									if(btn == 'ok' && types == 1){
										//showDetail(salPeriod);
									}
								}
							});

						}else{
							var status = Ext.util.JSON.decode(resp.responseText).status;
							if(status == 1){
								Ext.Msg.show({
									title: 'Tính Lương',
									msg: 'Tháng lương đã bị khóa',
									minWidth: 300,
									modal: true,
									icon: Ext.Msg.INFO,
									buttons: Ext.Msg.OK
								});
							}else{
								Ext.Msg.show({
									title: 'Lính lương',
									msg: 'Tính lương không thành công! ',
									minWidth: 300,
									modal: true,
									icon: Ext.Msg.INFO,
									buttons: Ext.Msg.OK
								});
							}
						}
					}
				});

			}
		},{
			text: PREVIEW,
			handler: function(){
				var salPeriod = payroll.getForm().findField('salaryperiods').getValue();

				if(salPeriod == ''){
					Ext.Msg.show({
						title: IMPORTANT,
						msg: PLEASE_SELECT+' '+SALARY_PERIOD,
						minWidth: 230,
						modal: true,
						icon: Ext.Msg.INFO,
						buttons: Ext.Msg.OK
					});

					return;
				}

				showDetail(salPeriod);
			}
		},{
			text: CANCEL,
			hidden: menuVertical == 'Yes' ? true : false,
			handler: function(){
				window.location.href='index.php';
			}
		}]
	});

	function showDetail(salPeriod){

		var fm = Ext.form;

		function formatNumber(number){
			number = '' + number;
			if (number.length > 3) {
				var mod = number.length % 3;
				var output = (mod > 0 ? (number.substring(0,mod)) : '');
				for (i=0 ; i < Math.floor(number.length / 3); i++) {
					if ((mod == 0) && (i == 0)){
						output += number.substring(mod+ 3 * i, mod + 3 * i + 3);
					}else{
						output+= ',' + number.substring(mod + 3 * i, mod + 3 * i + 3);
					}
				}
				return (output);
			}else{
				return number;
			}
		};

		var storeDepartment = new Ext.data.Store({
			reader: new Ext.data.JsonReader({
				root: "rows",
				id: "id",
				fields: ['id', 'name']
			}),
			proxy: new Ext.data.HttpProxy({
				url: 'FinalProcessedTimesheet_Data.php?action=department'
			}),
			autoLoad: true
		});

		var storePreview = new Ext.data.Store({
			reader: new Ext.data.JsonReader({
				totalProperty: 'results',
				root: "rows",
				id: "id",
				fields: ['id', 'userid', 'realname', 'departmentname', 'workdays', 'ot150hour', 'ot200hour', 'ot300hour',
					'unpaidleave', 'paidleave', 'earlyhour', 'latehour']
			}),
			proxy: new Ext.data.HttpProxy({
				url: 'FinalProcessedTimesheet_Data.php?action=get&period='+salPeriod
			}),
			autoLoad: false
		});

		var cm = new Ext.grid.ColumnModel([{
			header: EMPLOYEE_ID,
			dataIndex: 'userid',
			width: 75,
			align: 'center'
		},{
			header: FULL_NAME,
			dataIndex: 'realname',
			width: 140,
		},{
			header: DEPARTMENT,
			dataIndex: 'departmentname',
			width: 140,
		},{
			header: WORKING_DAY,
			dataIndex: 'workdays',
			width: 80,
			align: 'center',
			editor: new fm.NumberField({
				allowBlank: false
			})
		},{
			header: OT_150_HOUR,
			dataIndex: 'ot150hour',
			width: 80,
			align: 'center',
			editor: new fm.NumberField({
				allowBlank: false
			})
		},{
			header: OT_200_HOUR,
			dataIndex: 'ot200hour',
			width: 80,
			align: 'center',
			editor: new fm.NumberField({
				allowBlank: false
			})
		},{
			header: OT_300_HOUR,
			dataIndex: 'ot300hour',
			width: 80,
			align: 'center',
			editor: new fm.NumberField({
				allowBlank: false
			})
		},{
			header: UNPAID_LEAVE,
			dataIndex: 'unpaidleave',
			width: 80,
			align: 'center',
			editor: new fm.NumberField({
				allowBlank: false
			})
		},{
			header: PAID_LEAVE,
			dataIndex: 'paidleave',
			width: 80,
			align: 'center',
			editor: new fm.NumberField({
				allowBlank: false
			})
		},{
			header: OUT_EARLY_HOUR,
			dataIndex: 'earlyhour',
			width: 90,
			align: 'center',
			editor: new fm.NumberField({
				allowBlank: false
			})
		},{
			header: IN_LATE_HOUR,
			dataIndex: 'latehour',
			width: 90,
			align: 'center',
			editor: new fm.NumberField({
				allowBlank: false
			})
		}
		]);

		var gridPreview = new Ext.grid.EditorGridPanel({
			store: storePreview,
			cm: cm,
			width: 1050,
			height:376,
			loadMask : false,
			frame:true,
			trackMouseOver: false,
			listeners: {
				afteredit: function(e){
					var conn = new Ext.data.Connection();

					conn.request({
						url: 'FinalProcessedTimesheet_Data.php', params:{
							action: 'update_timesheet',
							id: e.record.id,
							field: e.field,
							value: e.value
						},
						success: function(resp,opt) {
							e.record.commit();
						},
						failure: function(resp,opt){
							e.record.reject();
						}
					});
				}
			},
			tbar:[{
				xtype: 'tbtext',
				text: DEPARTMENT+':'
			},new Ext.form.ComboBox({
				id:'cbDept',
				store: storeDepartment,
				displayField:'name',
				typeAhead: true,
				triggerAction: 'all',
				emptyText: DEPARTMENT,
				selectOnFocus:true,
				valueField: 'id',
				editable: false,
				width:160,
				listeners: {
					specialkey: function(s, e){
						if(e.getKey() == Ext.EventObject.ENTER)
							set_focus(s.id);
					}
				}
			}),{
				xtype: 'tbtext',
				text: 'Employee'
			},{
				xtype: 'textfield',
				id: 'EmployeeID',
				width: 70,
				listeners: {
					specialkey: function(s,e){
						if(e.getKey() == Ext.EventObject.ENTER){
							var userid = gridPreview.topToolbar.items.get('EmployeeID').getValue();

							if(userid == ''){
								Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+EMPLOYEE_ID);
								return;
							}

							storePreview.load({params:{ action: 'get', userid: userid, period: salPeriod}});
						}
					}
				}
			},'-',{
				xtype: 'tbbutton',
				text: FIND,
				id: 'btfind',
				tooltip: FILTER+' '+EMPLOYEE,
				cls:'x-btn-text-icon',
				icon: './js/settings/img/find.png',
				handler: function(){
					var userid = gridPreview.topToolbar.items.get('EmployeeID').getValue();
					var department_id = gridPreview.topToolbar.items.get('cbDept').getValue();

					storePreview.load({params:{ action: 'get', userid: userid, departmentid: department_id, period: salPeriod}});
				}
			},{
				xtype: 'tbfill'
			},{
				xtype: 'tbbutton',
				text: EXPORT_PAYROLL,
				tooltip: EXPORT_PAYROLL,
				cls:'x-btn-text-icon',
				icon: './js/settings/img/find.png',
				handler: function(){
					window.location.href = 'Payroll.php';
				}
			},{
				xtype: 'tbtext',
				text: '&nbsp;&nbsp;&nbsp;&nbsp;'
			}]
		});

		storePreview.load();

		new Ext.Window({
			title: FINAL_PROCESSED_TIMESHEET,
			width: 1050,
			closable: true,
			closeAction : 'hide',
			resizable: false,
			draggable: false,
			modal: true,
			items: [gridPreview],
			listeners: {
				close: function(p){
					formClosed = true;
				}
			}
		}).show();
	}
});