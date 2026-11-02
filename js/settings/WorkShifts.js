Ext.onReady(function(){
	var addnew = false;
	var new_inser_id_level = 0; 
	var insert_id_level = 0;
	var time_format_string = 'H:i:s';
	var date_format_string = 'd/m/Y';
	// shorthand alias
	var fm = Ext.form;
	var levelRecord = Ext.data.Record.create([
			'id',
			'shiftid', 
			'shiftname',
			'workstart',
			'workend',
			'lunch_start',
			'lunch_end',
			'defaultotearlyid', 'defaultotlateid',
			'dayoff',
			'color',
			'active'
		]);

	function formdate_time(value){
		return value;
	}

	var store_overtime = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', {name: 'overtimename', mapping: 'overtimename1'}]
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=overtime',
			timeout: 600000
		}),
		autoLoad: true,
		listeners:{
			load:{
				fn: function(store, records, options){
					render_grid_level();
				}
			}
		},
		sortInfo:{field:'overtimename', direction:'ASC'}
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
   						field: 'dayoff',
   						value: record.data.dayoff ? 1: 0,
						type: 'workshifts'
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
	        return '<div class="approved-column x-grid3-check-col'+(v?'-on':'')+' x-grid3-cc-'+this.id+'">&#160;</div>';
	    }
	};
	
	Ext.grid.ActiveCheckColumn = function(config){
	    Ext.apply(this, config);
	    
	    if(!this.id){
	        this.id = Ext.id();
	    }
	    this.renderer = this.renderer.createDelegate(this);
	};

	Ext.grid.ActiveCheckColumn.prototype ={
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
   						field: 'active',
   						value: record.data.active ? 1: 0,
						type: 'workshifts'
   					},//save success
   					success: function(resp,opt){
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
	        return '<div class="approved-column x-grid3-check-col'+(v?'-on':'')+' x-grid3-cc-'+this.id+'">&#160;</div>';
	    }
	};
	
	var dayoffColumn = new Ext.grid.CheckColumn({
	       header: DAY_OFF,
	       dataIndex: 'dayoff',
	       width: 65,
	       menuDisabled: true
	    });
	
	var activeColumn = new Ext.grid.ActiveCheckColumn({
	       header: ACTIVE,
	       dataIndex: 'active',
	       width: 65,
	       menuDisabled: true
	    });
	
	function render_overtime(value){
		try{
			if(value == null || value == '')
				return '';
			return store_overtime.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.overtimename;
			
		}catch(e){}

	}

    var cm_level = new Ext.grid.ColumnModel([{
	    	id:'shiftid',
	        header: SHIFT_ID,
	        dataIndex: 'shiftid',
	        width: 60,
	        editor: new fm.NumberField({
	        	allowBlank: false
	        })
        },{
	        header: SHIFT_NAME,
		   	dataIndex: 'shiftname',
		   	width: 120,
			menuDisabled: true,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        },{
	        header: WORK_START,
		   	dataIndex: 'workstart',
		   	width: 75,
			renderer: formdate_time,
			menuDisabled: true,
		   	editor: new fm.TimeField({
		       allowBlank: false,
			   fieldLabel:TIME,
			   format: time_format_string
		   	})
        },{
	        header: WORK_END,
		   	dataIndex: 'workend',
		   	width: 75,
			renderer: formdate_time,
			menuDisabled: true,
		   	editor: new fm.TimeField({
		       allowBlank: false,
			   fieldLabel:TIME,
			   format: time_format_string
		   	})
        },{
			header: 'Nghỉ trưa từ',
			dataIndex: 'lunch_start',
			width: 75,
			renderer: formdate_time,
			menuDisabled: true,
			editor: new fm.TimeField({
				allowBlank: false,
				fieldLabel:TIME,
				format: time_format_string
			})
		},{
			header: 'Nghỉ trưa đến',
			dataIndex: 'lunch_end',
			width: 75,
			renderer: formdate_time,
			menuDisabled: true,
			editor: new fm.TimeField({
				allowBlank: false,
				fieldLabel:TIME,
				format: time_format_string
			})
		}, dayoffColumn,{
		   header: DEFAULT_OTE,
           dataIndex: 'defaultotearlyid',
		   renderer: render_overtime,
		   menuDisabled: true,
           width: 100,
		   editor: new fm.ComboBox({
               typeAhead: true,
               triggerAction: 'all',
               //transform:'shiftid',
			   displayField: 'overtimename',
			   valueField: 'id',
			   store: store_overtime,
			   mode: 'local',
               listClass: 'x-combo-list-small'
            })
        },{
		   header: DEFAULT_OTL,
           dataIndex: 'defaultotlateid',
           width: 100,
           align: 'left',
           menuDisabled: true,
		   renderer: render_overtime,
		   editor: new fm.ComboBox({
               typeAhead: true,
               triggerAction: 'all',
			   displayField: 'overtimename',
			   valueField: 'id',
			   store: store_overtime,
			   mode: 'local',
               listClass: 'x-combo-list-small'              
            })
        }
    ]);
     // by default columns are sortable
	cm_level.defaultSortable = true;
	    
    // create the Data Store
    var store = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'shiftid', 'shiftname', 'workstart', 'workend', 'lunch_start', 'lunch_end', 'defaultotearlyid', 'defaultotlateid', {name: 'dayoff', type: 'boolean'}, 'color', {name: 'active', type: 'boolean'}]
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=workshifts'
		}),
		autoLoad: true,
		sortInfo:{field:'shiftid', direction:'ASC'}
    });
        
    // create the editor grid
    var grid_workshift = new Ext.grid.EditorGridPanel({
    	title: WORK_SHIFT_MANAGEMENTS,
        store: store,
        cm: cm_level,
        width:855,
        height:300,
		loadMask : true,
        clicksToEdit: click_to_edit,
        trackMouseOver: false,
        frame:true,
		plugins: [dayoffColumn],
        listeners:{
       		afteredit: function(e){
       			
       			if(e.field != 'description' && e.value == ''){
       				Ext.Msg.alert(ERROR, DATA_NOT_EMPTY);
					e.record.reject();
					
       			}else{
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					
					if(insert_id_level == update_id){
						update_id = new_inser_id_level;
						e.record.id = new_inser_id_level;
						insert_id_level = 0;
						grid_workshift.topToolbar.items.get('add_country').enable();
					}
       				conn.request({
       					url: 'Settings_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'workshifts'
       					},//save success
       					success: function(resp,opt) {
       						var result = Ext.util.JSON.decode(resp.responseText);
       						
							if(result.error){
								warning('Warning', result.error);
								e.record.reject();
								
							}else{
								e.record.commit();	
							}
							
       					},	//save failure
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
		keys:[{
				key: 46,
				fn: function(key,e){
					var sm = grid_workshift.getSelectionModel();
					var sel = sm.getSelected();
					
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+WORK_SHIFT+' '+ sel.data.shiftid + '?',
							fn: function(btn){
								
								if (btn == 'yes'){
									 //grid_workshift.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params:{
									 		action: 'delete',
											id: sel.data.id,
											type: 'workshifts'
									 	},
									 	success: function(resp,opt){
									 		var result = Ext.util.JSON.decode(resp.responseText);
									 		
											if(result.error){
												warning(WARNING, result.error);
												
											}else{
												grid_workshift.getStore().remove(sel);	
											}
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+WORK_SHIFT);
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
				
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'Settings_Data.php',
					params:{
						action: 'insert',
						type: 'workshifts'
					},
					success: function(resp,opt){
						var result = Ext.util.JSON.decode(resp.responseText);
						var _shiftid = 0;
						insert_id_level = result.id;
						
						if(result.shiftid){
							_shiftid = result.shiftid; 
						}
						addnew = true;
						new_inser_id_level = insert_id_level;
						var newcountry = new levelRecord({id: insert_id_level, shiftid: _shiftid, shiftname: 'New Shift Name', workstart: new Date().dateFormat(time_format_string), workend: new Date().dateFormat(time_format_string), defaultotearlyid: 1, defaultotlateid: 1, dayoff: 0, color: '', active: 0})
						insert_id_level = newcountry.id;

						grid_workshift.getStore().insert(grid_workshift.getStore().getCount(), newcountry);
						grid_workshift.startEditing(grid_workshift.getStore().getCount()-1,0);
						grid_workshift.topToolbar.items.get('add_country').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function(){
				var sm = grid_workshift.getSelectionModel();
				var sel = sm.getSelected();
				
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+WORK_SHIFT+' '+ sel.data.shiftid + '?',
						fn: function(btn){
							
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params:{
									 		action: 'delete',
											id: sel.data.id,
											type: 'workshifts'
									 	},
									 	success: function(resp,opt){
											var result = Ext.util.JSON.decode(resp.responseText);
											
											if(result.error){
												warning(WARNING, result.error);
												
											}else{
												grid_workshift.getStore().remove(sel);	
											}
									 	},
									 	failure: function(resp,opt){
											var result = Ext.util.JSON.decode(resp.responseText);
											
											if(result.error){
												warning(WARNING, result.error);
											}
									 	}
									 });
							}
						}
					});
				}
			}
		}]
    });
    
	function render_grid_level(){
		 grid_workshift.render('editor-workshifts');
	}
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
})