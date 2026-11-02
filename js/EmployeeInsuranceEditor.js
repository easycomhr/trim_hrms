Ext.onReady(function(){
	var fm = Ext.form;
	var date_format_string = 'd/m/Y';
	var new_insert_id = 0; 
	var insert_id = 0;
	var username = '';
	var date = new Date();
	var currentDay = date.getDate().toString();
	var currentMonth = (date.getMonth()+1).toString();
	var currentYear = date.getFullYear().toString();
	if(currentMonth.length == 1){
		currentMonth = '0'+currentMonth;
	}
	var currentDate = currentDay+'/'+currentMonth+'/'+currentYear;
	
	function date_format(value){
		try{
			
			return value ? ( (value.dateFormat(date_format_string) != '01/01/1970') ? value.dateFormat(date_format_string):'' ) : '';
			
		}catch(e){}
		
    }
	
	var recordInsurance = new Ext.data.Record.create([
		     	  	                        	             'id',
		     	  	                        	             'insurancenumber',
		     	  	                        	             'sidate',
		     	  	                        	             'siplace',
		     	  	                        	             'healthcareinsurancenumber',
		     	  	                        	             'healthplace',
		     	  	                        	             'userid',
		     	  	                        	             'realname',
		     	  	                        	             'idnumber',
		     	  	                        	             'terminatedate'
		     	  	                        	             ]);
    
    var storeInsurance = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            root: "rows",
			id: "id",
			fields: ['id', 'insurancenumber', {name: 'sidate',type: 'date', dateFormat: 'Y-m-d'}, 'siplace', 'healthcareinsurancenumber', 'healthplace', 'userid', 'realname', 'idnumber',{name: 'terminatedate',type: 'date', dateFormat: 'Y-m-d'}]
        }),
        proxy: new Ext.data.HttpProxy({
        	url: 'EmployeeInsuranceEditor_Data.php?action=get&type=insurance'
        }),
        autoLoad: true
	});
    
    var cm_Allowance_Kind = new Ext.grid.ColumnModel([{
			header: EMPLOYEE_ID,
			dataIndex: 'userid',
			menuDisabled: true,
			width: 60
		},{
			header: REAL_NAME,
			dataIndex: 'realname',
			menuDisabled: true,
			width: 105
		},{
			header: ID_NUMBER,
			dataIndex: 'idnumber',
			menuDisabled: true,
			width: 70
		},{
			header: SI_NO,
			dataIndex: 'insurancenumber',
			menuDisabled: true,
			editable: !readOnly,
			width: 80,
			editor: new fm.TextField({
	            allowBlank: false
	        })
		},{
			header: SI_DATE,
			dataIndex: 'sidate',
			renderer: date_format,
			editable: !readOnly,
			menuDisabled: true,
			width: 70,
			editor: new fm.DateField({
		       	   allowBlank: true, 
		       	   format: date_format_string
	        })
		},{
			header: SI_PLACE,
			dataIndex: 'siplace',
			menuDisabled: true,
			editable: !readOnly,
			width: 105,
			editor: new fm.TextField({
	            allowBlank: false
	        })
		},{
			header: HEALTH_NO,
			dataIndex: 'healthcareinsurancenumber',
			menuDisabled: true,
			width: 105,
			editable: !readOnly,
			editor: new fm.TextField({
	            allowBlank: false
	        })
		},{
			header: HEALTH_PLACE,
			dataIndex: 'healthplace',
			menuDisabled: true,
			width: 95,
			editable: !readOnly,
			editor: new fm.TextField({
	            allowBlank: false
	        })
		},{
			header: TERMINATE_DATE,
			dataIndex: 'terminatedate',
			renderer: date_format,
			menuDisabled: true,
			width: 80
		}
	]);

    var grid_insurances = new Ext.grid.EditorGridPanel({
    	title: EMPLOYEE_INSURANCES,
		id: 'grid_insurances',
	    store: storeInsurance,
	    cm: cm_Allowance_Kind,
	    width: 800,
	    renderTo: 'insurance_management',
	    height:400,
		loadMask : false,
	    frame:true,
	    trackMouseOver: false,
	    sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),listeners: {
			afteredit: function(e, rec){
	    	if(e.field == 'sidate'){
				e.value = e.value.dateFormat('Y-m-d')
			}
			var conn = new Ext.data.Connection();
			var update_id = e.record.data.id;
			conn.request({
				url: 'EmployeeInsuranceEditor_Data.php', 
				params:{
					type: 'insurance',
					action: 'update',
					id: update_id,
					field: e.field,
					value: e.value
				},
				
				success: function(resp,opt) {
					e.grid.getStore().commitChanges();
					var result = Ext.util.JSON.decode(resp.responseText);
					if(result.error){
						Ext.Msg.alert(ERROR, result.error);
						e.record.reject();
					}else{
						e.record.commit();
					}	
				},
					failure: function(resp,opt){
						e.record.reject();
					}
				});
			}
		},
		keys: [{
			key: 46,
			fn: function(key,e){
				if(readOnly == false){
					var sm = grid_insurances.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+INSURANCE_NUMBER+' '+ sel.data.SIno +' '+EMPLOYEE+' '+ username + '?',
							fn: function(btn){
								if (btn == 'yes'){
									var conn = new Ext.data.Connection();
								 	conn.request({
								 		url: 'EmployeeInsuranceEditor_Data.php',
								 		params: {
								 			action: 'delete',
								 			id: sel.data.id,
								 			type: 'insurance'
							 			},
							 			success: function(resp,opt){
								 			var result = Ext.util.JSON.decode(resp.responseText);
								 			if(result.error){
												warning(WARNING, result.error);
								 			}else{
								 				grid_insurances.getStore().commitChanges();
								 				grid_insurances.getStore().remove(sel);	
								 			}
							 			},
							 			failure: function(resp,opt){
							 				Ext.Msg.alert(ERROR, UNABLE_TO_DELETE_WORK_SHIFT);
							 			}
								 	});
								}
							}
						});
					}
				}
			}
		}],
		tbar: [{
				xtype: 'tbtext', 
				text: EMPLOYEE_ID
			},{
				xtype: 'textfield',
				id: 'txtEmpID',
				width: 90,
				listeners: {
					specialkey: function(s, e){
						if(e.getKey() == Ext.EventObject.ENTER){
							if(grid_insurances.topToolbar.items.get('txtEmpID').getValue() == null || grid_insurances.topToolbar.items.get('txtEmpID').getValue() == ''){
								Ext.Msg.show({title: WARNING, 
						            msg: PLEASE_ENTER+' '+EMPLOYEE_ID,
						            minWidth: 250,
						            modal: true,
						            icon: Ext.Msg.WARNING,
						            buttons: Ext.Msg.OK});
							}else{
								var userid = grid_insurances.topToolbar.items.get('txtEmpID').getValue();
								storeInsurance.load({params:{type:'insurance', userid: userid, action: 'get'}});
							}
						}
						
					}
				}
			},{
				xtype: 'tbtext',
				text: 'Họ tên'
			},{
				xtype: 'textfield',
				id: 'fullname',
				width: 100,
				listeners: {
					specialkey: function(s,e){
						if(e.getKey() == Ext.EventObject.ENTER){
							var userName = grid_insurances.topToolbar.items.get('fullname').getValue();
							if(userName == ''){
								Ext.Msg.alert(WARNING, PLEASE_ENTER + ' Họ tên');
								return;
							}
							storeInsurance.load({params:{type:'insurance', username: userName, action: 'get'}});
						}
					}
				}
			}, '-',{
				id: 'btnFind',
				xtype: 'tbbutton',
				text: FIND,
				tooltip: FIND_ALL_ALLOWANCE_OF_USER,
				cls:'x-btn-text-icon',
				icon: './js/settings/img/find.png',
				handler: function(){
					
					var userid = grid_insurances.topToolbar.items.get('txtEmpID').getValue();
					var userName = grid_insurances.topToolbar.items.get('fullname').getValue();
					if(userid == '' && userName == ''){
						Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+EMPLOYEE_ID+' '+OR+ ' Họ Tên');
						return;
					}
					storeInsurance.load({params:{type:'insurance', userid: userid, username: userName, action: 'get'}});
				
				}
			}
		],
		bbar: [{
			id: 'add_country',
			text: ADD_NEW,
			disabled: readOnly,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
					var conn = new Ext.data.Connection();
					
					if(grid_insurances.topToolbar.items.get('txtEmpID').getValue() == ''){
						Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+EMPLOYEE_ID);
					}else{
						conn.request({
							url: 'EmployeeInsuranceEditor_Data.php',
							params: {
								action: 'insert',
								type: 'insurance',
								userid: grid_insurances.topToolbar.items.get('txtEmpID').getValue()
							},
							success: function(resp,opt){
								var result = Ext.util.JSON.decode(resp.responseText);
								if(result.msg == 'UserNotValid'){
									Ext.Msg.alert(WARNING, EMPLOYEE_ID+' '+NOT_EXIST);
								}else{
									insert_id = result.id;

									var newInsurance = new recordInsurance({id: insert_id,sidate: date, realname: result.realname, userid: result.userid, idnumber: result.idnumber, terminatedate: new Date(result.terminatedate).dateFormat('Y-m-d')});
									grid_insurances.getStore().insert(grid_insurances.getStore().getCount(),newInsurance);
									grid_insurances.getStore().commitChanges();
									grid_insurances.startEditing(grid_insurances.getStore().getCount()-1,0);
								}
							}
						});
					}
				}
			}
		,{
			id: 'btnRemove',
			text: REMOVE,
			disabled: readOnly,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_insurances.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+INSURANCE_NUMBER+' ' + sel.data.SIno +' '+EMPLOYEE+' '+ username + '?',
						fn: function(btn){
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
							 	conn.request({
							 		url: 'EmployeeInsuranceEditor_Data.php',
							 		params: {
							 			action: 'delete',
							 			id: sel.data.id,
							 			type: 'insurance'
						 			},
						 			success: function(resp,opt){
							 			var result = Ext.util.JSON.decode(resp.responseText);
							 			if(result.error){
											warning(WARNING, result.error);
							 			}else{
							 				grid_insurances.getStore().commitChanges();
							 				grid_insurances.getStore().remove(sel);	
							 			}
						 			},
						 			failure: function(resp,opt){
						 				Ext.Msg.alert(ERROR, UNABLE_TO_DELETE_WORK_SHIFT);
						 			}
							 	});
							}
						}
					});
				}
			}
		}]
    });

});