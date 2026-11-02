Ext.onReady(function(){
	var fm = Ext.form;
	var updateid = '';
	var insert_id = '';
	function renderAction(value){
		try{
			var record_id = storeActions.find('id', value);
			if(record_id != -1){
				var record = storeActions.getAt(record_id);
				return record.data.name;
			}else{
				return value;
			}
		}catch(e){
			return value;
		}
	} 
	
	function renderResources(value){
		try{
			var record_id = storeResource.find('id', value);
			if(record_id != -1){
				var record = storeResource.getAt(record_id);
				return record.data.name;
			}else{
				return value;
			}
		}catch(e){
			return value;
		}
	} 
	
	function renderPosition(value){
		try{
			var record_id = storePosistion.find('id', value);
			if(record_id != -1){
				var record = storePosistion.getAt(record_id);
				return record.data.companyposition;
			}else{
				return value;
			}
		}catch(e){
			return value;
		}
	} 
	
	var recordEmployeeAction = new Ext.data.Record.create([
   	  	                        	             'id',
   	  	                        	             'userid',
												 'realname',
   	  	                        	             'actionid',
   	  	                        	             'applicationresourceid',
   	  	                        	             'comment',
												 'companypositionid'
   	  	                        	             ]);
	
	
	
	var storeActions = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            root: "rows",
			id: "id",
			fields: ['id', 'name']
        }),
        proxy: new Ext.data.HttpProxy({
        	url: 'EmployeActionEditor_Data.php?type=actions'
        }),
        autoLoad: true
	});
	
	var storeResource = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            root: "rows",
			id: "id",
			fields: ['id', 'name']
        }),
        proxy: new Ext.data.HttpProxy({
        	url: 'EmployeActionEditor_Data.php?type=resources'
        }),
        autoLoad: true
	});
	
	var store = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            root: "rows",
			id: "id",
			fields: ['id', 'userid', 'realname', 'actionid', 'applicationresourceid', 'comment','companyposition']
        }),
        proxy: new Ext.data.HttpProxy({
        	url: 'EmployeActionEditor_Data.php?type=empactions'
        }),
        autoLoad: true
	});
	
	var cm = new Ext.grid.ColumnModel([{
			header: EMPLOYEE_ID,
			dataIndex: 'userid',
			sortable: true,
			menuDisabled: true,
			width:60
		},{
			header: FULL_NAME,
			dataIndex: 'realname',
			sortable: true,
			menuDisabled: true,
			width:140
		},{
			header: POSITION,
			dataIndex: 'companyposition',
			sortable: true,
			menuDisabled: true,
			width:80
		},{
	        header: FUNCTION_NAME,
	        dataIndex: 'applicationresourceid',
	        editable: !readOnly,
	        menuDisabled: true,
	        renderer: renderResources,
	        width: 250,
	        editor: new fm.ComboBox({
	        	store: storeResource,
				displayField: 'name',
				valueField: 'id',
		        emptyText:'Select Resource',
		        typeAhead: true,
		        triggerAction: 'all',
		        lazyRender:true,
				mode: 'local',
		        listClass: 'x-combo-list-small'
	        })
		},{
			 header: ACTION,
			 dataIndex: 'actionid',
			 sortable: false,
			 editable: !readOnly,
		     menuDisabled: true,
		     renderer: renderAction,
		     width: 100,
		     editor: new fm.ComboBox({
					store: storeActions,
					displayField: 'name',
					valueField: 'id',
			        emptyText:'Select Action',
			        typeAhead: true,
			        triggerAction: 'all',
			        lazyRender:true,
					mode: 'local',
			        listClass: 'x-combo-list-small'
		     })
		},{
			header: NOTES,
			dataIndex: 'comment',
			editable: !readOnly,
			sortable: false,
			menuDisabled: true,
			width: 150,
			editor: new fm.NumberField({
	            allowBlank: false
	       })
		}
	]);
	
	var grid = new Ext.grid.EditorGridPanel({
		title: EMPLOYEE_ACTION,
		id: 'grid',
	    store: store,
	    renderTo: 'editor',
	    cm: cm,
	    width: 817,
	    height:450,
		loadMask : false,
	    frame:true,
	    trackMouseOver: true,
	    sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
		listeners: {
			afteredit: function(e, rec){
			var conn = new Ext.data.Connection();
			
			var update_id = e.record.data.id;
			
			conn.request({
				url: 'EmployeActionEditor_Data.php', 
				params:{
					type: 'empactions',
					action: 'update',
					id: update_id,
					field: e.field,
					value: e.value
				},
				success: function(resp,opt) {
					var result = Ext.util.JSON.decode(resp.responseText);
					if(result.msg=='duplicate'){
						Ext.Msg.alert('Error', 'This userid has already had this action on selected function');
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
				if(readOnly){
					return;
				}
				var sm = grid.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: 'Confirm delete', 
						buttons: Ext.MessageBox.YESNO,
						msg: 'Are you sure to delete the selected record?',
						fn: function(btn){
							if (btn == 'yes'){
								 var conn = new Ext.data.Connection();
								 conn.request({
								 	url: 'EmployeActionEditor_Data.php',
								 	params: {
									 	type: 'empactions',
								 		action: 'delete',
								 		id: sel.data.id
								 	},
								 	success: function(resp,opt){
								 		grid.getStore().commitChanges();
								 		grid.getStore().remove(sel);	
								 	},
								 	failure: function(resp,opt){
								 		Ext.Msg.alert('Error', 'Unable to delete Timesheet Entry');
								 	}
								 });
							}
						}
					});
				}
			}
		}],
		tbar:[{
			xtype: 'tbtext', 
			text: EMPLOYEE_ID
		},{
			xtype: 'textfield',
			id: 'EmployeeID',
			width: 120,
			listeners: {
				specialkey: function(s, e){
					if(e.getKey() == Ext.EventObject.ENTER){
						if(grid.topToolbar.items.get('EmployeeID').getValue()=='' || grid.topToolbar.items.get('EmployeeID').getValue()==null){
							Ext.Msg.alert('Error', 'Please input Employee ID');
							return;
						}
						store.load({params: {userid: grid.topToolbar.items.get('EmployeeID').getValue(),action:'find'}});
					}
				}
			}
		},'-',{
			xtype: 'tbtext', 
			text: FUNCTION_NAME
		},{
			xtype: 'textfield',
			id: 'ApplicationResource',
			width: 120,
			listeners: {
				specialkey: function(s, e){
					if(e.getKey() == Ext.EventObject.ENTER){
						if(grid.topToolbar.items.get('ApplicationResource').getValue()=='' || grid.topToolbar.items.get('ApplicationResource').getValue()==null){
							Ext.Msg.alert('Error', 'Please input Application Resource');
							return;
						}
						store.load({params: {applicationresourceid: grid.topToolbar.items.get('ApplicationResource').getValue(),action:'find'}});
					}
				}
			}
		},'-',{
			xtype: 'tbbutton',
			text: FIND,
			id: 'btfind',
			tooltip: 'Filter Employee',
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){
				if((grid.topToolbar.items.get('EmployeeID').getValue()=='' || grid.topToolbar.items.get('EmployeeID').getValue()==null) && (grid.topToolbar.items.get('ApplicationResource').getValue()=='' || grid.topToolbar.items.get('ApplicationResource').getValue()==null) ){
					Ext.Msg.alert('Error', 'Please input Employee ID or Application Resource');
					return;
				}
				store.load({params: {userid: grid.topToolbar.items.get('EmployeeID').getValue(),applicationresourceid: grid.topToolbar.items.get('ApplicationResource').getValue(),action:'find'}});
			}
		}],
		bbar: [{
			id: 'add_salaryhistory',
			text: ADD_NEW,
			disabled : readOnly,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
            	var employeeID = grid.topToolbar.items.get('EmployeeID').getValue();
				if (employeeID == '' || employeeID == null){
					Ext.Msg.alert('Error', 'Please input Employee ID');
					return;
				}
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'EmployeActionEditor_Data.php',
					params: {
						action: 'insert',
						type: 'empactions',
						userid: employeeID
					},
					success: function(resp,opt){
						var msg = Ext.util.JSON.decode(
							resp.responseText
						).msg;
						if(msg == 'UserNotValid'){
							Ext.Msg.alert('Warning', 'EmployeeID not exist');
							return;
						}
						if (msg == 'Duplicate'){
							Ext.Msg.show({
    							title: 'Error Add New', 
    							buttons: Ext.MessageBox.OKCANCEL,
    							msg: 'New record is added, please modify it before add new record!',
    							fn: function(btn){
    								if (btn == 'ok'){
    									grid.startEditing(1,0);
    								}
    							}
    						});
						}else{	
    						insert_id = Ext.util.JSON.decode(
    							resp.responseText
    						);
    						var id = insert_id.id;
    						var realname = insert_id.realname;
    						var companypositionid = insert_id.compos;
							
    						var newEmployeeAction= new recordEmployeeAction({id: insert_id.id, userid: employeeID, realname: realname,actionid:'' ,applicationresourceid:'',comment:'',companypositionid: companypositionid});
    						grid.getStore().insert(grid.getStore().getCount(), newEmployeeAction);
    						grid.startEditing(grid.getStore().getCount()-1,1);    						   						
    						updateid=id;
						}
					}
				});
			}
		},{
			id: 'btnRemoveKind',
			text: REMOVE,
			disabled : readOnly,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
			var sm = grid.getSelectionModel();
			var sel = sm.getSelected();
			if (sm.hasSelection()){
				Ext.Msg.show({
					title: 'Confirm delete', 
					buttons: Ext.MessageBox.YESNO,
					msg: 'Are you sure to delete the selected record?',
					fn: function(btn){
						if (btn == 'yes'){
							var conn = new Ext.data.Connection();
							conn.request({
								url: 'EmployeActionEditor_Data.php',
							 	params: {
							 		action: 'delete',
									id: sel.data.id,
									type: 'empactions'
							 	},
							 	success: function(resp,opt){
									var result = Ext.util.JSON.decode(resp.responseText);
									if(result.error){
										Ext.Msg.alert('Warning', result.error);
									}else{
										grid.getStore().commitChanges();
										grid.getStore().remove(sel);	
									}
							 	},
							 	failure: function(resp,opt){
							 		//Ext.Msg.alert('Error', 'Unable to delete Work Shift');
									var result = Ext.util.JSON.decode(resp.responseText);
									if(result.error){
										Ext.Msg.alert('Warning', result.error);
									}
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