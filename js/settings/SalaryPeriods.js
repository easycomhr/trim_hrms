Ext.onReady(function(){
	var addnew = false;
	var new_inser_id_salary = 0; 
	var insert_id_salary = 0;
	// shorthand alias
	var fm = Ext.form;

	var skillSalary = Ext.data.Record.create([
			'id',
			'salaryperiodname', 
			'fromdate', 
			'todate',
			'standardworkingday',
			'is_month13',
			'is_lock'
		]);

 	function formatDate(value){
		return value ? value.dateFormat(date_format_string) : '';
    }

	Ext.grid.CheckColumn.prototype ={
		init : function(grid){
			this.grid = grid;
			this.grid.on('render', function(){
				var view = this.grid.getView();
				view.mainBody.on('mousedown', this.onMouseDown, this);
			}, this);
		},

		onMouseDown : function(e, t){
			if(t.className && t.className.indexOf('x-grid3-cc-'+this.id) != -1){
				e.stopEvent();
				var index = this.grid.getView().findRowIndex(t);
				var record = this.grid.store.getAt(index);
				record.set(this.dataIndex, !record.data[this.dataIndex]);

				var conn = new Ext.data.Connection();
				conn.request({
					url: 'Settings_Data.php', params:{
						action: 'update',
						id: record.data.id,
						field: this.dataIndex,
						value: record.data[this.dataIndex] ? 1: 0,
						type: 'salaryperiods'
					},
					success: function(resp,opt) {

						var result = Ext.util.JSON.decode(
							resp.responseText
						);

						record.commit();
					},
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

	var isMonth13Col = new Ext.grid.CheckColumn({
		header: 'Tháng 13',
		dataIndex: 'is_month13',
		align: 'center',
		width: 70
	});

	var isLockCol = new Ext.grid.CheckColumn({
		header: 'Khóa',
		dataIndex: 'is_lock',
		align: 'center',
		width: 70
	});

    var cm_level = new Ext.grid.ColumnModel([{
	    	id:'salaryperiodname',
	        header: PERIOD,
	        dataIndex: 'salaryperiodname',
	        width: 310,
	        editor: new fm.TextField({
	        	allowBlank: false
	        })
        },{
	        header: FROM_DATE,
		   	dataIndex: 'fromdate',
		   	width: 140,
			renderer: formatDate,
		   	editor: new fm.DateField({
		       allowBlank: false,
			   format: date_format_string,
               minValue: '01/01/2000'
		   	})
        },{
	        header: TO_DATE,
		   	dataIndex: 'todate',
			renderer: formatDate,
		   	width: 140,
		   	editor: new fm.DateField({
		       allowBlank: false,
			   format: date_format_string,
               minValue: '01/01/2000'
		   	})
        },{
	        header: WORKING_DAY,
		   	dataIndex: 'standardworkingday',
		   	width: 100,
		   	editor: new fm.NumberField({
		       allowBlank: false
		   	})
        },isMonth13Col, isLockCol
    ]);
     // by default columns are sortable
	cm_level.defaultSortable = true;

    var store = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'salaryperiodname', {name: 'fromdate',type: 'date', dateFormat: 'Y-m-d'}, {name: 'todate',type: 'date', dateFormat: 'Y-m-d'}, 'standardworkingday', 'is_month13', 'is_lock']
           }),
        proxy: new Ext.data.HttpProxy({
			url: GET_MASTER_DATA_URL + '?action=getPeriod'
		}),
		autoLoad: true,
		sortInfo:{field:'salaryperiodname', direction:'ASC'}
    });

    // create the editor grid
    var grid_salary = new Ext.grid.EditorGridPanel({
    	id: 'gridSalary',
    	title: SALARY_PERIOD_MANAGEMENTS,
        store: store,
        cm: cm_level,
        renderTo: 'editor-salaryperiods',
        width:855,
        height:300,
		loadMask : true,
        clicksToEdit: click_to_edit,
        trackMouseOver: true,
        frame:true,
		plugins:[isMonth13Col, isLockCol],
        listeners:{
       		afteredit: function(e){
       			
       			if(e.field != 'description' && e.value == ''){
       				Ext.Msg.alert(ERROR, DATA_NOT_EMPTY);
					e.record.reject();
       			
       			}else{
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					
					if(insert_id_salary == update_id){
						update_id = new_inser_id_salary;
						e.record.id = new_inser_id_salary;
						insert_id_salary = 0;
						grid_salary.topToolbar.items.get('add_country').enable();
					}

					var postData = (e.field == 'fromdate' || e.field == 'todate') ? e.value.dateFormat('Y-m-d'): e.value;
       				conn.request({
       					url: 'Settings_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: postData,
       						type: 'salaryperiods'
       					},//save success
       					success: function(resp,opt){
       						e.record.commit();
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
		keys: [{
				key: 46,
				fn: function(key,e){
					var sm = grid_salary.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+SALARY_PERIOD+' '+ sel.data.salaryperiodname + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid_salary.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'salaryperiods'
									 	},
									 	success: function(resp,opt){
									 		grid_salary.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+SALARY_PERIOD);
									 	}
									 });
								}
							}
						});
					}
				},
				ctrl:false,
				stopEvent:true
			}],
        tbar: [{
			id: 'add_country',
			text: ADD_NEW,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function(){
				//addNewSalaryPeriod(this);
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'Settings_Data.php',
					params:{
						action: 'insert',
						type: 'salaryperiods'
					},
					success: function(resp,opt){
						insert_id_salary = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id_salary = insert_id_salary;
						var current_date = new Date();
						var newcountry = new skillSalary({id: insert_id_salary, salaryperiodname: current_date.format('F'),fromdate: current_date,todate:current_date, standardworkingday:'24', is_month13:0, is_lock:0})
						insert_id_salary = newcountry.id;

						grid_salary.getStore().insert(grid_salary.getStore().getCount(), newcountry);
						grid_salary.startEditing(grid_salary.getStore().getCount()-1,0);
						grid_salary.topToolbar.items.get('add_country').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function(){
				var sm = grid_salary.getSelectionModel();
				var sel = sm.getSelected();
			
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+SALARY_PERIOD+' ' + sel.data.salaryperiodname + '?',
						fn: function(btn){
							
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'salaryperiods'
									 	},
									 	success: function(resp,opt){
									 		grid_salary.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+SALARY_PERIOD);
									 	}
									 });
							}
						}
					});
				}
			}
		}]
    });
	// render it
    grid_salary.render();
});