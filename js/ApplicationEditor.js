
Ext.ux.IconCombo = Ext.extend(Ext.form.ComboBox, {
    initComponent:function() {
 
        Ext.apply(this, {
        	
        	tpl:  '<tpl for="."><center>'
                + '<div class="x-combo-list-item ux-icon-combo-item '
                + '}"><img style="padding-right:5px;width:40px;height:40px;" src="{'+this.iconClsField+'}"/>'
        //        + '{' + this.displayField + '}'
                + '</div></center></tpl>'
        	                 
        });
        
        // call parent initComponent
        Ext.ux.IconCombo.superclass.initComponent.call(this);
 
    }, // end of function initComponent
 
    onRender:function(ct, position) {
        // call parent onRender
        Ext.ux.IconCombo.superclass.onRender.call(this, ct, position);
 
        // adjust styles
        this.wrap.applyStyles({position:'relative'});
        this.el.addClass('ux-icon-combo-input');
 
        // add div for icon
        this.icon = Ext.DomHelper.append(this.el.up('div.x-form-field-wrap'), {
            tag: 'div', style:'position:absolute'
        });
    }, // end of function onRender
 
    setIconCls:function() {
        var rec = this.store.query(this.valueField, this.getValue()).itemAt(0);
        if(rec) {
			if (this.icon != null){
		            this.icon.className = 'ux-icon-combo-icon ' + rec.get(this.iconClsField);
				
			}
        }
    }, // end of function setIconCls
 
    setValue: function(value) {
        Ext.ux.IconCombo.superclass.setValue.call(this, value);
        this.setIconCls();
	
    } // end of function setValue
});
 
// register xtype
Ext.reg('iconcombo', Ext.ux.IconCombo);

