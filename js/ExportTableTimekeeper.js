Ext.onReady(function(){

	var currentDate = new Date();
	var currentYear = currentDate.format('Y');
	var currentMonth = currentDate.format('n');
	var currentPeriod = currentYear + '/' + currentMonth;
	
	var array_year = new Array();
	var index = 0;
	for(i = currentYear - 2; i <= currentYear + 1; i ++){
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
	
	var storeUsers = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
            totalProperty: 'results', 
            root: "rows", 
            id: "id",  
            fields: ['id', 'real_name']
        }),
        proxy: new Ext.data.HttpProxy({
            url: GET_MASTER_DATA_URL + '?action=getUser'
        }),
        autoLoad: true
    });
	
	var fp_report = new Ext.FormPanel({
        frame:true,
        title: 'Bảng công',
        bodyStyle:'padding:4px 2px 0',
        width: 265,
        renderTo:'exportreport',
        items: [{
        	xtype:'fieldset',
            title: '',
            autoHeight:true,
            labelWidth: 120,
            style:'margin-left: 4px;margin-right: 4px;',
            items: [{
                    layout: 'column',
    	            items: [{
    					layout: 'form',
    					labelWidth: 40,
    					items: [{
    				    	xtype : 'combo',
    				    	id: 'month',
    				    	fieldLabel  : "Tháng",
    						store: months,
    				        displayField:'name',
    				        typeAhead: true,
    				        mode: 'local',
    				        triggerAction: 'all',
    				        emptyText:'Tháng...',
    				        selectOnFocus:true,
    						editable: false,
    						value: currentMonth,
    				        width:45
    					}]
    					},{
    						layout: 'form',
    						labelWidth: 30,
    						bodyStyle: 'padding-left: 15px;',
    						items: [{
    					    	xtype : 'combo',
    					    	id: 'year',
    					    	fieldLabel  : "Năm",
    							store: years,
    					        displayField:'name',
    					        typeAhead: true,
    					        mode: 'local',
    					        triggerAction: 'all',
    					        emptyText:'Năm...',
    					        selectOnFocus:true,
    							editable: false,
    							value: currentYear,
    					        width:70
    						}]
    					}
    	            ]
            }]
        },{
            xtype:'fieldset',
            title: '',
            autoHeight:true,
			labelWidth: 120,
            style:'margin: 4px;',
            items :[{
	            	layout:'column',
	                items:[{
		                    columnWidth:.44,
		                    layout: 'form',
		                    labelWidth: 60,
		                    width:100,
		                    items: [{
		                    		hideLabel: true,
									boxLabel : 'Nhân viên',
									name : 'exportBy',
									xtype : 'radio',
									id : 'exportByEmpId',
									inputValue : 'EmployeeID',
									listeners: { 
		                    			check: function(checkbox, checked){ 
		                    				if (checked){
		                    					fp_report.getForm().findField('byEmployeeID').setDisabled(false);
		                    					fp_report.getForm().findField('byDepartment').setDisabled(true);
		                    				}
		                    			}
		                    		}
			                    },{
			                    	hideLabel: true,
									boxLabel : 'Phòng ban',
									name : 'exportBy',
									xtype : 'radio',
									id : 'exportByDept',
									inputValue : 'Department',
									listeners: { 
		                    			check: function(checkbox, checked){
			                    			if (checked){
			                    				fp_report.getForm().findField('byEmployeeID').setDisabled(true);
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
			                    				fp_report.getForm().findField('byEmployeeID').setDisabled(true);
			                    				fp_report.getForm().findField('byDepartment').setDisabled(true);
			                    			}
		                    			}
		                    		}
			                    }]
		                },{
		                    columnWidth:.56,
		                    layout: 'form',
		                    width:100,
		                    items: [new Ext.form.ComboBox({
			            	        id:'byEmployeeID',
			            			store: storeUsers,
			            	        typeAhead: true,
			            	        mode: 'local',
			            	        triggerAction: 'all',
			            	        emptyText: '',
			            	        hideLabel  : true,
			            	        selectOnFocus:true,
			            			displayField:'real_name',
			                    	valueField: 'id',
			            			editable: true,
			            			disabled: true,
			            			width: 117
			            	    }),{
			                    	xtype : 'combo',
				                	width: 117,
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
        }/*,{
			xtype: 'button',
			value: 'Export',
			text: 'Xuất báo cáo',
			style: 'margin-left: 35px;',
			id: 'export_button',
			handler : function() {
				}
		},{
			xtype: 'button',
			value: 'Export',
			text: 'Tổng hợp phép',
			style: 'margin-left: 5px;',
			id: 'process_button',
			handler : function() {

			}
		}*/
		],
		buttons: [{
			text: 'Xuất báo cáo',
			handler: function(){
				var month = fp_report.getForm().findField('month').getValue();
				var year = fp_report.getForm().findField('year').getValue();
				var deparmentid;
				var employeeid;

				if(employeeid = fp_report.getForm().findField('exportByEmpId').checked == true){

					employeeid = fp_report.getForm().findField('byEmployeeID').getValue();
					deparmentid = '';

				}else if(employeeid = fp_report.getForm().findField('exportByDept').checked == true){

					deparmentid = fp_report.getForm().findField('departmentid').getValue();
					employeeid = '';

				}else if(employeeid = fp_report.getForm().findField('exportByAll').checked == true){

					deparmentid = '';
					employeeid = '';
				}

				window.location.href = 'ExportTableTimekeeper_Data.php?month='+month+'&year='+year+'&departmentid='+deparmentid+'&employeeid='+employeeid;
			}
		},{
			text: 'Tổng hợp phép',
			handler: function(){
				var month = fp_report.getForm().findField('month').getValue();
				var year = fp_report.getForm().findField('year').getValue();

				var curDate = new Date();
				var curMonth = curDate.getMonth() + 1;

				if(curMonth - month > 1 || curMonth < month){
					Ext.Msg.show({
						title: 'Lỗi',
						msg: 'Chỉ được tổng hợp phép của kỳ lương hiện tại',
						minWidth: 300,
						modal: true,
						icon: Ext.Msg.ERROR,
						buttons: Ext.Msg.OK
					});
					return;
				}
				Ext.Msg.show({
					title: 'Xác nhận',
					buttons: Ext.MessageBox.YESNO,
					icon: Ext.MessageBox.QUESTION,
					msg: 'Tổng hợp phép của tháng '+month+' năm '+year+'?',
					fn: function(btn){
						if (btn == 'yes'){
							Ext.Msg.wait('Vui lòng đợi trong giây lát', 'Đang xử lý');
							var conn = new Ext.data.Connection();
							conn.request({
								url: 'ProcessAnnualPerMonth.php',
								timeout: 3600000,
								params:{
									action: 'process',
									month: month,
									year: year
								},//save success
								success: function(resp,opt) {

									var success = Ext.util.JSON.decode(resp.responseText).success;
									if (success == true){
										Ext.Msg.show({
											title: 'Tổng hợp phép',
											msg: 'Tổng hợp phép thành công! ',
											minWidth: 250,
											modal: true,
											icon: Ext.Msg.INFO,
											buttons: Ext.Msg.OK
										});

									}else{
										Ext.Msg.show({
											title: 'Tổng hợp phép',
											msg: 'Tổng hợp không thành công! ',
											minWidth: 300,
											modal: true,
											icon: Ext.Msg.INFO,
											buttons: Ext.Msg.OK
										});
									}
								}
							});
						}
					}
				});
			}
		}]
	});
});