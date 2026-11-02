Ext.onReady(function(){
	var addnew = false;
	var new_inser_id = 0; 
	var insert_id = 0;
	// shorthand alias
	var fm = Ext.form;
	var grid_section;
	var sectionRecord = Ext.data.Record.create([
			'id',
			'section',
			'sectionname'
		]);

    var cm = new Ext.grid.ColumnModel([{
	        header: SECTION,
		   	dataIndex: 'section',
		   	width: 305,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
	    },{
	        header: SECTION_NAME,
		   	dataIndex: 'sectionname',
		   	width: 455,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        }
    ]);
    
    var store = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'section', 'sectionname']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Organization_Data.php?type=sections&all=0'
		}),
		autoLoad: true
    });
    
    grid_section = new Ext.grid.EditorGridPanel({
    	id: 'grid_section',
    	title: SECTION_MANAGEMENTS,
        store: store,
        cm: cm,
        renderTo: 'editor-section',
        width:800,
        height:300,
        viewConfig: {
            forceFit:true
        },
		loadMask : true,
        frame:true,
        trackMouseOver: true,
        clicksToEdit: click_to_edit,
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
						grid_section.topToolbar.items.get('add_group').enable();
					}
       				conn.request({
       					url: 'Organization_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'sections'
       					},
       					success: function(resp,opt) {
       						e.record.commit();
       					},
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
					var sm = grid_section.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+SECTION+' '+ sel.data.section + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid_section.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Organization_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'sections'
									 	},
									 	success: function(resp,opt){
											var result = Ext.util.JSON.decode(
												resp.responseText
											);
											if(result.success == false){
												var message = result.msg? result.msg : 'Unable to delete section';
												warning(ERROR, message);
												return;
											}
									 		grid_section.getStore().remove(sel);
									 		grid_section.topToolbar.items.get('add_group').setDisabled(false);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+SECTION);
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
				/*var newid = -100;
				grid_section.getStore().insert(grid_section.getStore().getCount(), new group({id: newid, groupno:'',groupname:'',description:''}));
				grid_section.startEditing(grid_section.getStore().getCount()-1,0);
				*/
				var conn = new Ext.data.Connection();
//				var divisionid = storeDepartment.getAt(0).data.id;
				conn.request({
					url: 'Organization_Data.php',
					params: {
						action: 'insert',
						type: 'sections'
//						divisionid: divisionid
					},
					success: function(resp,opt){
						insert_id = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id = insert_id;
						var newgroup = new sectionRecord({id: insert_id, section:'New section',sectionname:'New section name'})
//						var newgroup = new sectionRecord({id: insert_id, divisionid: divisionid,departmentname:'New section',directorname:'', phonenumber:'', faxnumber:'', description:'', sys: 0})
						insert_id = newgroup.id;

						grid_section.getStore().insert(grid_section.getStore().getCount(), newgroup);
						grid_section.startEditing(grid_section.getStore().getCount()-1,0);
						grid_section.topToolbar.items.get('add_group').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_section.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+SECTION+' '+ sel.data.section + '?',
						fn: function(btn){
							if (btn == 'yes'){
								 
								  var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Organization_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'sections'
									 	},
									 	success: function(resp,opt){
											var result = Ext.util.JSON.decode(
												resp.responseText
											);
											if(result.success == false){
												var message = result.msg? result.msg : 'Unable to delete section';
												warning(ERROR, message);
												return;
											}
									 		grid_section.getStore().remove(sel);
									 		grid_section.topToolbar.items.get('add_group').setDisabled(false);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+SECTION);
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
})