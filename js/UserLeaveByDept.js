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
	var addnew = false;
	var new_inser_id_salary = 0;
	var insert_id_userleave_by_dep = 0;
	var time_format_string = 'H:i:s';
	var URL = 'UserLeaveByDept_Data.php';
	// shorthand alias
	var fm = Ext.form;

	var currentDate = new Date();
	currentDate = new Date(currentDate - 24*3600000);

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
			if(!readOnly){
				if(t.className && t.className.indexOf('x-grid3-cc-'+this.id) != -1){
					e.stopEvent();
					var index = this.grid.getView().findRowIndex(t);
					var record = this.grid.store.getAt(index);
					record.set(this.dataIndex, !record.data[this.dataIndex]);
					var conn = new Ext.data.Connection();
					conn.request({
						url: URL, params:{
							action: 'approved',
							id: record.data.id,
							field: 'approved',
							value: record.data.approved ? 1: 0
						},//save success
						success: function(resp,opt) {

							var result = Ext.util.JSON.decode(
								resp.responseText
							);

							if(result.success == false){

								var error = "";
								var isApprove = false;
								var notEnough = result.not_enough;
								var overLeave = result.over_leave;
								var tmp;

								if(notEnough && notEnough.length > 0){
									error += "Không đủ phép năm:</br>";
									tmp = notEnough;
								}else if(overLeave && overLeave.length > 0){
									isApprove = true;
									error += "Đã đủ số người nghỉ trong ngày:</br>";
									tmp = overLeave;
								}

								for(i = 0; i < tmp.length; i++){
									error += "Nhân viên " + tmp[i].name + " ngày " + tmp[i].date + "</br>";
								}

								if(!isApprove){
									record.reject();
								}else{
									record.commit();
								}

								Ext.Msg.alert('Lỗi', error);

							}else{
								record.commit();
								if(record.data.approved){
									Ext.Msg.alert('Success', 'Duyệt thành công!');
								}else{
									Ext.Msg.alert('Success', 'Bỏ duyệt thành công!');
								}
							}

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

	var transportationRecord = Ext.data.Record.create([
		'id',
		'userid',
		'realname',
		'register_date',
		'leavedate',
		'leaveamount',
		'leavetypeid',
		'approved'
	]);

	var store_leave_type = new Ext.data.Store({
		// the return will be JSON, so lets set up a reader
		reader: new Ext.data.JsonReader({
			root: "rows", // The property which contains an Array of row objects
			id: "id",  // The property within each row object that provides an ID for the record (optional)
			fields: ['id', {name: 'name'}]
		}),
		proxy: new Ext.data.HttpProxy({
			url: URL+'?type=leavetype&action=get'
		}),
		autoLoad: true
	});

	function render_leavetype(value){
		try{
			if(value == null || value == '')
				return '';
			return store_leave_type.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.name;

		}catch(e){}

	}

	function date_format(value){
		return value ? value.dateFormat(date_format_string) : '';
	}

	var cm = new Ext.grid.ColumnModel([{
		header: EMPLOYEE_ID,
		dataIndex: 'userid',
		width: 60
	},{
		header: FULL_NAME,
		dataIndex: 'realname',
		width: 170
	},{
		header: 'Ngày đăng kí',
		dataIndex: 'register_date',
		width: 90,
		editable: !readOnly,
		renderer: date_format,
		editor: new fm.DateField({
			allowBlank: false,
			format: date_format_string
		})
	},{
		header: LEAVE_DATE,
		dataIndex: 'leavedate',
		width: 90,
		editable: !readOnly,
		renderer: date_format,
		editor: new fm.DateField({
			allowBlank: false,
			format: date_format_string
		})
	},{
		header: LEAVE_HOUR,
		dataIndex: 'leaveamount',
		width: 67,
		editable: !readOnly,
		editor: new fm.NumberField({
			allowBlank: false
		})
	},{
		header: LEAVE,
		dataIndex: 'leavetypeid',
		width: 110,
		editable: !readOnly,
		renderer: render_leavetype,
		editor: new fm.ComboBox({
			typeAhead: true,
			triggerAction: 'all',
			displayField: 'name',
			valueField: 'id',
			store: store_leave_type,
			mode: 'local',
			listClass: 'x-combo-list-small'
		})
	}, checkColumn
	]);
	// by default columns are sortable
	cm.defaultSortable = true;


	var store_user = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results', // The property which contains the total dataset size (optional)
			root: "rows", // The property which contains an Array of row objects
			id: "id",  // The property within each row object that provides an ID for the record (optional)
			fields: ['id', 'userid', 'realname', {name: 'register_date',type: 'date', dateFormat: 'Y-m-d'}, {name: 'leavedate',type: 'date', dateFormat: 'Y-m-d'} , 'leaveamount', 'leavetypeid', {name: 'approved', type: 'boolean'}]
		}),
		proxy: new Ext.data.HttpProxy({
			url: URL +'?action=get&type=userleave'
		}),
		autoLoad: false,
		remoteSort: true,
		sortInfo:{field:'leavedate', direction:'ASC'}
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

	var grid_user = new Ext.grid.EditorGridPanel({
		title: USER_LEAVE,
		store: store_user,
		cm: cm,
		renderTo: 'editor-shiftkeys',
		width: 685,
		height: 450,
		loadMask : true,
		frame:true,
		plugins:checkColumn,
		sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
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
					//send back to server
					var conn = new Ext.data.Connection();
					var update_id = e.record.id;

					if(insert_id_userleave_by_dep == update_id){

						update_id = new_inser_id_salary;
						e.record.id = new_inser_id_salary;
						insert_id_userleave_by_dep = 0;
						grid_user.bottomToolbar.items.get('add_country').enable();
					}

					var postData = (e.field == 'leavedate' || e.field == 'register_date') ? e.value.dateFormat('Y-m-d'): e.value;

					conn.request({
						url: URL, params:{
							action: 'update',
							id: update_id,
							field: e.field,
							value: postData,
							userid: e.record.data.userid,
							ondate: e.record.data.leavedate.dateFormat('Y-m-d')
						},//save success
						success: function(resp,opt) {
							var result = Ext.util.JSON.decode(
								resp.responseText
							);
							var msg = Ext.util.JSON.decode(
								resp.responseText
							).msg;
							if(result.msg == 'Duplicate'){

								Ext.Msg.alert(ERROR, LEAVE_DATE + ' '+ ALREADY_EXIST);
								e.record.reject();

							}else if(result.msg == 'locked'){

								Ext.Msg.alert(ERROR, THIS_RECORD_HAS_BEEN_LOCKED);
								e.record.reject();

							}else if(result.msg == 'limited'){

								Ext.Msg.alert(ERROR, 'Chỉ được chọn 1 lần/tháng!');
								e.record.reject();

							}else{
								e.record.commit();
							}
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
					if(sel.data.approved == '1'){
						Ext.Msg.alert(ERROR, YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY);
						sel.reject();
					}else{
						if (sm.hasSelection()){
							Ext.Msg.show({
								title: CONFIRM_DELETE,
								buttons: Ext.MessageBox.YESNO,
								icon: Ext.MessageBox.QUESTION,
								msg: ARE_YOU_SURE_TO_DELETE_THE+' '+LEAVE_DATE+' '+ sel.data.leavedate.dateFormat('d/m/Y') + '?',
								fn: function(btn){
									if (btn == 'yes'){
										var conn = new Ext.data.Connection();
										conn.request({
											url: URL,
											params: {
												action: 'delete',
												id: sel.data.id,
												userid: sel.data.userid,
												ondate: sel.data.leavedate.dateFormat('Y-m-d')
											},
											success: function(resp,opt){
												var result = Ext.util.JSON.decode(
													resp.responseText
												);
												if(result.success == false){
													Ext.Msg.alert(ERROR, THIS_RECORD_HAS_BEEN_LOCKED);
													sel.reject();
												}else{
													if(insert_id_userleave_by_dep == sel.data.id || new_inser_id_salary == sel.data.id){
														grid_user.bottomToolbar.items.get('add_country').enable();
													}
													grid_user.getStore().remove(sel);
												}
											},
											failure: function(resp,opt){
												Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+LEAVE);
											}
										});
									}
								}
							});
						}
					}
				},
				ctrl:false,
				stopEvent:true
			}
		],
		tbar: [{
			xtype: 'tbtext',
			text: DEPARTMENT+':'
		},new Ext.form.ComboBox({
			id:'cbDept',
			store: storeDepartment,
			displayField:'departmentname',
			typeAhead: true,
			triggerAction: 'all',
			emptyText: DEPARTMENT,
			selectOnFocus:true,
			valueField: 'id',
			editable: false,
			width: 110,
			listeners: {
				specialkey: function(s, e){
					if(e.getKey() == Ext.EventObject.ENTER)
						set_focus(s.id);
				}
			}
		}),'-',{
			xtype: 'tbtext',
			text: EMPLOYEE_ID+':'
		},{
			xtype: 'textfield',
			id: 'employee_id',
			width: 60,
			listeners: {
				specialkey: function(s, e){
					if(e.getKey() == Ext.EventObject.ENTER){
						var userId = grid_user.topToolbar.items.get('employee_id').getValue();
						if(userId == null || userId == ''){
							Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+EMPLOYEE_ID);
							return;
						}
						doSearch();
					}
				}
			}
		},{
			xtype: 'tbtext',
			text: 'Từ ngày'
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
			tooltip: FIND+' '+EMPLOYEE,
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){
				doSearch();
			}
		}],
		bbar: [{
			id: 'add_country',
			text: ADD_NEW,
			disabled: readOnly,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {

				var user_id = grid_user.topToolbar.items.get('employee_id').getValue();
				if(user_id == null || user_id == ''){
					Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+EMPLOYEE_ID);
					return;
				}

				var conn = new Ext.data.Connection();
				conn.request({
					url: URL,
					params: {
						action: 'insert',
						user_id: user_id
					},
					success: function(resp,opt){
						var result = Ext.util.JSON.decode(
							resp.responseText
						)
						if(result.success == false){
							var message = result.msg? result.msg : 'Add new UserLeave error';
							msg(ERROR, message);
							return;
						}

						insert_id_userleave_by_dep = result.id;
						var real_name = result.realname;
						addnew = true;
						new_inser_id_salary = insert_id_userleave_by_dep;

						var newcountry = new transportationRecord({id: insert_id_userleave_by_dep, userid: user_id, realname:real_name, register_date: new Date(), leavedate: '', leaveamount: 8, leavetypeid: 4, approved: 0});
						insert_id_userleave_by_dep = newcountry.id;

						grid_user.getStore().insert(grid_user.getStore().getCount(), newcountry);
						grid_user.startEditing(grid_user.getStore().getCount()-1, 3);
					},
					failure: function(resp,opt){
						var result = Ext.util.JSON.decode(
							resp.responseText
						);
						var message = result.msg? result.msg : 'Add new UserLeave error';
						msg(ERROR, message);
					}
				});
			}
		},{
			text: REMOVE,
			disabled: readOnly,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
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
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+LEAVE_DATE+ '?',
							fn: function(btn){
								if (btn == 'yes'){
									var conn = new Ext.data.Connection();
									conn.request({
										url: URL,
										params: {
											action: 'delete',
											id: sel.data.id,
											userid: sel.data.userid,
											ondate: sel.data.leavedate.dateFormat('Y-m-d')
										},
										success: function(resp,opt){
											var result = Ext.util.JSON.decode(
												resp.responseText
											)
											if(result.success == false){
												Ext.Msg.alert(ERROR, THIS_RECORD_HAS_BEEN_LOCKED);
												sel.reject();
											}else{
												grid_user.getStore().remove(sel);
											}
										},
										failure: function(resp,opt){
											Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+LEAVE);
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
			xtype: 'tbtext',
			text: 'Duyệt/Bỏ duyệt'
		},
			new Ext.form.Checkbox({
				checked: false,
				disabled: readOnly,
				handler: function(c, e){
					//console.debug(store_user.getCount());
					var total_items = store_user.getCount();
					if(total_items == 0)
						return;

					var update_list = '';
					for(i=0; i < total_items; i++){
						update_list += store_user.getAt(i).data.id + ',';
						store_user.getAt(i).data.approved = 1;
					}
					update_list = update_list.substr(0, update_list.length -1);
					if(update_list == '')
						return;

					//Update layout - set check/uncheck checkbox
					//Use regular expression to find and replace css class
					var regexp = /(x-grid3-check-col-on)|(x-grid3-check-col)/;
					var replace = 'x-grid3-check-col';
					//change css class: x-grid3-check-col-on -> check, x-grid3-check-col -> uncheck
					if(c.checked){
						replace = 'x-grid3-check-col-on';
					}
					//Get all div which display checkbox
					var arr_check  = grid_user.getEl().select("div.approved-column");
					//Loop through each item to change css class
					for(i = 0; i < arr_check.elements.length; i++){
						//console.debug(arr_check.elements[i].className);
						var new_class =  arr_check.elements[i].className.replace(regexp, replace);

						arr_check.elements[i].className = new_class;
						//console.debug('; after =' + arr_check.elements[i].className);
					}
					// Persistance chang to database
					var conn = new Ext.data.Connection();
					conn.request({
						url: URL, params:{
							action: 'approvedall',
							id: update_list,
							field: 'approved',
							value: c.checked ? 1: 0
						},//save success
						success: function(resp,opt) {

							var result = Ext.util.JSON.decode(
								resp.responseText
							);

							var status = c.checked ? 1: 0;

							if(result.success == false){

								var error = "";
								var notEnough = result.not_enough;
								var overLeave = result.over_leave;
								var tmp;

								if(notEnough && notEnough.length > 0){
									error += "Không đủ phép năm:</br>";
									tmp = notEnough;
								}else if(overLeave && overLeave.length > 0){
									error += "Đã đủ số người nghỉ trong ngày:</br>";
									tmp = overLeave;
								}

								for(i = 0; i < tmp.length; i++){
									error += "Nhân viên " + tmp[i].name + " ngày " + tmp[i].date + "</br>";
								}

								Ext.Msg.alert('Lỗi', error);

							}else{

								if(status){
									Ext.Msg.alert('Success', 'Duyệt thành công!');
								}else{
									Ext.Msg.alert('Success', 'Bỏ duyệt thành công!');
								}

							}

							for(var i = 0; i < total_items; i++){
								store_user.getAt(i).data.approved = status;
							}

						},//save failure
						failure: function(resp,opt){
							//record.reject();
						}
					});
				}
			}),
			{
				xtype: 'tbtext',
				text: '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
			}]
	});

	var doSearch = function(){
		var departmentid = grid_user.topToolbar.items.get('cbDept').getValue();
		var userid = grid_user.topToolbar.items.get('employee_id').getValue();
		var fromDate = grid_user.topToolbar.items.get('fromdate').getValue();
		var toDate = grid_user.topToolbar.items.get('todate').getValue();

		store_user.load({params:{start: 0, limit: 15, fromdate: fromDate.dateFormat('Y-m-d'), todate: toDate.dateFormat('Y-m-d'), userid: userid, departmentid: departmentid}});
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

	function set_focus(s_id){
		try{
			var arr = ['department', 'fromdate', 'employee_id'];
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
});