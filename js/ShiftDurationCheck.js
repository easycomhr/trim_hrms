delete Ext.grid.CellSelectionModel.prototype.acceptsNav;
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
	var date_format_string = 'd/m/Y';
	var fm = Ext.form;

	var shiftDurationCheckRecord = Ext.data.Record.create([
			'id',
			'userid',
			'realname',
			'iodate', 
			'shiftid',
			'shiftstart', 
			'shiftend', 
			'early', 
			'late',
			'violate_leave_id'
		]);

	var currentDate = new Date();
	currentDate = new Date(currentDate - 24*3600000);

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

	var storeViolateLeave = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results', // The property which contains the total dataset size (optional)
			root: "rows", // The property which contains an Array of row objects
			id: "id",  // The property within each row object that provides an ID for the record (optional)
			fields: ['id', 'name']
		}),
		proxy: new Ext.data.HttpProxy({
			url: GET_MASTER_DATA_URL + '?action=getViolateLeave'
		}),
		autoLoad: true,
		remoteSort: true,
		sortInfo:{field:'name', direction:'ASC'}
	});

	function render_leave(value){
		try{
			if(value == null || value == '')
				return '';
			return storeViolateLeave.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.name;

		}catch(e){}

	}

	function formdate_time(value){
		return value;
	}

	function date_format(value){
		return value ? value.dateFormat(date_format_string) : '';
	}

    var cm_qualification = new Ext.grid.ColumnModel([{
			header: EMPLOYEE_ID,
			dataIndex: 'userid',
			width: 60
		},{
			header: FULL_NAME,
			dataIndex: 'realname',
			width: 120
		},{
	    	id:'iodate',
	        header: IO_DATE,
	        dataIndex: 'iodate',
	        width: 120,
			renderer: date_format,
			editor: new fm.DateField({
				allowBlank: false,
				format: date_format_string
			})
        },{
	        header: SHIFT,
		   	dataIndex: 'shiftid',
		   	width: 75

        },{
	        header: TIME_IN,
		   	dataIndex: 'shiftstart',
		   	width: 90,
			renderer: formdate_time
        },{
	        header: OUT_TIME,
		   	dataIndex: 'shiftend',
		   	width: 90,
			renderer: formdate_time
        },{
	        header: EARLY,
		   	dataIndex: 'early',
		   	width: 90,
		   	editor: new fm.NumberField({
		       allowBlank: false
		   	})
        },{
	        header: LATE,
		   	dataIndex: 'late',
		   	width: 90,
		   	editor: new fm.NumberField({
		       allowBlank: false
		   	})
        },{
		header: LEAVE,
		dataIndex: 'violate_leave_id',
		width: 120,
		renderer: render_leave,
		editor: new fm.ComboBox({
			triggerAction: 'all',
			displayField: 'name',
			valueField: 'id',
			emptyText: '',
			store: storeViolateLeave,
			mode: 'local'
		})
	}
    ]);
	cm_qualification.defaultSortable = true;

    var store = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              totalProperty: 'results',
              root: "rows",
			  id: "id",
			  fields: ['id', 'userid', 'realname', {name: 'iodate', type:'date', dateFormat: 'Y-m-d'}, 'shiftid', 'shiftstart', 'shiftend', 'early', 'late', 'violate_leave_id']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'ShiftDurationCheck_Data.php?action=get'
		}),
		autoLoad: false,
		remoteSort: true,
		sortInfo:{field:'iodate', direction:'DESC'}
    });
	
	store.on('beforeload', function(){
		var user_id = grid_el.topToolbar.items.get('employeeid').getValue();
		var departmentId = grid_el.topToolbar.items.get('department').getValue();

		var fromDate = grid_el.topToolbar.items.get('fromdate').getValue();
		var toDate = grid_el.topToolbar.items.get('todate').getValue();

		if(fromDate == '' || toDate == ''){
			msg(WARNING, PLEASE_ENTER+' ngày');
			return;
		}

		if(user_id != ''){
			store.baseParams.userid = user_id;
		}else if(departmentId > 0){
			store.baseParams.department_id = departmentId;
		}

		store.baseParams.from_date = fromDate.dateFormat('Y-m-d');
		store.baseParams.to_date = toDate.dateFormat('Y-m-d');
	});

    var grid_el = new Ext.grid.EditorGridPanel({
    	title: EARLY_LATE_MANAGEMENTS,
        store: store,
        cm: cm_qualification,
        renderTo: 'editor-shiftkeys',
		css: 'white-space:normal;',
        width: 920,
        height : 430,
		loadMask : true,
		clicksToEdit: click_to_edit,
        frame:true,
        sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
        listeners: {
			celldblclick: function(grid, row, column, e){

				if(column == 0){

					var sm = grid_el.getSelectionModel();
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
				//send back to server
				console.log(e.record);
				var conn = new Ext.data.Connection();
				var update_id = e.record.id;
				var user_id = e.record.data.userid;
				var postData = (e.field == 'iodate') ? e.value.dateFormat('Y-m-d'): e.value;

				conn.request({
					url: 'ShiftDurationCheck_Data.php', params:{
						action: 'update',
						field: e.field,
						value: postData,
						userid: user_id,
						shiftdurationcheckid: update_id
					},
					success: function(resp,opt) {

						var obj = Ext.util.JSON.decode(resp.responseText);
						if(obj.success == true){

							e.record.data.shiftstart = obj.shiftstart;
							e.record.data.shiftend = obj.shiftend;
							e.record.data.shiftid = obj.shiftid;
							e.record.commit();

						}else{
							if(obj.msg == 'locked'){
								msg(ERROR, CANNOT_UPDATE_BECAUSE_THIS_DAY_HAS_BEEN_LOCKED_IN_SHIFT_ASSIGNMENT, Ext.MessageBox.ERROR);
							}else{
								msg(ERROR, obj.msg, Ext.MessageBox.ERROR);
							}
							e.record.reject();
						}

					},//save failure
					failure: function(resp,opt){
						e.record.reject();
					}
				});
       		},
			 beforeedit: function(e){
			 	e.cancel = read_only;
			 } 
        },
		keys: [
			{
				key: 46,
				fn: function(key,e){
					delete_record();
				},
				ctrl:false,
				stopEvent:true
			}
		],
        bbar: [{
			id: 'add_country',
			text: ADD_NEW,
			disabled: read_only,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {

				var user_id = grid_el.topToolbar.items.get('employeeid').getValue();
				if(user_id == ''){
					Ext.Msg.alert(ERROR, PLEASE_ENTER+' '+EMPLOYEE_ID);
					return;
				}

				var conn = new Ext.data.Connection();
				conn.request({
					url: 'ShiftDurationCheck_Data.php',
					params: {
						action: 'insert',
						type: 'shiftdurationcheck',
						user_id: user_id
					},
					success: function(resp,opt){
						var result = Ext.util.JSON.decode(
								resp.responseText
							);
						if(result.success == false){
							var message = result.msg? result.msg : ADD_NEW+' '+EARLY_LATE+' '+ERROR;
							msg(ERROR, message, Ext.MessageBox.ERROR);
							return;
						}

						var realName = result.real_name;
						var newcountry = new shiftDurationCheckRecord ({id: result.shiftdurationcheckid,
																		userid: user_id,
																		realname: realName,
																		shiftid: '',
																		shiftstart: '',
																		shiftend: '',
																		early: '',
																		late: '',
																		violate_leave_id: ''
																		});
						newcountry.id = result.shiftdurationcheckid;
						grid_el.getStore().insert(grid_el.getStore().getCount(), newcountry);
						grid_el.startEditing(grid_el.getStore().getCount()-1, 0);
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			disabled: read_only,
			handler: function() {
				delete_record();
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
			text: '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
		}],
		tbar:[{
			xtype: 'tbtext',
			text: 'Phòng ban'
		},new Ext.form.ComboBox({
			id:'department',
			store: storeDepartment,
			typeAhead: true,
			mode: 'local',
			triggerAction: 'all',
			selectOnFocus:true,
			displayField:'departmentname',
			valueField: 'id',
			editable: true,
			width: 110
		}),'-',{
			xtype: 'tbtext', 
			text: EMPLOYEE_ID
		},{
			xtype: 'textfield',
			id: 'employeeid',
			width: 70,
			listeners: {
				specialkey: function(s,e){
					if(e.getKey() == Ext.EventObject.ENTER)
						store.load();
				}
			}	
		},{
			xtype: 'tbspacer',
			width:500
		},'-',{
			xtype: 'tbtext',
			text: 'Từ ngày',
			renderer: date_format
		},{
			xtype: 'datefield',
			id: 'fromdate',
			cls: 'x-btn-icon',
			width : 85,
			value: currentDate,
			format: date_format_string
		},'-',{
			xtype: 'tbtext',
			text: 'Đến ngày'
		},{
			xtype: 'datefield',
			id: 'todate',
			value: currentDate,
			cls: 'x-btn-icon',
			width : 85,
			format: date_format_string
		},'-',{
			xtype: 'tbbutton',
			text: FIND,
			id: 'btnfind',
			tooltip: FIND+' '+EMPLOYEE,
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){
				store.load();
			}
		},'-',{
			xtype: 'tbbutton',
			text: 'Xuất',
			cls:'x-btn-text-icon',
			icon: './css/images/ext/export.png',
			handler: function(){
				var user_id = grid_el.topToolbar.items.get('employeeid').getValue();
				var departmentId = grid_el.topToolbar.items.get('department').getValue();

				var fromDate = grid_el.topToolbar.items.get('fromdate').getValue();
				var toDate = grid_el.topToolbar.items.get('todate').getValue();

				if(fromDate == '' || toDate == ''){
					msg(WARNING, PLEASE_ENTER+' ngày');
					return;
				}

				fromDate = fromDate.dateFormat('Y-m-d');
				toDate = toDate.dateFormat('Y-m-d');

				window.location.href = 'ShiftDurationCheck_Data.php' + '?action=export&employee_id='+user_id+'&department_id='+departmentId+'&from_date='+fromDate+'&to_date='+toDate;

			}
		}]
    });
    
    grid_el.render();

	store.on('load', function(){

		var totalCount = store.reader.jsonData.total_count;
		Ext.get('total_count').dom.innerHTML = "Tổng: " + totalCount;

	});

	Ext.QuickTips.init();
	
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
	function delete_record(){
		
		if(read_only == true)
			return;
		var sm = grid_el.getSelectionModel();
		var sel = sm.getSelected();
		if (sm.hasSelection()){
			
			var delete_mgs;
			var delete_item = '';
			if(sm.getCount() > 1){
				delete_mgs = ARE_YOU_SURE_TO_DELETE_THE+' '+SHIFT_DURATION_CHECK+' '+ sel.data.iodate.dateFormat(date_format_string) + '?';
			}else{
				delete_mgs = ARE_YOU_SURE_TO_DELETE_THE+' '+SELECTED_THE_SHIFT_DURATION_CHECK+'?'
			}
//			console.log(sm.getSelected());
			Ext.each(sm.getSelected(), function(e){delete_item += e.id + ',';}, grid_el.getStore());
			delete_item += '0';
			Ext.Msg.show({
				title: CONFIRM_DELETE, 
				buttons: Ext.MessageBox.YESNO,
				msg: delete_mgs,
				fn: function(btn){
					if (btn == 'yes'){
						var conn = new Ext.data.Connection();
							 conn.request({
							 	url: 'ShiftDurationCheck_Data.php',
							 	params: {
							 		action: 'delete',
									id: delete_item,
									type:'shiftdurationcheck'
							 	},
							 	success: function(resp,opt){
							 		var obj = Ext.util.JSON.decode(resp.responseText);
									if(obj.msg == 'locked'){
										Ext.Msg.alert(ERROR, CANNOT_DELETE_BECAUSE_THIS_DAY_HAS_BEEN_LOCKED_IN_SHIFT_ASSIGNMENT);
									}else{
								 		grid_el.getStore().remove(sel);
								 		grid_el.bottomToolbar.items.get('add_country').enable();
									}
							 	},
							 	failure: function(resp,opt){
							 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+ SHIFT_DURATION_CHECK);
							 	}
							 });
					}
				}
			});
		}
	}
	
	function set_focus(s_id){
		try{
			var arr = ['employeeid', 'fullname', 'month', 'year', 'btfind'];
			for(i =0; i < arr.length; i++){
				if(arr[i] == s_id){
					break;
				}
			}
			if(i >= arr.length)
				return;
			grid_el.topToolbar.items.get(arr[i+1]).focus();
		}catch(e){}
		
	}
});