Ext.onReady(function(){
	var addnew = false;
	var new_inser_id_leave_type = 0; 
	var insert_id_leave_type = 0;
	var isloaded = false;

	var fm = Ext.form;
	var otTypeRecord = Ext.data.Record.create([
			'id',
			'overtimename', 
			'fromtime', 
			'totime', 
			'offtime',
			'otvalueinpercent',
			'comment'
		]);
	   // create the Data Store
    var store_ot_type = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'overtimename', 'fromtime', 'totime', 'offtime', 'otvalueinpercent', 'comment']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=ottypes'
		}),
		autoLoad: true,
		sortInfo:{field:'overtimename', direction:'ASC'}
    });
    store_ot_type.load({params:{start: 0, limit: 100}});

    var cm_ot_type = new Ext.grid.ColumnModel([{
        header: OT_TYPE,
	   	dataIndex: 'overtimename',
	   	width: 200,
	   	editor: new fm.TextField({
	       allowBlank: false
	   	})
    },{
	        header: FROM_TIME,
		   	dataIndex: 'fromtime',
		   	width: 90,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        },{
	        header: TO_TIME,
		   	dataIndex: 'totime',
		   	width: 90,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        },{
	        header: OT_VALUE_IN_PERCENT,
		   	dataIndex: 'otvalueinpercent',
		   	width: 150,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        },{
	        header: COMMENT,
		   	dataIndex: 'comment',
		   	width: 200,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        }
    ]);
     // by default columns are sortable
    cm_ot_type.defaultSortable = true;

    
    // create the editor grid
    var grid_leave_type = new Ext.grid.EditorGridPanel({
    	id: 'gridOTType',
    	title: OT_TYPE_MANAGEMENTS,
        store: store_ot_type,
        cm: cm_ot_type,
        renderTo: 'editor-ottypes',
        width:855,
        height:300,
		loadMask : true,
        clicksToEdit: click_to_edit,
        trackMouseOver: true,
        frame:true,
        listeners:{
       		afteredit: function(e){
       			
       			if(e.field != 'description' && e.value == ''){
       				Ext.Msg.alert(ERROR, DATA_NOT_EMPTY);
					e.record.reject();
       			
       			}else{
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					if(insert_id_leave_type == update_id){
						update_id = new_inser_id_leave_type;
						e.record.id = new_inser_id_leave_type;
						insert_id_leave_type = 0;
						grid_leave_type.topToolbar.items.get('add_country').enable();
					}
       				conn.request({
       					url: 'Settings_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'ottypes'
       					},//save success
       					success: function(resp,opt){
       						e.record.commit();
       					},//save failure
       					failure: function(resp,opt){
       						e.record.reject();
       					}
       				});
       			}
       		}
        },
        sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
		keys: [{
				key: 46,
				fn: function(key,e){
					var sm = grid_leave_type.getSelectionModel();
					var sel = sm.getSelected();
					
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+LEAVE_TYPE+' '+ sel.data.leavetype + '?',
							fn: function(btn){
								
								if (btn == 'yes'){
									 //grid_leave_type.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'ottypes'
									 	},
									 	success: function(resp,opt){
									 		grid_leave_type.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+LEAVE_TYPE);
									 	}
									 });
								}
							}
						});
					}
				},
				ctrl:false,
				stopEvent:true
			}],
        tbar: [{
			id: 'add_country',
			text: ADD_NEW,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'Settings_Data.php',
					params: {
						action: 'insert',
						type: 'ottypes'
					},
					success: function(resp,opt){
						insert_id_leave_type = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id_leave_type = insert_id_leave_type;
						var newOtType = new otTypeRecord({id: insert_id_leave_type, overtimename: 'New OTType', fromtime:'00:00:00', totime: '00:00:00', offtime: 0,otvalueinpercent: 100,comment:''})
						insert_id_leave_type = newOtType.id;
						
						grid_leave_type.getStore().insert(grid_leave_type.getStore().getCount(), newOtType);
						grid_leave_type.startEditing(grid_leave_type.getStore().getCount()-1,0);
						grid_leave_type.topToolbar.items.get('add_country').disable();
						
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_leave_type.getSelectionModel();
				var sel = sm.getSelected();
				
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+LEAVE_TYPE+' ' + sel.data.leavetype + '?',
						fn: function(btn){
							
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
								conn.request({
								 	url: 'Settings_Data.php',
								 	params: {
										action: 'delete',
										id: sel.data.id,
										type: 'ottypes'
									},
									success: function(resp,opt){
										grid_leave_type.getStore().remove(sel);
									},
									failure: function(resp,opt){
										Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+LEAVE_TYPE);
									}
								});
							}
						}
					});
				}
			}
		}]
	});
})