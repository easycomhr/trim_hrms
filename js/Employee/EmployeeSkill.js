Ext.onReady(function(){
	var addnew = false;
	var new_inser_id = 0; 
	var insert_id = 0;
	var fm = Ext.form;
	var skill = Ext.data.Record.create([
			'id',
			'skillid',
			'note'
		]);
	var storeSkill = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              //totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'skill']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeSkill_Data.php?comboskill=skill'
		}),
		autoLoad: true
    });
	storeSkill.on('load', function(){
		Ext.getCmp('gridSkill').getStore().reload(); 
	});
	
	function render_skill_name(value){
		try{
			if(value == null || value == '')
				return '';
			return storeSkill.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.skill;		
		}catch(e){}
	}
	/* ---------------Group------------------- */
    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cm = new Ext.grid.ColumnModel([{
        id: 'skillname',
    	header: SKILL,
        dataIndex: 'skillid',
        width: 150,
        renderer: render_skill_name,
        editor: new fm.ComboBox({
            store: storeSkill,
            displayField:'skill',
            valueField: 'id',
            emptyText:SELECT_A_STATE,
            typeAhead: true,
            triggerAction: 'all',
            lazyRender:true,
			mode: 'local',
            listClass: 'x-combo-list-small'
        })

    },{
	        header: NOTES,
		   	dataIndex: 'note',
		   	width: 300,
		   	editor: new fm.TextField({
	        	allowBlank: true
	        })
        }
    ]);
     // by default columns are sortable
	cm.defaultSortable = true;

	    
    // create the Data Store
    var store = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'skillid', 'skill','note']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeSkill_Data.php?EmployeeID=' + EmployeeID
		}),
		autoLoad: true
    });
  
    // create the editor grid
    var grid_skill = new Ext.grid.EditorGridPanel({
    	id: 'gridSkill',
    	title: '',
        store: store,
        cm: cm,
        renderTo: 'editor-skill',
        width:727,
        height:420,
        frame:true,
		loadMask : true,
		clicksToEdit: click_to_edit,
        trackMouseOver: true,
        listeners: {
       		afteredit: function(e){
		    	if (read_only){
					e.record.reject();
					return;
				}
       			if(true){
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;

					if(insert_id == update_id){
						update_id = new_inser_id;
						e.record.id = new_inser_id;
						insert_id = 0;
						grid_skill.bottomToolbar.items.get('add_skill').enable();
					}
					//alert(e.record.data.groupid + ":" + e.record.data.groupname);
       				conn.request({
       					url: 'EmployeeSkill_Data.php?EmployeeID=' + EmployeeID, params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value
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
					if (read_only){
						return;
					}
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
									 	url: 'EmployeeSkill_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id
									 	},
									 	success: function(resp,opt){
									 		grid_skill.getStore().remove(sel);
									 		grid_skill.bottomToolbar.items.get('add_skill').enable();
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
			}
		],
        bbar: [{
			id: 'add_skill',
			text: ADD_NEW,
			disabled: (read_only)? true : false,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'EmployeeSkill_Data.php?EmployeeID=' + EmployeeID,
					params: {
						action: 'insert'
					},
					success: function(resp,opt){
						insert_id = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id = insert_id;
						
						var newskill = new skill({id: insert_id, skillid:'1',note:''})
						//var newworkinfo = new workinfo({id: insert_id})
						insert_id = newskill.id;

						grid_skill.getStore().insert(grid_skill.getStore().getCount(), newskill);
						grid_skill.startEditing(grid_skill.getStore().getCount()-1,0);
						grid_skill.bottomToolbar.items.get('add_skill').disable();
						
					}
				});
			}
		},{
			text: REMOVE,
			disabled: (read_only)? true : false,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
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
								 	url: 'EmployeeSkill_Data.php',
								 	params: {
								 		action: 'delete',
										id: sel.data.id
								 	},
								 	success: function(resp,opt){
								 		grid_skill.getStore().remove(sel);
								 		grid_skill.bottomToolbar.items.get('add_skill').enable();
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
	
	/* ---------------/Group------------------- */
})