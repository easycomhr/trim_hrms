
Ext.onReady(function(){

	Ext.QuickTips.init();
	var mainGrid;
	var dteNow = new Date();
	var currentYear = dteNow.getFullYear();
	var fm = Ext.form;
	var new_insert_id = 0;
	var insert_id = 0;
	var s_user_id = '';
	var s_of_year = '';
	var s_of_month = '';

	//Store load du lieu
	var mainStore = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: "rows",
			id: "id",
			fields: ['id', 'user_id', 'realname', 'of_year', 'of_month', 'amount', 'amount_increase', 'used_amount', 'remain', 'note']
		}),
		proxy: new Ext.data.HttpProxy({
			url: 'AnnualLeaveByMonth_Data.php?action=get'
		}),
		autoLoad: false,
		remoteSort: true,
		sortInfo:{field:'code', direction:'ASC'}
	});

	mainStore.on('beforeload', function(){
		if(s_of_year == ''){
			s_of_year = currentYear;
		}
		mainStore.baseParams.s_user_id = s_user_id;
		mainStore.baseParams.s_of_year = s_of_year;
		mainStore.baseParams.s_of_month = s_of_month;
	})

	mainStore.load({params:{start: 0, limit: 15}});


	var  storeYear = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: "rows",
			id: "id",
			fields: ['id', 'name']
		}),
		proxy: new Ext.data.HttpProxy({
			url: 'MasterData.php?type=years'
		}),
		autoLoad: true
	});

	var  storeMonth = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: "rows",
			id: "id",
			fields: ['id', 'name']
		}),
		proxy: new Ext.data.HttpProxy({
			url: 'MasterData.php?type=months'
		}),
		autoLoad: true
	});

	var columns = new Ext.grid.ColumnModel([
		{
			header       : "Mã NV",
			dataIndex    : 'user_id',
			sortable     : false,
			resizable    : false,
			menuDisabled : true,
			width        : 110,
			editor       : new fm.TextField({
				allowBlank : true
			})
		},
		{
			header       : "Họ & tên",
			dataIndex    : 'realname',
			sortable     : false,
			resizable    : false,
			menuDisabled : true,
			width        : 140,

		},
		{
			header       : "Năm",
			dataIndex    : 'of_year',
			sortable     : false,
			resizable    : false,
			menuDisabled : true,
			width        : 80,
			align		 : 'center',

		},
		{
			header       : "Tháng",
			dataIndex    : 'of_month',
			sortable     : false,
			resizable    : false,
			menuDisabled : true,
			width        : 80,
			align		 : 'center',

		},
		{
			header       : "Đầu kỳ",
			dataIndex    : 'amount',
			sortable     : false,
			resizable    : false,
			menuDisabled : true,
			align		 : 'center',
			width        : 100,
			editor       : new fm.NumberField({
				allowBlank : true
			})
		},
		{
			header       : "Tăng trong tháng",
			dataIndex    : 'amount_increase',
			sortable     : false,
			resizable    : false,
			menuDisabled : true,
			align		 : 'center',
			width        : 100,
			editor       : new fm.NumberField({
				allowBlank : true
			})
		},
		{
			header       : "Đã dùng",
			dataIndex    : 'used_amount',
			sortable     : false,
			resizable    : false,
			menuDisabled : true,
			align		 : 'center',
			width        : 120,
			editor       : new fm.NumberField({
				allowBlank : true
			})
		},
		{
			header       : "Phép còn lại",
			dataIndex    : 'remain',
			sortable     : false,
			resizable    : false,
			menuDisabled : true,
			align		 : 'center',
			width        : 100,
			
		},
		{
			header       : "Ghi chú",
			dataIndex    : 'note',
			sortable     : false,
			resizable    : false,
			menuDisabled : true,
			width        : 150,
			editor       : new fm.TextField({
				allowBlank : true
			})
		}
	]);

	mainGrid = new Ext.grid.EditorGridPanel({
		title: "Quản lý Phép Năm Theo Tháng",
		id: 'mainGrid',
		store: mainStore,
		cm: columns,
		renderTo: 'main-grid',
		width: 1024,
		height:450,
		loadMask : false,
		frame:true,
		trackMouseOver: false,
		sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
		listeners: {
			afteredit: function(e, rec){

				var conn = new Ext.data.Connection();
				var update_id = e.record.data.id;
				conn.request({
					url: 'AnnualLeaveByMonth_Data.php',
					params:{
						action: 'update',
						id: update_id,
						field: e.field,
						value: e.value
					},

					success: function(resp,opt) {
						e.grid.getStore().commitChanges();
						var result = Ext.util.JSON.decode(resp.responseText);

						if(result.error){
							Ext.Msg.alert('Error', result.error);
							e.record.reject();
						}else{
							e.record.set('remain', result.remain);
							e.record.commit();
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
			text: 'Mã NV',
			width: 50,
		},{
			xtype: 'textfield',
			id: 's_user_id',
			width: 150,
			listeners: {
				specialkey: function(s,e){
					if(e.getKey() == Ext.EventObject.ENTER){
						doSearch();
					}
				}
			}
		},'-',{
			xtype: 'tbtext',
			text: 'Tháng',
			width: 50,
		},new Ext.form.ComboBox({
			id:'s_of_month',
			store: storeMonth,
			typeAhead: true,
			mode: 'local',
			triggerAction: 'all',
			emptyText: 'Chọn tháng',
			selectOnFocus:true,
			displayField:'name',
			valueField: 'id',
			editable: true,
			width: 100,
			value: currentMonth,
			listeners: {
				specialkey: function(s, e){
					if(e.getKey() == Ext.EventObject.ENTER){
						doSearch();
					}
				}
			},

		}),'-',{
			xtype: 'tbtext',
			text: 'Năm',
			width: 50,
		},new Ext.form.ComboBox({
			id:'s_of_year',
			store: storeYear,
			typeAhead: true,
			mode: 'local',
			triggerAction: 'all',
			emptyText: 'Chọn năm',
			selectOnFocus:true,
			displayField:'name',
			valueField: 'id',
			editable: true,
			width: 100,
			value: currentYear,
			listeners: {
				specialkey: function(s, e){
					if(e.getKey() == Ext.EventObject.ENTER){
						doSearch();
					}
				}
			},

		}),{
			xtype: 'tbspacer',
			width:500
		},'-',{
			xtype: 'tbbutton',
			text: 'Find',
			tooltip: 'Find',
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){
				doSearch();
			}
		}],
		bbar: [
			new Ext.PagingToolbar({
				store: mainStore,
				pageSize: 15
			}),
		]
	});

	function doSearch(){
		s_of_month = mainGrid.topToolbar.items.get('s_of_month').getValue();
		s_of_year = mainGrid.topToolbar.items.get('s_of_year').getValue();
		s_user_id = mainGrid.topToolbar.items.get('s_user_id').getValue();
		mainStore.load({params:{start: 0, limit: 15}});
	}
});
