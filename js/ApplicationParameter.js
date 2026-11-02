Ext.onReady(function(){

	var fm = Ext.form;
	var grid_config;
	var addnew = false;
	var new_inser_id_leave_type = '';
	var date_format_string = 'd/m/Y';
	var insert_id_leave_type = '';

	function date_format(value){
		value = value.dateFormat(date_format_string);
		if(value == '31/12/1969' || value == '01/01/1970'){
			value = '';
		}
		return value;
	}

	var recordConfig = new Ext.data.Record.create([
		'id',
		'confname',
		'confvalue',
		'comment',
		'applieddate'
	]);

	var storeConfig = new Ext.data.Store({
		proxy: new Ext.data.HttpProxy({
			url: 'ApplicationParameter_Data.php?action=get'
		}),
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: "rows",
			id: "id",
			fields: ['id','confname','confvalue', 'comment',{name: 'applieddate',type: 'date', dateFormat: 'Y-m-d'}]
		}),
		autoLoad: true
	});

	var cmConfig = new Ext.grid.ColumnModel([{
		header: 'Tên tham số',
		dataIndex: 'confname',
		width: 170,
		editable: !readOnly,
		editor: new fm.TextField({
			allowBlank: false
		})
	},{
		header: 'Giá trị',
		dataIndex: 'confvalue',
		width: 140,
		editable: !readOnly,
		editor: new fm.TextField({
			allowBlank: false
		})
	},{
		header: 'Ngày áp dụng',
		dataIndex: 'applieddate',
		width: 90,
		editable: !readOnly,
		renderer: date_format,
		editor: new fm.DateField({
			allowBlank: true,
			format: date_format_string
		})
	},{
		header: 'Ghi chú',
		dataIndex: 'comment',
		width: 255,
		editable: !readOnly,
		editor: new fm.TextField({
			allowBlank: true
		})
	}
	]);
	grid_config = new Ext.grid.EditorGridPanel({
		id: 'gridConfig',
		title: 'Tham số tính lương',
		store: storeConfig,
		cm: cmConfig,
		renderTo: 'editor-config',
		width:690,
		height:350,
		loadMask : true,
		clicksToEdit: 1,
		trackMouseOver: true,
		frame:true,
		listeners: {
			afteredit: function(e){

				var conn = new Ext.data.Connection();
				var update_id = e.record.id;
				if(insert_id_leave_type == update_id){
					update_id = new_inser_id_leave_type;
					e.record.id = new_inser_id_leave_type;
					insert_id_leave_type = 0;
				}

				if(e.field == 'applieddate'){
					e.value = e.value.dateFormat('Y-m-d')
				}

				conn.request({
					url: 'ApplicationParameter_Data.php', params:{
						action: 'update',
						id: update_id,
						field: e.field,
						value: e.value
					},
					success: function(resp,opt) {
						e.record.commit();
						if(e.field == 'confname'){
							e.record.id = e.value;
						}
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
		keys: [{
			key: 46,
			fn: function(key,e){
				var sm = grid_config.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: 'Xác nhận xóa',
						buttons: Ext.MessageBox.YESNO,
						msg: 'Xóa tham số: '+ sel.data.confname + '?',
						fn: function(btn){
							if (btn == 'yes'){
								//grid_config.getStore().remove(sel);
								var conn = new Ext.data.Connection();
								conn.request({
									url: 'ApplicationParameter_Data.php',
									params: {
										action: 'delete',
										id: sel.data.id
									},
									success: function(resp,opt){
										grid_config.getStore().remove(sel);
									},
									failure: function(resp,opt){
										Ext.Msg.alert('Error', 'Không thể xóa');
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
			xtype: 'tbtext',
			text: 'Tên tham số'
		},{
			xtype: 'textfield',
			id: 'txtConfName',
			width: 100,
			listeners: {
				specialkey: function(s,e){
					if(e.getKey() == Ext.EventObject.ENTER){
						storeConfig.load({params:{confname: grid_config.topToolbar.items.get('txtConfName').getValue(), start: 0, limit: 10}});
					}
				}
			}
		},'-',{
			xtype: 'tbbutton',
			text: 'Tìm kiếm',
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){
				storeConfig.load({params:{confname: grid_config.topToolbar.items.get('txtConfName').getValue(), start: 0, limit: 10}});
			}
		}],
		bbar: [{
			text: 'Thêm mới',
			icon: './css/images/ext/table_add.png',
			disabled : readOnly,
			cls: 'x-btn-text-icon',
			handler: function() {

				var conn = new Ext.data.Connection();
				conn.request({
					url: 'ApplicationParameter_Data.php',
					params: {
						action: 'insert'
					},
					success: function(resp,opt){
						var msg = Ext.util.JSON.decode(
							resp.responseText
						).msg;
						insert_id_leave_type = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id_leave_type = insert_id_leave_type;
						var newConfig = new recordConfig({id: new_inser_id_leave_type ,confname: 'NewConfigName', confvalue: 'NewConfigValue',comment:'', applieddate: new Date()});

						insert_id_leave_type = newConfig.id;

						grid_config.getStore().insert(grid_config.getStore().getCount(), newConfig);
						grid_config.startEditing(grid_config.getStore().getCount()-1,0);
					}
				});
			}
		},{
			text: 'Xóa',
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			disabled : readOnly,
			handler: function() {
				var sm = grid_config.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: 'Confirm delete',
						buttons: Ext.MessageBox.YESNO,
						msg: 'Xóa tham số' + sel.data.confname + '?',
						fn: function(btn){
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
								conn.request({
									url: 'ApplicationParameter_Data.php',
									params: {
										action: 'delete',
										id: sel.data.id

									},
									success: function(resp,opt){
										grid_config.getStore().remove(sel);
									},
									failure: function(resp,opt){
										Ext.Msg.alert('Error', 'Không thể xóa');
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