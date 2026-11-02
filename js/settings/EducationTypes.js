Ext.onReady(function(){
	var addnew_office = false;
	var new_inser_id_office = 0; 
	var insert_id_office = 0;
	// shorthand alias
	var fm = Ext.form;
	var EducationType = Ext.data.Record.create([
			'id',
			'educationtype', 
			'comment'
		]);
	/* ---------------Group------------------- */
    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cm_education = new Ext.grid.ColumnModel([{
	    	id:'educationtype',
	        header: EDUCATION_TYPE,
	        dataIndex: 'educationtype',
	        width: 255,
	        editor: new fm.TextField({
	        	allowBlank: false
	        })
        },{
	        header: COMMENT,
		   	dataIndex: 'comment',
		   	width: 580,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        }
    ]);
     // by default columns are sortable
	cm_education.defaultSortable = true;

	    
    // create the Data Store
    var store_education = new Ext.data.Store({
        // the return will be JSON, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'educationtype', 'comment']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=educationtypes'
		}),
		autoLoad: true,
		sortInfo:{field:'educationtype', direction:'ASC'}
    });
        
    
    // create the editor grid
    var grid_education = new Ext.grid.EditorGridPanel({
    	
    	title: EDUCATION_MANAGEMENTS,
        store: store_education,
        cm: cm_education,
        renderTo: 'editor-educationtypes',
        width:855,
        height:300,
		loadMask : true,
        clicksToEdit: click_to_edit,
        trackMouseOver: true,
        frame:true,
        listeners: {
       		afteredit: function(e){
       			
       			if(e.value == ''){
       				Ext.Msg.alert(ERROR, DATA_NOT_EMPTY);
					e.record.reject();
       			
       			}else{
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					
					if(insert_id_office == update_id){
						update_id = new_inser_id_office;
						e.record.id = new_inser_id_office;
						insert_id_office = 0;
						grid_education.topToolbar.items.get('add_office').enable();
						//alert('e.record.id:' + e.record.id);
					}
       				conn.request({
       					url: 'Settings_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'educationtypes'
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
					var sm = grid_education.getSelectionModel();
					var sel = sm.getSelected();
					
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+EDUCATION+' '+ sel.data.educationtype + '?',
							fn: function(btn){
								
								if (btn == 'yes'){
									 //grid_education.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'educationtypes'
									 	},
									 	success: function(resp,opt){
									 		grid_education.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+EDUCATION);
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
			id: 'add_office',
			text: ADD_NEW,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {

				var conn = new Ext.data.Connection();
				conn.request({
					url: 'Settings_Data.php',
					params: {
						action: 'insert',
						type: 'educationtypes'
					},
					success: function(resp,opt){
						insert_id_office = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew_office = true;
						new_inser_id_office = insert_id_office;
						var newoffice = new EducationType({id: insert_id_office, educationtype:'New Education',comment:''});
						insert_id_office = newoffice.id;

						grid_education.getStore().insert(grid_education.getStore().getCount(), newoffice);
						grid_education.startEditing(grid_education.getStore().getCount()-1,0);
						grid_education.topToolbar.items.get('add_office').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_education.getSelectionModel();
				var sel = sm.getSelected();
				
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+EDUCATION+' '+ sel.data.educationtype + '?',
						fn: function(btn){
							
							if (btn == 'yes'){
							 //grid_education.getStore().remove(sel);
								 var conn = new Ext.data.Connection();
								 conn.request({
								 	url: 'Settings_Data.php',
								 	params: {
								 		action: 'delete',
										id: sel.data.id,
										type: 'educationtypes'
								 	},
								 	success: function(resp,opt){
								 		grid_education.getStore().remove(sel);
								 	},
								 	failure: function(resp,opt){
								 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+EDUCATION);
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
    grid_education.render();
	
	/* ---------------/Group------------------- */
})