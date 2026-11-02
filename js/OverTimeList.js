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
	var addnew = false;
	var new_inser_id_overtime = 0; 
	var insert_id_overtime = 0;
	var userworkhourid = 0;
	var currentDate = new Date();
	currentDate = new Date(currentDate - 24*3600000);

	// shorthand alias
	var fm = Ext.form;
	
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
	    	if(readOnly == false){
		        if(t.className && t.className.indexOf('x-grid3-cc-'+this.id) != -1){
		            e.stopEvent();
		            var index = this.grid.getView().findRowIndex(t);
		            var record = this.grid.store.getAt(index);
		            record.set(this.dataIndex, !record.data[this.dataIndex]);
		            var conn = new Ext.data.Connection();
		            conn.request({
	   					url: 'OverTimeList_Data.php', params:{
	   						action: 'approved',
	   						id: record.data.id,
	   						field: 'approved',
	   						value: record.data.approved ? 1: 0
	   					},//save success
	   					success: function(resp,opt) {
	   						record.commit();
	   					},//save failure
	   					failure: function(resp,opt){
	   						record.reject();
	   					}
	   				});
		        }
	    	}
	    },

	    renderer : function(v, p, record){
	        p.css += ' x-grid3-check-col-td';
	        return '<div class="approved-column x-grid3-check-col'+(v?'-on':'')+' x-grid3-cc-'+this.id+'">&#160;</div>';
	    }
	};
	
	var checkColumn = new Ext.grid.CheckColumn({
	       header: APPROVED,
	       dataIndex: 'approved',
	       width: 70
	    });
	
	var overtimeRecord = Ext.data.Record.create([
			'id',
			'userid', 
			'realname', 
			'otdate', 
			'overtime_30',
			'totalovertime',
			'totalovertime_autocal',
			'overtimeearlytypeid',
			'fromdatetime',
			'todatetime',
			'approved',
			'flagcolor'
		]);
		
	var store_overtime = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', {name: 'overtimename', mapping: 'overtimename1'}]
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=overtime',
			timeout: 600000
		}),
		autoLoad: true,
		listeners:{
			load:{
				fn: function(store, records, options){
					grid_user.render();
				}
			}
		},
		sortInfo:{field:'overtimename', direction:'ASC'}
    });
	
	function render_overtime(value){
		try{
			if(value == null || value == '')
				return '';
			return store_overtime.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.overtimename;
			
		}catch(e){}
	}
	
	function date_format(value){
		return value ? value.dateFormat(date_format_string) : '';
	}

	 var cm = new Ext.grid.ColumnModel([{
	        header: EMPLOYEE_ID,
	        dataIndex: 'userid',	
	        width: 120
        },{
		   header: FULL_NAME,
           dataIndex: 'realname',
           width: 140,
           align: 'left'
        },{
		   header: SHIFT,
           dataIndex: 'shiftid',
           width: 50
        },{
		   header: DATE,
           dataIndex: 'otdate',
           width: 80,
           editable: !readOnly,
		   renderer: date_format,
		   editor: new fm.DateField({
		       allowBlank: false,
			   format: 'd/m/Y'
		   	})
        },{
		   header: TIME_IN,
           dataIndex: 'fromdatetime',
           width: 80
        },{
		   header: OUT_TIME,
           dataIndex: 'todatetime',
           width: 80
        },{
		   header: 'OT (30%)',
           dataIndex: 'overtime_30',
           width: 80,
           editable: !readOnly,
		   editor: new fm.NumberField({
		       allowBlank: false,
			   fieldLabel:'Time'				 

		   	})
        },{
			 header: 'OT được duyệt',
			 dataIndex: 'totalovertime',
			 width: 120,
			 editable: !readOnly,
			 editor: new fm.NumberField({
				 allowBlank: false,
				 fieldLabel:'Time'

			 })
		 },{
		   header: 'OT Gốc',
           dataIndex: 'totalovertime_autocal',
           width: 60
        },{
		   header: OT_KIND,
           dataIndex: 'overtimeearlytypeid',
		   renderer: render_overtime,
           width: 80,
           editable: !readOnly,
           editor: new fm.ComboBox({
        	   store: store_overtime,
        	   displayField: 'overtimename',
        	   valueField: 'id',
		       emptyText:SELECT+' '+OT_KIND,
		       typeAhead: true,
		       triggerAction: 'all',
		       lazyRender:true,
		       mode: 'local',
		       listClass: 'x-combo-list-small'
           })
        }, checkColumn
    ]);
	cm.defaultSortable = true;

    // create the Data Store
    var store_user = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'userid', 'realname', {name: 'otdate',type: 'date', dateFormat: 'Y-m-d'}, 'overtime_30', 'totalovertime', 'totalovertime_autocal','overtimeearlytypeid', 'fromdatetime', 'todatetime', {name: 'approved', type:'boolean'}, 'userworkhourid','shiftid', 'flagcolor']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'OverTimeList_Data.php?action=get'
		}),
		autoLoad: false,
		remoteSort: true,
		sortInfo:{field:'otdate', direction:'ASC'}
    });

	var storeDepartment = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results', // The property which contains the total dataset size (optional)
			root: "rows", // The property which contains an Array of row objects
			id: "id",  // The property within each row object that provides an ID for the record (optional)
			fields: ['id', 'departmentname']
		}),
		proxy: new Ext.data.HttpProxy({
			url: GET_MASTER_DATA_URL + '?action=getDepartment'
		}),
		autoLoad: true,
		remoteSort: true,
		sortInfo:{field:'departmentname', direction:'ASC'}
	});

	store_user.on('beforeload', function(){
		var departmentId = grid_user.topToolbar.items.get('firsttbar').items.get('department').getValue();
		var fromdate = grid_user.topToolbar.items.get('secondtoolbar').items.get('fromdate').getValue();
		var todate = grid_user.topToolbar.items.get('secondtoolbar').items.get('todate').getValue();
		var employee_id = grid_user.topToolbar.items.get('firsttbar').items.get('employee_id').getValue();

		if(fromdate == '' || todate == ''){
			Ext.Msg.show({title: WARNING, msg: 'Vui lòng chọn từ ngày đến ngày', buttons: Ext.Msg.OK});
			return false;
		}

		store_user.baseParams.fromdate = fromdate.dateFormat('Y-m-d');
		store_user.baseParams.todate = todate.dateFormat('Y-m-d');
		
		if(employee_id != ''){
			store_user.baseParams.userid = employee_id;
		}else if(departmentId > 0){
			store_user.baseParams.userid = '';
			store_user.baseParams.department_id = departmentId;
		}
	});
    
    // create the editor grid
    var grid_user = new Ext.grid.EditorGridPanel({
    	title: OVER_TIME,
        store: store_user,
        cm: cm,
		renderTo: 'editorshiftkeys',
        width: 900,
        height:450,
		loadMask : true,
        frame:true,
		clicksToEdit: 2,
        trackMouseOver: true,
		plugins:checkColumn,
        sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
		viewConfig:{
			 forceFit: true,
			  getRowClass: function(record, index){
				  if(record.data.otdate != ''){
					  if(record.data.otdate.dateFormat('N') == 7)
						  return 'holiday';
				  }
			  }
		},
		listeners: {
			celldblclick: function(grid, row, column, e){

				if(column == 0){

					var sm = grid_user.getSelectionModel();
					var sel = sm.getSelected();
					var dummy = document.createElement("textarea");
					document.body.appendChild(dummy);
					dummy.value = sel.data.userid;
					dummy.select();
					document.execCommand("copy");
					document.body.removeChild(dummy);
				}

			},
       		afteredit: function(e){
			
				if(e.record.data.approved == '1'){
					Ext.Msg.alert(ERROR, YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY);
					e.record.reject();
				}else{
					
					var conn = new Ext.data.Connection();
					var update_id = e.record.data.id;
				
					var postData = e.field == 'otdate' ? e.value.dateFormat('Y-m-d'): e.value;
					conn.request({
						url: 'OverTimeList_Data.php', params:{
							action: 'update',
							id: update_id,
							field: e.field,
							value: postData,
							userid: e.record.data.userid,
							otdate:  e.record.data.otdate.dateFormat('Y-m-d')
						},//save success
						success: function(resp,opt) {
							var obj = Ext.util.JSON.decode(resp.responseText);
							if(obj.success != true){
								if(obj.msg == 'locked'){
									Ext.Msg.alert(ERROR, YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY);
								}else{	
									msg(ERROR, obj.msg, Ext.MessageBox.ERROR);
								}
								e.record.reject();
							}else{
								e.record.data.fromdatetime = obj.fromdatetime;
								e.record.data.todatetime = obj.todatetime;
								e.record.data.shiftid = obj.shiftid;
								e.record.commit();
								store_user.load({params:{start: 0, limit: 15}});
							}
						},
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
					if(readOnly == false){
						var sm = grid_user.getSelectionModel();
						var sel = sm.getSelected();
					
						if(sel.data.approved == '1'){
							Ext.Msg.alert(ERROR, YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY);
							sel.reject();
						}else{
							
							if (sm.hasSelection()){
								Ext.Msg.show({
									title: CONFIRM_DELETE, 
									buttons: Ext.MessageBox.YESNO,
									icon: Ext.MessageBox.QUESTION,
									msg: ARE_YOU_SURE_TO_DELETE_THE+' '+OVER_TIME+' '+ sel.data.realname + '?',
									fn: function(btn){
										if (btn == 'yes'){
											var conn = new Ext.data.Connection();
												 conn.request({
												 	url: 'OverTimeList_Data.php',
												 	params: {
												 		action: 'delete',
												 		id: sel.data.id,
														userid: sel.data.userid,
														otdate: sel.data.otdate.dateFormat('Y-m-d')
												 	},
												 	success: function(resp,opt){
												 		var obj = Ext.util.JSON.decode(resp.responseText);
														if(obj.success != true){
															Ext.Msg.alert(ERROR, YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY);
															e.record.reject();
														}else{
													 		grid_user.getStore().remove(sel);
														}
												 	},
												 	failure: function(resp,opt){
												 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+OVER_TIME);
												 	}
												 });
										}
									}
								});
							}
						}
					}
				},
				ctrl:false,
				stopEvent:true
			}
		],
		tbar: new Ext.Panel({
			items:[{
				xtype: 'toolbar',
				id: 'firsttbar',
				items:[{
						xtype: 'tbtext',
						text: 'Phòng ban'
					},new Ext.form.ComboBox({
				        id:'department',
						store: storeDepartment,
				        typeAhead: true,
				        mode: 'local',
				        triggerAction: 'all',
				        emptyText: 'Phòng ban',
				        selectOnFocus:true,
						displayField:'departmentname',
		            	valueField: 'id',
						editable: true,
						listeners: {
							specialkey: function(s, e){
								if(e.getKey() == Ext.EventObject.ENTER)
									grid_user.topToolbar.items.get('firsttbar').items.get('group').focus();
							}
						},	
						width: 140
				    }),'-',{
						xtype: 'tbtext',
						text: EMPLOYEE_ID
					},{
						xtype: 'textfield',
						id: 'employee_id',
						width: 130,
						listeners: {
							specialkey: function(s,e){
								if(e.getKey() == Ext.EventObject.ENTER){
									if(grid_user.topToolbar.items.get('firsttbar').items.get('employee_id').getValue() == null || grid_user.topToolbar.items.get('firsttbar').items.get('employee_id').getValue() == ''){
										Ext.Msg.show({title: WARNING, 
								            msg: PLEASE_ENTER+' '+EMPLOYEE_ID,
								            minWidth: 250,
								            modal: true,
								            icon: Ext.Msg.WARNING,
								            buttons: Ext.Msg.OK});
										return;
									}
									store_user.load();
								}
								
							}
						}	
					}]
			},{
				xtype: 'toolbar',
				id: 'secondtoolbar',
				items:[{
					xtype: 'tbtext',
					text: FROM_DATE,
					renderer: date_format
				},{
					xtype: 'datefield',
		            id: 'fromdate',
		            cls: 'x-btn-icon',
		            width : 140,
					value: currentDate,
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								grid_user.topToolbar.items.get('firsttbar').items.get('employee_id').focus();
						}
					},	
					format: date_format_string
				},'-',{
					xtype: 'tbtext',
					text: TO_DATE
				},{
					xtype: 'datefield',
		            id: 'todate',
					value: currentDate,
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								grid_user.topToolbar.items.get('firsttbar').items.get('employee_id').focus();
						}
					},	
		            cls: 'x-btn-icon',
		            width : 140,
		            format: date_format_string
				},'-',{
					xtype: 'tbbutton',
					text: FIND,
					id: 'btnfind',
					tooltip: FIND+' '+EMPLOYEE,
					cls:'x-btn-text-icon',
					icon: './js/settings/img/find.png',
					handler: function(){
						doSearch();
					}
				}]
			}]
		}),
        bbar: [{
			id: 'add_country',
			text: ADD_NEW,
			disabled: readOnly,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {

				var user_id = grid_user.topToolbar.items.get('firsttbar').items.get('employee_id').getValue();

				if(user_id == null || user_id == ''){
					Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+EMPLOYEE_ID);
					return;
				}

				var conn = new Ext.data.Connection();
				conn.request({
					url: 'OverTimeList_Data.php',
					params: {
						action: 'insert',
						user_id: user_id
					},
					success: function(resp,opt){
						var result = Ext.util.JSON.decode(
							resp.responseText
						);
						if(result.success == false){
							var message = result.msg? result.msg : ADD_NEW+' '+OVER_TIME+' '+ERROR;
							msg(ERROR, message, Ext.MessageBox.ERROR);
							return;
						}
						addnew = true;
						insert_id_overtime = result.overtimelistid;
						new_inser_id_overtime = result.overtimelistid;
						userworkhourid = result.userworkhourid;
						var newOT = new overtimeRecord ({id: new_inser_id_overtime,
																	userid: user_id,
																	realname: result.realname,
																	otdate: '',
																	overtimeearlytypeid: '',
																	totalovertime: '',
																	totalovertime_autocal: '',
																   });
						grid_user.getStore().insert(grid_user.getStore().getCount(), newOT);
						grid_user.startEditing(grid_user.getStore().getCount()-1,2);
					},
					failure: function(resp,opt){
						var result = Ext.util.JSON.decode(
							resp.responseText
						);
						var message = result.msg? result.msg : ADD_NEW+' '+OVER_TIME+' '+ERROR;
						msg(ERROR, message, Ext.MessageBox.ERROR);
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			disabled: readOnly,
			handler: function() {
				
				var sm = grid_user.getSelectionModel();
				var sel = sm.getSelected();
			
				if(sel.data.approved == '1'){
					Ext.Msg.alert(ERROR, YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY);
					sel.reject();
				}else{
					
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							icon: Ext.MessageBox.QUESTION,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+OVER_TIME+' '+ sel.data.realname + '?',
							fn: function(btn){
								if (btn == 'yes'){
									var conn = new Ext.data.Connection();
										 conn.request({
										 	url: 'OverTimeList_Data.php',
										 	params: {
										 		action: 'delete',
												id: sel.data.id,
												userid: sel.data.userid,
												otdate: sel.data.otdate.dateFormat('Y-m-d')
										 	},
										 	success: function(resp,opt){
										 		var obj = Ext.util.JSON.decode(resp.responseText);
												if(obj.success != true){
													
													Ext.Msg.alert(ERROR, YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY);
													e.record.reject();
													
												}else{		
													
													if(insert_id_overtime == sel.data.id){
														grid_user.bottomToolbar.items.get('add_country').enable();
													}
											 		grid_user.getStore().remove(sel);
											 		
												}
										 	},
										 	failure: function(resp,opt){
										 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+OVER_TIME);
										 	}
										 });
								}
							}
						});
					}
				}
			}
		},{
			xtype: 'tbfill'
		},{
			xtype: 'label',
			name: 'total_count',
			id: 'total_count',
			text: ''
		},{
			xtype: 'tbtext',
			text: '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
		},{
			xtype: 'label',
			name: 'total_approve_ot',
			id: 'total_approve_ot',
			text: ''
		},{
			xtype: 'tbtext',
			text: '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
		},{
			xtype: 'label',
			name: 'total_base_ot',
			id: 'total_base_ot',
			text: ''
		},{
			xtype: 'tbtext',
			text: '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
		}]
    });

	store_user.on('load', function(){

		var totalCount = store_user.reader.jsonData.total_count;
		var totalApproveOT = store_user.reader.jsonData.total_approve_ot;
		var totalBaseOT = store_user.reader.jsonData.total_base_ot;
		Ext.get('total_count').dom.innerHTML = "Tổng: " + totalCount;
		Ext.get('total_approve_ot').dom.innerHTML = "Tổng OT duyệt: " + totalApproveOT;
		Ext.get('total_base_ot').dom.innerHTML = "Tổng OT gốc: " + totalBaseOT;

	});

	var doSearch = function(){
		store_user.load({params:{start: 0, limit: 15}});
	};
	
	var msg = function(title, msg, icon){
			    Ext.Msg.show({
			        title: title, 
			        msg: msg,
			        minWidth: 200,
			        modal: true,
			        icon: (icon != null) ? icon : Ext.Msg.INFO,
			        buttons: Ext.Msg.OK
			    });
			};
	var warning = function(title, message, icon){
	    msg(title, message, Ext.MessageBox.WARNING)
	};
	
});
