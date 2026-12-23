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
	var time_format_string = 'H:i:s';
	var date_format_string = 'd/m/Y';
	var URL = 'ShiftAssignmentbyDept_Data.php';
	var TIME_OUT = 600000;// 1 minute
	// shorthand alias
	var fm = Ext.form;
	var fromdateParam = '';
	var todateParam = '';
	var userSelected = '';
	var dateWorkSelected = '';
	var locked = '';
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
//	    	if(read_only == false){
		        if(t.className && t.className.indexOf('x-grid3-cc-'+this.id) != -1){
		            e.stopEvent();
		            var index = this.grid.getView().findRowIndex(t);
		            var record = this.grid.store.getAt(index);
		            record.set(this.dataIndex, !record.data[this.dataIndex]);
		            var conn = new Ext.data.Connection();
		            conn.request({
	   					url: URL, 
	   					params:{
	   						action: 'update',
							id: record.data.id,
	   						field: this.dataIndex,
	   						value: record.data[this.dataIndex] ? 1: 0,
							userid: record.data.userid,
	   						dateworked: record.data.dateworked.dateFormat('Y-m-d'),
							year: record.data.dateworked.dateFormat('Y'),
							month: record.data.dateworked.dateFormat('m'),
							day: record.data.dateworked.dateFormat('d')
	   					},//save success
	   					success: function(resp,opt) {
	   						var r = null;
	   						try{ r = Ext.util.JSON.decode(resp.responseText); }catch(ex){}
	   						if(r && r.success === false){
	   							Ext.Msg.alert(ERROR, r.msg || '');
	   							record.reject();
	   						}else{
	   							record.commit();
	   						}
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
	
	var check_locked = new Ext.grid.CheckColumn({
		header: 'Khóa',
		dataIndex: 'locked',
		editable: true,
		align: 'center',
		width: 50
    });

	var check_meal = new Ext.grid.CheckColumn({
		header: 'Cơm OT',
		dataIndex: 'is_meal',
		editable: false,
		align: 'center',
		width: 70
	});
	
	var store_workshift = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "shiftid",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['shiftid', 'workstart', 'workend', 'comment', 'nightshift']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=workshifts'
		}),
		autoLoad: true
    });
	
	function date_format(value){
		return value ? value.dateFormat(date_format_string) : '';
	}

	function render_shiftkey(value){
		try{
			if(value == null || value == '')
				return '';
			return store_workshift.queryBy(function(rec){
				return rec.data.shiftid == value;
			}).itemAt(0).data.shiftid;
			
		}catch(e){}
	}

	function time_format(value){
		if(value == '' || value == '00:00:00')
			return '';
		return value;
	}

	var ERROR_LABELS = {
		MISSING_IN: 'Thiếu quẹt vào',
		MISSING_OUT: 'Thiếu quẹt ra',
		WRONG_SHIFT: 'Sai ca',
		SHORT_HOURS: 'Thiếu giờ làm'
	};

	function render_symbol(value, meta, record){
		if(value == null || value == '')
			return '';
		return record.data.manual_edited ? '<b>' + value + '</b>*' : value;
	}

	function render_error(value){
		if(value == null || value == '')
			return '';
		return '<span style="color:#C00000;font-weight:bold;">' + (ERROR_LABELS[value] || value) + '</span>';
	}

	var cm = new Ext.grid.ColumnModel([{
	        header: EMPLOYEE_ID,
	        dataIndex: 'userid',
	        width: 95
        },{
		   header: FULL_NAME,
           dataIndex: 'realname',
           width: 150
        },{
		   header: DATE,
           dataIndex: 'dateworked',
           width: 95,
		   renderer: date_format
        },{
		   header: TIME_IN,
           dataIndex: 'fromdatetime',
		   renderer: time_format,
           width: 75,
		   editable: !read_only,
		   editor: new fm.TimeField({
		      allowBlank: false,
			  fieldLabel:TIME,
			  format: time_format_string
		   })
        },{
		   header: OUT_TIME,
           dataIndex: 'todatetime',
		   renderer: time_format,
           width: 75,
		   editable: !read_only,
		   editor: new fm.TimeField({
		      allowBlank: false,
			  fieldLabel:TIME,
			  format: time_format_string
		   })
        },{
		   header: 'Ca LV',
           dataIndex: 'shiftid',
           width: 55,
           align: 'center',
		   editable: !read_only,
		   renderer: render_shiftkey,
		   editor: new fm.NumberField({
		   		allowBlank: false,
				selectOnFocus: true,
		   })
        },{
		   header: 'Giờ tăng ca',
           dataIndex: 'totalovertime',
           width: 80,
           renderer: function(v){ var m = parseFloat(v); return (isNaN(m) || m === 0) ? '' : (m/60).toFixed(2); },
           align: 'center'
        },{
		   header: 'Lỗi',
           dataIndex: 'error_flag',
           width: 120,
           renderer: render_error
        },check_meal, check_locked
    ]);
	cm.defaultSortable = true;

    var store_user = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'userid', 'realname', {name: 'dateworked',type: 'date', dateFormat: 'Y-m-d'}, {name: 'fromdatetime', mapping: 'fromdatetime'}, {name: 'todatetime', mapping: 'todatetime'}, 'shiftid',{name: 'locked', type:'boolean'},{name: 'is_meal', type:'boolean'}, 'flagcolor', 'totalovertime', 'attendance_symbol', 'error_flag', {name: 'manual_edited', type:'boolean'}]
           }),
        proxy: new Ext.data.HttpProxy({
			timeout: TIME_OUT,
			url: URL + '?action=get'
		}),
		autoLoad: false,
		remoteSort: true,
		sortInfo:{field:'dateworked', direction:'ASC'}
    });
	
	var store_log = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', {name: 'ondate',type: 'date', dateFormat: 'Y-m-d'}, 'attime', 'direction']
           }),
        proxy: new Ext.data.HttpProxy({
			url: URL + '?action=getlog'
		}),
		autoLoad: false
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
    
	store_user.on('beforeload', function(){

		var department = grid_userworkhour.topToolbar.items.get('firsttbar').items.get('department').getValue();
		var employee_id = grid_userworkhour.topToolbar.items.get('firsttbar').items.get('employee_id').getValue();

		store_user.baseParams.fromdate = fromdateParam;
		store_user.baseParams.todate = todateParam;
		store_user.baseParams.error_status = Ext.getCmp('error_status') ? Ext.getCmp('error_status').getValue() : 'ALL';

		if(employee_id != ''){
			store_user.baseParams.userid = employee_id;
		}else if(department != ''){
			store_user.baseParams.userid = '';
			store_user.baseParams.department_id = department;
		}
	});
	    
    // create the editor grid
    var grid_userworkhour = new Ext.grid.EditorGridPanel({
        store: store_user,
        cm: cm,
        width: 870,
        height:450,
		loadMask : true,
        frame:true,
		clicksToEdit: 2,
        trackMouseOver: true,
		plugins: [check_locked],
        sm: new Ext.grid.RowSelectionModel({
            singleSelect: true,
            listeners: {
                rowselect: function(sm, row, rec) {
        			userSelected = rec.data.userid;
        			dateWorkSelected = rec.data.dateworked.dateFormat('Y-m-d');
        			locked = rec.data.locked;
					store_log.reload({params:{start: 0, limit: 15, userid:rec.data.userid, ondate: rec.data.dateworked.dateFormat('Y-m-d')}});
                }
            }
        }),
		viewConfig:{
			forceFit: true,
			getRowClass: function(record, index){
				if(record.data.error_flag){
					return 'ts-row-error';
				}
				if(Ext.util.Format.date(new Date(record.data.dateworked), "N") == 7){
					return 'red';
				}
			}
		},
		listeners: {
			celldblclick: function(grid, row, column, e){

				if(column == 0){

					var sm = grid_userworkhour.getSelectionModel();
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
			
				if(e.record.data.locked == '1'){
					Ext.Msg.alert(ERROR, YOU_MUST_UNCHECK_LOCKED_COLUMN_TO_MODIFY);
					e.record.reject();
				}else{
       				//send back to server					
					var post_data = (e.field == 'dateworked') ? e.value.dateFormat('Y-m-d'): e.value;;
					var conn = new Ext.data.Connection();
					var dateworked = e.record.data.dateworked;
					
       				conn.request({
       					url: URL, 
						params:{
       						action: 'update',
       						id: e.record.id,
       						field: e.field,
       						value: post_data,
							userid: e.record.data.userid,
							shift_id: e.record.data.shiftid,
       						dateworked: dateworked.dateFormat('Y-m-d'),
							year: e.record.data.dateworked.dateFormat('Y'),
							month: e.record.data.dateworked.dateFormat('m'),
							day: e.record.data.dateworked.dateFormat('d'),
       					},//save success
       					success: function(resp,opt) {
       						var obj = Ext.util.JSON.decode(resp.responseText);
       						
       						if(obj.success == true){
       							
								e.record.data.totalovertime= obj.totalOT;
								e.record.data.attendance_symbol = obj.attendance_symbol;
								e.record.data.error_flag = obj.error_flag;
								e.record.data.manual_edited = true;
								e.record.data.locked = 1;
								e.record.commit();
								store_log.reload();

       						}else{
       							Ext.Msg.alert(ERROR, obj.period_locked ? obj.msg : YOU_MUST_UNCHECK_LOCKED_COLUMN_TO_MODIFY);
       							e.record.reject();
       						}	
       					},
       					failure: function(resp,opt){
       						e.record.reject();
       					}
       				});
       			}
       		},
			beforeedit: function(e){
				if(read_only){
					e.cancel = read_only;
				}else if(edit_shiftkey){
					if(e.record.data.approved == '1'){
						e.cancel = true;
					}else{
						if(e.field != 'shiftid') {
							e.cancel = true;
						}	
					}
				}else{
					
				}
			}
        },
		tbar:new Ext.Panel({
		      items:[{
		    	  xtype: 'toolbar',
		    	  id: 'firsttbar',
		    	  items:[{
							xtype: 'tbtext',
							text: 'Phòng ban'
		    	  		},
		    	  		new Ext.form.ComboBox({
		    	  			id:'department',
		    	  			store: storeDepartment,
		    	  			typeAhead: true,
		    	  			mode: 'local',
		    	  			triggerAction: 'all',
		    	  			emptyText: 'Phòng ban',
		    	  			selectOnFocus:true,
		    	  			displayField: 'departmentname',
		    	  			valueField: 'id',
		    	  			editable: true,
		    	  			width:134,
		    	  			listeners: {
								specialkey: function(s, e){
		    	  					if(e.getKey() == Ext.EventObject.ENTER)
		    	  						set_focus(s.id);
		    	  				}
		    	  			}
		    	  		}),'-',{
							xtype: 'tbtext',
							text: EMPLOYEE_ID
						},{
							xtype: 'textfield',
							id: 'employee_id',
							width: 100,
							listeners: {
								specialkey: function(s, e){
									if(e.getKey() == Ext.EventObject.ENTER){
										if(grid_userworkhour.topToolbar.items.get('firsttbar').items.get('employee_id').getValue() == null || grid_userworkhour.topToolbar.items.get('firsttbar').items.get('employee_id').getValue() == ''){
											Ext.Msg.show({title: WARNING, 
									            msg: PLEASE_ENTER+' '+EMPLOYEE_ID,
									            minWidth: 250,
									            modal: true,
									            icon: Ext.Msg.WARNING,
									            buttons: Ext.Msg.OK});
										}else{
											doSearch();
										}
									}
									
								}
							}	
						}
		    	  	,'-',{
							xtype: 'tbtext',
							text: 'Trạng thái lỗi'
						},{
							xtype: 'combo',
							id: 'error_status',
							mode: 'local',
							triggerAction: 'all',
							editable: false,
							width: 130,
							value: 'ALL',
							store: new Ext.data.SimpleStore({
								fields: ['code', 'label'],
								data: [['ALL', 'Tất cả'], ['MISSING', 'Thiếu quẹt thẻ'], ['LATE_EARLY', 'Đi trễ về sớm'], ['WRONG_SHIFT', 'Sai ca'], ['HAS_OT', 'Có tăng ca']]
							}),
							valueField: 'code',
							displayField: 'label'
						}
		    	  	]	
		      	},{
		    	  xtype: 'toolbar',
		    	  id: 'secondtoolbar',
		    	  items:[{
					  xtype: 'tbtext',
					  text: 'From Date',
					  renderer: date_format
				  },{
					  xtype: 'datefield',
					  id: 'fromdate',
					  cls: 'x-btn-icon',
					  width : 85,
					  value: currentDate,
					  format: date_format_string
				  },'-',{
					  xtype: 'tbtext',
					  text: 'To Date'
				  },{
					  xtype: 'datefield',
					  id: 'todate',
					  cls: 'x-btn-icon',
					  width : 85,
					  value: currentDate,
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
				  },{
					  xtype: 'tbbutton',
					  text: 'Xuất',
					  cls:'x-btn-text-icon',
					  icon: './css/images/ext/export.png',
					  handler: function(){
						  var fromdate = grid_userworkhour.topToolbar.items.get('secondtoolbar').items.get('fromdate').getValue();
						  var todate = grid_userworkhour.topToolbar.items.get('secondtoolbar').items.get('todate').getValue();

						  if(fromdate == '' || todate == ''){
							  msg('Waring', 'Vui lòng chọn từ ngày đến ngày');
							  return;
						  }else{
							  fromdate = fromdate.dateFormat('d-m-Y');
							  todate = todate.dateFormat('d-m-Y');
						  }

						  var department = grid_userworkhour.topToolbar.items.get('firsttbar').items.get('department').getValue();
						  var employee_id = grid_userworkhour.topToolbar.items.get('firsttbar').items.get('employee_id').getValue();

						  window.location.href = 'ShiftAssignmentbyDept_Data.php' + '?action=export&employee_id='+employee_id+'&department_id='+department+'&from_date='+fromdate+'&to_date='+todate;

					  }
				  }
		    	  ]
		      },{
		    	  xtype: 'toolbar',
		    	  id: 'linktbar',
		    	  items:[{
					  xtype: 'tbtext',
					  text: 'Hiệu chỉnh nhanh:'
				  },{
					  xtype: 'tbbutton',
					  text: 'Nghỉ phép',
					  tooltip: 'Mở UserLeaveByDept.php',
					  handler: function(){ window.location.href = 'UserLeaveByDept.php'; }
				  },{
					  xtype: 'tbbutton',
					  text: 'Tăng ca',
					  tooltip: 'Mở OverTimeList.php',
					  handler: function(){ window.location.href = 'OverTimeList.php'; }
				  },{
					  xtype: 'tbbutton',
					  text: 'Kiểm tra ca',
					  tooltip: 'Mở ShiftDurationCheck.php',
					  handler: function(){ window.location.href = 'ShiftDurationCheck.php'; }
				  },'->',{
					  xtype: 'tbbutton',
					  text: 'Chuyển sang [B4] Tổng hợp công tháng',
					  handler: function(){ window.location.href = 'MonthlyTimesheetSummary.php'; }
				  }]
		      }]
		})
    });

	var doSearch = function(){

		fromdateParam = grid_userworkhour.topToolbar.items.get('secondtoolbar').items.get('fromdate').getValue();
		todateParam = grid_userworkhour.topToolbar.items.get('secondtoolbar').items.get('todate').getValue();

		if(fromdateParam == '' || todateParam == ''){
			msg('Waring', 'Vui lòng chọn từ ngày đến ngày');
			return;

		}else{
			fromdateParam = fromdateParam.dateFormat('d-m-Y');
			todateParam = todateParam.dateFormat('d-m-Y');
		}

		store_user.load();

	};

	function render_direction(value){
		if(value ==1)
			return 'In';
		return 'Out';
	}
	
	var cmDepartment = new Ext.grid.ColumnModel([{
		   header: DATE,
           dataIndex: 'ondate',
           width: 70,
		   renderer: date_format
        },{
	    	id:'attime',
	        header: AT_TIME,
	        dataIndex: 'attime',
	        width: 50
        },{
	        header: DIRECTION,
		   	dataIndex: 'direction',
			renderer: render_direction,
		   	width: 61
        }
    ]);
	cmDepartment.defaultSortable = true;

	var grid_log = new Ext.grid.EditorGridPanel({
        store: store_log,
        cm: cmDepartment,
        width:199,
        height:450,
		loadMask : true,
        trackMouseOver: true,
        clicksToEdit: click_to_edit,
        frame:true,
		style: 'padding-left:2',
        sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
		listeners: {
       		afteredit: function(e){
			
				if(locked == '1'){
					Ext.Msg.alert(ERROR, YOU_MUST_UNCHECK_LOCKED_COLUMN_TO_MODIFY);
					e.record.reject();
				}else{
					var conn = new Ext.data.Connection();
					
       				conn.request({
       					url: URL, 
						params:{
       						action: 'update',
       						type: 'log',
       						direction: e.record.id,
       						time: e.record.data.attime,
       						field: e.field,
       						value: e.value,
							userid: userSelected,
       						dateworked: dateWorkSelected
       					},//save success
       					success: function(resp,opt) {
       						var obj = Ext.util.JSON.decode(resp.responseText);
       						
       						if(obj.success == true){
       							e.record.commit();
       						}else{
       							Ext.Msg.alert(ERROR, YOU_MUST_UNCHECK_LOCKED_COLUMN_TO_MODIFY);
       							e.record.reject();
       						}	
       					},//save failure
       					failure: function(resp,opt){
       						e.record.reject();
       					}
       				});
       			}
       		}
        }
    });
	
	var pnl = new Ext.Panel({
		frame: true,
        labelAlign: 'left',
        title: SHIFT_ASSIGNMENT_BY_DEPARTMENT,
        bodyStyle:'padding:5px',
        width: 1130,
		renderTo: 'editor-shiftkeys',
        layout: 'column',
		items:[{
            width: 880,
            layout: 'fit',
            items: grid_userworkhour
        },{
			layout: 'fit',
			items: grid_log
		}]
	});
	
	function set_focus(s_id){
		try{
			var arr = ['department', 'fromdate', 'todate', 'employee_id'];
			for(i =0; i < arr.length; i++){
				if(arr[i] == s_id){
					break;
				}
			}
			if(i >= arr.length)
				return;
			grid_userworkhour.topToolbar.items.get(arr[i+1]).focus();
		}catch(e){}
		
	}

});
