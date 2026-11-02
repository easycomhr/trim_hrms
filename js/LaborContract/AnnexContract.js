Ext.onReady(function(){
	
	var addNew = false;
	var new_insert_id = 0;
	var insert_id = 0;
	var controllerUrl = 'AnnexContract_Data.php';
	// shorthand alias
	var fm = Ext.form;
	
	var annexInfo = Ext.data.Record.create([
		'id',
		'labourcontractid',
		'annexcontractno',
		'comment',
		'fromdate'
	]);

	var storeContractNo = new Ext.data.Store({
		reader : new Ext.data.JsonReader({
			totalProperty : 'results',
			root : "rows",
			fields : ['id', 'name', 'contractstartday']
		}),
		proxy : new Ext.data.HttpProxy({
			url : controllerUrl + '?action=contractno'
		}),
		autoLoad : false,
		remoteSort: true
	});

	function render_contract(value){
		try{
			if(value == null || value == '' || value==0){
				return '';
			}
			return storeContractNo.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.name;
		}catch(e){}
	}

	function render_icon() {
		return '<a href="#" ><img style="width: 18px;height: 18px;" src="./images/info.png"  class="btn_info"></a>';
	}


	var cm = new Ext.grid.ColumnModel([{
		header: 'Mã NV',
		dataIndex: 'userid',
		width: 100
	},{
		header: 'Họ và tên',
		dataIndex: 'realname',
		width: 160
	},{
		header: "Số HDLD",
		dataIndex: 'labourcontractid',
		renderer: render_contract,
		width: 130,
		editor: new fm.ComboBox({
			store: storeContractNo,
			displayField: 'name',
			valueField: 'id',
			typeAhead: true,
			triggerAction: 'all',
			lazyRender:true,
			mode: 'local',
			listClass: 'x-combo-list-small'
		})
	},{
		header: "Số PLHD",
		dataIndex: 'annexcontractno',
		width: 200,
		editor: new fm.TextField({
			allowBlank: true
		})
	},{
		header: "Ngày BĐ",
		dataIndex: 'fromdate',
		width: 110,
		renderer: formatDate,
		editor: new fm.DateField({
			allowBlank: true,
			format: date_format_string
		})
	},{
		header: "Comment",
		dataIndex: 'comment',
		width: 300,
		editor: new fm.TextField({
			allowBlank: true
		})
	},{
		header: "Thông tin",
		dataIndex: 'transferdate',
		width: 90,
		align: 'center',
		renderer: render_icon
	}
	]);
	cm.defaultSortable = true;

	var storeAnnex = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: "rows",
			id: "id",
			fields: ['id', 'userid', 'realname', 'labourcontractid', 'annexcontractno', 'comment', {name:'fromdate', type:'date', dateFormat:'Y-m-d'}]
		}),
		proxy: new Ext.data.HttpProxy({
			url: controllerUrl + '?action=get'
		}),
		autoLoad: false
	});

	storeAnnex.on('beforeload', function(){

		storeAnnex.removeAll();
		var employeeName = gridAnnex.topToolbar.items.get('Annex_EmployeeName').getValue();
		var employeeID = gridAnnex.topToolbar.items.get('Annex_EmployeeID').getValue();

		storeContractNo.baseParams.user_id = employeeID;
		storeContractNo.load();

		storeAnnex.baseParams.user_name = employeeName;
		storeAnnex.baseParams.user_id = employeeID;
	});

	var gridAnnex = new Ext.grid.EditorGridPanel({
		id: 'gridAnnex',
		title: '',
		store: storeAnnex,
		cm: cm,
		renderTo: 'editor-annex',
		width: 1270,
		height: 450,
		frame:true,
		loadMask : true,
		clicksToEdit: 2,
		trackMouseOver: true,
		listeners: {
			celldblclick: function(grid, row, column, e){

				var sm = gridAnnex.getSelectionModel();
				var sel = sm.getSelected();

				storeContractNo.baseParams.user_id = sel.data.userid;
				storeContractNo.load();

				var dummy = document.createElement("textarea");
				document.body.appendChild(dummy);

				if(column == 0){

					dummy.value = sel.data.userid;
					dummy.select();
					document.execCommand("copy");
					document.body.removeChild(dummy);
					Ext.getCmp('Annex_EmployeeID').setValue(sel.data.userid);

				}else if(column == 3){
					dummy.value = sel.data.annexcontractno;
					dummy.select();
					document.execCommand("copy");
					document.body.removeChild(dummy);
				}

			},
			afteredit: function(e){
				var conn = new Ext.data.Connection();
				var update_id = e.record.id;
				var post_data = e.value;

				if(insert_id == update_id){
					update_id = new_insert_id;
					e.record.id = new_insert_id;
					insert_id = 0;
				}

				if(e.field == 'fromdate'){
					post_data = e.value.dateFormat('Y-m-d');
				}

				if(insert_id == update_id){
					update_id = new_insert_id;
					e.record.id = new_insert_id;
					insert_id = 0;

				}
				conn.request({
					url: controllerUrl, params:{
						action: 'update',
						id: update_id,
						field: e.field,
						value: post_data
					},//save success
					success: function(resp,opt) {
						var result = Ext.util.JSON.decode(
							resp.responseText
						);

						if(result.annexno != ''){
							e.record.data.annexcontractno = result.annexno;
						}
						e.record.commit();
					},//save failure
					failure: function(resp,opt){
						e.record.reject();
					}
				});
			}
		},
		sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
		keys: [
			{
				key: 46,
				fn: function(key,e){
					var sm = gridAnnex.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: 'Confirm delete',
							buttons: Ext.MessageBox.YESNO,
							msg: 'Bạn có chắc muốn xóa PLHD này?',
							fn: function(btn){
								if (btn == 'yes'){
									var conn = new Ext.data.Connection();
									conn.request({
										url: controllerUrl,
										params: {
											action: 'delete',
											id: sel.data.id
										},
										success: function(resp,opt){
											gridAnnex.getStore().remove(sel);
										},
										failure: function(resp,opt){
											Ext.Msg.alert('Error', 'Không thể xóa PLHD');
										}
									});
								}
							}
						});
					}
				},
				ctrl: false,
				stopEvent: true
			}
		],
		tbar:[{
			xtype: 'tbtext',
			text: 'Mã NV'
		},{
			xtype: 'textfield',
			id: 'Annex_EmployeeID',
			width: 120,
			listeners: {
				specialkey: function(s, e){
					if(e.getKey() == Ext.EventObject.ENTER){
						storeAnnex.load();
					}

				}
			}
		},'-',{
			xtype: 'tbtext',
			text: 'Họ tên'
		},{
			xtype: 'textfield',
			id: 'Annex_EmployeeName',
			width: 120,
			listeners: {
				specialkey: function(s, e){
					if(e.getKey() == Ext.EventObject.ENTER){
						storeAnnex.load();
					}
				}
			}
		},'-',{
			xtype: 'tbbutton',
			text: 'Tìm kiếm',
			id: 'btfind',
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){
				storeAnnex.load();
			}
		}],
		bbar: [{
			text: 'Thêm mới',
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {

				var employeeID = gridAnnex.topToolbar.items.get('Annex_EmployeeID').getValue();

				if(employeeID == ''){
					Ext.Msg.alert('Important', 'Vui lòng nhập mã NV cần tìm!');
					return;
				}

				var conn = new Ext.data.Connection();
				conn.request({
					url: controllerUrl,
					params: {
						action: 'insert',
						user_id: employeeID
					},
					success: function(resp,opt){
						var obj = Ext.util.JSON.decode(
							resp.responseText
						);

						if(obj.success == false){
							Ext.Msg.alert('Error', obj.msg);
							return;
						}

						var userId = obj.userid;
						var realName = obj.realname;
						insert_id = obj.id;
						addNew = true;
						new_insert_id = insert_id;

						var newAnnexInfo = new annexInfo({id: insert_id, userid: userId, realname: realName, labourcontractid: '',annexcontractno: '', fromdate: new Date()});
						insert_id = newAnnexInfo.id;

						gridAnnex.getStore().insert(gridAnnex.getStore().getCount(), newAnnexInfo);
						gridAnnex.startEditing(gridAnnex.getStore().getCount()-1,0);

					}
				});
			}
		},'-',{
			text: 'Xóa',
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = gridAnnex.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: 'Xác nhận xóa',
						buttons: Ext.MessageBox.YESNO,
						msg: 'Bạn có chắc muốn xóa PLHĐ '+ sel.data.annexcontractno + '?',
						fn: function(btn){
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
								conn.request({
									url: controllerUrl,
									params: {
										action: 'delete',
										id: sel.data.id
									},
									success: function(resp,opt){
										gridAnnex.getStore().remove(sel);
									},
									failure: function(resp,opt){
										Ext.Msg.alert('Error', 'Không thể xóa PLHD');
									}
								});
							}
						}
					});
				}
			}
		}/*,'-',{
			text: 'Xuất',
			cls:'x-btn-text-icon',
			icon: './css/images/ext/export.png',
			handler: function() {
				var sm = gridAnnex.getSelectionModel();
				var sel = sm.getSelected();

				if (sm.hasSelection()){

					var fromdate = sel.data.fromdate.dateFormat('Y-m-d');
					var todate = sel.data.fromdate.dateFormat('Y-m-d');
					var contractid = 3;

					window.location.href = 'ExportContracts_Data.php?fromdate='+fromdate+'&todate='+todate+'&employeeid='+EmployeeID+'&contractid='+contractid;
				}
				else{
					Ext.Msg.alert('Important', 'Please Select Contract No!')
				}
			}
		}*/]
	});

	// render it
	gridAnnex.render();

	function showDetail(annexId){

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
					var action = 'update';
					record.set(this.dataIndex, !record.data[this.dataIndex]);

					if(this.dataIndex == 'is_check_allowance'){
						action = 'check_allowance';
					}

					var conn = new Ext.data.Connection();
					conn.request({
						url: controllerUrl, params:{
							action: action,
							id: annexId,
							field: record.data.id,
							value: record.data[this.dataIndex] ? 1: 0
						},//save success
						success: function(resp,opt) {
							record.commit();
						},//save failure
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

//---------------------------------------------------------------------------------------------
//GENERAL TAB
//---------------------------------------------------------------------------------------------

		var generalCheck = new Ext.grid.CheckColumn({
			header: 'Chọn',
			dataIndex: 'is_check',
			align: 'center',
			width: 90
		});

		var storeGeneral = new Ext.data.Store({
			reader: new Ext.data.JsonReader({
				root: "rows",
				id: "id",
				fields: ['id', 'name', 'is_check']
			}),
			proxy: new Ext.data.HttpProxy({
				url: controllerUrl + '?action=general&annex_id='+annexId
			}),
			autoLoad: true
		});

		var cmGeneral = new Ext.grid.ColumnModel([{
			header: 'Thông tin',
			dataIndex: 'name',
			width: 150,
			align: 'center'
		},generalCheck
		]);

		var gridGeneral = new Ext.grid.EditorGridPanel({
			store: storeGeneral,
			title: 'Thông tin chung',
			cm: cmGeneral,
			width: 500,
			height: 200,
			loadMask : false,
			frame:true,
			plugins:[generalCheck],
			trackMouseOver: false
		});
//---------------------------------------------------------------------------------------------
//Allowance Ins TAB
//---------------------------------------------------------------------------------------------
		var allowanceInsCheck = new Ext.grid.CheckColumn({
			header: 'Chọn',
			dataIndex: 'is_check_allowance',
			align: 'center',
			width: 90
		});

		var cmAllowanceIns = new Ext.grid.ColumnModel([{
			header: 'Phụ cấp',
			dataIndex: 'allowance_name',
			width: 150,
			align: 'center'
		},allowanceInsCheck
		]);

		var storeAllowanceIns = new Ext.data.Store({
			reader: new Ext.data.JsonReader({
				root: "rows",
				id: "id",
				fields: ['id', 'allowance_name', 'is_check_allowance']
			}),
			proxy: new Ext.data.HttpProxy({
				url: controllerUrl + '?action=allowance&is_ins=1&annex_id='+annexId
			}),
			autoLoad: true
		});

		var gridAllowanceIns = new Ext.grid.EditorGridPanel({
			store: storeAllowanceIns,
			title: 'Phụ cấp',
			cm: cmAllowanceIns,
			width: 500,
			height: 200,
			loadMask : false,
			frame:true,
			plugins:[allowanceInsCheck],
			trackMouseOver: false
		});

//---------------------------------------------------------------------------------------------
//Allowance Non Ins TAB
//---------------------------------------------------------------------------------------------
		var allowanceNonInsCheck = new Ext.grid.CheckColumn({
			header: 'Chọn',
			dataIndex: 'is_check_allowance',
			align: 'center',
			width: 90
		});

		var cmAllowanceNonIns = new Ext.grid.ColumnModel([{
			header: 'Phụ cấp',
			dataIndex: 'allowance_name',
			width: 150,
			align: 'center'
		},allowanceNonInsCheck
		]);

		var storeAllowanceNonIns = new Ext.data.Store({
			reader: new Ext.data.JsonReader({
				root: "rows",
				id: "id",
				fields: ['id', 'allowance_name', 'is_check_allowance']
			}),
			proxy: new Ext.data.HttpProxy({
				url: controllerUrl + '?action=allowance&is_ins=0&annex_id='+annexId
			}),
			autoLoad: true
		});

		var gridAllowanceNonIns = new Ext.grid.EditorGridPanel({
			store: storeAllowanceNonIns,
			title: 'Chế độ và phúc lợi',
			cm: cmAllowanceNonIns,
			width: 500,
			height: 200,
			loadMask : false,
			frame:true,
			plugins:[allowanceNonInsCheck],
			trackMouseOver: false
		});

//---------------------------------------------------------------------------------------------
//OTHER TAB
//---------------------------------------------------------------------------------------------
		var new_insert_id_other = 0;
		var insert_id_other = 0;

		var other_content_record = Ext.data.Record.create([
			'id',
			'other_content'
		]);

		var cmOther = new Ext.grid.ColumnModel([{
			header: 'Nội dung khác',
			dataIndex: 'other_content',
			width: 480,
			align: 'left',
			editor: new fm.TextField({
				allowBlank: true
			})
		}
		]);

		var storeOther = new Ext.data.Store({
			reader: new Ext.data.JsonReader({
				root: "rows",
				id: "id",
				fields: ['id', 'other_content']
			}),
			proxy: new Ext.data.HttpProxy({
				url: controllerUrl + '?action=other&annex_id='+annexId
			}),
			autoLoad: true
		});

		var gridOther = new Ext.grid.EditorGridPanel({
			store: storeOther,
			title: 'Khác',
			cm: cmOther,
			width: 500,
			height: 200,
			loadMask : false,
			frame:true,
			trackMouseOver: false,
			clicksToEdit: 2,
			sm: new Ext.grid.RowSelectionModel({
				singleSelect: true
			}),
			listeners: {
				afteredit: function(e){
					//send back to server
					var conn = new Ext.data.Connection();
					var update_id_other = e.record.id;
					if(insert_id_other == update_id_other){
						update_id_other = new_insert_id_other;
						e.record.id = new_insert_id_other;
						insert_id_other = 0;
					}
					conn.request({
						url: controllerUrl, params:{
							action: 'update_other',
							id: update_id_other,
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
			},
			keys: [
				{
					key: 46,
					fn: function(key,e){
						var sm = gridOther.getSelectionModel();
						var sel = sm.getSelected();
						if (sm.hasSelection()){
							Ext.Msg.show({
								title: 'Xác nhận xóa',
								buttons: Ext.MessageBox.YESNO,
								msg: 'Bạn có chắc muốn xóa nội dung khác ?',
								fn: function(btn){
									if (btn == 'yes'){
										//grid_Allowance.getStore().remove(sel);
										var conn = new Ext.data.Connection();
										conn.request({
											url: controllerUrl,
											params: {
												action: 'delete_other',
												id: sel.data.id
											},
											success: function(resp,opt){
												gridOther.getStore().remove(sel);
											},
											failure: function(resp,opt){
												Ext.Msg.alert('Error', 'Không thể xóa nội dung khác');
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
						url: controllerUrl,
						params: {
							action: 'insert_other',
							annex_id: annexId
						},
						success: function(resp,opt){
							var msg = Ext.util.JSON.decode(
								resp.responseText
							).msg;

							insert_id_other = Ext.util.JSON.decode(
								resp.responseText
							).id;

							new_insert_id_other = insert_id_other;
							var newallowance = new other_content_record({id: insert_id_other, other_content: ''});
							insert_id_other = newallowance.id;

							gridOther.getStore().insert(gridOther.getStore().getCount(), newallowance);
							gridOther.startEditing(gridOther.getStore().getCount()-1,0);
						}
					});
				}
			},{
				text: REMOVE,
				icon: './css/images/ext/table_delete.png',
				cls: 'x-btn-text-icon',
				handler: function() {
					var sm = gridOther.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: 'Xác nhận xóa',
							buttons: Ext.MessageBox.YESNO,
							msg: 'Bạn có chắc muốn xóa nội dung khác?',
							fn: function(btn){
								if (btn == 'yes'){
									var conn = new Ext.data.Connection();
									conn.request({
										url: controllerUrl,
										params: {
											action: 'delete_other',
											id: sel.data.id
										},
										success: function(resp,opt){
											gridOther.getStore().remove(sel);
										},
										failure: function(resp,opt){
											Ext.Msg.alert('Error', 'Không thể xóa nội dung khác');
										}
									});
								}
							}
						});
					}
				}
			}]
		});

		var infoTab = new Ext.TabPanel({
			width: 980,
			height: 300,
			activeTab: 0,
			frame:true,
			enableTabScroll: true,
			items:[
				gridGeneral,
				gridAllowanceIns,
				gridAllowanceNonIns,
				gridOther
			]
		});

		new Ext.Window({
			title: 'Thông tin phụ lục',
			width: 550,
			closable: true,
			closeAction : 'hide',
			resizable: false,
			draggable: false,
			modal: true,
			items: [infoTab],
			listeners: {
				close: function(p){
					formClosed = true;
				}
			}
		}).show();
	}

	gridAnnex.on('cellclick', function(g, row, col, e) {
		if (e.getTarget('.btn_info')) {

			var sm = gridAnnex.getSelectionModel();
			var sel = sm.getSelected();
			showDetail(sel.data.id);
		}
	});

	/* ---------------/Group------------------- */
})