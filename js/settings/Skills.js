Ext.onReady(function(){
	var addnew = false;
	var new_inser_id_skill = 0; 
	var insert_id_skill = 0;
	// shorthand alias
	var fm = Ext.form;
	var skillRecord = Ext.data.Record.create([
			'id',
			'skill', 
			'comment', 
			'allowance'
		]);

    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cm_skill = new Ext.grid.ColumnModel([{
	    	id:'skill',
	        header: SKILL,
	        dataIndex: 'skill',
	        width: 130,
	        editor: new fm.TextField({
	        	allowBlank: false
	        })
        },{
	        header: COMMENT,
		   	dataIndex: 'comment',
		   	width: 595,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        }
    ]);
     // by default columns are sortable
	cm_skill.defaultSortable = true;

	    
    // create the Data Store
    var store = new Ext.data.Store({
        // the return will be JSON, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'skill', 'comment', 'allowance']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=skills'
		}),
		autoLoad: true,
		sortInfo:{field:'skill', direction:'ASC'}
    });
        
    
    // create the editor grid
    var grid_skill = new Ext.grid.EditorGridPanel({
    	
    	title: SKILL_MANAGEMENTS,
        store: store,
        cm: cm_skill,
        renderTo: 'editor-skills',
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
					
					if(insert_id_skill == update_id){
						update_id = new_inser_id_skill;
						e.record.id = new_inser_id_skill;
						insert_id_skill = 0;
						grid_skill.topToolbar.items.get('add_country').enable();
					}
       				conn.request({
       					url: 'Settings_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'skills'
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
					var sm = grid_skill.getSelectionModel();
					var sel = sm.getSelected();
					
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+SKILL+' '+ sel.data.skill + '?',
							fn: function(btn){
								
								if (btn == 'yes'){
									 //grid_skill.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'skills'
									 	},
									 	success: function(resp,opt){
									 		grid_skill.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+SKILL);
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
						type: 'skills'
					},
					success: function(resp,opt){
						insert_id_skill = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id_skill = insert_id_skill;
						var newcountry = new skillRecord({id: insert_id_skill, skill:'New Skill',comment:'',allowance:0})
						insert_id_skill = newcountry.id;

						grid_skill.getStore().insert(grid_skill.getStore().getCount(), newcountry);
						grid_skill.startEditing(grid_skill.getStore().getCount()-1,0);
						grid_skill.topToolbar.items.get('add_country').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function(){
				var sm = grid_skill.getSelectionModel();
				var sel = sm.getSelected();
				
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+SKILL+' '+ sel.data.skill + '?',
						fn: function(btn){
							
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params:{
									 		action: 'delete',
											id: sel.data.id,
											type: 'skills'
									 	},
									 	success: function(resp,opt){
									 		grid_skill.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+SKILL);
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
    grid_skill.render();

})