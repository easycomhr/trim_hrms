Ext.onReady(function(){
	var addnew = false;
	var new_inser_id_country = 0; 
	var insert_id_country = 0;
	// shorthand alias
	var fm = Ext.form;
	var countryRecord = Ext.data.Record.create([
			'id',
			'country', 
			'abbreviation', 
			'countryareacode'
		]);
	/* ---------------country------------------- */
    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cm_country = new Ext.grid.ColumnModel([{
	    	id:'country',
	        header: COUNTRIES,
	        dataIndex: 'country',
	        width: 435,
	        editor: new fm.TextField({
	        	allowBlank: false
	        })
        },{
	        header: ABBREVIATION,
		   	dataIndex: 'abbreviation',
		   	width: 290,
		   	editor: new fm.TextField({
		       allowBlank: false
		   	})
        },{
           id:'countryareacode',
		   header: AREA_CODE,
           dataIndex: 'countryareacode',
           width: 100,
           align: 'left',
           editor: new fm.NumberField({
               allowBlank: true
           })
        }
    ]);
     // by default columns are sortable
	cm_country.defaultSortable = true;

	    
    // create the Data Store
    var store = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'country', 'abbreviation', 'countryareacode']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=countries'
		}),
		autoLoad: false,
        remoteSort: true,
		sortInfo: {field:'country', direction:'ASC'}
    });
    store.on('beforeload', function(){
        store.baseParams.pageSize = 12;
    })
    store.load({params:{start: 0, limit: 12}});
    // create the editor grid
    var grid_country = new Ext.grid.EditorGridPanel({
    	
    	title: COUNTRY_MANAGEMENTS,
        store: store,
        cm: cm_country,
        renderTo: 'editor-countries',
        width:855,
        height:300,
		loadMask : true,
        clicksToEdit: click_to_edit,
        trackMouseOver: true,
        frame:true,
        bbar: new Ext.PagingToolbar({
            store: store,
            pageSize: 12
        }),
        listeners: {
       		afteredit: function(e){
       			
       			if(e.field != 'description' && e.value == ''){
       				Ext.Msg.alert(ERROR, DATA_NOT_EMPTY);
					e.record.reject();
       			
       			}else{
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					
					if(insert_id_country == update_id){
						update_id = new_inser_id_country;
						e.record.id = new_inser_id_country;
						insert_id_country = 0;
						grid_country.topToolbar.items.get('add_country').enable();
					}
       				conn.request({
       					url: 'Settings_Data.php', params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: e.value,
       						type: 'countries'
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
		keys: [{
				key: 46,
				fn: function(key,e){
					var sm = grid_country.getSelectionModel();
					var sel = sm.getSelected();
					
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+COUNTRIES+' '+ sel.data.country + '?',
							fn: function(btn){
								
								if (btn == 'yes'){
									 //grid_country.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'countries'
									 	},
									 	success: function(resp,opt){
									 		grid_country.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+COUNTRIES);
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
			handler: function() {
				
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'Settings_Data.php',
					params: {
						action: 'insert',
						type: 'countries'
					},
					success: function(resp,opt){
						insert_id_country = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id_country = insert_id_country;
						var newcountry = new countryRecord({id: insert_id_country, country:'New Country',abbreviation:'',countryareacode:''})
						insert_id_country = newcountry.id;

						grid_country.getStore().insert(grid_country.getStore().getCount(), newcountry);
						grid_country.startEditing(grid_country.getStore().getCount()-1,0);
						grid_country.topToolbar.items.get('add_country').disable();
					}
				});
			}
		},{
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_country.getSelectionModel();
				var sel = sm.getSelected();
				
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+COUNTRIES+' '+ sel.data.country + '?',
						fn: function(btn){
							
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'Settings_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id,
											type: 'countries'
									 	},
									 	success: function(resp,opt){
									 		grid_country.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+COUNTRIES);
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
    grid_country.render();
	
	/* ---------------/Group------------------- */
})