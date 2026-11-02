Ext.onReady(function(){
	Ext.QuickTips.init();
	var fm = Ext.form;
	var insert_id = 0;
	var controllerUrl = 'LaborContractManagement_Data.php';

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

	var storeStatus = new Ext.data.SimpleStore({
		fields:['id', 'name'],
		data: [[0, 'All'], [1, 'Hiện hữu'], [2, 'Nghỉ việc']]
	});

	var storeContractType = new Ext.data.Store({
		reader : new Ext.data.JsonReader({
			totalProperty : 'results',
			root : "rows",
			fields : ['id', 'name']
		}),
		proxy : new Ext.data.HttpProxy({
			url : controllerUrl + '?action=contracttype'
		}),
		autoLoad : true,
		remoteSort: true
	});

	function render_contract(value){
		try{
			if(value == null || value == '' || value==0){
				return '';
			}
			return storeContractType.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.name;
		}catch(e){}
	}

	var cm = new Ext.grid.ColumnModel({
		columns: [{
			header: 'Mã NV',
			dataIndex: 'userid',
			width: 100
		},{
			header: 'Họ và tên',
			dataIndex: 'realname',
			width: 160
		},{
			header: 'Bộ phận',
			dataIndex: 'departmentname',
			width: 160
		},{
			header: "Số HĐ",
			dataIndex: 'contractno',
			width: 120,
			editor: new fm.TextField({
				allowBlank: true
			})
		},{
			header: 'Loại HĐ',
			dataIndex: 'contracttypeid',
			renderer: render_contract,
			width: 110,
			align: 'left',
			editor: new fm.ComboBox({
				store: storeContractType,
				displayField: 'name',
				valueField: 'id',
				typeAhead: true,
				triggerAction: 'all',
				lazyRender:true,
				mode: 'local',
				listClass: 'x-combo-list-small'
			})
		},{
			header: "Thông tin",
			dataIndex: 'workingterm',
			width: 160,
			editor: new fm.TextField({
				allowBlank: true
			})
		},{
			header: "Ngày BĐ",
			dataIndex: 'contractstartday',
			width: 110,
			renderer: formatDate,
			editor: new fm.DateField({
				allowBlank: true,
				format: date_format_string
			})
		},{
			header: "Ngày KT",
			dataIndex: 'contractendday',
			width: 110,
			renderer: formatDate,
			editor: new fm.DateField({
				allowBlank: true,
				format: date_format_string
			})
		},{
			header: "Comment",
			dataIndex: 'comment',
			width: 200,
			editor: new fm.TextField({
				allowBlank: true
			})
		}
		]});

	// by default columns are sortable
	cm.defaultSortable = true;

	var store = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: "rows",
			id: "id",
			fields: ['id', 'userid', 'realname', 'departmentname', 'contractno', 'workingterm', {name:'contractstartday', type:'date',dateFormat:'Y-m-d'}, {name:'contractendday', type:'date',dateFormat:'Y-m-d'},'contracttypeid', 'comment']
		}),
		proxy: new Ext.data.HttpProxy({
			url: controllerUrl + '?action=get'
		}),
		autoLoad: true
	});


	var laborInfo = Ext.data.Record.create([
		'id',
		'userid',
		'realname',
		'contractno',
		'workingterm',
		'contractstartday',
		'contractendday',
		'contracttypeid'
	]);

	var gridLabor = new Ext.grid.EditorGridPanel({
		title: 'Quản lý hợp đồng',
		store: store,
		renderTo: 'editor-labor',
		cm: cm,
		width: 1270,
		height: 450,
		loadMask : false,
		trackMouseOver: false,
		frame:true,
		listeners: {
			celldblclick: function(grid, row, column, e){

				var sm = gridLabor.getSelectionModel();
				var sel = sm.getSelected();
				var dummy = document.createElement("textarea");
				document.body.appendChild(dummy);

				if(column == 0){

					dummy.value = sel.data.userid;
					dummy.select();
					document.execCommand("copy");
					document.body.removeChild(dummy);
					Ext.getCmp('Labor_EmployeeID').setValue(sel.data.userid);

				}else if(column == 3){
					dummy.value = sel.data.contractno;
					dummy.select();
					document.execCommand("copy");
					document.body.removeChild(dummy);
				}

			},
			afteredit: function(e){
				//send back to server
				let conn = new Ext.data.Connection();
				let update_id = e.record.id;
				let post_data = e.value;

				if(e.field == 'contractstartday' || e.field == 'contractendday'){
					post_data = e.value != '' ? e.value.dateFormat('Y-m-d') : '';
				}

				if(insert_id == update_id){
					update_id = new_insert_id;
					e.record.id = new_insert_id;
					insert_id = 0;
				}

				conn.request({
					url: controllerUrl,
					params:{
						action: 'update',
						id: update_id,
						field: e.field,
						value: post_data
					},//save success
					success: function(resp,opt) {
						var result = Ext.util.JSON.decode(
							resp.responseText
						);

						var newContractNo = result.new_contract;
						var newInfo = result.contract_info;

						if(newContractNo != '' && newContractNo != null){
							e.record.data.contractno = newContractNo;
							e.record.data.workingterm = newInfo;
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
					var sm = grid.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: 'Confirm delete',
							buttons: Ext.MessageBox.YESNO,
							msg: 'Bạn có chắc muốn xóa HĐLĐ của '+ sel.data.realname + '?',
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
											grid.getStore().remove(sel);
										},
										failure: function(resp,opt){
											Ext.Msg.alert('Error', 'Không thể xóa HĐLĐ');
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
			text: 'Mã NV'
		},{
			xtype: 'textfield',
			id: 'Labor_EmployeeID',
			width: 120,
			listeners: {
				specialkey: function(s, e){
					if(e.getKey() == Ext.EventObject.ENTER)
						doSearch();
				}
			}
		},'-',{
			xtype: 'tbtext',
			text: 'Họ tên'
		},{
			xtype: 'textfield',
			id: 'Labor_EmployeeName',
			width: 120,
			listeners: {
				specialkey: function(s, e){
					if(e.getKey() == Ext.EventObject.ENTER)
						doSearch();
				}
			}
		},'-',{
			xtype: 'tbtext',
			text: DEPARTMENT+':'
		},new Ext.form.ComboBox({
			store: storeDepartment,
			displayField: 'departmentname',
			typeAhead: true,
			triggerAction: 'all',
			emptyText: '',
			selectOnFocus:true,
			valueField: 'id',
			editable: true,
			minListWidth: 120,
			id: 'Labor_Dept_Id',
			width: 120
		}),{
			xtype: 'tbtext',
			text: '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
		},'-',{
			xtype: 'tbtext',
			text: 'Loại HĐ:'
		},new Ext.form.ComboBox({
			store: storeContractType,
			displayField: 'name',
			typeAhead: true,
			triggerAction: 'all',
			emptyText: '',
			selectOnFocus:true,
			valueField: 'id',
			editable: true,
			minListWidth: 120,
			id: 'Labor_Type_Id',
			width: 120
		}),{
			xtype: 'tbtext',
			text: '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
		},'-',{
			xtype: 'tbtext',
			text: 'Tình trạng:'
		},{
			xtype : 'combo',
			width: 80,
			id : 'Status_Id',
			hideLabel  : true,
			store: storeStatus,
			valueField: 'id',
			displayField: 'name',
			mode: 'local',
			minListWidth: '80',
			typeAhead: true,
			triggerAction: 'all',
			editable: true,
			value: 0
		},{
			xtype: 'tbtext',
			text: '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
		},'-',{
			xtype: 'tbbutton',
			text: 'Tìm kiếm',
			id: 'btfind',
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){
				doSearch();
			}
		}],
		bbar: [{
			text: ADD_NEW,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var employeeID = gridLabor.topToolbar.items.get('Labor_EmployeeID').getValue();
				if (employeeID == '' || employeeID == null){
					Ext.Msg.alert(ERROR, 'Vui lòng nhập mã NV!');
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

						insert_id = obj.id;
						var contractNo = obj.contract_no;
						var userId = obj.user_id;
						var realName = obj.real_name;
						var department = obj.department;

						new_insert_id = insert_id;

						var newLaborInfo = new laborInfo({id: insert_id, userid: userId, realname: realName, departmentname: department, contractno: contractNo, workingterm : '', contracttypeid: 1,contractstartday: new Date(),contractendday:''})
						insert_id = newLaborInfo.id;

						gridLabor.getStore().insert(gridLabor.getStore().getCount(), newLaborInfo);
						gridLabor.startEditing(gridLabor.getStore().getCount()-1,0);

					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = gridLabor.getSelectionModel();
				var sel = sm.getSelected();
				var dateApp = formatDate(sel.data.applieddate);
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: 'Confirm delete',
						buttons: Ext.MessageBox.YESNO,
						msg: 'Bạn có chắc muốn xóa HĐLĐ của '+ sel.data.realname + '?',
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
										gridLabor.getStore().remove(sel);
									},
									failure: function(resp,opt){
										Ext.Msg.alert('Error', 'Không thể xóa HĐLĐ');
									}
								});
							}
						}
					});
				}
			}
		},{
			text: 'Xuất',
			cls:'x-btn-text-icon',
			icon: './css/images/ext/export.png',
			handler: function() {
				var employeeID = gridLabor.topToolbar.items.get('Labor_EmployeeID').getValue();
				var employeeName = gridLabor.topToolbar.items.get('Labor_EmployeeName').getValue();
				var laborDeptId = gridLabor.topToolbar.items.get('Labor_Dept_Id').getValue();
				var laborTypeId = gridLabor.topToolbar.items.get('Labor_Type_Id').getValue();
				var statusId = gridLabor.topToolbar.items.get('Status_Id').getValue();

				window.location.href = controllerUrl + '?action=export&EmployeeID='+employeeID+'&EmployeeName='+employeeName+'&StatusId='+statusId+'&LaborDeptId='+laborDeptId+'&LaborTypeId='+laborTypeId;
			}
		},{
			xtype: 'tbfill'
		},{
			xtype: 'label',
			name: 'total_active',
			id: 'total_active',
			text: ''
		},{
			xtype: 'tbtext',
			text: '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
		},{
			xtype: 'label',
			name: 'total_terminate',
			id: 'total_terminate',
			text: ''
		},{
			xtype: 'tbtext',
			text: '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
		},{
			xtype: 'label',
			name: 'total',
			id: 'total',
			text: ''
		}]
	});

	store.on('load', function(){

		var totalAll = store.reader.jsonData.total;
		var totalActive = store.reader.jsonData.total_active;
		var totalTerminate = store.reader.jsonData.total_terminate;

		Ext.get('total').dom.innerHTML = "Tổng: " + totalAll;
		Ext.get('total_terminate').dom.innerHTML = "NV: " + totalTerminate;
		Ext.get('total_active').dom.innerHTML = "HH: " + totalActive;

	});

	store.on('beforeload', function(){
		store.removeAll();
		var employeeID = gridLabor.topToolbar.items.get('Labor_EmployeeID').getValue();
		var employeeName = gridLabor.topToolbar.items.get('Labor_EmployeeName').getValue();
		var laborDeptId = gridLabor.topToolbar.items.get('Labor_Dept_Id').getValue();
		var laborTypeId = gridLabor.topToolbar.items.get('Labor_Type_Id').getValue();
		var statusId = gridLabor.topToolbar.items.get('Status_Id').getValue();

		store.baseParams.EmployeeID = employeeID;
		store.baseParams.EmployeeName = employeeName;
		store.baseParams.LaborDeptId = laborDeptId;
		store.baseParams.LaborTypeId = laborTypeId;
		store.baseParams.StatusId = statusId;
	});

	function doSearch(){
		store.load();
	}

});