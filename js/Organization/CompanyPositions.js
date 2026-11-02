Ext.onReady(function(){
	var addnew = false;
	var new_inser_id = 0; 
	var insert_id = 0;
	// shorthand alias
   	var fm = Ext.form;
	var companyposition = Ext.data.Record.create([
			'id',
			'companyposition',
			'position_code'
		]);
	/* ---------------Positions------------------- */
	// the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cmPosistion = new Ext.grid.ColumnModel([{
	        header: COMPANY_POSITION,
	        dataIndex: 'companyposition',
	        width: 610,
	        editor: new fm.TextField({
	        	allowBlank: false
	        })
        },{
			header: POSITION_CODE,
		   	dataIndex: 'position_code',
		   	width: 155,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        }
    ]);
    var storePosistion = new Ext.data.Store({
        // the return will be JSON, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'companyposition', 'position_code']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Organization_Data.php?type=positions'
		}),
		autoLoad: true
    });
	// create the editor grid
    var gridPosistion = new Ext.grid.EditorGridPanel({
    	id: 'gridPosistion',
    	title: POSITION_MANAGEMENTS,
        store: storePosistion,
        cm: cmPosistion,
        renderTo: 'editor-position',
        width : 800,
        height : 300,
        frame:true,
        trackMouseOver: false,
        clicksToEdit: click_to_edit,
		loadMask : false,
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
						gridPosistion.topToolbar.items.get('add_position').enable();
					}
       				conn.request({
       					url: 'Organization_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'positions'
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
					var sm = gridPosistion.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+POSITION+' '+ sel.data.companyposition + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //gridPosistion.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Organization_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'positions'
									 	},
									 	success: function(resp,opt){
											var result = Ext.util.JSON.decode(
												resp.responseText
											);
											if(result.success == false){
												var message = result.msg? result.msg : 'Unable to delete department';
												warning(ERROR, message);
												return;
											}
									 		gridPosistion.getStore().remove(sel);
									 		gridPosistion.topToolbar.items.get('add_position').setDisabled(false);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+POSITION);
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
			id: 'add_position',
			text: ADD_NEW,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				/*var newid = -100;
				gridPosistion.getStore().insert(gridPosistion.getStore().getCount(), new group({id: newid, groupno:'',groupname:'',description:''}));
				grid.startEditing(gridPosistion.getStore().getCount()-1,0);
				*/
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'Organization_Data.php',
					params: {
						action: 'insert',
						type: 'positions'
					},
					success: function(resp,opt){
						insert_id = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id = insert_id;
						var position = new companyposition({id: insert_id, companyposition:'New Position',position_code:''})
						insert_id = position.id;

						gridPosistion.getStore().insert(gridPosistion.getStore().getCount(), position);
						gridPosistion.startEditing(gridPosistion.getStore().getCount()-1,0);
						gridPosistion.topToolbar.items.get('add_position').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = gridPosistion.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+POSITION+' '+ sel.data.companyposition + '?',
						fn: function(btn){
							if (btn == 'yes'){
									 //gridPosistion.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Organization_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'positions'
									 	},
									 	success: function(resp,opt){
											var result = Ext.util.JSON.decode(
												resp.responseText
											);
											if(result.success == false){
												var message = result.msg? result.msg : 'Unable to delete department';
												warning(ERROR, message);
												return;
											}
									 		gridPosistion.getStore().remove(sel);
									 		gridPosistion.topToolbar.items.get('add_position').setDisabled(false);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+POSITION);
									 	}
									 });
								
							}
						}
					});
				}
			}
		}]
    });
    
	// render it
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
	/* ---------------/Positions------------------- */
});
