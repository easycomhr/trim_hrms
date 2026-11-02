Ext.onReady(function(){
	
	var currentDate = new Date();
	var currentYear = currentDate.format('Y');
	var currentMonth = currentDate.format('n');
	
	var contract = new Ext.data.SimpleStore({
        fields: ['id', 'name'],
        data : [['0', '--Chọn HĐ--'],['1','Hợp đồng chính thức'],['2','Hợp đồng thử việc'], ['3','Phụ lục hợp đồng']]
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

	var fp_report = new Ext.FormPanel({
        frame:true,
        title: 'Xuất hợp đồng lao động',
        bodyStyle:'padding:5px 5px 0px 5px;',
        width: 300,
        renderTo:'export-contract',
        items: [{
            xtype:'fieldset',
            autoHeight:true,
            style:'margin-bottom:6px;',
            width: 277,
	        items: [{
		            layout: 'form',
		    		labelWidth: 70,
		    		width: 277,
		    		items: [{
		    	       	fieldLabel: 'Từ ngày',
		    	        xtype:'datefield',
		    	        width: 182,
		    	        allowBlank: false,
		    			format: date_format_string,
		    			id: 'fromdate',
		    			value: currentDate
		    		},{
		    	       	fieldLabel: 'Đến ngày',
		    	        xtype:'datefield',
		    	        width: 182,
		    	        allowBlank: false,
		    			format: date_format_string,
		    			id: 'todate',
		    			value: currentDate
		    		},{
						xtype : 'combo',
						width: 182,
						name : 'byDepartment',
						fieldLabel: 'Bộ phận',
						store: storeDepartment,
						id: 'departmentid',
						valueField: 'id',
						displayField: 'departmentname',
						mode: 'local',
						minListWidth: '120',
						typeAhead: true,
						triggerAction: 'all',
						editable: false
					},{
						fieldLabel: 'Mã NV',
						xtype:'textfield',
						width: 182,
						name: 'employeeid'
					},{
		    			xtype : 'combo',
	                	width: 182,
						id : 'contracid',
						fieldLabel: 'Loại HĐ',
						store: contract,
						valueField: 'id',
						displayField: 'name',
						mode: 'local',
						minListWidth: '100',
						typeAhead: true,
	       				triggerAction: 'all',
						editable: false
		    		}]
		        },{
                    xtype:'fieldset',
                    title: 'Option',
                    hidden : false,
                    autoHeight:true,
                    items :[{
						hideLabel: true,
						boxLabel : 'Có thời hạn',
						name : 'Option',
						xtype : 'radio',
						id : 'exportDefinite'
					},{
						hideLabel: true,
						boxLabel : 'Vô thời hạn',
						name : 'Option',
						xtype : 'radio',
						id : 'exportOther'
					},{
						hideLabel: true,
						boxLabel : 'Tất cả',
						name : 'Option',
						xtype : 'radio',
						id : 'exportAll',
						checked: true
					}]
                }]
        	}],
		buttons: [{
			text: 'Xuất báo cáo',
			handler: function(){
				if(fp_report.getForm().findField('contracid').getValue() == 0){
					Ext.Msg.alert('Warning', 'Vui lòng chọn form hợp đồng cần xuất!');
					return;
				}

				var fromdate = fp_report.getForm().findField('fromdate').getValue().dateFormat('Y-m-d');
				var todate = fp_report.getForm().findField('todate').getValue().dateFormat('Y-m-d');
				var departmentid = fp_report.getForm().findField('departmentid').getValue();
				var employeeid = fp_report.getForm().findField('employeeid').getValue();
				var contractid = fp_report.getForm().findField('contracid').getValue();

				var type = '';
				if(fp_report.getForm().findField('exportDefinite').checked){
					type = 'definite';
				}else if(fp_report.getForm().findField('exportOther').checked){
					type = 'indefinite';
				}else{
					type = 'all';
				}

				window.location.href = 'ExportContracts_Data.php?from_date='+fromdate+'&to_date='+todate+'&user_id='+employeeid+'&department_id='+departmentid+'&contract_id='+contractid+'&type='+type;
			}
		}]
		});
	
	fp_report.getForm().findField('contracid').setValue('0');
});