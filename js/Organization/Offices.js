Ext.onReady(function(){
	var addnew_office = false;
	var new_inser_id_office = 0; 
	var insert_id_office = 0;
	// shorthand alias
	var fm = Ext.form;
	var office = Ext.data.Record.create([
			'id',
			'officename',
			'office_code',
			'notes'
		]);
	/* ---------------Group------------------- */
    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cm = new Ext.grid.ColumnModel([{
	    	id:'officename',
	        header: 'Tên khu vực',
	        dataIndex: 'officename',
	        width: 205,
	        editor: new fm.TextField({
	        	allowBlank: false
	        })
        },{
			header: 'Mã khu vực',
			dataIndex: 'office_code',
			width: 150,
			editor: new fm.TextField({
				allowBlank: true
			})
		},{
		   header: 'Ghi chú',
           dataIndex: 'notes',
           width: 230,
           editor: new fm.TextField({
               allowBlank: true
           })
        }
    ]);
     // by default columns are sortable
	cm.defaultSortable = true;

	    
    // create the Data Store
    var store = new Ext.data.Store({
        // the return will be JSON, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'officename', 'office_code', 'notes']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=offices'
		}),
		autoLoad: true,
		sortInfo: {field:'officename', direction:'ASC'}
    });
        
    
    // create the editor grid
    var grid_office = new Ext.grid.EditorGridPanel({
    	title: 'Quản lý khu vực',
        store: store,
        cm: cm,
        renderTo: 'editor-offices',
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
						grid_office.topToolbar.items.get('add_office').enable();
						//alert('e.record.id:' + e.record.id);
					}
       				conn.request({
       					url: 'Settings_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'offices'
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
					var sm = grid_office.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+OFFICE+' '+ sel.data.officename + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid_office.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'offices'
									 	},
									 	success: function(resp,opt){
									 		grid_office.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+OFFICE);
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
			handler: function(){

				var conn = new Ext.data.Connection();
				conn.request({
					url: 'Settings_Data.php',
					params: {
						action: 'insert',
						type: 'offices'
					},
					success: function(resp,opt){
						insert_id_office = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew_office = true;
						new_inser_id_office = insert_id_office;
						var newoffice = new office({id: insert_id_office, officename:'New Office', office_code: '', notes: ''});
						insert_id_office = newoffice.id;

						grid_office.getStore().insert(grid_office.getStore().getCount(), newoffice);
						grid_office.startEditing(grid_office.getStore().getCount()-1,0);
						grid_office.topToolbar.items.get('add_office').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_office.getSelectionModel();
				var sel = sm.getSelected();
				
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+OFFICE+' '+ sel.data.officename + '?',
						fn: function(btn){
							
							if (btn == 'yes'){
							 //grid_office.getStore().remove(sel);
								 var conn = new Ext.data.Connection();
								 conn.request({
								 	url: 'Settings_Data.php',
								 	params:{
								 		action: 'delete',
										id: sel.data.id,
										type: 'offices'
								 	},
								 	success: function(resp,opt){
								 		grid_office.getStore().remove(sel);
								 	},
								 	failure: function(resp,opt){
								 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+OFFICE);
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
    grid_office.render();
	
	/* ---------------/Group------------------- */
})