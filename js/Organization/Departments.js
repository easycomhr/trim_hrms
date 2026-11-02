Ext.onReady(function(){
	var addnew = false;
	var new_inser_id = 0; 
	var insert_id = 0;
	// shorthand alias
	var fm = Ext.form;
	var department = Ext.data.Record.create([
			'id',
			'departmentname',
			'departmentcode'
		]);

	Ext.grid.CheckColumn = function(config){
		Ext.apply(this, config);
		if(!this.id){
			this.id = Ext.id();
		}
		this.renderer = this.renderer.createDelegate(this);
	};

	Ext.grid.CheckColumn.prototype ={
		init : function(grid){
			this.grid = grid;
			this.grid.on('render', function(){
				var view = this.grid.getView();
				view.mainBody.on('mousedown', this.onMouseDown, this);
			}, this);
		},
		onMouseDown : function(e, t){
			if(t.className && t.className.indexOf('x-grid3-cc-'+this.id) != -1){
				e.stopEvent();
				var index = this.grid.getView().findRowIndex(t);
				var record = this.grid.store.getAt(index);
				record.set(this.dataIndex, !record.data[this.dataIndex]);

				var conn = new Ext.data.Connection();
				conn.request({
					url: 'Organization_Data.php', params:{
						action: 'update',
						id: record.data.id,
						field: this.dataIndex,
						value: record.data[this.dataIndex] ? 1: 0,
						type: 'settlement'
					},
					success: function(resp,opt) {
						record.commit();
					},
					failure: function(resp,opt){
						record.reject();
					}
				});
			}
		},
		renderer : function(v, p, record){
			p.css += ' x-grid3-check-col-td';
			return '<div class="approved-column x-grid3-check-col'+(v?'-on':'')+' x-grid3-cc-'+this.id+'">&#160;</div>';
		}
	};

	var checkColumn = new Ext.grid.CheckColumn({
		header: 'OT 1h',
		dataIndex: 'is_round_ot_1h',
		align:'center',
		width: 70
	});

	/* ---------------Department------------------- */
    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cmDepartment = new Ext.grid.ColumnModel([{
	        header: DEPARTMENT,
	        dataIndex: 'departmentname',
	        width: 400,
	        editor: new fm.TextField({
	        	allowBlank: false
	        })
        },{
		header: DEPARTMENT_CODE,
		dataIndex: 'departmentcode',
		width: 200,
		editor: new fm.TextField({
			allowBlank: false
		})
	},checkColumn
    ]);
     // by default columns are sortable
	    
    // create the Data Store
    var storeDepartment = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'departmentname', 'departmentcode', 'is_round_ot_1h']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Organization_Data.php?type=settlement'
		}),
        autoLoad: true
    });
        
    // create the editor grid
    var gridDepartment = new Ext.grid.EditorGridPanel({
    	id: 'gridDepartment',
    	title: DEPARTMENTS_MANAGEMENT,
        store: storeDepartment,
        cm: cmDepartment,
        renderTo: 'editor-department',
        width:800,
        height:300,
		loadMask : true,
        trackMouseOver: false,
        clicksToEdit: 2,
		plugins:[checkColumn],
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
						gridDepartment.topToolbar.items.get('add_department').enable();
					}
       				conn.request({
       					url: 'Organization_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'settlement'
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
					var sm = gridDepartment.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+DEPARTMENT+' '+ sel.data.departmentname + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //gridDepartment.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Organization_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'settlement'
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
									 		gridDepartment.getStore().remove(sel);
									 		gridDepartment.topToolbar.items.get('add_department').setDisabled(false);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+DEPARTMENT);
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
						type: 'settlement'
					},
					success: function(resp,opt){
						insert_id = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id = insert_id;
						var newgroup = new department({id: insert_id, departmentname:'New Department'})
						insert_id = newgroup.id;

						gridDepartment.getStore().insert(gridDepartment.getStore().getCount(), newgroup);
						gridDepartment.startEditing(gridDepartment.getStore().getCount()-1,0);
						
						//arr_new_insert[arr_new_insert.lenght] = new Object('{id:' + insert_id + ', real_id:' + new_inser_id + '}');
						gridDepartment.topToolbar.items.get('add_department').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = gridDepartment.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+DEPARTMENT+' '+ sel.data.departmentname + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //gridDepartment.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Organization_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'settlement'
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
									 		gridDepartment.getStore().remove(sel);
									 		gridDepartment.topToolbar.items.get('add_department').setDisabled(false);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+DEPARTMENT);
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