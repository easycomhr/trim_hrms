delete Ext.grid.CellSelectionModel.prototype.onEditorKey;
delete Ext.grid.RowSelectionModel.prototype.acceptsNav;
delete Ext.grid.RowSelectionModel.prototype.onEditorKey;
Ext.override(Ext.grid.AbstractSelectionModel, {
    // private
    acceptsNav : function(row, col, cm){
        return !cm.isHidden(col) && cm.isCellEditable(col, row);
    },

    // private
    onEditorKey : function(field, e){
        var k = e.getKey(), newCell, g = this.grid, ed = g.activeEditor;
        if(k == e.TAB){
            ed.completeEdit();
            if(e.shiftKey){
                newCell = g.walkCells(ed.row, ed.col-1, -1, this.acceptsNav, this);
            }else{
                newCell = g.walkCells(ed.row, ed.col+1, 1, this.acceptsNav, this);
            }
            e.stopEvent();
        }else if(k == e.ENTER && !e.ctrlKey){
            ed.completeEdit();
            if(e.shiftKey){
                newCell = g.walkCells(ed.row-1, ed.col, -1, this.acceptsNav, this);
            }else{
                newCell = g.walkCells(ed.row, ed.col + 1, 1, this.acceptsNav, this);
            }
            e.stopEvent();
        }else if(k == e.ESC){
            ed.cancelEdit();
        }
        if(newCell){
            g.startEditing(newCell[0], newCell[1]);
        }

    }
});
Ext.onReady(function(){
	var addnew_allowance = false;
	var new_inser_id_allowance = 0; 
	var insert_id_allowance = 0;
	// shorthand alias
	var fm = Ext.form;
	var allowance = Ext.data.Record.create([
			'id',
			'allowancename',
			'comment',
			'is_tax'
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
					url: 'AllowanceTypes_Data.php', params:{
						action: 'update',
						id: record.data.id,
						field: this.dataIndex,
						value: record.data[this.dataIndex] ? 1: 0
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
		   header: TAXABLE,
		   dataIndex: 'is_tax',
		   align:'center',
		   width: 70
	});

	var insColumn = new Ext.grid.CheckColumn({
		header: 'BHXH',
		dataIndex: 'is_ins',
		align:'center',
		width: 70
	});

	var cm = new Ext.grid.ColumnModel([{
	        header: ALLOWANCE,
	        dataIndex: 'allowancename',	
	        width: 250,
	        editor: new Ext.form.TextField({
	        	allowBlank: false
	        })
	    },{
		   header: NOTES,
	       dataIndex: 'comment',
	       width: 350,
	       editor: new Ext.form.TextField({
	        	allowBlank: false
	        })
	    },checkColumn,insColumn
	]);
     // by default columns are sortable
	cm.defaultSortable = true;

	var storeAllowanceTypes = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results', 
            root: "rows", 
            id: "id",  
            fields: ['id', 'allowancename', 'comment', 'is_tax', 'is_ins']
		}),
		proxy: new Ext.data.HttpProxy({
            url: 'AllowanceTypes_Data.php?action=getAllowance'
        }),
        autoLoad: true,
        remoteSort: true,
        sortInfo: {field: 'allowancename', direction: 'ASC'}
	});
    
    // create the editor grid
    var grid_Allowance = new Ext.grid.EditorGridPanel({
    	title: ALLOWANCE_TYPE,
        store: storeAllowanceTypes,
        cm: cm,
        id: 'gridAllowance',
        renderTo: 'editor-allowanceTypes',
        width:855,
        height:450,
		loadMask : true,
        clicksToEdit: 2,
        trackMouseOver: true,
        plugins:[checkColumn,insColumn],
        frame:true,
        sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
        listeners: {
       		afteredit: function(e){
       			if(e.value == ''){
       				Ext.Msg.alert('Error', 'Data not empty');
					e.record.reject();
       			}else{
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					if(insert_id_allowance == update_id){
						update_id = new_inser_id_allowance;
						e.record.id = new_inser_id_allowance;
						insert_id_allowance = 0;
						grid_Allowance.topToolbar.items.get('add_allowance').enable();
						//alert('e.record.id:' + e.record.id);
					}
       				conn.request({
       					url: 'AllowanceTypes_Data.php', params:{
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
		keys: [
			{
				key: 46,
				fn: function(key,e){
					var sm = grid_Allowance.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: 'Confirm delete', 
							buttons: Ext.MessageBox.YESNO,
							msg: 'Are you sure to delete the Allowance Type '+ sel.data.allowancename + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid_Allowance.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'AllowanceTypes_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id
									 	},
									 	success: function(resp,opt){
									 		grid_Allowance.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert('Error', 'Unable to delete Allowance Type');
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
			id: 'add_allowance',
			text: ADD_NEW,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {

				var conn = new Ext.data.Connection();
				conn.request({
					url: 'AllowanceTypes_Data.php',
					params: {
						action: 'insert',
						type: 'allowanceTypes'
					},
					success: function(resp,opt){
						var msg = Ext.util.JSON.decode(
							resp.responseText
						).msg;

						insert_id_allowance = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew_allowance = true;
						new_inser_id_allowance = insert_id_allowance;
						var newallowance = new allowance({id: insert_id_allowance, allowancename:'New Allowance',comment: '', is_tax: 0});
						insert_id_allowance = newallowance.id;

						grid_Allowance.getStore().insert(grid_Allowance.getStore().getCount(), newallowance);
						grid_Allowance.startEditing(grid_Allowance.getStore().getCount()-1,0);
						grid_Allowance.topToolbar.items.get('add_allowance').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_Allowance.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: 'Confirm delete', 
						buttons: Ext.MessageBox.YESNO,
						msg: 'Are you sure to delete the Allowance Type ' + sel.data.allowancename + '?',
						fn: function(btn){
							if (btn == 'yes'){
							 //grid_Allowance.getStore().remove(sel);
								 var conn = new Ext.data.Connection();
								 conn.request({
								 	url: 'AllowanceTypes_Data.php',
								 	params: {
								 		action: 'delete',
										id: sel.data.id
								 	},
								 	success: function(resp,opt){
								 		grid_Allowance.getStore().remove(sel);
								 	},
								 	failure: function(resp,opt){
								 		Ext.Msg.alert('Error', 'Unable to delete Allowance Type');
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
//    grid_Allowance.render();
})
