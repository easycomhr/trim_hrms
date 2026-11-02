Ext.onReady(function(){

	var addnew = false;
	var date_format_string = 'd/m/Y';
	// shorthand alias
	var fm = Ext.form;

	function formatDate(value){
		try{
			return value ? ( (value.dateFormat(date_format_string) != '01/01/1970' && value.dateFormat(date_format_string) != '31/12/1969') ? value.dateFormat(date_format_string):'' ) : '';
		}catch(e){}
	}

	var cm = new Ext.grid.ColumnModel([{
		header: EMPLOYEE_ID,
		dataIndex: 'id',
		width: 120
	},{
		header: FULL_NAME,
		dataIndex: 'realname',
		width: 130,
		align: 'left'
	},{
		header: BIRTH_DAY,
		dataIndex: 'birthdate',
		width: 85,
		renderer: formatDate
	},{
		header: DEPARTMENT,
		dataIndex: 'departmentname',
		width: 120
	},{
		header: POSITION,
		dataIndex: 'companyposition',
		width: 135
	}
	]);
	cm.defaultSortable = true;

	var store_user = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results', // The property which contains the total dataset size (optional)
			root: "rows", // The property which contains an Array of row objects
			id: "id",  // The property within each row object that provides an ID for the record (optional)
			fields: ['id', 'departmentname', 'realname', 'nickname', 'companyposition', {name:'birthdate', type:'date',dateFormat:'Y-m-d'}]
		}),
		proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=users&action=detail'
		}),
		autoLoad: false,
		remoteSort: true,
		sortInfo:{field:'userid', direction:'ASC'}
	});

	store_user.on('beforeload', function(){
		store_user.baseParams.not_work = not_work;
	});

	store_user.load({params:{start: 0, limit: 20}});

	// create the editor grid
	var grid_user = new Ext.grid.EditorGridPanel({
		title: EMPLOYEES_LIST + ' ' + grid_title,
		store: store_user,
		cm: cm,
		renderTo: 'editor-shiftkeys',
		width: 630,
		height: 450,
		loadMask : true,
		trackMouseOver: true,
		frame:true,
		sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
		listeners: {
			cellclick: function(grid, row, column, e){

				if(column == 0){

					var sm = grid_user.getSelectionModel();
					var sel = sm.getSelected();
					var dummy = document.createElement("textarea");
					document.body.appendChild(dummy);
					dummy.value = sel.data.id;
					dummy.select();
					document.execCommand("copy");
					document.body.removeChild(dummy);

				}

			},
			celldblclick: function(grid, row, column, e){
				var sm = grid_user.getSelectionModel();
				if(sm.hasSelection())
					selectUser(sm.getSelected());
			}
		},
		tbar: [{
			xtype: 'tbtext',
			text: EMPLOYEE_ID
		},{
			xtype: 'textfield',
			id: 'employee_id',
			width: 70,
			listeners: {
				specialkey: function(s,e){
					if(e.getKey() == Ext.EventObject.ENTER){
						if(grid_user.topToolbar.items.get('employee_id').getValue() == null || grid_user.topToolbar.items.get('employee_id').getValue() == ''){
							Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+EMPLOYEE_ID);
							return;
						}
						store_user.load({params:{start: 0, limit: 20}});
					}
				}
			}
		},'-',{
			xtype: 'tbtext',
			text: FULL_NAME
		},{
			xtype: 'textfield',
			id: 'fullname',
			width: 100,
			listeners: {
				specialkey: function(s,e){
					if(e.getKey() == Ext.EventObject.ENTER){
						if(grid_user.topToolbar.items.get('fullname').getValue() == null || grid_user.topToolbar.items.get('fullname').getValue() == ''){
							Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+EMPLOYEE_NAME);
							return;
						}
						store_user.load({params:{start: 0, limit: 20}});
					}
				}
			}
		},{
			xtype: 'tbspacer',
			width:500
		},{
			xtype: 'tbbutton',
			text: FIND,
			tooltip: FIND+' '+EMPLOYEE,
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){
				if((grid_user.topToolbar.items.get('employee_id').getValue() == null || grid_user.topToolbar.items.get('employee_id').getValue() == '') && (grid_user.topToolbar.items.get('fullname').getValue() == null || grid_user.topToolbar.items.get('fullname').getValue() == '') && (grid_user.topToolbar.items.get('nickname').getValue() == null || grid_user.topToolbar.items.get('nickname').getValue() == '')){
					Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+EMPLOYEE_ID+','+FULL_NAME+' '+OR+' '+NICK_NAME);
					return;
				}
				store_user.load({params:{start: 0, limit: 20}});
			}
		}],
		bbar:[{
			id: 'add_department',
			text: ADD_NEW,
			disabled: (read_only)? true : false,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				window.location.href = 'EmployeeEditor.php?addnew=true';
			}
		},{
			text: REMOVE,
			disabled: (read_only)? true : false,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_user.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE,
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+EMPLOYEE+' ' + sel.data.id + '?',
						fn: function(btn){
							if (btn == 'yes'){
								Ext.Msg.wait(DELETING_DATA, PLEASE_WAIT_MINUTE);
								var conn = new Ext.data.Connection();
								conn.request({
									url: 'Settings_Data.php',
									timeout: 3000000,
									params: {
										action: 'delete',
										id: sel.data.id,
										type:'users'
									},
									success: function(resp,opt){
										grid_user.getStore().remove(sel);
										var result = Ext.util.JSON.decode(resp.responseText);
										msg(DELETE+' '+EMPLOYEE, DELETE+' '+EMPLOYEE+' ' +result.msg+ ' '+SUCCESSFUL);
									},
									failure: function(resp,opt){
										Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+EMPLOYEE);
									}
								});
							}
						}
					});
				}
			}
		},
			new Ext.PagingToolbar({
				store: store_user,
				pageSize: 15
			})
			,{
				xtype: 'tbfill'
			},{
				xtype: 'label',
				name: 'total',
				id: 'total',
				text: ''
			}
		]
	});

	store_user.on('load', function(){

		var totalEmployee = store_user.reader.jsonData.results;
		Ext.get('total').dom.innerHTML = "Tổng: " + totalEmployee;

	});

	store_user.on('beforeload', function(){
		var user_id = grid_user.topToolbar.items.get('employee_id').getValue();
		var realname = grid_user.topToolbar.items.get('fullname').getValue();
		if(user_id != ''){
			store_user.baseParams.user_id = user_id;
			store_user.baseParams.realname = '';
		}else if(realname != ''){
			store_user.baseParams.realname = realname;
			store_user.baseParams.user_id = '';
		}
	});
	grid_user.render();

	var selectUser = function(user){
		grid_user.getGridEl().mask('Loading data', 'x-mask');
		window.location.href =  'EmployeeEditor.php?EmployeeID=' + user.data.id;
	}

});

var msg = function(title, msg, icon){
	Ext.Msg.show({
		title: title,
		msg: msg,
		minWidth: 250,
		modal: true,
		icon: (icon != null) ? icon : Ext.Msg.INFO,
		buttons: Ext.Msg.OK
	});
};