Ext.onReady(function(){
	
	Ext.QuickTips.init();
	var insert_id = 0;
	var date_format_string = 'd/m/Y';
	var today = new Date().getDate();
	var currentMonth = new Date().getMonth() + 1;
	var currentYear = new Date().getFullYear();
	var fm = Ext.form;
	
	var currentDate = today + '/' + currentMonth + '/' + currentYear;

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
    };

    var storeAllowanceType = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              root: "rows", 
			  id: "allowancetypeid", 
			  fields: ['typeid', 'typename']
           }),
           autoLoad: true,
        proxy: new Ext.data.HttpProxy({
			url: 'AllowanceManagement_Data.php?action=allowancetype'
		})
    });
	 
    function render_allowancetype(value){
		try{
			if(value == null || value == '' || value==0){
				return '';
			}
			return storeAllowanceType.queryBy(function(rec){
				return rec.data.typeid == value;
			}).itemAt(0).data.typename;
		}catch(e){}
	}
    
	var cm = new Ext.grid.ColumnModel({
		columns: [{
			header: EMPLOYEE_ID,
	        dataIndex: 'userid',
	        width: 90,
	        align: 'center'
	    },{
			header: FULL_NAME,
			dataIndex: 'fullname',
			width: 120,
			align: 'left'
		},{
            header: ALLOWANCE_TYPE,
            dataIndex: 'allowancetypeid',
            width: 200,
			editable: !readOnly,
            renderer: render_allowancetype,
            editor: new fm.ComboBox({
                store: storeAllowanceType,
                displayField: 'typename',
                valueField: 'typeid',
                typeAhead: true,
                triggerAction: 'all',
                lazyRender:true,
                mode: 'local',
                listClass: 'x-combo-list-small'
            })
        },{
			header: FROM_DATE,
	        dataIndex: 'fromdate',
	        width: 80,
			editable: !readOnly,
	        renderer: formatDate,
	        editor: new Ext.form.DateField({
	     	   allowBlank: false, 
	     	   format: date_format_string
	         })
	    },{
			header: TO_DATE,
	        dataIndex: 'todate',
	        width: 80,
			editable: !readOnly,
	        renderer: formatDate,
	        editor: new Ext.form.DateField({
	     	   allowBlank: false, 
	     	   format: date_format_string
	         })
	    },{
            header: ALLOWANCES_AMOUNT,
            dataIndex: 'amount',
            width: 130,
            align: 'center',
			editable: !readOnly,
            renderer: formatNumber,
            editor: new Ext.form.NumberField({
                allowBlank: false
            })
        },{
            header: NOTES,
            dataIndex: 'comment',
            width: 170,
			editable: !readOnly,
            align: 'left',
            editor: new Ext.form.TextField({
                allowBlank: false
            })
        }
    ]});
	
	cm.defaultSortable = true;
	
	var store = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              root: "rows", 
			  id: "id", 
			  fields: ['id', 'userid', 'fullname', 'allowancetypeid', {name:'fromdate', type:'date',dateFormat:'Y-m-d'}, {name:'todate', type:'date',dateFormat:'Y-m-d'}, 'amount','comment']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'AllowanceManagement_Data.php'
		}),
        autoLoad: false
    });
	
	var toolbar =new Ext.PagingToolbar({
		    store: store,
			id: 'pagin_toolbar'
		});
	
	var grid_allowance = new Ext.grid.EditorGridPanel({
    	id: 'gridAllowance',
    	title: ALLOWANCE_MANAGEMENT,
        store: store,
		renderTo:'allowance',
        cm: cm,
        width: 900,
        height:450,
        loadMask : false,
		trackMouseOver: false,
        frame:true,
        listeners: {
       		afteredit: function(e){
       			if(e.field == 'fromdate' && ((e.value == '') || (e.value.dateFormat('d/m/Y') == '01/01/1970'))){               				
					e.record.reject();
					Ext.Msg.show({
						title: ERROR + DATA,
						buttons: Ext.MessageBox.OKCANCEL,
						msg: FROM_DATE+' '+ MUST_BE_DIFFERENCE+' '+ '01/01/1970',
						fn: function(btn){
							if (btn == 'ok'){
								grid_allowance.startEditing(0,0);
							}
						}
					});
       			}else{
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					var post_data = e.value;
					if(e.field == 'fromdate' || e.field == 'todate'){
						post_data = e.value.dateFormat('Y-m-d');
					}

       				conn.request({
       					url: 'AllowanceManagement_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: post_data
       					},
       					success: function(resp,opt) {
       						var msg = Ext.util.JSON.decode(
        							resp.responseText
        						).msg;
        						if (msg == 'Duplicate'){
        							Ext.Msg.show({
            							title: ERROR + DATE,
            							buttons: Ext.MessageBox.OK,
            							msg: DATE + post_data +ALREADY_EXIST,
            							fn: function(btn){
            								if (btn == 'ok'){
            									e.record.reject();
            								}
            							}
            						});
        						}else{
               						e.record.commit();
        						}
       					},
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
					var sm = grid_allowance.getSelectionModel();
					var sel = sm.getSelected();
					var fromdate = formatDate(sel.data.fromdate);
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE,
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+ ALLOWANCE + ' ' + ON_DATE + ' '+ fromdate + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'AllowanceManagement_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id
									 	},
									 	success: function(resp,opt){
									 		grid_allowance.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
											Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+ALLOWANCE);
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
			text: ALLOWANCE_TYPE
		},'-',
		new Ext.form.ComboBox({
  			id:'allowancetype',
  			store: storeAllowanceType,
  			typeAhead: true,
  			mode: 'local',
  			triggerAction: 'all',
  			emptyText: ALLOWANCE_TYPE,
  			selectOnFocus:true,
  			displayField:'typename',
  			valueField: 'typeid',
  			editable: false,
  			width:120
		}),'-',{
			xtype: 'tbtext',
			text: EMPLOYEE_ID
		},'-',{
			xtype: 'textfield',
			id: 'employee_id',
			width: 100,
			listeners: {
				specialkey: function(s, e){
					if(e.getKey() == Ext.EventObject.ENTER){
						doSearch();
					}
				}
			}
		},'-',{
			xtype: 'tbbutton',
			text: FIND,
			id: 'btfind',
			tooltip: 'Filter Employee',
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
            	var employeeID = grid_allowance.topToolbar.items.get('employee_id').getValue();
				if (employeeID == '' || employeeID == null){
					Ext.Msg.alert(ERROR, PLEASE_ENTER+' '+EMPLOYEE_ID);
					return;
				}
        		
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'AllowanceManagement_Data.php',
					params: {
						action: 'insert',
						EmployeeID: employeeID
					},
					success: function(resp,opt){
						var msg = Ext.util.JSON.decode(
							resp.responseText
						);
						
						if(msg.success == false && msg == 'not exists'){
                            Ext.Msg.show({
                                title: ERROR+ADD_NEW,
                                buttons: Ext.MessageBox.CANCEL,
                                msg: EMPLOYEE + DOES_NOT_EXIST
                            });
                        }else{
    						insert_id = Ext.util.JSON.decode(
    							resp.responseText
    						).id;
    						store.load();
    						grid_allowance.startEditing(0,0);
						}
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
    			var sm = grid_allowance.getSelectionModel();
				var sel = sm.getSelected();
                if(sel) {
                    var fromdate = formatDate(sel.data.applieddate);
                    Ext.Msg.show({
                        title: CONFIRM_DELETE,
                        buttons: Ext.MessageBox.YESNO,
                        msg: ARE_YOU_SURE_TO_DELETE_THE+' '+ ALLOWANCE + ' ' + ON_DATE + ' '+ fromdate + '?',
                        fn: function (btn) {
                            if (btn == 'yes') {
                                var conn = new Ext.data.Connection();
                                conn.request({
                                    url: 'AllowanceManagement_Data.php',
                                    params: {
                                        action: 'delete',
                                        id: sel.data.id
                                    },
                                    success: function (resp, opt) {
                                        grid_allowance.getStore().remove(sel);
                                    },
                                    failure: function (resp, opt) {
                                        Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+ALLOWANCE);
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
		var EmployeeID = grid_allowance.topToolbar.items.get('employee_id').getValue();
		var allowanceType = grid_allowance.topToolbar.items.get('allowancetype').getValue();
		
		if(EmployeeID == ''){
			Ext.Msg.show({
                title: ERROR,
                buttons: Ext.MessageBox.CANCEL,
                msg: PLEASE_ENTER+' '+EMPLOYEE_ID
            });
		}
		
		if(EmployeeID != ''){
			store.baseParams.EmployeeID = EmployeeID;
		}
		if(allowanceType != ''){
			store.baseParams.allowanceType = allowanceType;
		}
		store.baseParams.action = 'get';
    });
	
	function doSearch(){
		store.load();
	}

});