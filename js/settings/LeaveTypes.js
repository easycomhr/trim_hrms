Ext.onReady(function(){
	var addnew = false;
	var new_inser_id_leave_type = 0; 
	var insert_id_leave_type = 0;
	// shorthand alias
	var fm = Ext.form;
	var leaveTypeRecord = Ext.data.Record.create([
			'id',
			'leavetype',
			'paidrate',
			'comment'
		]);

	/* ---------------country------------------- */
    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cm_leave_type = new Ext.grid.ColumnModel([{
	        header: LEAVE_TYPE,
		   	dataIndex: 'leavetype',
		   	width: 200,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        },{
	        header: PAID_RATE,
		   	dataIndex: 'paidrate',
		   	width: 100,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        },{
	        header: COMMENT,
		   	dataIndex: 'comment',
		   	width: 100,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        }
    ]);
     // by default columns are sortable
	cm_leave_type.defaultSortable = true;

    // create the Data Store
    var store_leave_type = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'leavetype', 'paidrate', 'comment']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=leavetypes'
		}),
		autoLoad: true,
		sortInfo:{field:'leavetype', direction:'ASC'}
    });
    store_leave_type.load({params:{start: 0, limit: 100}});
    
    // create the editor grid
    var grid_leave_type = new Ext.grid.EditorGridPanel({
    	id: 'gridLeaveType',
    	title: LEAVE_TYPE_MANAGEMENTS,
        store: store_leave_type,
        cm: cm_leave_type,
        renderTo: 'editor-leavetypes',
        width:855,
        height:300,
		loadMask : true,
        clicksToEdit: click_to_edit,
        trackMouseOver: true,
        frame:true,
        listeners: {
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
					}
       				conn.request({
       					url: 'Settings_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'leavetypes'
       					},//save success
       					success: function(resp,opt) {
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
		keys: [
			{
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
											type: 'leavetypes'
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
			}
		],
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
						type: 'leavetypes'
					},
					success: function(resp,opt){
						insert_id_leave_type = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id_leave_type = insert_id_leave_type;
						var newcountry = new leaveTypeRecord({id: insert_id_leave_type, leavetype:'New LeveType', paidrate: 0,comment:''});
						insert_id_leave_type = newcountry.id;

						grid_leave_type.getStore().insert(grid_leave_type.getStore().getCount(), newcountry);
						grid_leave_type.startEditing(grid_leave_type.getStore().getCount()-1,0);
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
											type: 'leavetypes'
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
    //store_leave_type.load();
	// render it
    //grid_leave_type.render();

	/* ---------------/Group------------------- */
})