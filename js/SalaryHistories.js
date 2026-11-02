Ext.onReady(function(){
	Ext.QuickTips.init();
	var insert_id = 0;
	var date_format_string = 'd/m/Y';
	var todate = new Date();
	var today = todate.getDate();
	var currentMonth = todate.getMonth() + 1;
	var currentYear = todate.getFullYear();

	function formatDate(value){
		try{
			return value ? ( (value.dateFormat(date_format_string) != '01/01/1970') ? value.dateFormat(date_format_string):'' ) : '';
		}catch(e){}
	};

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
	}

	var storeDepartment = new Ext.data.Store({
		// the return will be XML, so lets set up a reader
		reader: new Ext.data.JsonReader({
			root: "rows", // The property which contains an Array of row objects
			id: "departmentid",  // The property within each row object that provides an ID for the record (optional)
			fields: ['id', 'departmentname']
		}),
		autoLoad: true,
		proxy: new Ext.data.HttpProxy({
			url: 'SalaryHistories_Data.php?action=getdept'
		})
	});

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
						url: 'SalaryHistories_Data.php', params:{
							action: 'update',
							id: record.data.id,
							field: this.dataIndex,//field name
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
			}
		},

		renderer : function(v, p, record){

			p.css += ' x-grid3-check-col-td';
			return '<div class="approved-column x-grid3-check-col'+(v?'-on':'')+' x-grid3-cc-'+this.id+'">&#160;</div>';

		}
	};

	var check_heal_ins = new Ext.grid.CheckColumn({
		header: H_INS,
		dataIndex: 'h_insurance_included',
		width: 40
	});

	var check_social_ins = new Ext.grid.CheckColumn({
		header: S_INS,
		dataIndex: 's_insurance_included',
		width: 40
	});

	var check_is_ins = new Ext.grid.CheckColumn({
		header: 'Apply Rule',
		dataIndex: 'is_calc_ins',
		width: 50
	});

	var cm = new Ext.grid.ColumnModel({
		columns: [{
			id: "EmpID",
			header: EMPLOYEE_ID,
			dataIndex: 'userid',
			width: 143
		},{
			id: "EmpName",
			header: FULL_NAME,
			dataIndex: 'realname',
			width: 230
		},{
			header: APPLY_DATE,
			dataIndex: 'applieddate',
			width: 120,
			renderer: formatDate,
			editable: !readOnly,
			editor: new Ext.form.DateField({
				allowBlank: false,
				format: date_format_string
			})
		},{
			id: "BasicSalary",
			xtype: 'numbercolumn',
			header: SALARY,
			editable: !readOnly,
			dataIndex: 'salary',
			renderer: formatNumber,
			align: 'right',
			width: 120,
			editor: new Ext.form.NumberField({
				allowBlank: false
			})
		}, check_heal_ins, check_social_ins, check_is_ins
		]});
	// by default columns are sortable
	cm.defaultSortable = true;
	var store = new Ext.data.Store({
		// the return will be XML, so lets set up a reader
		reader: new Ext.data.JsonReader({
			root: "rows",
			id: "id",
			fields: ['id', 'userid', 'realname',{name:'applieddate', type:'date',dateFormat:'Y-m-d'},'salary', {name: 'h_insurance_included', type: 'bool'}, {name: 's_insurance_included', type: 'bool'}, {name: 'is_calc_ins', type: 'bool'}, 'basicSal']
		}),
		proxy: new Ext.data.HttpProxy({
			url: 'SalaryHistories_Data.php'
		}),
		autoLoad: true
	});

	var SalHis = Ext.data.Record.create([
		'id',
		'userid',
		'applieddate',
		'salary',
		'basicSal'
	]);

	var currentYear = new Date().format('Y');
	var currentMonth = new Date().format('n');
	if(new Date().format('d') < 16){
		currentMonth -= 1;
		if(currentMonth <= 0){
			currentMonth = 12;
			currentYear -=1;
		}
	}

	var array_year = new Array();
	array_year[0] = new Array(0, '-------');
	var index = 1;
	for(i = currentYear - 3; i <= currentYear; i ++){
		array_year[index++] = new Array(i, i);
	}

	var grid_salary = new Ext.grid.EditorGridPanel({
		id: 'gridWorkHistory',
		title: SALARY_HISTORIES,
		store: store,
		renderTo:'salaryhistory',
		cm: cm,
		width: 780,
		height:450,
		loadMask : false,
		trackMouseOver: false,
		plugins: [check_heal_ins, check_social_ins, check_is_ins],
		frame:true,
		listeners: {
			celldblclick: function(grid, row, column, e){

				if(column == 0){

					var sm = grid_salary.getSelectionModel();
					var sel = sm.getSelected();
					var dummy = document.createElement("textarea");
					document.body.appendChild(dummy);
					dummy.value = sel.data.userid;
					dummy.select();
					document.execCommand("copy");
					document.body.removeChild(dummy);
					Ext.getCmp('EmployeeID').setValue(sel.data.userid);

				}

			},
			afteredit: function(e){
				if(e.field == 'applieddate' && ((e.value == '') || (e.value.dateFormat('d/m/Y') == '01/01/1970'))){
					e.record.reject();
					Ext.Msg.show({
						title: ERROR_DATA_INPUT,
						buttons: Ext.MessageBox.OKCANCEL,
						msg: APPLIED_DATE_MUST_BE_DEFFERENT,
						fn: function(btn){
							if (btn == 'ok'){
								grid_salary.startEditing(0,0);
							}
						}
					});
				}else{
					//send back to server
					var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					var post_data = e.value;
					if(e.field == 'applieddate'){
						post_data = e.value.dateFormat('Y-m-d');
					}

					conn.request({
						url: 'SalaryHistories_Data.php', params:{
							action: 'update',
							id: update_id,
							field: e.field,
							value: post_data
						},//save success
						success: function(resp,opt) {
							var msg = Ext.util.JSON.decode(
								resp.responseText
							).msg;
							if (msg == 'Duplicate'){
								Ext.Msg.show({
									title: ERROR_SELECT_DATE,
									buttons: Ext.MessageBox.OK,
									msg: THE_DATE+' '+ post_data +' '+IS_ALREADY_EXISTING,
									fn: function(btn){
										if (btn == 'ok'){
											e.record.reject();
										}
									}
								});
							}else{
								var amount = Ext.util.JSON.decode(
									resp.responseText
								).salary;
								e.record.data.salary = amount;
								e.record.commit();
								store.load();
							}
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
					if(readOnly == false){
						var sm = grid_salary.getSelectionModel();
						var sel = sm.getSelected();
						var dateApp = formatDate(sel.data.applieddate);
						if (sm.hasSelection()){
							Ext.Msg.show({
								title: CONFIRM_DELETE,
								buttons: Ext.MessageBox.YESNO,
								msg: ARE_YOU_SURE_TO_DELETE_THE+' '+SALARY_HISTORIES+' '+ dateApp + '?',
								fn: function(btn){
									if (btn == 'yes'){
										var conn = new Ext.data.Connection();
										conn.request({
											url: 'SalaryHistories_Data.php',
											params: {
												action: 'delete',
												id: sel.data.id
											},
											success: function(resp,opt){
												grid_salary.getStore().remove(sel);
											},
											failure: function(resp,opt){
												Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+SALARY_HISTORIES+' '+ dateApp);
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
		tbar:[{
				xtype: 'tbtext',
				text: DEPARTMENT+':'
			},
			new Ext.form.ComboBox({
				id:'department',
				store: storeDepartment,
				typeAhead: true,
				mode: 'local',
				triggerAction: 'all',
				emptyText: DEPARTMENT,
				selectOnFocus:true,
				displayField:'departmentname',
				valueField: 'id',
				editable: false,
				width:120
			}),'-',{
				xtype: 'tbtext',
				text: EMPLOYEE_ID
			},{
				xtype: 'textfield',
				id: 'EmployeeID',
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
				id: 'EmployeeName',
				width: 120,
				listeners: {
					specialkey: function(s, e){
						if(e.getKey() == Ext.EventObject.ENTER)
							doSearch();
					}
				}
			},'-',{
				xtype: 'tbbutton',
				text: FIND,
				id: 'btfind',
				tooltip: FILTER+' '+EMPLOYEE,
				cls:'x-btn-text-icon',
				icon: './js/settings/img/find.png',
				handler: function(){
					doSearch();
				}
			},'-',{
				xtype: 'tbbutton',
				text: EXPORT,
				id: 'btnExport',
				disabled: readOnly,
				cls:'x-btn-text-icon',
				icon: './css/images/ext/export.png',
				handler: function(){
					var EmployeeID = grid_salary.topToolbar.items.get('EmployeeID').getValue();
					var deptId = grid_salary.topToolbar.items.get('department').getValue();
					var EmployeeName = grid_salary.topToolbar.items.get('EmployeeName').getValue();

					window.location.href='SalaryHistories_Export.php?EmployeeID=' + EmployeeID + '&departmentid=' + deptId + '&employeename=' + EmployeeName;
				}
			}],
		bbar: [{
			id: 'add_salaryhistory',
			text: ADD_NEW,
			disabled: readOnly,
			icon: './css/images/ext/table_add.png',
			//disabled: true,
			cls: 'x-btn-text-icon',
			handler: function() {
				var employeeID = grid_salary.topToolbar.items.get('EmployeeID').getValue();
				if (employeeID == '' || employeeID == null){
					Ext.Msg.alert(ERROR, PLEASE_INPUT_EMPLOYEE_ID);
					return;
				}

				var conn = new Ext.data.Connection();
				conn.request({
					url: 'SalaryHistories_Data.php?EmployeeID=' + employeeID,
					params: {
						action: 'insert'
					},
					success: function(resp,opt){
						var msg = Ext.util.JSON.decode(
							resp.responseText
						).msg;
						if (msg == 'Duplicate'){
							Ext.Msg.show({
								title: ERROR+' '+ADD_NEW,
								buttons: Ext.MessageBox.OKCANCEL,
								msg: YOU_ADDED_NEW_RECORD,
								fn: function(btn){
									if (btn == 'ok'){
										grid_salary.startEditing(1,0);
									}
								}
							});
						}else{
							insert_id = Ext.util.JSON.decode(
								resp.responseText
							).id;
							store.load();
							grid_salary.startEditing(0,0);
						}
					}
				});
			}
		},{
			id: 'remove_salaryhistory',
			text: REMOVE,
			disabled: readOnly,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_salary.getSelectionModel();
				var sel = sm.getSelected();
				var dateApp = formatDate(sel.data.applieddate);
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE,
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+SALARY_HISTORIES+' '+ dateApp + '?',
						fn: function(btn){
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
								conn.request({
									url: 'SalaryHistories_Data.php',
									params: {
										action: 'delete',
										id: sel.data.id
									},
									success: function(resp,opt){
										grid_salary.getStore().remove(sel);
									},
									failure: function(resp,opt){
										Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+SALARY_HISTORIES+' ' + dateApp);
									}
								});
							}
						}
					});
				}
			}
		}]
	});
	store.on('beforeload', function(){
		store.removeAll();
		store.baseParams={};
		var EmployeeID = grid_salary.topToolbar.items.get('EmployeeID').getValue();
		var EmployeeName = grid_salary.topToolbar.items.get('EmployeeName').getValue();
		var DepartmentID = grid_salary.topToolbar.items.get('department').getValue();

		store.baseParams.EmployeeID = EmployeeID;
		store.baseParams.EmployeeName = EmployeeName;
		store.baseParams.DepartmentID = DepartmentID;

		store.baseParams.action = 'get';
	});

	function doSearch(){
		store.load();
	}

});