Ext.onReady(function(){
	var addnew = false;
	var new_inser_id = 0; 
	var insert_id = 0;
	// shorthand alias
	var fm = Ext.form;
	var group = Ext.data.Record.create([
			'id',
			'groupno',
			'groupname',
			'description'
		]);
	/* ---------------Group------------------- */
    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cm = new Ext.grid.ColumnModel([{
	    	id:'groupno',
	        header: GROUP_NO,
	        dataIndex: 'groupno',
	        width: 200,
	        editor: new fm.TextField({
	        	allowBlank: false
	        })
        },{
	        header: GROUP_NAME,
		   	dataIndex: 'groupname',
		   	width: 200,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        },{
           id:'description',
		   header: DESCRIPTION,
           dataIndex: 'description',
           width: 365,
           align: 'left',
           editor: new fm.TextField({
               allowBlank: true
           })
        }
    ]);
     // by default columns are sortable
	    
    // create the Data Store
    var store = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'groupno', 'groupname', 'description']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Organization_Data.php?type=groups'
		}),
		autoLoad: true
    });
        
    // create the editor grid
    var grid = new Ext.grid.EditorGridPanel({
    	id: 'grid_group',
    	title: GROUP_MANAGEMENTS,
        store: store,
        cm: cm,
        renderTo: 'editor-group',
        width:800,
        height:300,
		loadMask : true,
        trackMouseOver: true,
        clicksToEdit: click_to_edit,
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
					if(insert_id == update_id){
						update_id = new_inser_id;
						e.record.id = new_inser_id;
						insert_id = 0;
						grid.topToolbar.items.get('add_group').enable();
					}
       				conn.request({
       					url: 'Organization_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'group'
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
					var sm = grid.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+GROUP+' '+ sel.data.groupname + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Organization_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'group'
									 	},
									 	success: function(resp,opt){
											var result = Ext.util.JSON.decode(
												resp.responseText
											);
											if(result.success == false){
												var message = result.msg? result.msg : 'Unable to delete group';
												warning(ERROR, message);
												return;
											}
									 		grid.getStore().remove(sel);
									 		grid.topToolbar.items.get('add_group').setDisabled(false);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+GROUP);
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
			id: 'add_group',
			text: ADD_NEW,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'Organization_Data.php',
					params: {
						action: 'insert',
						type: 'group'
					},
					success: function(resp,opt){
						insert_id = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id = insert_id;
						var newgroup = new group({id: insert_id, groupno:'new group',groupname:'',description:''})
						insert_id = newgroup.id;

						grid.getStore().insert(grid.getStore().getCount(), newgroup);
						grid.startEditing(grid.getStore().getCount()-1,0);
						grid.topToolbar.items.get('add_group').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg:ARE_YOU_SURE_TO_DELETE_THE+' '+GROUP+' '+ sel.data.groupname + '?',
						fn: function(btn){
							if (btn == 'yes'){
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Organization_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'group'
									 	},
									 	success: function(resp,opt){
											var result = Ext.util.JSON.decode(
												resp.responseText
											);
											if(result.success == false){
												var message = result.msg? result.msg : 'Unable to delete group';
												warning(ERROR, message);
												return;
											}
									 		grid.getStore().remove(sel);
									 		grid.topToolbar.items.get('add_group').setDisabled(false);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+GROUP);
									 	}
									 });
								
							}
						}
					});
				}
			}
		}]
    });
    
	var msg = function(title, msg, icon){
        Ext.Msg.show({
            title: title, 
            msg: msg,
            minWidth: 250,
            modal: true,
            icon: (icon != null) ? icon : Ext.Msg.INFO,
            buttons: Ext.Msg.OK
        });
    };
	var warning = function(title, message, icon){
        msg(title, message, Ext.MessageBox.WARNING)
    };
})