Ext.onReady(function(){	
	var addnew = false;
	var new_inser_id_level = 0; 
	var insert_id_level = 0;
	var fm = Ext.form;
	var orderArray = new Array();
	var maxorder;
	var maxorderGroup;
	var maxorderFunction;
	var applicationfunctiongroupid;
	var applicationmoduleid;
	var array_image = new Array();
	var lantrans = "";
	var lantran = "";
	var grid_languagetrans;

	function renderIconModule(val) {
	    return '<img style="height:17;" src="css/images/module/' + val + '">';
	}

	function renderIconGroup(val) {
	    return '<img style="height:17;" src="css/images/group_function/' + val + '">';
	}
	
	function renderIconFunction(val) {
	    return '<img style="height:17;" src="css/images/function/' + val + '">';
	}
		
	var storeModuleImg = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            totalProperty: 'results', // The property which contains the total dataset size (optional)
            root: "rows", // The property which contains an Array of row objects
			  id: "imagefile",  // The property within each row object that provides an ID for the record (optional)
			  //fields: ['id', 'userid', 'realname', {name: 'otdate',type: 'date', dateFormat: 'Y-m-d'}, 'overtimeearly', 'overtimeearlytypeid', 'overtimelate', 'overtimelatetypeid', 'fromdatetime', 'todatetime', {name: 'approved', type:'boolean'}, 'userworkhourid']
			  fields: ['imagename','dir']
         }),
         proxy: new Ext.data.HttpProxy({
			url: 'ApplicationEditor_Data.php?type=image&action=module'
         }),
         autoLoad: true,
         sortInfo:{field:'imagename', direction:'ASC'}
	});
	
	var storeGrFunctionImg = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            totalProperty: 'results', // The property which contains the total dataset size (optional)
            root: "rows", // The property which contains an Array of row objects
			  id: "imagefile",  // The property within each row object that provides an ID for the record (optional)
			  //fields: ['id', 'userid', 'realname', {name: 'otdate',type: 'date', dateFormat: 'Y-m-d'}, 'overtimeearly', 'overtimeearlytypeid', 'overtimelate', 'overtimelatetypeid', 'fromdatetime', 'todatetime', {name: 'approved', type:'boolean'}, 'userworkhourid']
			  fields: ['imagename','dir']
         }),
         proxy: new Ext.data.HttpProxy({
			url: 'ApplicationEditor_Data.php?type=image&action=group_function'
         }),
         autoLoad: true,
         sortInfo:{field:'imagename', direction:'ASC'}
	});
	
	var storeFunctionImg = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            totalProperty: 'results', // The property which contains the total dataset size (optional)
            root: "rows", // The property which contains an Array of row objects
			  id: "imagefile",  // The property within each row object that provides an ID for the record (optional)
			  //fields: ['id', 'userid', 'realname', {name: 'otdate',type: 'date', dateFormat: 'Y-m-d'}, 'overtimeearly', 'overtimeearlytypeid', 'overtimelate', 'overtimelatetypeid', 'fromdatetime', 'todatetime', {name: 'approved', type:'boolean'}, 'userworkhourid']
			  fields: ['imagename','dir']
         }),
         proxy: new Ext.data.HttpProxy({
			url: 'ApplicationEditor_Data.php?type=image&action=function'
         }),
         autoLoad: true,
         sortInfo:{field:'imagename', direction:'ASC'}
	});
	
	var recordModule = new Ext.data.Record.create([
	                        	             'id',
	                        	             'applicationmodule',
	                        	             {name: 'hidden', type: 'boolean'} ,
	                        	             'displayorder',
	                        	             'comment',
	                        	             'maxorder'
	                        	             ]);
	
	var recordFunction = new Ext.data.Record.create([
	                                         'id',
	                                         'applicationmoduleid',
	                                         'applicationfunctiongroup',
	                                         'displayorder',
	                                         'imagefile',
	                                         'maxorderGroup',
	                                         'Action'
	                                         ]);
	var recordFunctionAssign = Ext.data.Record.create([
	                                         'id',
	                                         'applicationresourceid',
	                                         'displayorder',
	                                         'comment',
	                                         'maxorderFunction',
	                                         'applicationfunctiongroupid'
	                                         ]);	
		
	var storeImage = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            totalProperty: 'results', // The property which contains the total dataset size (optional)
            root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  //fields: ['id', 'userid', 'realname', {name: 'otdate',type: 'date', dateFormat: 'Y-m-d'}, 'overtimeearly', 'overtimeearlytypeid', 'overtimelate', 'overtimelatetypeid', 'fromdatetime', 'todatetime', {name: 'approved', type:'boolean'}, 'userworkhourid']
			  fields: ['id', 'imagefile']
         }),
         proxy: new Ext.data.HttpProxy({
			url: 'ApplicationEditor_Data.php?type=image&action=get'
         }),
         autoLoad: true
	});
	
	var storeResource = new Ext.data.Store({
		reader: new Ext.data.JsonReader({
            totalProperty: 'results', // The property which contains the total dataset size (optional)
            root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  //fields: ['id', 'userid', 'realname', {name: 'otdate',type: 'date', dateFormat: 'Y-m-d'}, 'overtimeearly', 'overtimeearlytypeid', 'overtimelate', 'overtimelatetypeid', 'fromdatetime', 'todatetime', {name: 'approved', type:'boolean'}, 'userworkhourid']
			  fields: ['id', 'applicationresourceid', 'applicationresource']
         }),
      proxy: new Ext.data.HttpProxy({
			url: 'ApplicationEditor_Data.php?type=resource&action=get'
		}),
		autoLoad: true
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
	   					url: 'ApplicationEditor_Data.php', params:{
	   						action: 'update',
	   						id: record.data.id,
	   						field: 'hidden',
	   						value: record.data.hidden ? 1: 0,
							type: 'module'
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
		        return '<div class="x-grid3-check-col'+(v?'-on':'')+' x-grid3-cc-'+this.id+'"> </div>';
		    }
		}
	
	var store_module = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  //fields: ['id', 'userid', 'realname', {name: 'otdate',type: 'date', dateFormat: 'Y-m-d'}, 'overtimeearly', 'overtimeearlytypeid', 'overtimelate', 'overtimelatetypeid', 'fromdatetime', 'todatetime', {name: 'approved', type:'boolean'}, 'userworkhourid']
			  fields: ['id', 'applicationmodule', 'sys', 'hidden', 'displayorder', 'comment', 'maxorder','imagename']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'ApplicationEditor_Data.php?type=module&action=get'
		}),
		autoLoad: true,
		listeners: {
			load: function(store, rec, e){
				if(rec.length != 0){
					rec.sort();
					maxorder = rec[rec.length - 1].data.maxorder;
				}else{
					maxorder = 1;
				}
			}	
		}
    });
	
	var store_function_group = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  //fields: ['id', 'userid', 'realname', {name: 'otdate',type: 'date', dateFormat: 'Y-m-d'}, 'overtimeearly', 'overtimeearlytypeid', 'overtimelate', 'overtimelatetypeid', 'fromdatetime', 'todatetime', {name: 'approved', type:'boolean'}, 'userworkhourid']
			  fields: ['id', 'applicationmoduleid', 'applicationfunctiongroup', 'displayorder', 'imagefile','maxorderGroup','Action']
           }),
		proxy: new Ext.data.HttpProxy({
			url: 'ApplicationEditor_Data.php?type=function&action=get'
		}),
		autoLoad: false,
		listeners: {
			load: function(store, rec, e){
				if(rec.length != 0){
					rec.sort();
					maxorderGroup = rec[rec.length - 1].data.maxorderGroup;
				}else{
					maxorderGroup = 1;
				}
			}	
		}
    });
	
	var store_function_assign = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
        	totalProperty: 'results', // The property which contains the total dataset size (optional)
        	root: "rows", // The property which contains an Array of row objects
        	id: "id",  // The property within each row object that provides an ID for the record (optional)
			  //fields: ['id', 'userid', 'realname', {name: 'otdate',type: 'date', dateFormat: 'Y-m-d'}, 'overtimeearly', 'overtimeearlytypeid', 'overtimelate', 'overtimelatetypeid', 'fromdatetime', 'todatetime', {name: 'approved', type:'boolean'}, 'userworkhourid']
        	fields: ['id', 'applicationresourceid', 'filename', 'displayorder', 'comment', 'maxorderFunction', 'applicationfunctiongroupid','imagename']
        }),
        proxy: new Ext.data.HttpProxy({
			url: 'ApplicationEditor_Data.php?type=functionassign&action=get'
		}),
		autoLoad: false,
		listeners: {
			load: function(store, rec, e){
				if(rec.length != 0){
					rec.sort();
					maxorderFunction = rec[rec.length - 1].data.maxorderFunction;
				}else{
					maxorderFunction = 1;
				}
			}	
		}
	});
	
	var checkColumn = new Ext.grid.CheckColumn({
	       header: HIDDEN,
	       dataIndex: 'hidden',
	       width: 45,
	       menuDisabled: true
	    });
	
	var cmModule = new Ext.grid.ColumnModel([{
		   header: MODULE_NAME,
		   dataIndex: 'applicationmodule',
	       menuDisabled: true,
	       width: 160,
	       editor: new fm.TextField({
	            allowBlank: false
	       })
     },checkColumn,{
	        header: ORDER,
	        dataIndex: 'displayorder',
	        labelAlign: 'center',
	        align: 'center',
	        resizable: false,
	        width: 50,
	        editor: new fm.NumberField({
	            allowBlank: false
	        })
     },{   	 
    	   header: ICON,
		   dataIndex: 'imagename',
		   sortable: false,
	       resizable: true,
	       align: 'center',
	       renderer: renderIconModule,
	       menuDisabled: true,
	       width: 125,
	       editor: new Ext.ux.IconCombo({
		    	  store: storeModuleImg,
		          displayField:'imagename',
		          valueField:'imagename',
		          iconClsField:'dir',
		          emptyText:'Select image',			          
		          typeAhead: true,
		          minListWidth:120,
		          triggerAction: 'all',
		          lazyRender:true,
		          mode: 'local',
		          listClass: 'x-combo-list-small'
	       	})  	 
     },{
		   header: NOTES,
		   dataIndex: 'comment',
		   sortable: false,
	       resizable: true,
	       menuDisabled: true,
	       width: 350,
	       editor: new fm.TextField({
	            allowBlank: false
	       })
     	}
    ]);
	
	cmModule.defaultSortable = true;
	
	var cmFunction = new Ext.grid.ColumnModel([{
		   header: FUNCTION_GROUP,
		   dataIndex: 'applicationfunctiongroup',
		   sortable: false,
	       resizable: false,
	       menuDisabled: true,
	       width: 150,
	       editor: new fm.TextField({
	            allowBlank: false
	       })
	},{
	        header: ORDER,
	        dataIndex: 'displayorder',
	        sortable: false,
	        resizable: true,
	        align: 'center',
	        menuDisabled: true,
	        width: 50,
	        editor: new fm.TextField({
	            allowBlank: false
	        })
	},{
		   header: ICON,
		   dataIndex: 'imagefile',
		   sortable: false,
	       resizable: true,
	       align: 'center',
	       renderer: renderIconGroup,
	       menuDisabled: true,
	       width: 125,
	       editor: new Ext.ux.IconCombo({
		    	  store: storeGrFunctionImg,
		          displayField:'imagename',
		          valueField:'imagename',
		          iconClsField:'dir',
		          emptyText:'Select image',
		          minListWidth:120,
		          typeAhead: true,	
		          triggerAction: 'all',
		          lazyRender:true,
		          mode: 'local',
		          listClass: 'x-combo-list-small'
	       	})
	       
		},{
			header: 'Action',
			store: store_function_group,
			dataIndex: 'Action',
			displayField:'Action',
			align: 'center',
			width: 50
		}
	]);
	
	var cmFunctionAssign = new Ext.grid.ColumnModel([{
			header: FUNCTION_NAME_FILE_NAME,
		    dataIndex: 'applicationresourceid',
		    sortable: false,
	        resizable: true,
	        menuDisabled: false,
	        width: 300,
	        editor: new fm.ComboBox({
		    	  	store: storeResource,
		            displayField:'applicationresource',
		            valueField: 'applicationresource',
		            emptyText:'Select resource and file name',
		            typeAhead: true,
		            triggerAction: 'all',
		            lazyRender:true,
					mode: 'local',
		            listClass: 'x-combo-list-small'
	       	})
	       
		}, {
			header: ORDER,
			dataIndex: 'displayorder',
			sortable: false,
			resizable: true,
			align : 'center',
			menuDisabled: false,
			width: 50,
			editor: new fm.TextField({
				allowBlank: false
			})
		},{
			header: ICON,
			dataIndex: 'imagename',
			sortable: false,
			resizable: true,
			align: 'center',
			renderer: renderIconFunction,
			menuDisabled: false,
			width: 125,
			editor: new Ext.ux.IconCombo({
		    	  store: storeFunctionImg,
		          displayField:'imagename',
		          valueField:'imagename',
		          iconClsField:'dir',
		          emptyText:'Select image',
		          minListWidth:120,
		          typeAhead: true,
		          triggerAction: 'all',
		          lazyRender:true,
		          mode: 'local',
		          listClass: 'x-combo-list-small'
	       	})
		
		}, {
			header: NOTES,
			dataIndex: 'comment',
			sortable: false,
			resizable: true,
			menuDisabled: false,
			width: 180,
			editor: new fm.TextField({
				allowBlank: false
			})
		}
	]);
	
	var grid_module = new Ext.grid.EditorGridPanel({
		title: 'Module',
    	id: 'grid_module',
        store: store_module,
        cm: cmModule,
        width: 415,
        height:495,
		loadMask : false,
        frame:true,
        trackMouseOver: false, 
        plugins: checkColumn,
        viewConfig: {
        	  scrollOffset: 0
        }, 
        sm: new Ext.grid.RowSelectionModel({
            singleSelect: true,
            listeners: {
                rowselect: function(sm, row, rec){
					if(rec.data.sys == 1){
						grid_module.topToolbar.items.get('btnRemove').disable();
					}else{
						grid_module.topToolbar.items.get('btnRemove').enable();
					}
					applicationmoduleid = rec.data.id;
					store_function_group.reload({params:{applicationmoduleid:rec.data.id}});
        		}
            }
        }),
        listeners: {
        	afteredit: function(e, rec){
        	var checkOrder = false;
        	
        	if(e.field == 'displayorder'){
        		
				for(var index = 0; index < e.grid.getStore().getTotalCount(); index++){
					if(e.value == orderArray[index]){
						checkOrder = true;
					}
				}
			}
        	
        	if(!checkOrder && e.value != 0){
        		
//        		if(maxorder < e.value){
//        			maxorder = e.value +1;
//        		}
	   			if(e.field != 'description' && e.value == ''){
	   				Ext.Msg.alert('Error', 'Data not empty');
					e.record.reject();
	   			}else{
	   				//send back to server
	   				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					if(insert_id_level == update_id){
						update_id = new_inser_id_level;
						e.record.id = new_inser_id_level;
						insert_id_level = 0;
						grid_module.topToolbar.items.get('add_country').enable();
					}	
					if (e.value > maxorder){
						maxorder = e.value;
					}
		   			conn.request({
		   				url: 'ApplicationEditor_Data.php', params:{
		   					action: 'update',
		   					id: update_id,
		   					field: e.field,
		   					value: e.value,
		   					type: 'module'
		   				},//save success
		   				success: function(resp,opt) {
		   					e.grid.getStore().commitChanges();
							
		   					var result = Ext.util.JSON.decode(resp.responseText);
							if(result.error){
								warning('Warning', result.error);
								e.record.reject();
							}else{
								e.record.commit();
				        		grid_module.topToolbar.items.get('add_country').enable();
							}	
		   				},//save failure
		   				failure: function(resp,opt){
		   					e.record.reject();
		   				}
		   			});
		   			
	   			}
   			}else{
   				e.record.reject();
   				Ext.Msg.alert('Error', 'Order must greater than zero and difference from others');
   			}
        }
		},
		keys: [{
				key: 46,
				fn: function(key,e){
				var sm = grid_module.getSelectionModel();
				var sel = sm.getSelected();
				if(sel.data.sys == 1)
					return;
				if (sm.hasSelection()){
					Ext.Msg.show({
					title: 'Confirm delete', 
					buttons: Ext.MessageBox.YESNO,
					msg: 'Are you sure to delete the module '+ sel.data.applicationfunctiongroup + '?',
					fn: function(btn){
						if (btn == 'yes'){
							 var conn = new Ext.data.Connection();
							 conn.request({
							 	url: 'ApplicationEditor_Data.php',
							 	params: {
							 		action: 'delete',
							 		id: sel.data.id,
									type: 'module'
							 	},
							 	success: function(resp,opt){
							 		var result = Ext.util.JSON.decode(resp.responseText);
									if(result.error){
										warning('Warning', result.error);
									}else{
										grid_module.getStore().commitChanges();
										grid_module.getStore().remove(sel);	
										grid_module.topToolbar.items.get('add_country').enable();
										grid_module.getStore().getById(sel.data.id).commit();
									}
							 	},
							 	failure: function(resp,opt){
							 		Ext.Msg.alert('Error', 'Unable to delete Work Shift');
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
	tbar:[{
		id: 'add_country',
		text: ADD_NEW,
		icon: './css/images/ext/table_add.png',
		cls: 'x-btn-text-icon',
		handler: function() {
			var conn = new Ext.data.Connection();
			conn.request({
				url: 'ApplicationEditor_Data.php',
				params: {
					action: 'insert',
					type: 'module'
				},
				success: function(resp,opt){
					var store = grid_module.getStore();
					var record = store.getAt(1);
					var result = Ext.util.JSON.decode(resp.responseText);
					var _shiftid = 0;
					insert_id_level = result.id;
					maxorder = result.maxorder;
					new_inser_id_level = insert_id_level;
					var newcountry = new recordModule({id: insert_id_level, applicationmodule: 'New Application Module',hidden: 0, displayorder: maxorder, comment:''});
					insert_id_level = newcountry.id;
					grid_module.getStore().insert(grid_module.getStore().getCount(), newcountry);
					grid_module.startEditing(grid_module.getStore().getCount()-1,0);
					grid_module.getStore().commitChanges();
	        		grid_module.topToolbar.items.get('add_country').disable();
				}
			});
		}
	}, {
		id: 'btnRemove',
		text: REMOVE,
		icon: './css/images/ext/table_delete.png',
		cls: 'x-btn-text-icon',
		handler: function() {
			var sm = grid_module.getSelectionModel();
			var sel = sm.getSelected();
			if (sm.hasSelection()){
				Ext.Msg.show({
					title: 'Confirm delete', 
					buttons: Ext.MessageBox.YESNO,
					msg: 'Are you sure to delete the Module ' + sel.data.applicationmodule + '?',
					fn: function(btn){
						if (btn == 'yes'){
							var conn = new Ext.data.Connection();
							conn.request({
								url: 'ApplicationEditor_Data.php',
							 	params: {
							 		action: 'delete',
									id: sel.data.id,
									type: 'module'
							 	},
							 	success: function(resp,opt){
									var result = Ext.util.JSON.decode(resp.responseText);
									if(result.error){
										warning('Warning', result.error);
									}else{
										grid_module.getStore().commitChanges();
										grid_module.getStore().remove(sel);	
										grid_module.topToolbar.items.get('add_country').enable();
									}
							 	},
							 	failure: function(resp,opt){
							 		//Ext.Msg.alert('Error', 'Unable to delete Work Shift');
									var result = Ext.util.JSON.decode(resp.responseText);
									if(result.error){
										warning('Warning', result.error);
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
	
	var grid_group_function = new Ext.grid.EditorGridPanel({
		title: FUNCTION_GROUPS,
    	id: 'grid_group_function',
        store: store_function_group,
        cm: cmFunction,
        width:370,
        height:495,
		loadMask : false,
        frame:true,
        trackMouseOver: false,  
        style: 'padding-left: 5px;',
        viewConfig: {
        	  scrollOffset: 0
        },sm: new Ext.grid.RowSelectionModel({
            singleSelect: true,
            listeners: {
                rowselect: function(sm, row, rec){
        			//applicationfunctiongroupid = rec.data.id;
        			//store_function_assign.reload({params:{applicationfunctiongroupid: applicationfunctiongroupid}});
            		//editFunctionWindow.show();
        		}
            }
        }),	
        listeners: {
        	cellclick: function(grid, rowIndex, columnIndex, e) {
        		
                var fieldName = grid.getColumnModel().getDataIndex(columnIndex); // Get field name
                if(fieldName=="Action"){
                	applicationfunctiongroupid = grid.getStore().getAt(rowIndex).data.id;
                	store_function_assign.reload({params:{applicationfunctiongroupid: applicationfunctiongroupid}});
            		editFunctionWindow.show();
                }
               
            }
        	/*rowdbclick: function(grid, row, e){
        		store_function_assign.reload({params:{applicationfunctiongroupid: applicationfunctiongroupid}});
        		editFunctionWindow.show();
        	}*/,
        	beforeedit: function(e){
        		for(var i = 0; i < e.grid.getStore().getCount(); i++){
        			orderArray[i] = e.grid.getStore().getAt(i).data.displayorder;
				}
        	},
        	afteredit: function(e){
    			var checkOrder = false;
            	if(e.field == 'displayorder'){
    				for(var index = 0; index < e.grid.getStore().getCount(); index++){
    					if(e.value == orderArray[index]){
    						checkOrder = true;	
    					}
    				}
    			}
            	//console.log(e.value);
            	if(!checkOrder && e.value != 0){
            		if(maxorderGroup < e.value){
            			maxorderGroup = e.value;
            		}
            		var conn = new Ext.data.Connection();
            		var update_id = e.record.id;
            		if(insert_id_level == update_id){
            			update_id = new_inser_id_level;
            			e.record.id = new_inser_id_level;
            			insert_id_level = 0;
            		}	
            		conn.request({
					url: 'ApplicationEditor_Data.php', params:{
					action: 'update',
					applicationmoduleid: applicationmoduleid,
					id: update_id,
					field: e.field,
					value: e.value,
					type: 'function'
					},//save success
					success: function(resp,opt) {
						var result = Ext.util.JSON.decode(resp.responseText);
//						maxorderGroup = result.maxorderGroup;
						if(result.error){
							warning('Warning', result.error);
							e.record.reject();
						}else{
							grid_group_function.topToolbar.items.get('add_function_group').enable();
							e.record.commit();
						}	
						
					},//save failure
					failure: function(resp,opt){
						e.record.reject();
					}
				});
    		
            	}else{
            		Ext.Msg.alert('Error', 'Order must greater than zero and difference from others');
       				e.record.reject();
       			}
			}
		},keys: [{
					key: 46,
					fn: function(key,e){
						var sm = grid_group_function.getSelectionModel();
						var sel = sm.getSelected();
						if (sm.hasSelection()){
							Ext.Msg.show({
								title: 'Confirm delete', 
								buttons: Ext.MessageBox.YESNO,
								msg: 'Are you sure to delete the function group '+ sel.data.applicationfunctiongroup + '?',
								fn: function(btn){
									if (btn == 'yes'){
										 //grid_workshift.getStore().remove(sel);
										 var conn = new Ext.data.Connection();
										 conn.request({
										 	url: 'ApplicationEditor_Data.php',
										 	params: {
										 		action: 'delete',
												id: sel.data.id,
												type: 'function'
										 	},
											 	success: function(resp,opt){
										 		var result = Ext.util.JSON.decode(resp.responseText);
												if(result.error){
													warning('Warning', result.error);
												}else{
													grid_group_function.getStore().remove(sel);
													grid_group_function.topToolbar.items.get('add_function_group').enable();
													maxorderGroup = result.maxorderGroup;
												}
										 	},
											 	failure: function(resp,opt){
										 		Ext.Msg.alert('Error', 'Unable to delete Function Group');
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
			],tbar:[{
			id: 'add_function_group',
			text: ADD_NEW,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'ApplicationEditor_Data.php',
					params: {
						action: 'insert',
						type: 'function',
						applicationmoduleid: applicationmoduleid
					},
					success: function(resp,opt){
						
						var store = grid_group_function.getStore();
						var record = store.getAt(0);
						var result = Ext.util.JSON.decode(resp.responseText);
						insert_id_level = result.id;
						maxorderGroup = result.maxorderGroup;
						if(maxorderGroup == ' ')
							maxorderGroup = 0;
						new_inser_id_level = insert_id_level;
						var newFunctionGroup = new recordFunction({id: insert_id_level, applicationfunctiongroup: 'New Function Group',displayorder: maxorderGroup, imagefile:'', Action:'Edit'});
						insert_id_level = newFunctionGroup.id;
						grid_group_function.getStore().insert(grid_group_function.getStore().getCount(), newFunctionGroup);
						grid_group_function.startEditing(grid_group_function.getStore().getCount()-1,0);
						grid_group_function.topToolbar.items.get('add_function_group').disable();
					}
				});
			}
		}, {
			id: 'btnRemoveFunction',
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_group_function.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: 'Confirm delete', 
						buttons: Ext.MessageBox.YESNO,
						msg: 'Are you sure to delete the Function Group ' + sel.data.applicationfunctiongroup + '?',
						fn: function(btn){
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
								conn.request({
									url: 'ApplicationEditor_Data.php',
								 	params: {
								 		action: 'delete',
										id: sel.data.id,
										type: 'function',
										applicationmoduleid: applicationmoduleid
								 	},
								 	success: function(resp,opt){
										var result = Ext.util.JSON.decode(resp.responseText);
										maxorderGroup = result.maxorderGroup;
										if(result.error){
											warning('Warning', result.error);
										}else{
											grid_group_function.getStore().remove(sel);	
											grid_group_function.topToolbar.items.get('add_function_group').enable();
										}
								 	},
								 	failure: function(resp,opt){
								 		//Ext.Msg.alert('Error', 'Unable to delete Work Shift');
										var result = Ext.util.JSON.decode(resp.responseText);
										if(result.error){
											warning('Warning', result.error);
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
	
	var grid_function_assignment = new Ext.grid.EditorGridPanel({
    	id: 'grid_function_assignment',
        store: store_function_assign,
        cm: cmFunctionAssign,
        width: 687,
        height:400,
		loadMask : false,
        frame: true,
        trackMouseOver: true,
        sm: new Ext.grid.RowSelectionModel({
            singleSelect: true
        }),
        listeners: {
			beforeedit: function(e){
				for(var i = 0; i < e.grid.getStore().getCount(); i++){
					orderArray[i] = e.grid.getStore().getAt(i).data.displayorder;
				}
			},
			afteredit: function(e){
				
				var checkOrderFunction = false;
            	if(e.field == 'displayorder'){
    				for(var index = 0; index < e.grid.getStore().getCount(); index++){
    					if(e.value == orderArray[index]){
    						checkOrderFunction = true;	
    					}
    				}
    			}
            	if(checkOrderFunction){
            		Ext.Msg.alert('Error', 'Order must difference from others');
       				e.record.reject();
            	}else if(e.value == 0 || e.value > 255){
            		Ext.Msg.alert('Error', 'Order must greater than zero and less than 256');
       				e.record.reject();
            	}else{
            		var conn = new Ext.data.Connection();
            		var update_id = e.record.id;
            		if(insert_id_level == update_id){
            			update_id = new_inser_id_level;
            			e.record.id = new_inser_id_level;
            			insert_id_level = 0;
            		}	
            		if(maxorderFunction < e.value){ 
            			maxorderFunction = e.value;
            		}
            		conn.request({
            			url: 'ApplicationEditor_Data.php', params:{
            				action: 'update',
            				id: update_id,
            				field: e.field,
            				value: e.value,
            				applicationfunctiongroupid: applicationfunctiongroupid,
            				type: 'functionassign'
						},
						success: function(resp,opt) {
							var result = Ext.util.JSON.decode(resp.responseText);
							if(result.error){
								warning('Warning', result.error);
								e.record.reject();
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
		}, keys: [{
				key: 46,
				handler: function() {
					var sm = grid_function_assignment.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: 'Confirm delete', 
							buttons: Ext.MessageBox.YESNO,
							msg: 'Are you sure to delete slected Function?',
							fn: function(btn){
								if (btn == 'yes'){
									var conn = new Ext.data.Connection();
									conn.request({
										url: 'ApplicationEditor_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'functionassign',
											applicationfunctiongroupid: applicationfunctiongroupid
									 	},
									 	success: function(resp,opt){
											var result = Ext.util.JSON.decode(resp.responseText);
											if(result.error){
												warning('Warning', result.error);
											}else{
												grid_function_assignment.getStore().remove(sel);	
											}
									 	},
									 	failure: function(resp,opt){
											var result = Ext.util.JSON.decode(resp.responseText);
											if(result.error){
												warning('Warning', result.error);
											}
									 	}
									 });
								}
							}
						});
					}
				}
			}],	tbar:[{
					id: 'btnAddFunction',
					text: ADD_NEW,
					icon: './css/images/ext/table_add.png',
					cls: 'x-btn-text-icon',
					handler: function() {
						
						var conn = new Ext.data.Connection();
						conn.request({
							url: 'ApplicationEditor_Data.php',
							params: {
								action: 'insert',
								type: 'functionassign',
								applicationfunctiongroupid: applicationfunctiongroupid
							},
							success: function(resp,opt){
								var result = Ext.util.JSON.decode(resp.responseText);
								insert_id_level = result.id;
								maxorderFunction = result.maxorderFunction;
								if(maxorderFunction == ' ')
									maxorderFunction = 0;
								//console.log(maxorderFunction);
								new_inser_id_level = insert_id_level;
								var newcountry = new recordFunction({id: insert_id_level, applicationresourceid: 'Employees - Users.php', displayorder: maxorderFunction, comment:''});
								insert_id_level = newcountry.id;
								grid_function_assignment.getStore().insert(grid_function_assignment.getStore().getCount(), newcountry);
								grid_function_assignment.startEditing(grid_function_assignment.getStore().getCount()-1,0);
								grid_function_assignment.getStore().commitChanges();
							}
						});
					}
				},{	id: 'btnRemoveFunctionAssign',
					text: REMOVE,
					icon: './css/images/ext/table_delete.png',
					cls: 'x-btn-text-icon',
					handler: function() {
						var sm = grid_function_assignment.getSelectionModel();
						var sel = sm.getSelected();
						if (sm.hasSelection()){
							
							Ext.Msg.show({
								title: 'Confirm delete', 
								buttons: Ext.MessageBox.YESNO,
								msg: 'Are you sure to delete slected Function?',
								fn: function(btn){
									if (btn == 'yes'){
										var conn = new Ext.data.Connection();
										conn.request({
											url: 'ApplicationEditor_Data.php',
										 	params: {
										 		action: 'delete',
												id: sel.data.id,
												type: 'functionassign',
												applicationfunctiongroupid: applicationfunctiongroupid
										 	},
										 	success: function(resp,opt){
												var result = Ext.util.JSON.decode(resp.responseText);
												if(result.error){
													warning('Warning', result.error);
												}else{
													grid_function_assignment.getStore().remove(sel);	
//													grid_function_assignment.topToolbar.items.get('add_function_group').enable();
												}
										 	},
										 	failure: function(resp,opt){
										 		//Ext.Msg.alert('Error', 'Unable to delete Work Shift');
												var result = Ext.util.JSON.decode(resp.responseText);
												if(result.error){
													warning('Warning', result.error);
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
	
	var pnl = new Ext.Panel({
		frame: true,
        labelAlign: 'left',
        title: MODULE_MANAGEMENT,
        bodyStyle:'padding:5px',
        width: 1200,
        height: 540,
		renderTo: 'application_management',
        layout: 'column',
		items:[{
            columnWidth: 0.65,
            layout: 'fit',
            items: grid_module
        },{
			layout: 'fit',
			columnWidth: 0.35,
			items: grid_group_function
		}]
	});
	
	var editFunctionWindow = new Ext.Window({
		title: FUNCTION_GROUPS,
		width: 700,
		closable: true,
		closeAction : 'hide',
		resizable: false,
		layout:'fit',
		draggable: true,
		items: [grid_function_assignment],
		listeners: {
			close: function(p){
				formClosed = true;
			}
		}
	});
	
	var cm = new Ext.grid.ColumnModel([	                          	     
              	    {	             	
              	    	 header: CODE,
                         dataIndex: 'languagetranslatecode',
                         width:150,
                         align: 'left',         
                         editor: new fm.TextField({            	           	            	
              	            allowBlank: true
              	        })
              	    
                      },{		   	           		  
                      	header: ENGLISH,
                      	dataIndex: 'en',
                          width: 150,
                          align: 'left',
                          editor: new fm.TextField({            	           	            	
              	            allowBlank: true
              	        })
                          
                      },{
                      	  header: VIETNAMESE,
                      	  dataIndex: 'vn',
                          width: 150,
                          align: 'left',
                          editor: new fm.TextField({            	           	            	
              	            allowBlank: true
              	        })
                          
                      },{
                      	header:JAPANESE,
                      	dataIndex:'jp',
                      	width: 150,
                      	align :'left',
                      	editor: new fm.TextField({            	           	            	
              	            allowBlank: true
              	        })
                      },
                  ]);	
	                              
	  cm.defaultSortable = true;
  	       
	  var store_languagetrans = new Ext.data.Store({
	      
	      reader: new Ext.data.JsonReader({
	            root: "rows", 
			  id: "languagetranslateid",  
			  fields: ['languagetranslateid','languagetranslatecode', 'en', 'vn','jp']
	      }),
	      proxy: new Ext.data.HttpProxy({
			url: 'LanguageTranslate_Data.php?action=translate'
		}),
		autoLoad: false,	
		sortInfo:{field:'languagetranslatecode', direction:'ASC'}
	    
	  });    
	                              
      grid_languagetrans = new Ext.grid.EditorGridPanel({
      	
          store: store_languagetrans,
          cm: cm,
          width:650,
          height:200,
          lazyRender:true,
  		  loadMask : true,
          trackMouseOver: true,
          frame:true,        
  		  listeners: {
  	   		afteredit: function(e){
      	    	  			    	
      			var conn = new Ext.data.Connection();

  				conn.request({
  					
     					url: 'LanguageTranslate_Data.php', params:{
     						action: 'update',
     						id: e.record.data.languagetranslateid,
     						field: e.field,
     						value: e.value
     					},
     					success: function(resp,opt) {
     						
    						var ms = Ext.util.JSON.decode(
      							resp.responseText
      						).msg; 
    						
    						if (ms == 'Duplicate'){
    							
    							msg(ERROR,THE_CODE+' '+ e.value +' '+IS_ALREADY_EXISTING);
    							e.record.reject();

  						}else{
  							
         						e.record.commit();
         						
         						if(newCell){
         							
         							e.grid.startEditing(newCell[0], newCell[1]);
         							
         						}
         						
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
  		})            	
      });        		
	                          
  //  grid_languagetrans.startEditing(grid_languagetrans.getStore().getCount()-1,0);
    
	var editLanguage = new Ext.Window({
		title: 'Language Translate',
		frame:true,
		//width: 700,
		closable: true,
		closeAction : 'hide',
		resizable: false,
		layout:'fit',
		draggable: true,
		items: [grid_languagetrans],
		listeners: {
			close: function(p){
				formClosed = true;
			}
		}
	});


	var gsm = grid_module.getSelectionModel();
	grid_module.on('cellcontextmenu', function(grid, rowIndex, cellIndex, e){ 

		if( typeof e == 'object') {
    		e.preventDefault();

		}else{
    		e = f;
    	}

		if(cellIndex > 0){
			return;
		}
       
		gsm.selectRow(rowIndex);
    	var selections = gsm.getSelections();
    	
    	if(selections){
    		lantrans = grid.getStore().getAt(rowIndex).data.applicationmodule;
			gridCtxMenu.show(e.getTarget(), 'tr-br?');
		}
		
	});
	
	gridCtxMenu = new Ext.menu.Menu({
    	id:'gridCtxMenu',    
        items: [{
    		id: 'gc_edit',
    		icon: './css/images/search.png',
    		text: 'Translate',
    		handler: function() {
    			
    			store_languagetrans.load({params:{lantrans : lantrans }});    			
    			editLanguage.show();
    			//console.log(grid_languagetrans.getStore().getCount());
    			setTimeout(function()
    					   {
    							grid_languagetrans.startEditing(0,0);
    					   }, 150);

			}
    	}]
    });
	
	var fsm = grid_group_function.getSelectionModel();
	grid_group_function.on('cellcontextmenu', function(grid, rowIndex, cellIndex, e){ 

		if( typeof e == 'object') {
    		e.preventDefault();

		}else{
    		e = f;
    	}

		if(cellIndex > 0){
			return;
		}
       
		fsm.selectRow(rowIndex);
    	var selections = fsm.getSelections();
    	
    	if(selections){
    		//console.log(grid.getStore().getAt(rowIndex).data);return;
    		lantran = grid.getStore().getAt(rowIndex).data.applicationfunctiongroup;
    		gridCtgMenu.show(e.getTarget(), 'tr-br?');
		}
		
	});
	
	gridCtgMenu = new Ext.menu.Menu({
    	id:'gridCtgMenu',    
        items: [{
    		id: 'gfc_edit',
    		icon: './css/images/search.png',
    		text: 'Translate',
    		handler: function() {
    			
    			store_languagetrans.load({params:{lantrans : lantran }});   			
    			editLanguage.show();
    			setTimeout(function()
 					   {
 							grid_languagetrans.startEditing(0,0);
 					   }, 150);
 
			}
    	}]
    });
	
	
});