Ext.onReady(function(){

	function formatNumber(number){
		if(number > 999){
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
		}else{
			return number;
		}
	}

	Ext.QuickTips.init();
	var fm = Ext.form;

	var currentDate = new Date();
	var currentYear = currentDate.format('Y');
	var array_year = new Array();
	var index = 0;

	for(i = currentYear - 2; i <= currentYear + 1; i ++){
		array_year[index++] = new Array(i, i);
	}

	var years = new Ext.data.SimpleStore({
		fields: ['id', 'name'],
		data : array_year
	});

	var storeAnnualLeave = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: "rows",
			id: "id",
			fields: ['id', 'user_id', 'realname', 'of_year', 'amount', 'used_amount', 'opening_balance', 'total_increase',
				'remain',{name: 'terminatedate',type: 'date', dateFormat: 'Y-m-d'}, 'note']
		}),
		proxy: new Ext.data.HttpProxy({
			url: 'AnnualLeaveManager_Data.php?action=get&type=annualLeave'
		}),
		autoLoad: true,
		remoteSort: true,
		sortInfo:{field:'realname', direction:'ASC'}
	});

	var storeUsers = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: "rows",
			id: "id",
			fields: ['id', 'real_name']
		}),
		proxy: new Ext.data.HttpProxy({
			url: 'AnnualLeaveManager_Data.php?action=get&type=users'
		}),
		autoLoad: true
	});

	function formatDate(value){
		try{
			return value ? ( (value.dateFormat(date_format_string) != '01/01/1970' && value.dateFormat(date_format_string) != '31/12/1969') ? value.dateFormat('d/m/Y'):'' ) : '';
		}catch(e){}
	}

	var cm_Annual_Kind = new Ext.grid.ColumnModel([{
		header: "Mã NV",
		dataIndex: 'user_id',
		width: 120
	},{
		header: "Họ Tên",
		dataIndex: 'realname',
		width: 150
	},{
		header: "Năm",
		dataIndex: 'of_year',
		align: 'center',
		editable: !readOnly,
		width: 60
	},{
		header: "Đầu kỳ",
		dataIndex: 'opening_balance',
		align: 'center',
		renderer: formatNumber,
		editable: !readOnly,
		width: 70
	},{
		header: "Tăng trong năm",
		dataIndex: 'total_increase',
		align: 'center',
		renderer: formatNumber,
		editable: !readOnly,
		width: 100
	},{
		header: "Tổng PN",
		dataIndex: 'amount',
		align: 'center',
		renderer: formatNumber,
		editable: !readOnly,
		width: 70
	},{
		header: "PN đã dùng",
		dataIndex: 'used_amount',
		align: 'center',
		renderer: formatNumber,
		editable: !readOnly,
		width: 70
	},{
		header: "PN còn lại",
		dataIndex: 'remain',
		align: 'center',
		renderer: formatNumber,
		editable: !readOnly,
		width: 70
	},{
		header: "Ghi Chú",
		dataIndex: 'notes',
		editable: !readOnly,
		width: 170,
		editor: new fm.TextField({
			allowBlank: true
		})
	}
	]);
	cm_Annual_Kind.defaultSortable = true;

	var grid_AnnualLeave = new Ext.grid.EditorGridPanel({
		title: 'Quản lý phép năm',
		id: 'grid_AnnualLeave',
		store: storeAnnualLeave,
		cm: cm_Annual_Kind,
		renderTo: 'annualleave',
		width: 920,
		height: 400,
		loadMask : true,
		frame:true,
		trackMouseOver: true,
		sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
		listeners: {
			celldblclick: function(grid, row, column, e){

				if(column == 0){

					var sm = grid_AnnualLeave.getSelectionModel();
					var sel = sm.getSelected();
					var dummy = document.createElement("textarea");
					document.body.appendChild(dummy);
					dummy.value = sel.data.userid;
					dummy.select();
					document.execCommand("copy");
					document.body.removeChild(dummy);
				}

			},
			afteredit: function(e, rec){

				var conn = new Ext.data.Connection();
				var update_id = e.record.data.annualleaveid;

				conn.request({
					url: 'AnnualLeaveManager_Data.php',
					params:{
						type: 'annualLeave',
						action: 'update',
						id: update_id,
						field: e.field,
						value: e.value,
						userid: e.record.data.userid
					},
					success: function(resp,opt) {

						e.grid.getStore().commitChanges();
						var result = Ext.util.JSON.decode(resp.responseText);
						if(result.error){
							Ext.Msg.alert('Error', result.error);
							e.record.reject();
						}else{
							e.record.commit();
							grid_AnnualLeave.bottomToolbar.items.get('add_annualleave').enable();
						}
					},
					failure: function(resp,opt){
						e.record.reject();
					}
				});
			}
		},
		tbar: [{
			xtype: 'tbtext',
			text: 'Mã NV'
		},new Ext.form.ComboBox({
			id:'txtEmpID',
			store: storeUsers,
			typeAhead: true,
			mode: 'local',
			triggerAction: 'all',
			emptyText: 'Employee ID',
			selectOnFocus:true,
			displayField:'real_name',
			valueField: 'id',
			editable: true,
			width:200,
			listeners: {
				specialkey: function(s,e){
					if(e.getKey() == Ext.EventObject.ENTER){
						var userId = grid_AnnualLeave.topToolbar.items.get('txtEmpID').getValue();
						if(userId == ''){
							Ext.Msg.alert('Error', 'Please select Employee');
						}else{
							storeAnnualLeave.load({params:{userid: userId, type: 'annualLeave', action: 'get'}});
						}
					}
				}
			}
		}),{
			xtype: 'combo',
			store: years,
			displayField: 'name',
			valueField : 'id',
			typeAhead: true,
			mode: 'local',
			forceSelection: true,
			triggerAction: 'all',
			emptyText:'',
			fieldLabel: 'Chọn năm',
			value: currentYear,
			editable: false,
			width:117,
			minListWidth: 87,
			id: 'salaryperiods',
			lazyRender: true,
			hiddenName: 'salaryperiod_id',
			selectOnFocus:true,
			style: 'padding-left: 10px;'

		},{
			xtype: 'tbspacer',
			width:500
		},{
			xtype: 'tbbutton',
			text: 'Tìm kiếm',
			tooltip: 'Find all annual leave of user',
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){
				var userId = grid_AnnualLeave.topToolbar.items.get('txtEmpID').getValue();
				var period = grid_AnnualLeave.topToolbar.items.get('salaryperiods').getValue();
				storeAnnualLeave.load({params:{userid: userId,salaryperiod_id: period, type:'annualLeave', action:'get'}});
			}
		}]
	});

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
