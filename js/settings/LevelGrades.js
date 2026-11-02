Ext.onReady(function(){
	var addnew = false;
	var new_inser_id_level = 0; 
	var insert_id_level = 0;
	// shorthand alias
	var fm = Ext.form;
	var levelRecord = Ext.data.Record.create([
			'id',
			'levelgrade', 
			'comment'
		]);
	/* ---------------country------------------- */
    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cm_level = new Ext.grid.ColumnModel([{
	    	id:'levelgrade',
	        header: LEVEL_GRADE,
	        dataIndex: 'levelgrade',
	        width: 435,
	        editor: new fm.TextField({
	        	allowBlank: false
	        })
        },{
	        header: COMMENT,
		   	dataIndex: 'comment',
		   	width: 390,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        }
    ]);
     // by default columns are sortable
	cm_level.defaultSortable = true;

	    
    // create the Data Store
    var store = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'levelgrade', 'comment']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=levelgrades'
		}),
		autoLoad: true,
		sortInfo:{field:'levelgrade', direction:'ASC'}
    });
        
    
    // create the editor grid
    var grid_level = new Ext.grid.EditorGridPanel({
    	
    	title: GRADE_MANAGEMENTS,
        store: store,
        cm: cm_level,
        renderTo: 'editor-levelgrades',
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
					
					if(insert_id_level == update_id){
						update_id = new_inser_id_level;
						e.record.id = new_inser_id_level;
						insert_id_level = 0;
						grid_level.topToolbar.items.get('add_country').enable();
					}
       				conn.request({
       					url: 'Settings_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'levelgrades'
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
		keys: [{
				key: 46,
				fn: function(key,e){
					var sm = grid_level.getSelectionModel();
					var sel = sm.getSelected();
				
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+LEVEL_GRADE+' '+ sel.data.levelgrade + '?',
							fn: function(btn){
						
								if (btn == 'yes'){
									 //grid_level.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'levelgrades'
									 	},
									 	success: function(resp,opt){
									 		grid_level.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+LEVEL_GRADE);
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
			handler: function(){
				
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'Settings_Data.php',
					params:{
						action: 'insert',
						type: 'levelgrades'
					},
					success: function(resp,opt){
						insert_id_level = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id_level = insert_id_level;
						var newcountry = new levelRecord({id: insert_id_level, levelgrade:'New Level',comment:''})
						insert_id_level = newcountry.id;

						grid_level.getStore().insert(grid_level.getStore().getCount(), newcountry);
						grid_level.startEditing(grid_level.getStore().getCount()-1,0);
						grid_level.topToolbar.items.get('add_country').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_level.getSelectionModel();
				var sel = sm.getSelected();
				
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+LEVEL_GRADE+' ' + sel.data.levelgrade + '?',
						fn: function(btn){
							
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'levelgrades'
									 	},
									 	success: function(resp,opt){
									 		grid_level.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+LEVEL_GRADE);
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
    grid_level.render();
	
	/* ---------------/Group------------------- */
})