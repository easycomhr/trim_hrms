Ext.onReady(function(){
	//var date_format_string = 'd/m/Y';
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
   					url: 'EmployeeFamily_Data.php', params:{
   						action: 'approved',
   						id: record.data.id,
   						field: 'tax',
   						value: record.data.tax ? 1: 0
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
			
//			if(userid != 'admin')
//				return '<div class="approved-column x-grid3-check-col'+(v?'-on':'')+' x-grid3-cc-">&#160;</div>';;
	        p.css += ' x-grid3-check-col-td'; 
	        return '<div class="approved-column x-grid3-check-col'+(v?'-on':'')+' x-grid3-cc-'+this.id+'">&#160;</div>';
	        
			//return '<input class="x-row-checkbox" type="checkbox">';

	    }
	};
	
	var checkColumn = new Ext.grid.CheckColumn({
       header: TAX_DEDUCT,
       dataIndex: 'tax',
       width: 90
    });
	
	function formatDate(value){
		try{
			return value ? ( (value.dateFormat(date_format_string) != '01/01/1970' && value.dateFormat(date_format_string) != '31/12/1969') ? value.dateFormat(date_format_string):'' ) : '';
		}catch(e){}
    };
	var addnew = false;
	var new_inser_id = 0; 
	var insert_id = 0;
	// shorthand alias
	var fm = Ext.form;
	var family = Ext.data.Record.create([
			'id',
			'familyrelationid',
			'familyrelation',
			'nameofrelatives',
			'birthday',
			'carrier',
			'tax',
			'notes',
			'taxcodeeffectivedate'
		]);
	var storeFamily = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              //totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'familyrelation']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeFamily_Data.php?combofamily=familyname'
		}),
		autoLoad: true
    });
	storeFamily.on('load', function(){
		Ext.getCmp('gridFamily').getStore().reload(); 
	})
	
	function render_family_name(value){
		try{
			if(value == null || value == '')
				return '';
			return storeFamily.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.familyrelation;
		}catch(e){}

	}
	
	/* ---------------Group------------------- */
    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cm = new Ext.grid.ColumnModel([{
    	header: NAME,
	    dataIndex: 'nameofrelatives',
	    width: 140,
	    editor: new fm.TextField({
        	allowBlank: true
        })
    },{	        
    	header: BIRTH_DAY,
	    dataIndex: 'birthday',
	    width: 90,
	    renderer: formatDate,
	    editor: new fm.DateField({
	    	   allowBlank: true, 
	    	   format: date_format_string
	    })
    },{     
    	id: 'familyrelation',
    	header: RELATION,
        dataIndex: 'familyrelationid',
        width: 110,
        renderer: render_family_name,
        editor: new fm.ComboBox({
            store: storeFamily,
            displayField:'familyrelation',
            valueField: 'id',
            emptyText:SELECT_A_STATE,
            typeAhead: true,
            triggerAction: 'all',
            lazyRender:true,
			mode: 'local',
            listClass: 'x-combo-list-small'
        })
    },checkColumn,{
    	header: EFFECTIVE_DATE,
	    dataIndex: 'taxcodeeffectivedate',
	    width: 100,
	    align: 'left',
	    renderer: formatDate,
	    editor: new fm.DateField({
	    	   allowBlank: true, 
	    	   format: date_format_string
	    })
    },{
    	header: NOTES,
	    dataIndex: 'notes',
	    width: 165,
	    align: 'left',
	    editor: new fm.TextField({
        	allowBlank: true
        })
    }
    ]);
     // by default columns are sortable
	cm.defaultSortable = true;

	    
    // create the Data Store
    var store = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'familyrelationid', 'familyrelation', 'nameofrelatives',{name:'birthday', type:'date',dateFormat:'Y-m-d'}, 'carrier', {name: 'tax', type: 'boolean'}, 'notes', {name:'taxcodeeffectivedate', type:'date',dateFormat:'Y-m-d'}]
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeFamily_Data.php?EmployeeID=' + EmployeeID
		}),
		autoLoad: true
    });  
           
    
    // create the editor grid
    var grid = new Ext.grid.EditorGridPanel({
    	id: 'gridFamily',
    	title: '',
        store: store,
        cm: cm,
        renderTo: 'editor-family',
        width:727,
        height:420,
        frame:true,
		loadMask : true,
		plugins:checkColumn,
		clicksToEdit: click_to_edit,
        trackMouseOver: true,
        listeners: {
       		afteredit: function(e){
		    	if (read_only){
					e.record.reject();
					return;
				}
       			if(e.field == 'birthday' && e.value == ''){
       				Ext.Msg.alert(ERROR, DATA_NOT_EMPTY);
					e.record.reject();
       			}else{
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					if(e.field == 'birthday' || e.field == 'taxcodeeffectivedate'){
						post_data = e.value ? e.value.dateFormat('Y-m-d') : '0000-00-00';
					}else{
						post_data = e.value;
					}	
					if(insert_id == update_id){
						update_id = new_inser_id;
						e.record.id = new_inser_id;
						insert_id = 0;
//						grid.bottomToolbar.items.get('add_family').enable();
						
					}
       				conn.request({
       					url: 'EmployeeFamily_Data.php?EmployeeID=' + EmployeeID, params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: post_data
       					},//save success
       					success: function(resp,opt) {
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
		keys: [
			{
				key: 46,
				fn: function(key,e){
					if (read_only){
						return;
					}
					var sm = grid.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+FAMILY+' '+ sel.data.familyrelation + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'EmployeeFamily_Data.php?EmployeeID=' + EmployeeID,
									 	params: {
									 		action: 'delete',
											id: sel.data.id
									 	},
									 	success: function(resp,opt){
									 		grid.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+FAMILY);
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
        bbar: [{
			id: 'add_family',
			text: ADD_NEW,
			disabled: (read_only)? true : false,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'EmployeeFamily_Data.php',
					params: {
						action: 'insert',
						EmployeeID: EmployeeID
					},
					success: function(resp,opt){
						insert_id = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id = insert_id;
						
						var newfamily = new family({id: insert_id, familyrelationid: '1',nameofrelatives: '',birthday:'',carrier:'', tax: 1})
						insert_id = newfamily.id;

						grid.getStore().insert(grid.getStore().getCount(), newfamily);
						grid.startEditing(grid.getStore().getCount()-1,0);
//						grid.bottomToolbar.items.get('add_family').disable();
						
					}
				});
			}
		},{
			text: REMOVE,
			disabled: (read_only)? true : false,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+FAMILY+' '+ sel.data.familyrelation + '?',
						fn: function(btn){
							if (btn == 'yes'){
								 //grid.getStore().remove(sel);
								 var conn = new Ext.data.Connection();
								 conn.request({
								 	url: 'EmployeeFamily_Data.php?EmployeeID=' + EmployeeID,
								 	params: {
								 		action: 'delete',
										id: sel.data.id
								 	},
								 	success: function(resp,opt){
								 		grid.getStore().remove(sel);
								 	},
								 	failure: function(resp,opt){
								 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+FAMILY);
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
    grid.render();
	
	/* ---------------/Group------------------- */
})