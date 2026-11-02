Ext.onReady(function(){
	
	var updateid;
	var insertid
	var fm = Ext.form;
	var date_format_string = 'd/m/Y';
	
	var recordEmployeeAction = new Ext.data.Record.create([
		 'id',
		 'holdaydate',
		 'comment'
	 ]);
	         	  	                        	             
	function formatDate(value){
		try{
			return value ? ( (value.dateFormat(date_format_string) != '01/01/1970' && value.dateFormat(date_format_string) != '31/12/1969' ) ? value.dateFormat(date_format_string):'' ) : '';
		}catch(e){}
    }
	
    var store = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            root: "rows",
			id: "id",
			fields: ['id', {name:'holidaydate', type:'date',dateFormat:'Y-m-d'}, 'overtimeid']
        }),
        proxy: new Ext.data.HttpProxy({
        	url: 'HolidayEditor_Data.php?action=get&type=holiday'
        }),
        autoLoad: false
	});
    
    var d = new Date();
	var curr_year = d.getFullYear();
	var storeYear = new Ext.data.SimpleStore({
        fields: ['id', 'name'],
        data : [[curr_year-3,curr_year-3],[curr_year-2,curr_year-2],[curr_year-1,curr_year-1],[curr_year,curr_year],[curr_year+1,curr_year+1]]
    });
	
	var storeOTType = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            root: "rows",
			id: "overtimeid",
			fields: ['overtimeid', 'overtimename']
        }),
        proxy: new Ext.data.HttpProxy({
        	url: 'HolidayEditor_Data.php?action=get&type=ottype'
        }),
        autoLoad: true
	});
	
	function render_ottype(value){
		try{
			if(value == null || value == '')
				return '';
			return storeOTType.queryBy(function(rec){
				return rec.data.overtimeid == value;
			}).itemAt(0).data.overtimename;
			
		}catch(e){}

	}

	var cm = new Ext.grid.ColumnModel([{
			header: "Ngày",
			dataIndex: 'holidaydate',
			sortable: true,
			editable: !readOnly,
			menuDisabled: true,
			editor: new Ext.form.DateField({
		     	   allowBlank: false, 
		     	   format: date_format_string
		    }),
			width:100,
			renderer: formatDate
		},{
	        header: "Loại tăng ca",
	        dataIndex: 'overtimeid',
	        menuDisabled: true,
	        width: 250,
	        editable: !readOnly,
	        renderer: render_ottype,
	        editor: new fm.ComboBox({
	        	   store: storeOTType,
	        	   displayField: 'overtimename',
	        	   valueField: 'overtimeid',
	        	   typeAhead: true,
	               triggerAction: 'all',
	               lazyRender:true,
	   				mode: 'local',
			       listClass: 'x-combo-list-small'
           })
		}
	]);
	
	var grid = new Ext.grid.EditorGridPanel({
		title: 'Danh sách ngày nghỉ lễ',
		id: 'grid',
	    store: store,
	    renderTo: 'holiday_management',
	    cm: cm,
	    width: 400,
	    height: 530,
		loadMask : false,
	    frame:true,
	    trackMouseOver: true,
	    sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
	    listeners: {
			afteredit: function(e, rec){
				var conn = new Ext.data.Connection();
				updateid = e.record.data.id;

				if(updateid != insertid){
					var update_id = e.record.data.id;
				}else{
					var update_id = insertid;
				}

				var postData = e.value;
				if(e.field == 'holidaydate'){
					postData = e.value.dateFormat('Y-m-d');
				}

				conn.request({
					url: 'HolidayEditor_Data.php', 
					params:{
						action: 'update',
						id: update_id,
						field: e.field,
						value: postData
					},
					success: function(resp,opt) {
						var msg = Ext.util.JSON.decode(
								resp.responseText
							).msg;
							if (msg == 'Duplicate'){
								Ext.Msg.show({
	    							title: 'Lỗi thêm mới',
	    							buttons: Ext.MessageBox.OKCANCEL,
	    							msg: 'Trùng ngày \'' +e.value.dateFormat('d/m/Y')+ '\'',
	    							fn: function(btn){
	    								if (btn == 'ok'){
	    									grid.startEditing(1,0);
	    								}
	    							}
	    						});
								e.record.reject();
								return;
							}
						e.record.commit();
					},
					failure: function(resp,opt){
						e.record.reject();
					}
				});
			}
		},
		keys: [{
			key: 46,
			fn: function(key,e){
				var sm = grid.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection() && readOnly == false){
					Ext.Msg.show({
						title: 'Xác nhận xóa',
						buttons: Ext.MessageBox.YESNO,
						msg: 'Xóa ngày lễ này?',
						fn: function(btn){
							if (btn == 'yes'){
								 var conn = new Ext.data.Connection();
								 conn.request({
								 	url: 'HolidayEditor_Data.php',
								 	params: {
								 		action: 'delete',
								 		id: sel.data.id
								 	},
								 	success: function(resp,opt){
								 		grid.getStore().commitChanges();
								 		grid.getStore().remove(sel);	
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
		}],
		tbar:[{
			xtype: 'tbtext', 
			text: 'Năm'
		},'&nbsp',new Ext.form.ComboBox({
			id: 'cbYear',
			triggerAction: 'all',
			width: 70,
			minListWidth: 70,
			emptyText: 'Year...',
	        mode: 'local',
			store: storeYear,
	        displayField:'name',
	        valueField: 'id',
			value: curr_year
	    }),{
			xtype: 'tbbutton',
			text: 'Tìm kiếm',
			id: 'btfind',
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){

				if(grid.topToolbar.items.get('cbYear').getValue() == '' || grid.topToolbar.items.get('cbYear').getValue() == null){
					warning('Warning', 'Vui lòng chọn năm!');
					return;
				}

				store.load({params: {year: grid.topToolbar.items.get('cbYear').getValue()}});
			}
		}],
		bbar:[{
			id: 'btnAddnew',
			disabled : readOnly,
			text: 'Thêm mới',
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'HolidayEditor_Data.php',
					params: {
						action: 'insert'
					},
					success: function(resp,opt){
						var msg = Ext.util.JSON.decode(
							resp.responseText
						).msg;
						if (msg == 'Duplicate'){
							Ext.Msg.show({
    							title: 'Error',
    							buttons: Ext.MessageBox.OKCANCEL,
    							msg: 'Đã thêm record mới!',
    							fn: function(btn){
    								if (btn == 'ok'){
    									grid.startEditing(1,0);
    								}
    							}
    						});
						}else{	
							insertid = Ext.util.JSON.decode(
    							resp.responseText
    						).id;
    						var newEmployeeAction= new recordEmployeeAction({id: insertid});
    						grid.getStore().insert(grid.getStore().getCount(), newEmployeeAction);
    						grid.startEditing(grid.getStore().getCount()-1,0);
    						updateid = insertid;
						}
					}
				});
			}
		},{
			id: 'btnRemoveKind',
			disabled : readOnly,
			text: 'Xóa',
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler:function(key,e){
				var sm = grid.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: 'Xác nhận xóa',
						buttons: Ext.MessageBox.YESNO,
						msg: 'Xóa ngày lễ này?',
						fn: function(btn){
							if (btn == 'yes'){
								 var conn = new Ext.data.Connection();
								 conn.request({
								 	url: 'HolidayEditor_Data.php',
								 	params: {
								 		action: 'delete',
								 		id: sel.data.id
								 	},
								 	success: function(resp,opt){
								 		grid.getStore().commitChanges();
								 		grid.getStore().remove(sel);	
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
    
	var warning = function(title, message, icon){
        msg(title, message, Ext.MessageBox.WARNING)
    };
    
});