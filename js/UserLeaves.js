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
	var time_format_string = 'H:i:s';
	var date_format_string = 'd/m/Y';
	var idInsertNew;
	var fm = Ext.form;
	var transportationRecord = Ext.data.Record.create([
	        'userleaveid',
			'userid',
			'realname',
			'salaryperiodname',
			'leavedate', 
			'leavetypeid', 
			'leavefrom',
			'leaveto',
			'leaveamount'
		]);
	
    var storeLeaveTime = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['leavetypeid', 'leavetype']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'UserLeaves_Data.php?action=GetLeaveTime'
		}),
		autoLoad: true,
		remoteSort: true,
		sortInfo:{field:'leavetypeid', direction:'ASC'}
    });
    
    function render_leavetype(value){
		try{
			if(value == null || value == '')
				return '';
			return storeLeaveTime.queryBy(function(rec){
				return rec.data.leavetypeid == value;
			}).itemAt(0).data.leavetype;		
		}catch(e){}
	}
	
	function formatDate(value){
		try{
			return value ? ( (value.dateFormat(date_format_string) != '01/01/1970') ? value.dateFormat(date_format_string):'' ) : '';
		}catch(e){}
    };
	
	function date_format(value){
		return value ? value.dateFormat(date_format_string) : '';
	}
	 var cm = new Ext.grid.ColumnModel([{
	        header: "Emp. ID",
	        dataIndex: 'userid',
	        width: 50
        },{
		   header: "Full Name",
           dataIndex: 'realname',
           width: 160,
           align: 'left'
        },{
		   header: "Salary Period",
           dataIndex: 'salaryperiodname',
           id: 'abcdefg',
           width: 75,
           align: 'left',
        },{
		   header: "Leave Date",
           dataIndex: 'leavedate',
           width: 80,
           align: 'left',
           renderer: formatDate,
		   editor: new fm.DateField({
			   allowBlank: false,
			   format: date_format_string,
			   listeners: {
			   		blur:	function(e){
				   		console.log(e);
				   		if(e.value == ''){
						   msg('Warning', 'Please chose Leave Date');
						   grid_user.startEditing(grid_user.getStore().getCount()-1,3);
						   return;
					   }   
		   			}
		   		}
		   })

        },{
		   header: "Leave Type",
           dataIndex: 'leavetypeid',
           renderer: render_leavetype,
           width: 90,
		   editor: new fm.ComboBox({
               typeAhead: true,               
               triggerAction: 'all',
			   displayField: 'leavetype',
			   valueField: 'leavetypeid',
			   store: storeLeaveTime,
			   mode: 'local',
               listClass: 'x-combo-list-small'
            }),
           align: 'left'
        },{
		   header: "From Date",
           dataIndex: 'leavefrom',
           width: 70,
           align: 'left',
           renderer: formatDate,
		   editor: new fm.DateField({
			      allowBlank: false,
				  format: date_format_string
		   })
        },{
		   header: "To Date",
           dataIndex: 'leaveto',
		   renderer: formatDate,
           width: 70,
		   editor: new fm.DateField({
			      allowBlank: false,
				  format: date_format_string
		   })
        },{
		   header: "Amount",
           dataIndex: 'leaveamount',
           width: 50,
           align: 'left',
		   editor: new fm.NumberField({
		       allowBlank: false,
			   fieldLabel:'Time'				 
		   	})
        }
    ]);
     // by default columns are sortable
	cm.defaultSortable = true;
	    
    // create the Data Store
    var store_user = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['userleaveid', 'userid','realname','salaryperiodname',{name: 'leavedate',type: 'date', dateFormat: 'Y-m-d'},'leavetypeid', {name: 'leavefrom',type: 'date', dateFormat: 'Y-m-d'}, {name: 'leaveto',type: 'date', dateFormat: 'Y-m-d'}, 'leaveamount']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'UserLeaves_Data.php'
		}),
		autoLoad: false,
		remoteSort: true,
		sortInfo:{field:'leavedate', direction:'ASC'}
    });
	
	 // create the Data Store
    var storeSalaryPer = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['salaryperiodid', 'salaryperiodname',{name: 'fromdate',type: 'date', dateFormat: 'Y-m-d'},{name: 'todate',type: 'date', dateFormat: 'Y-m-d'}]
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'UserLeaves_Data.php?action=GetSalPer'
		}),
		autoLoad: true,
		remoteSort: true,
		sortInfo:{field:'salaryperiodname', direction:'ASC'}
    });
    
    function selSalPer (value){
		try{
			if(value == null || value == '')
				return '';
			var item = storeSalaryPer.queryBy(function(rec){
				return rec.data.fromdate <= value && rec.data.todate >= value;
			});
			 return item.itemAt(0).data.salaryperiodname;
			 
		}catch(e){}
    }
    
    // create the editor grid
    var grid_user = new Ext.grid.EditorGridPanel({
    	
    	title: 'EmployeeLeave',
        store: store_user,
        cm: cm,
		renderTo: 'editor-shiftkeys',
        width:700,
        height:450,
		loadMask : true,
        frame:true,
        trackMouseOver: true,
        sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
		listeners: {
       		afteredit: function(e){
       			if(true){
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.data.userleaveid;
							
					if(idInsertNew == update_id){
						idInsertNew = 0;
						grid_user.bottomToolbar.items.get('add_userleave').enable();
					}
					
					var userid = e.record.data.userid;
					var postData = (e.field == 'leavedate') ? e.value.dateFormat('Y-m-d'): e.value;
					if(e.field == 'leavedate'){
						e.record.data.salaryperiodname = selSalPer(e.value);

					}	

					conn.request({
       					url: 'UserLeaves_Data.php', params:{
       						action: 'update',
       						userleaveid: update_id,
       						userid:	userid,
       						field: e.field,
       						value: postData
       					},//save success
       					success: function(resp,opt) {
       						var result = Ext.util.JSON.decode(
       								resp.responseText
       						);		
       						if(result.success == false){
       							var message = result.msg? result.msg : 'Add new UserLeave error';
       							msg('Error', message);
       							e.record.reject();
       							return;
       						}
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
					var sm = grid_user.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: 'Confirm delete', 
							buttons: Ext.MessageBox.YESNO,
							icon: Ext.MessageBox.QUESTION,
							msg: 'Are you sure to delete the Leave Date ' + date_format(sel.data.leavedate) + ' of ' + sel.data.realname + '?',
							fn: function(btn){
								if (btn == 'yes'){
									var conn = new Ext.data.Connection();
										 conn.request({
										 	url: 'UserLeaves_Data.php',
										 	params: {
										 		action: 'delete',
												id: sel.data.userleaveid
										 	},
										 	success: function(resp,opt){
												if(insert_id_overtime == sel.data.id){
													grid_user.bottomToolbar.items.get('add_userleave').enable();
												}
										 		grid_user.getStore().remove(sel);
										 	},
										 	failure: function(resp,opt){
										 		Ext.Msg.alert('Error', 'Unable to delete OverTime');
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
		tbar:[{
				xtype: 'tbtext',
				text: 'Month Sal. Per.'
			},new Ext.form.ComboBox({
		        id:'MonthSalPerID',
				store: storeSalaryPer,
		        typeAhead: true,
		        mode: 'local',
		        triggerAction: 'all',
		        emptyText: 'Select MonthSalPer...',
		        selectOnFocus:true,
				displayField:'salaryperiodname',
            	valueField: 'salaryperiodid',
				editable: false,
				listeners: {
					  select: function(combo, record, index){
						grid_user.getTopToolbar().items.get('FromDateID').setValue(record.data.fromdate.dateFormat('d/m/Y'));
						grid_user.getTopToolbar().items.get('ToDateID').setValue(record.data.todate.dateFormat('d/m/Y'));
	                }
				},	
				width:70
		    }),'-',{
				xtype: 'tbtext',
				text: 'From Date',
				renderer: date_format
			},{
				xtype: 'datefield',
	            id: 'FromDateID',
	            cls: 'x-btn-icon',
	            width : 80,	
				format: date_format_string
			},'-',{
				xtype: 'tbtext',
				text: 'To Date'
			},{
				xtype: 'datefield',
	            id: 'ToDateID',
	            format: date_format_string,	
	            cls: 'x-btn-icon',
	            width : 80
			},'-',{
				xtype: 'tbtext',
				text: 'EmployeeID'
			},{
				xtype: 'textfield',
				id: 'EmployeeID',
				width: 60,
				listeners: {
					specialkey: function(s,e){
						if(e.getKey() == Ext.EventObject.ENTER){		
							doSearch();
						}				
					}
				}	
			},'-',{
				xtype: 'tbbutton',
				text: 'Find',
				tooltip: 'Find Employee',
				cls:'x-btn-text-icon',
				icon: './js/settings/img/find.png',
				handler: function(){
					doSearch();
				}
			}],
        bbar: [{
			id: 'add_userleave',
			text: 'Add new',
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {				
				
        		if(grid_user.topToolbar.items.get('EmployeeID').getValue() == null || grid_user.topToolbar.items.get('EmployeeID').getValue() == ''){
					Ext.Msg.alert('Warning', 'Please enter EmployeeID');
					return;
				}
        		var userid = grid_user.topToolbar.items.get('EmployeeID').getValue();
        		
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'UserLeaves_Data.php',
					params: {
						action: 'insert',
						type: 'transportations',
						userid: userid
					},
					success: function(resp,opt){
						var result = Ext.util.JSON.decode(
							resp.responseText
						);
						if(result.success == false){
							var message = result.msg? result.msg : 'Add new UserLeave error';
							msg('Error', message);
							return;
						}
						
						idInsertNew = result.id;
						var realname = result.realname;
						addnew = true;						
						
						var newuserleave = new transportationRecord({userleaveid: result.id,
							userid: userid, 
							realname: realname,
							salaryperiodname: '',
							leavedate: '',
							leavetypeid: 1,
							leavefrom: '',
							leaveto: '',
							leaveamount: 8 });
													
						grid_user.getStore().insert(grid_user.getStore().getCount(), newuserleave);						
						grid_user.startEditing(grid_user.getStore().getCount()-1,3);
						grid_user.bottomToolbar.items.get('add_userleave').disable();
						

					},
					failure: function(resp,opt){
						var result = Ext.util.JSON.decode(
							resp.responseText
						);
						var message = result.msg? result.msg : 'Add new UserLeave error';
						msg('Error', message);
					}
				});
			}
		},{
			text: 'Remove',
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_user.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: 'Confirm delete', 
						buttons: Ext.MessageBox.YESNO,
						icon: Ext.MessageBox.QUESTION,
						msg: 'Are you sure to delete the Leave Date ' + date_format(sel.data.leavedate) + ' of ' + sel.data.realname + '?',
						fn: function(btn){
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'UserLeaves_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.userleaveid
									 	},
									 	success: function(resp,opt){
											if(idInsertNew == sel.data.userleaveid){
												grid_user.bottomToolbar.items.get('add_userleave').enable();
											}
									 		grid_user.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert('Error', 'Unable to delete OverTime');
									 	}
									 });
							}
						}
					});
				}
			}
		},'-',new Ext.PagingToolbar({
		    store: store_user,
		    pageSize: 15,
			id: 'btpaging',
			displayMsg: "Displaying {start} - {end} of {total}'",
			emptyMsg: 'No data to display'
		}),{
			xtype: 'tbfill'
		},
		{
			xtype: 'tbtext', 
			text: '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
		}]
    });
 
	selectUser= function(user){
		window.location.href =  'CustomerEmployee.php?EmployeeID=' + user.data.id;
	}
	
	var doSearch = function(){
		
		var fromdate = grid_user.topToolbar.items.get('FromDateID').getValue();
		var todate = grid_user.topToolbar.items.get('ToDateID').getValue();
		var employee_id = grid_user.topToolbar.items.get('EmployeeID').getValue();

		if(fromdate != ''){
			store_user.baseParams.fromdate = fromdate.dateFormat('Y-m-d');
		}else{
			Ext.Msg.alert('Warning', 'Please enter FromDate');
			return;
		}
		if(todate != ''){
			store_user.baseParams.todate = todate.dateFormat('Y-m-d');
		}else{
			Ext.Msg.alert('Warning', 'Please enter ToDate');
			return;
		}
		if(employee_id != ''){
			store_user.baseParams.userid = employee_id;
		}else{
			store_user.baseParams.userid = '';
		}
		store_user.baseParams.action = 'Find';
		
		store_user.load();
	}
	
	store_user.on('load', function(){
		try{
			var item = store_user.queryBy(function(rec){
				return rec.data.leavedate.dateFormat('Y-m-d') == '1970-01-01';
			});
			if(item.getCount()>0){
				grid_user.bottomToolbar.items.get('add_userleave').disable();
			} else {
				grid_user.bottomToolbar.items.get('add_userleave').enable();
			}			 
		}catch(e){}	
	});
    
    
	getSelectDeaprtment = function(){
		var department = grid_user.topToolbar.items.get('department').getValue();
		if(department == null || department == '')
			return department_id;
		return department
	}
	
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
	
	function set_focus(s_id){
		try{
			var arr = ['department', 'fromdate', 'todate', 'employee_id'];
			for(i =0; i < arr.length; i++){
				if(arr[i] == s_id){
					break;
				}
			}
			if(i >= arr.length)
				return;
			grid_user.topToolbar.items.get(arr[i+1]).focus();
		}catch(e){}
		
	}
	function debug(message){
		try{
			console.log(message);
		}catch(e){}
	}
});

openForUsers = function(dep_id, txt_user_id, txt_user_name){
	Ext.onReady(function(){
		
	var fm = Ext.form;
		
		var mywindow = new Ext.Window({
			title: 'Find Employee',
			width: 600,
			height: 500,
			layout: 'fit',
			bodyStyle: 'padding:5px;',
			buttonAlign: 'center',
			items: grid_user,
			modal: false
		});
		
		mywindow.show();
	});
	
	selectUser= function(user, txt_user_id, txt_user_name){
		txt_user_id.setValue(user.data.id);
		txt_user_name.setValue(user.data.realname);
	}
	
	
}