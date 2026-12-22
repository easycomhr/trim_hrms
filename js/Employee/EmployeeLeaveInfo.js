Ext.onReady(function(){
	 // custom column plugin example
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
	    	if (read_only){
	    		return;
	    	}	
	        if(t.className && t.className.indexOf('x-grid3-cc-'+this.id) != -1){
	            e.stopEvent();
	            var index = this.grid.getView().findRowIndex(t);
	            var record = this.grid.store.getAt(index);
	            record.set(this.dataIndex, !record.data[this.dataIndex]);
	            var conn = new Ext.data.Connection();
	            conn.request({
   					url: 'EmployeeLeaveInfo_Data.php?EmployeeID=' + EmployeeID, params:{
   						action: 'update',
   						id: record.data.id,
   						field: 'approved',
   						value: record.data.approved ? 1: 0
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
	        return '<div class="x-grid3-check-col'+(v?'-on':'')+' x-grid3-cc-'+this.id+'">&#160;</div>';
	    }
	};
	//var date_format_string = 'd/m/Y';
	function formatDate(value){
		try{
			return value ? ( (value.dateFormat(date_format_string) != '01/01/1970') ? value.dateFormat(date_format_string):'' ) : '';
		}catch(e){}
    };
	var addnew = false;
	var new_inser_id = 0; 
	var insert_id = 0;
	// shorthand alias
	var fm = Ext.form;
	var checkColumn = new Ext.grid.CheckColumn({
	       header: APPROVED,
	       dataIndex: 'approved',
		   align: 'center',
	       width: 80
	    });
	var leaveinfo = Ext.data.Record.create([
			'id',
			'leavedate',
			'leavefrom',
			'leaveto',
			'leaveamount',
			'leavetypeid',
			'comment',
			'approved'
		]);
	var currentYear = new Date().format('Y');
	var currentMonth = new Date().format('n');
		
	var array_year = new Array();
	var index = 0;
	for(i = currentYear - 5; i <= currentYear + 1; i ++){
		array_year[index++] = new Array(i, i);
	}

	var years = new Ext.data.SimpleStore({
        fields: ['id', 'name'],
        data : array_year
    });

	var months = new Ext.data.SimpleStore({
        fields: ['id', 'name'],
        data : [['0',''],['1','1'],['2','2'],['3','3'],['4','4'],['5','5'],['6','6'],['7','7'],['8','8'],['9','9'],['10','10'],['11','11'],['12','12']]
    });

	var storeLeave = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              root: "rows",
			  id: "id",
			  fields: ['id', 'leavetype']
           }),
        proxy: new Ext.data.HttpProxy({
			url: GET_MASTER_DATA_URL + '?action=getLeaveType'
		}),
		autoLoad: true,
		sortInfo:{field:'leavetype', direction:'ASC'},
		listeners: {
			load: function(store, records, options){
				if (grid_leave && grid_leave.rendered) {
					grid_leave.getView().refresh();
				}
			}
		}
    });

	function render_leave_name(value){
		try{
			if(value == null || value == '')
				return '';
			return storeLeave.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.leavetype;
		}catch(e){}

	}

    var cm = new Ext.grid.ColumnModel([{
    	header: LEAVE_DATE,
	   	dataIndex: 'leavedate',
	   	width: 100,
		align: 'center',
	   	renderer: formatDate,
        editor: new fm.DateField({
    	   allowBlank: false, 
    	   format: date_format_string
        })
    },{
    	header: LEAVE_HOUR,
	   	dataIndex: 'leaveamount',
	   	width: 75,
		align: 'center',
	   	editor: new fm.TextField({
	       allowBlank: false
	   	})
    },{	  
        id: 'leavetype',
    	header: LEAVE_KIND,
        dataIndex: 'leavetypeid',
        width: 140,
        renderer: render_leave_name,
        editor: new fm.ComboBox({
            store: storeLeave,
            displayField:'leavetype',
            valueField: 'id',
            emptyText:SELECT_A_STATE,
            typeAhead: true,
            triggerAction: 'all',
            lazyRender:true,
			mode: 'local',
            listClass: 'x-combo-list-small'
        })
    },{
		header: NOTES,
		dataIndex: 'comment',
		width: 300,
		editor: new fm.TextField({
			allowBlank: false
		})
	},checkColumn
    ]);
	cm.defaultSortable = true;

    var store = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              totalProperty: 'results',
              root: "rows",
			  id: "id",
			  fields: ['id', 'leavetype', {name:'leavedate', type:'date',dateFormat:'Y-m-d'},'leaveamount','leavetypeid', 'comment',{name: 'approved', type:'boolean'}]
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeLeaveInfo_Data.php?EmployeeID=' + EmployeeID
		}),
		sortInfo:{field:'leavedate', direction:'DESC'}
    });  
    
    store.load({params:{start:0, limit:15}});
           
    var grid_leave = new Ext.grid.EditorGridPanel({
    	id: 'gridLeave',
    	title: '',
        store: store,
        cm: cm,
        renderTo: 'editor-leaveinfo',
        width:727,
        height:393,
        frame:true,
        plugins:checkColumn,
		loadMask : true,
		clicksToEdit: 2,
        trackMouseOver: true,
        listeners: {
       		afteredit: function(e){

		    	if (read_only){
					e.record.reject();
					return;
				}

       			if(e.field == 'leaveamount' && e.value == ''){
       				Ext.Msg.alert(ERROR, LEAVE_HOUR+' '+NOT_EMPTY);
					e.record.reject();
       			}else{
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;

					if(e.field == 'leavedate'){
						e.value = e.value ? e.value.dateFormat('Y-m-d') : '0000-00-00';
					}else{
						e.value =  e.value;
					}

					if(insert_id == update_id){
						update_id = new_inser_id;
						e.record.id = new_inser_id;
						insert_id = 0;
						grid_leave.bottomToolbar.items.get('add_leaveinfo').enable();
						
					}

       				conn.request({
       					url: 'EmployeeLeaveInfo_Data.php?EmployeeID=' + EmployeeID, params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value
       					},//save success
       					success: function(resp,opt) {

							var result = Ext.util.JSON.decode(
								resp.responseText
							);

							if(result.msg == 'Duplicate'){
								Ext.Msg.alert(ERROR, LEAVE_DATE+' '+IS_EXISTED);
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
        sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
		keys: [
			{
				key: 46,
				fn: function(key,e){
					if (read_only){
						return;
					}
					var sm = grid_leave.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+LEAVE_INFO+' '+ (sel.data.leavedate ? sel.data.leavedate.dateFormat(date_format_string) : '') + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid_leave.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'EmployeeLeaveInfo_Data.php?EmployeeID=' + EmployeeID,
									 	params: {
									 		action: 'delete',
											id: sel.data.id
									 	},
									 	success: function(resp,opt){
									 		grid_leave.getStore().remove(sel);
									 		grid_leave.bottomToolbar.items.get('add_leaveinfo').enable();
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+LEAVE_INFO);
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
			xtype: 'label', 
			text: LEAVE_MONTH,
			style: Ext.isIE ? 'padding-left: 0px;': 'width: 150px; padding-left: 0px;'
		},new Ext.form.ComboBox({
	        id:'month',
			store: months,
	        displayField:'name',
	        typeAhead: true,
	        mode: 'local',
	        triggerAction: 'all',
	        emptyText:MONTH,
	        selectOnFocus:true,
			editable: false,
			value: currentMonth,
	        width:80
	    }),{
			xtype: 'label', 
			text: LEAVE_YEAR,
			style: Ext.isIE ? 'padding-left: 30px;' : 'width: 150px; padding-left: 105px;'
		},new Ext.form.ComboBox({
	        id: 'year',
			store: years,
	        displayField:'name',
	        typeAhead: true,
	        mode: 'local',
	        triggerAction: 'all',
	        emptyText:YEAR,
	        selectOnFocus:true,
			editable: false,
			value: currentYear,
	        width:80
	    }),' ',' ',' ',' ',' ',{
			xtype: 'tbbutton',
			text: FILTER,
			tooltip: FILTER_SHIFT_KEY,
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			style: Ext.isIE ? 'margin-left: 20px;' : 'width: 150px; padding-left: 105px;',
			handler: function(){
				doSearch();
			}
		}],
        bbar: [{
			id: 'add_leaveinfo',
			text: ADD_NEW,
			disabled: (read_only)? true : false,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'EmployeeLeaveInfo_Data.php?EmployeeID=' + EmployeeID,
					params: {
						action: 'insert'
					},
					success: function(resp,opt){
						success = Ext.util.JSON.decode(
								resp.responseText
							).msg;
						if ( success == 'Dublicate'){
							Ext.Msg.alert(ERROR, EMPLOYEE+','+LEAVE_DATE+' '+ARE_EXISTED);
						}else{
							insert_id = Ext.util.JSON.decode(
								resp.responseText
							).id;
							
							addnew = true;
							new_inser_id = insert_id;
							
							var newleaveinfo = new leaveinfo({id: insert_id, leavedate: new Date(),leaveamount:'8',leavetypeid:'1', comment: '',approved:false})
							insert_id = newleaveinfo.id;
	
							grid_leave.getStore().insert(grid_leave.getStore().getCount(), newleaveinfo);
							grid_leave.startEditing(grid_leave.getStore().getCount()-1,0);
							grid_leave.bottomToolbar.items.get('add_leaveinfo').disable();							
						}
					}
				});
			}
		},{
			text: REMOVE,
			disabled: (read_only)? true : false,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_leave.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						minWidth: 350,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+LEAVE_INFO+' '+ (sel.data.leavedate ? sel.data.leavedate.dateFormat(date_format_string) : '')  + '?',
						fn: function(btn){
							if (btn == 'yes'){
								 //grid_leave.getStore().remove(sel);
								 var conn = new Ext.data.Connection();
								 conn.request({
								 	url: 'EmployeeLeaveInfo_Data.php?EmployeeID=' + EmployeeID,
								 	params: {
								 		action: 'delete',
										id: sel.data.id
								 	},
								 	success: function(resp,opt){
								 		grid_leave.getStore().remove(sel);
								 		grid_leave.bottomToolbar.items.get('add_leaveinfo').enable();
								 	},
								 	failure: function(resp,opt){
								 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+LEAVE_INFO);
								 	}
								 });
							}
						}
					});
				}
			}
		}]
    });

    function doSearch(){
    	var selected_month = grid_leave.topToolbar.items.get('month').getValue();
		var selected_year = grid_leave.topToolbar.items.get('year').getValue();
		
		store.baseParams.ofmonth = selected_month;
		store.baseParams.ofyear = selected_year;
		
    	store.load({params:{start: 0, limit: 15}});
    }
});