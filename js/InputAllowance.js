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
					url: 'InputAllowance_Data.php', params:{
						action: 'tax',
						type: 'inputAllowance',
						id: record.data.id,
						field: this.dataIndex,
						value: record.data[this.dataIndex] ? 1: 0
					},
					success: function(resp,opt) {

						var result = Ext.util.JSON.decode(
							resp.responseText
						);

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
		dataIndex: 'tax',
		align:'center',
		width: 70
	});

	function formatNumber(number){
    	number = '' + number;
    	if (number.length > 3) {
    		var mod = number.length % 3;
    		var output = (mod > 0 ? (number.substring(0,mod)) : '');
    		for (i=0 ; i < Math.floor(number.length / 3); i++) {
    			if ((mod == 0) && (i == 0)){
    				output += number.substring(mod+ 3 * i, mod + 3 * i + 3);
    			}else{
    				output+= ',' + number.substring(mod + 3 * i, mod + 3 * i + 3);
    			}
    		}
    		return (output);
    	}else{
    		return number;
    	}
    };
	
	Ext.QuickTips.init();
	var grid_Input_Allowance;
	var dteNow = new Date();
	var month = dteNow.getMonth() + 1;
	var currentYear = dteNow.getFullYear();
	var fm = Ext.form;
	var new_insert_id = 0; 
	var insert_id = 0;
	var userid;
	
	var recordInputAllowance = new Ext.data.Record.create([
	     	  	                        	             'id',
	     	  	                        	             'inputallowanceid',
	     	  	                        	             'ofyear',
	     	  	                        	             'ofmonth',
	     	  	                        	             'realname',
	     	  	                        	             'amount',
	     	  	                        	             'note'
	     	  	                        	             ]);
	
	var storeAllowance = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            totalProperty: 'results',
            root: "rows",
			id: "id",
			fields: ['id', 'inputallowanceid', 'ofyear', 'ofmonth', 'realname', 'amount', 'note','tax', 'order']
        }),
        proxy: new Ext.data.HttpProxy({
        	url: 'InputAllowance_Data.php?action=get'
        }),
        autoLoad: false
	});
	
	var storeMonth = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            root: "rows",
			id: "month",
			fields: ['month', 'monthString']
        }),
        proxy: new Ext.data.HttpProxy({
        	url: 'InputAllowance_Data.php?action=get&type=month'
        }),
        autoLoad: true
	});
	
	var storeYear = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            root: "rows",
			id: "year",
			fields: ['year']
        }),
        proxy: new Ext.data.HttpProxy({
        	url: 'InputAllowance_Data.php?action=get&type=year'
        }),
        autoLoad: true
	}); 
	
	var cm_Allowance_Kind = new Ext.grid.ColumnModel([{
			header: ORDER,
			dataIndex: 'order',
			sortable: true,
			resizable: false,
			width: 50
		},{
			header: MONTH,
			dataIndex: 'ofmonth',
			sortable: false,
			resizable: false,
			editable: !readOnly,
			menuDisabled: true,
			width: 50,
			editor: new fm.ComboBox({
				store: storeMonth,
				displayField: 'monthString',
				valueField: 'month',
		        emptyText:SELECT+' '+MONTH,
		        typeAhead: true,
		        triggerAction: 'all',
		        lazyRender:true,
				mode: 'local',
		        listClass: 'x-combo-list-small'
	        })
		},{
			header: YEAR,
			dataIndex: 'ofyear',
			sortable: false,
			resizable: false,
			editable: !readOnly,
			menuDisabled: true,
			width: 60,
			editor: new fm.ComboBox({
				store: storeYear,
				displayField: 'year',
				valueField: 'year',
		        emptyText:SELECT+' '+YEAR,
		        typeAhead: true,
		        triggerAction: 'all',
		        lazyRender:true,
				mode: 'local',
		        listClass: 'x-combo-list-small'
	        })
		},{
			header: AMOUNT,
			dataIndex: 'amount',
			sortable: false,
			renderer: formatNumber,
			resizable: false,
			editable: !readOnly,
			menuDisabled: true,
			width: 115,
			editor: new fm.NumberField({
				allowBlank: false
			})
		},{
			header: NOTES,
			dataIndex: 'note',
			sortable: false,
			resizable: false,
			menuDisabled: true,
			editable: !readOnly,
			width: 200,
			editor: new fm.TextField({
				allowBlank: true
			})
		},checkColumn
	]);
	
	var grid_Input_Allowance = new Ext.grid.EditorGridPanel({
		title: INPUT_ADDITION,
		id: 'grid_Input_Allowance',
	    store: storeAllowance,
	    cm: cm_Allowance_Kind,
	    renderTo: 'input_allowance_management',
	    width: 580,
	    height:400,
		loadMask : false,
	    frame:true,
	    trackMouseOver: false,
		plugins:[checkColumn],
	    sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
		listeners: {
			afteredit: function(e, rec){
			var conn = new Ext.data.Connection();
			var update_id = e.record.data.inputallowanceid;
			if(insert_id == update_id){
				update_id = e.record.data.inputallowanceid;
				e.record.data.inputallowanceid = new_insert_id;
				insert_id = 0;
			}	
			conn.request({
				url: 'InputAllowance_Data.php', 
				params:{
					type: 'inputAllowance',
					action: 'update',
					id: update_id,
					field: e.field,
					value: e.value
				},
				success: function(resp,opt) {
					e.grid.getStore().commitChanges();
					var result = Ext.util.JSON.decode(resp.responseText);
					if(result.error){
						Ext.Msg.alert(ERROR, result.error);
						e.record.reject();
					}else{
						e.record.commit();
						grid_Input_Allowance.bottomToolbar.items.get('add_input_allowance').enable();
					}	
				},
					failure: function(resp,opt){
						e.record.reject();
					}
				});
			}
		},
		keys: [{
			key: 46,
			fn: function(key,e){
				if(readOnly == false){
					var sm = grid_Input_Allowance.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+ALLOWANCES+'?',
							fn: function(btn){
							if (btn == 'yes'){
								 var conn = new Ext.data.Connection();
								 conn.request({
									 url: 'InputAllowance_Data.php',
									 params: {
									 	type: 'inputAllowance',
							 			action: 'delete',
							 			id: sel.data.inputallowanceid
							 		},
							 		success: function(resp,opt){
							 			var result = Ext.util.JSON.decode(resp.responseText);
							 			if(result.error){
											warning(WARNING, result.error);
							 			}else{
							 				grid_Input_Allowance.getStore().commitChanges();
							 				grid_Input_Allowance.getStore().remove(sel);	
							 				grid_Input_Allowance.bottomToolbar.items.get('add_input_allowance').enable();
							 			}
							 		},
							 		failure: function(resp,opt){
							 			Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+WORK_SHIFT);
							 		}
								 });
							}
						}
					});
				}
			}
		}
		}],
		tbar: [{
			xtype: 'tbtext', 
			text: EMPLOYEE_ID
		},{
			xtype: 'textfield',
			id: 'txtEmpID',
			width: 100,
			listeners: {
				specialkey: function(s,e){
					if(e.getKey() == Ext.EventObject.ENTER){
						if(grid_Input_Allowance.topToolbar.items.get('txtEmpID').getValue() == ''){
							Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+EMPLOYEE_ID);
						}else{
							var conn = new Ext.data.Connection();
							conn.request({
								url: 'InputAllowance_Data.php',
								params: {
									type: 'user',
									action: 'get',
									userid: grid_Input_Allowance.topToolbar.items.get('txtEmpID').getValue()
								},
								success: function(resp,opt){
									var result = Ext.util.JSON.decode(resp.responseText);
									Ext.get('lbEmpName').dom.innerHTML = result.realname;
								}
							});
							storeAllowance.load({params:{userid: grid_Input_Allowance.topToolbar.items.get('txtEmpID').getValue(), type: 'inputAllowance'}});
							userid = grid_Input_Allowance.topToolbar.items.get('txtEmpID').getValue();
						}
					}
				}
			}
		},{
			xtype: 'tbspacer',
			width:500
		}, {
			xtype: 'tbbutton',
			text: FIND,
			tooltip: FIND_ALL_ALLOWANCE_OF_USER,
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){
				if(grid_Input_Allowance.topToolbar.items.get('txtEmpID').getValue() == ''){
					Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+EMPLOYEE_ID);
				}else{
					var conn = new Ext.data.Connection();
					conn.request({
						url: 'InputAllowance_Data.php',
						params: {
							type: 'user',
							action: 'get',
							userid: grid_Input_Allowance.topToolbar.items.get('txtEmpID').getValue()
						},
						success: function(resp,opt){
							var result = Ext.util.JSON.decode(resp.responseText);
							Ext.get('lbEmpName').dom.innerHTML = result.realname;
						}
					});
					storeAllowance.load({params:{userid: grid_Input_Allowance.topToolbar.items.get('txtEmpID').getValue(), type: 'inputAllowance'}});
					userid = grid_Input_Allowance.topToolbar.items.get('txtEmpID').getValue();
				}
			}
		},{
			xtype: 'label',
			id: 'lbEmpName',
			width: 100
		}],
		bbar: [{
			id: 'add_input_allowance',
			text: ADD_NEW,
			disabled: readOnly,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				if(grid_Input_Allowance.topToolbar.items.get('txtEmpID').getValue() == ''){
					Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+EMPLOYEE_ID);
				}else{
					var conn = new Ext.data.Connection();
					conn.request({
						url: 'InputAllowance_Data.php',
						params: {
							type: 'inputAllowance',
							action: 'insert',
							userid: grid_Input_Allowance.topToolbar.items.get('txtEmpID').getValue()
						},
						success: function(resp,opt){
							var result = Ext.util.JSON.decode(resp.responseText);
							if(result.msg == 'UserNotValid'){
								Ext.Msg.alert(WARNING, EMPLOYEE_ID+' '+NOT_EXIST);
							}else{
								new_insert_id = result.id;
								var newInputAllow = new recordInputAllowance({inputallowanceid: result.id, ofmonth: '0' + month, ofyear: currentYear, realname: result.user, amount: 0, order: result.order});
								insert_id = new_insert_id;
								grid_Input_Allowance.getStore().insert(grid_Input_Allowance.getStore().getCount(), newInputAllow);
								grid_Input_Allowance.startEditing(grid_Input_Allowance.getStore().getCount()-1,1);
								grid_Input_Allowance.bottomToolbar.items.get('add_input_allowance').disable();
							}
						}
					});
				}
			}
		},{
			id: 'btn_remove_InputAllow',
			text: REMOVE,
			disabled: readOnly,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
			var sm = grid_Input_Allowance.getSelectionModel();
			var sel = sm.getSelected();
			if (sm.hasSelection()){
				Ext.Msg.show({
					title: CONFIRM_DELETE, 
					buttons: Ext.MessageBox.YESNO,
					msg: ARE_YOU_SURE_TO_DELETE_THE+' '+ALLOWANCES,
					fn: function(btn){
						if (btn == 'yes'){
							var conn = new Ext.data.Connection();
							conn.request({
								url: 'InputAllowance_Data.php',
								params: {
									type: 'inputAllowance',
						 			action: 'delete',
						 			id: sel.data.inputallowanceid
						 		},
							 	success: function(resp,opt){
									var result = Ext.util.JSON.decode(resp.responseText);
									if(result.error){
										Ext.Msg.alert(WARNING, result.error);
									}else{
										grid_Input_Allowance.getStore().commitChanges();
										grid_Input_Allowance.getStore().remove(sel);	
										grid_Input_Allowance.bottomToolbar.items.get('add_input_allowance').enable();
									}
							 	},
							 	failure: function(resp,opt){
									var result = Ext.util.JSON.decode(resp.responseText);
									if(result.error){
										warning(WARNING, result.error);
									}
							 	}
							});
						}
					}
				});
			}
			}
		}]
	});
});
