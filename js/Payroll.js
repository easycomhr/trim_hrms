Ext.onReady(function(){
	
	var selected_salary;
	
	var storeDepartment = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              root: "rows", // The property which contains an Array of row objects
			  id: "departmentid",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'departmentname']
           }),
        proxy: new Ext.data.HttpProxy({
			url: GET_MASTER_DATA_URL+'?action=getDepartment'
		}),
		autoLoad: true,
		sortInfo:{field:'departmentname', direction:'ASC'}
    });

	var storeOffice = new Ext.data.SimpleStore({
		fields:['id', 'name'],
		data: [['1', 'Hà Nội'], ['2', 'TPHCM + VSIP']]
	});

	var store_salary_periods = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
            totalProperty: 'results', // The property which contains the total dataset size (optional)
            root: "rows", // The property which contains an Array of row objects
            id: "id", // The property within each row object that provides an ID for the record (optional)
            fields: ['id', 'salaryperiodname', {name: 'fromdate', type:'date', dateFormat:'Y-m-d'}, {name: 'todate', type:'date', dateFormat: 'Y-m-d'}, 'standardworkingday', 'is_month13']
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
	
	var payroll = new Ext.FormPanel({
        frame:true,
        title: EXPORT_PAYROLL,
        bodyStyle:'padding:5px 5px 0',
        width: 320,
        renderTo:'export-payroll',

        items: [{
            xtype:'fieldset',
            title: GENERAL,
            autoHeight:true,
            labelWidth: 130,
            items :[{
	            	xtype: 'combo',
					store: store_salary_periods,
					displayField: 'salaryperiodname',
					valueField : 'id',
					typeAhead: true,
					mode: 'local',
					forceSelection: true,
					triggerAction: 'all',
					emptyText:SALARY_PERIOD,
					fieldLabel: SALARY_PERIOD,
					editable: false,
					width:140,
					minListWidth: 100,
					id: 'salaryperiods',
					lazyRender:     true,
					hiddenName: 'salaryperiod_id',
					selectOnFocus:true,
					listeners: {
						  select: function(combo, record, index){
            				//console.log(record);
							Ext.get('FromDate').dom.innerHTML = FROM_DATE + ": " + record.data.fromdate.dateFormat('d/m/Y');
							Ext.get('Todate').dom.innerHTML = TO_DATE + ": " + record.data.todate.dateFormat('d/m/Y');
							Ext.get('StandardWorkingDay').dom.innerHTML = STANDARD_WORKING_DAY + ": " + record.data.standardworkingday;
							selected_salary = record.data;
		                }
					}           		
                },{
                	layout: 'column',
    				defaults: {border: false},
    				items:[{
	    					xtype:'fieldset',
	    					columnWidth:.5,
	    					height: Ext.isIE ? 22 : 42,
	    					items:[{
	    							xtype: 'label',
	                    			name: 'FromDate',
	    							id: 'FromDate',
	    							cls: 'x-form-item-label x-form-item',
	    							text: FROM_DATE+':'
	    						}]
    					},{
    						xtype:'fieldset',
    						columnWidth:.5,
    						height: Ext.isIE ? 22 : 42,
	    					items:[{
	    						xtype: 'label',
	                    		name: 'Todate',
	    						id: 'Todate',
	    						cls: 'x-form-item-label x-form-item',
	    						text: TO_DATE+':'
	    					}]
    					}]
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
            title: EXPORT_BY,
			disabled: readOnly,
			hidden: readOnly,
            autoHeight:true,
            items :[{
	            	layout:'column',
	                items:[{
		                    columnWidth:.56,
		                    layout: 'form',
		                    labelWidth: 100,
		                    width:100,
		                    items: [{
		                    		hideLabel: true,
									boxLabel : EXPORT_BY+' '+EMPLOYEE_ID,
									name : 'exportBy',
									xtype : 'radio',
									id : 'exportByEmpId',
									inputValue : 'EmployeeID',
									listeners: {
		                    			check: function(checkbox, checked){ 
		                    				if (checked){
		                    					payroll.getForm().findField('byEmployeeID').setDisabled(false);
		                    					payroll.getForm().findField('byDepartment').setDisabled(true);
												payroll.getForm().findField('byOffice').setDisabled(true);
		                    				}
		                    			}
		                    		}
			                    },{
			                    	hideLabel: true,
									boxLabel : EXPORT_BY+' '+DEPARTMENT,
									name : 'exportBy',
									xtype : 'radio',
									id : 'exportByDept',
									inputValue : 'Department',
									listeners: {
		                    			check: function(checkbox, checked){
			                    			if (checked){
			                    				payroll.getForm().findField('byEmployeeID').setDisabled(true);
			                    				payroll.getForm().findField('byDepartment').setDisabled(false);
												payroll.getForm().findField('byOffice').setDisabled(true);
			                    			}
		                    			}
		                    		}
			                    },{
								hideLabel: true,
								boxLabel : EXPORT_BY+' khu vực',
								name : 'exportBy',
								xtype : 'radio',
								id : 'exportByOff',
								inputValue : 'KV',
								listeners: {
									check: function(checkbox, checked){
										if (checked){
											payroll.getForm().findField('byEmployeeID').setDisabled(true);
											payroll.getForm().findField('byDepartment').setDisabled(true);
											payroll.getForm().findField('byOffice').setDisabled(false);
										}
									}
								}
							},{
			                    	hideLabel: true,
									boxLabel : EXPORT_ALL,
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
												payroll.getForm().findField('byOffice').setDisabled(true);
			                    			}
		                    			}
		                    		}
			                    }]
		                },{
		                    columnWidth:.44,
		                    layout: 'form',
		                    labelWidth: 34,
		                    width:100,
		                    items: [{
			                    	hideLabel: true,
				                    xtype:'textfield',
				                    width: 120,
				                    name: 'byEmployeeID',
				                    disabled: true
			                    },{
			                    	xtype : 'combo',
				                	width: 120,
									name: 'byDepartment',
									hideLabel : true,
									store: storeDepartment,
									valueField: 'id',
									displayField: 'departmentname',
									mode: 'local',
									minListWidth: '120',
									typeAhead: true,
									disabled: true
			                    },{
									xtype : 'combo',
									width: 120,
									name : 'byOffice',
									hideLabel  : true,
									store: storeOffice,
									valueField: 'id',
									displayField: 'name',
									mode: 'local',
									minListWidth: '120',
									typeAhead: true,
									triggerAction: 'all',
									editable: true,
									disabled: true
								}]
	                	}]
                }]
        },{
            xtype:'fieldset',
            title: OPTION,
            autoHeight:true,
            items :[{
	            	layout: 'column',
					defaults: {border: false},
					items:[{
	    					xtype:'fieldset',
	    					columnWidth:.58,
	    					height: Ext.isIE ? 26 : 42,
	    					items:[{
	    							hideLabel: true,
		    						boxLabel : 'Xuất phiếu lương',
		    						name : 'Option',
		    						xtype : 'radio',
		    						id : 'exportPayrollDetail'
	    						}]
						},{
							columnWidth:.42,
	    					xtype:'fieldset',
	    					height: Ext.isIE ? 26 : 42,
	    					items:[{
		    						hideLabel: true,
		    						boxLabel : EXPORT_PAYROLL_FULL,
		    						name : 'Option',
		    						xtype : 'radio',
		    						id : 'exportPayrollFull',
									checked: true
	    					}]
						}]
            	}]
        }],

        buttons: [{
            text: EXPORT,
            handler: function(){

        		if (selected_salary == null){
        			Ext.Msg.alert(IMPORTANT, PLEASE_SELECT+' '+SALARY_PERIOD);
        			return;
        		}

				var is13thMonth = selected_salary.is_month13;
	    		var period = payroll.getForm().findField('salaryperiods').getValue();
	    		var condition = '';
	    		
	    		condition += '&period=' + period;
        		if (payroll.getForm().findField('exportByEmpId').checked){
        			if (payroll.getForm().findField('byEmployeeID').getValue()=='' || payroll.getForm().findField('byEmployeeID').getValue() == null){
        				Ext.Msg.alert(IMPORTANT, PLEASE_INPUT_EMPLOYEE_ID);
            			return;
        			}	
        			radioSelected = 'EmployeeID';
        			condition += '&employeeID=' + payroll.getForm().findField('byEmployeeID').getValue(); 
        		}else if(payroll.getForm().findField('exportByDept').checked){
        			if (payroll.getForm().findField('byDepartment').getValue() == '' || payroll.getForm().findField('byDepartment').getValue() == null){
        				Ext.Msg.alert(IMPORTANT, PLEASE_SELECT+' Department');
            			return;
        			}	
        			radioSelected = 'Department';
        			condition += '&department=' + payroll.getForm().findField('byDepartment').getValue();
        		}else if(payroll.getForm().findField('exportByOff').checked){
					if (payroll.getForm().findField('byOffice').getValue() == '' || payroll.getForm().findField('byOffice').getValue() == null){
						Ext.Msg.alert(IMPORTANT, PLEASE_SELECT+' khu vực');
						return;
					}
					radioSelected = 'Office';
					condition += '&office=' + payroll.getForm().findField('byOffice').getValue();
				}else if(payroll.getForm().findField('exportByAll').checked){
        			radioSelected = 'All';
        		}
        		
        		if(payroll.getForm().findField('exportPayrollDetail').checked){

					if(is13thMonth == 1){
						window.location.href='ExportTableSalary13thDetail.php?exportBy='+radioSelected+condition;
					}else{
						window.location.href='ExportTableSalaryDetail.php?exportBy='+radioSelected+condition;
					}

        		}else{

					if(is13thMonth == 1){
						window.location.href='ExportTableSalary13thFull.php?exportBy='+radioSelected+condition;
					}else{
						window.location.href='ExportTableSalaryFull.php?exportBy='+radioSelected+condition;
					}

        		}
        		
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
            hidden: menuVertical == 'Yes'?true:false,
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
		}

		var storePreview = new Ext.data.Store({
			reader: new Ext.data.JsonReader({
				totalProperty: 'results',
				root: "rows",
				id: "id",
				fields: ['id', 'userid', 'realname', 'departmentname', 'workdays', 'ot150hour', 'ot200hour', 'ot300hour', 'otnewhour',
					'nightshifthour', 'unpaidleave', 'paidleave', 'earlyhour', 'latehour']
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
			width: 140
		},{
			header: DEPARTMENT,
			dataIndex: 'departmentname',
			width: 140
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
			header: OT_OTH_HOUR,
			dataIndex: 'otnewhour',
			width: 80,
			align: 'center',
			editor: new fm.NumberField({
				allowBlank: false
			})
		},{
			header: NIGHT_SHIFT_HOUR,
			dataIndex: 'nightshifthour',
			width: 90,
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
			width: 1220,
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

					if(userid == ''){
						Ext.Msg.alert(WARNING, PLEASE_ENTER + ' ' + EMPLOYEE_ID);
						return;
					}

					storePreview.load({params:{ action: 'get', userid: userid, period: salPeriod}});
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
			width: 1220,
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