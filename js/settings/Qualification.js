Ext.onReady(function(){
	var addnew = false;
	var new_inser_id_skill_qual = 0; 
	var insert_id_qual = 0;
	// shorthand alias
	var fm = Ext.form;
	var qualificationRecord = Ext.data.Record.create([
			'id',
			'qualification', 
			'comment'
		]);

    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cm_qualification = new Ext.grid.ColumnModel([{
	    	id:'qualification',
	        header: QUALIFICATION,
	        dataIndex: 'qualification',
	        width: 255,
	        editor: new fm.TextField({
	        	allowBlank: false
	        })
        },{
	        header: COMMENT,
		   	dataIndex: 'comment',
		   	width: 570,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        }
    ]);
     // by default columns are sortable
	cm_qualification.defaultSortable = true;

	    
    // create the Data Store
    var store = new Ext.data.Store({
        // the return will be JSON, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'qualification', 'comment']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=qualification'
		}),
		autoLoad: true,
		sortInfo:{field:'qualification', direction:'ASC'}
    });
        
    
    // create the editor grid
    var grid_qualification = new Ext.grid.EditorGridPanel({
    	
    	title: QUALIFICATION_MANAGEMENTS,
        store: store,
        cm: cm_qualification,
        renderTo: 'editor-qualification',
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
					
					if(insert_id_qual == update_id){
						update_id = new_inser_id_skill_qual;
						e.record.id = new_inser_id_skill_qual;
						insert_id_qual = 0;
						grid_qualification.topToolbar.items.get('add_country').enable();
					}
       				conn.request({
       					url: 'Settings_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'qualification'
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
					var sm = grid_qualification.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+QUALIFICATION+' '+ sel.data.qualification + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid_qualification.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'qualification'
									 	},
									 	success: function(resp,opt){
									 		grid_qualification.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+QUALIFICATION);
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
						type: 'qualification'
					},
					success: function(resp,opt){
						insert_id_qual = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id_skill_qual = insert_id_qual;
						var newcountry = new qualificationRecord({id: insert_id_qual, qualification:'New Qualification',comment:''})
						insert_id_qual = newcountry.id;

						grid_qualification.getStore().insert(grid_qualification.getStore().getCount(), newcountry);
						grid_qualification.startEditing(grid_qualification.getStore().getCount()-1,0);
						grid_qualification.topToolbar.items.get('add_country').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_qualification.getSelectionModel();
				var sel = sm.getSelected();
				
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+QUALIFICATION+' '+ sel.data.qualification + '?',
						fn: function(btn){
							
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'qualification'
									 	},
									 	success: function(resp,opt){
									 		grid_qualification.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+QUALIFICATION);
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
    grid_qualification.render();

});