Ext.onReady(function(){
	var addnew = false;
	var new_inser_id = 0; 
	var insert_id = 0;
	// shorthand alias
	var fm = Ext.form;
	var division = Ext.data.Record.create([
			'id',
			'division',
			'division_code',
			'note'
		]);
	/* ---------------Department------------------- */
    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cmDivision = new Ext.grid.ColumnModel([{
	    	id:'division',
	        header: DIVISION,
	        dataIndex: 'division',
	        width: 180,
	        editor: new fm.TextField({
	        	allowBlank: false
	        })
        },{
	        header: 'Mã bộ phận',
		   	dataIndex: 'division_code',
		   	width: 150,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        },{
		   header: 'Ghi chú',
           dataIndex: 'note',
           width: 142,
           align: 'left',
           editor: new fm.TextField({
               allowBlank: true
           })
        }
    ]);
    
    var storeDivision = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              root: "rows",
			  id: "id",  
			  fields: ['id', 'divisionid', 'division', 'division_code', 'note']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Organization_Data.php?type=divisions'
		}),
		autoLoad: true
    });
        
    var gridDivision = new Ext.grid.EditorGridPanel({
    	id: 'gridDivision',
    	title: DIVISION_MANAGEMENTS,
        store: storeDivision,
        cm: cmDivision,
        renderTo: 'editor-division',
        width:800,
        height:300,
		loadMask : false,
        trackMouseOver: false,
        viewConfig: {
            forceFit:true
        },
        clicksToEdit: click_to_edit,
        frame: true,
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
						gridDivision.topToolbar.items.get('add_department').enable();
					}
       				conn.request({
       					url: 'Organization_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'divisions'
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
					var sm = gridDivision.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+DIVISION+' '+ sel.data.division + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //gridDivision.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Organization_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'divisions'
									 	},
									 	success: function(resp,opt){
											var result = Ext.util.JSON.decode(
												resp.responseText
											);
											if(result.success == false){
												var message = result.msg? result.msg : 'Unable to delete Division';
												warning(ERROR, message);
												return;
											}
									 		gridDivision.getStore().remove(sel);
									 		gridDivision.topToolbar.items.get('add_department').setDisabled(false);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+DIVISION);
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
			id: 'add_department',
			text: ADD_NEW,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'Organization_Data.php',
					params: {
						action: 'insert',
						type: 'divisions'
					},
					success: function(resp,opt){
						insert_id = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id = insert_id;
						var newgroup = new division({id: insert_id, division:'New Division',division_code:'', note:''})
						insert_id = newgroup.id;

						gridDivision.getStore().insert(gridDivision.getStore().getCount(), newgroup);
						gridDivision.startEditing(gridDivision.getStore().getCount()-1,0);
						
						gridDivision.topToolbar.items.get('add_department').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = gridDivision.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+DIVISION+' '+ sel.data.division + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //gridDivision.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Organization_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'divisions'
									 	},
									 	success: function(resp,opt){
											var result = Ext.util.JSON.decode(
												resp.responseText
											);
											if(result.success == false){
												var message = result.msg? result.msg : 'Unable to delete Division';
												warning(ERROR, message);
												return;
											}
									 		gridDivision.getStore().remove(sel);
									 		gridDivision.topToolbar.items.get('add_department').setDisabled(false);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+DIVISION);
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
	/* ---------------/Department------------------- */
})