Ext.onReady(function(){
	//var date_format_string = 'd/m/Y';;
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
	var workinfo = Ext.data.Record.create([
			'id',
			'groupid',
			'fromdate',
			'todate'
		]);
	var storeGroup = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              //totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'group_name']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeWorkInfo_Data.php?combogroup=groupname'
		}),
		autoLoad: true
    });
	storeGroup.on('load', function(){
		Ext.getCmp('gridWorkInfo').getStore().reload(); 
	});
	
	function render_group_name(value){
		try{
				if(value == null || value == '')
				return '';
			return storeGroup.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.group_name;
		}catch(e){}
	}
	/* ---------------Group------------------- */
    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cm = new Ext.grid.ColumnModel([{
        id: 'groupname',
    	header: GROUP_NAME,
        dataIndex: 'groupid',
        width: 150,
        renderer: render_group_name,
        editor: new fm.ComboBox({
            store: storeGroup,
            displayField:'group_name',
            valueField: 'id',
            emptyText:SELECT_A_STATE,
            typeAhead: true,
            triggerAction: 'all',
            lazyRender:true,
			mode: 'local',
            listClass: 'x-combo-list-small'
        })

    },{
	        header: FROM_DATE,
		   	dataIndex: 'fromdate',
		   	width: 150,
		   	renderer: formatDate,
            editor: new fm.DateField({
        	   allowBlank: false, 
        	   format: date_format_string
            })
        },{
		   header: TO_DATE,
           dataIndex: 'todate',
           width: 150,
           align: 'left',
           renderer: formatDate,
           editor: new fm.DateField({
	       	   allowBlank: true, 
	       	   format: date_format_string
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
			  fields: ['id', 'groupid', 'groupname', {name:'fromdate', type:'date',dateFormat:'Y-m-d'}, {name:'todate', type:'date',dateFormat:'Y-m-d'}]
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeWorkInfo_Data.php?EmployeeID=' + EmployeeID
		}),
		autoLoad: true
    }); 
        
    
    // create the editor grid
    var grid = new Ext.grid.EditorGridPanel({
    	id:'gridWorkInfo',
    	title: '',
        store: store,
        cm: cm,
        renderTo: 'editor-workinfo',
        width:727,
        height:420,
        frame:true,
		loadMask : true,
		clicksToEdit: click_to_edit,
        trackMouseOver: true,
        defaults:{style: 'bgcolor: #FFFFFF;'},
        style: 'bgcolor: #FFFFFF;',
        listeners: {
       		afteredit: function(e){
        		if (read_only){
        			e.record.reject();
        			return;
        		}	
       			if(e.field == 'fromdate' && e.value == ''){
       				Ext.Msg.alert(ERROR, FROM_DATE+' '+NOT_EMPTY);
					e.record.reject();
       			}else{
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					if(e.field == 'fromdate' || e.field == 'todate'){
						post_data = e.value.dateFormat('Y-m-d');
					}else{
						post_data = e.value;
					}
					if(insert_id == update_id){
						update_id = new_inser_id;
						e.record.id = new_inser_id;
						insert_id = 0;
						
					}
					grid.bottomToolbar.items.get('add_workinfo').enable();
					//alert(e.record.data.groupid + ":" + e.record.data.groupname);
       				conn.request({
       					url: 'EmployeeWorkInfo_Data.php?EmployeeID=' + EmployeeID, params:{
       						action: 'update',
       						id: update_id,
       						field: e.field,
       						value: post_data
       					},//save success
       					success: function(resp,opt) {
       						var obj = Ext.util.JSON.decode(resp.responseText);
       						if(obj.success == true){
	       						e.record.commit();
	       						store.load();
       						}else{
       							Ext.Msg.show({
        							title: WORK_INFO, 
        							buttons: Ext.MessageBox.OK,
        							msg: THE_DATE + e.value.dateFormat('d-m-Y') + IS_INVALID    							
        						});
       							e.record.reject();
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
					var sm = grid.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection()){
						Ext.Msg.show({
							title: CONFIRM_DELETE, 
							buttons: Ext.MessageBox.YESNO,
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+WORK_INFO+' '+ sel.data.groupname + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'EmployeeWorkInfo_Data.php?EmployeeID=' + EmployeeID,
									 	params: {
									 		action: 'delete',
											id: sel.data.id
									 	},
									 	success: function(resp,opt){
									 		grid.getStore().remove(sel);
									 		store.load();
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+WORK_INFO);
									 	}
									 });
									 grid.bottomToolbar.items.get('add_workinfo').enable();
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
			id: 'add_workinfo',
			text: ADD_NEW,
			disabled: (read_only)? true : false,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'EmployeeWorkInfo_Data.php?EmployeeID=' + EmployeeID,
					params: {
						action: 'insert'
					},
					success: function(resp,opt){
						insert_id = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id = insert_id;

						var newworkinfo = new workinfo({id: insert_id, groupid: '1',fromdate: '',todate: ''})
						insert_id = newworkinfo.id;

						grid.getStore().insert(grid.getStore().getCount(), newworkinfo);
						grid.startEditing(grid.getStore().getCount()-1,0);
						grid.bottomToolbar.items.get('add_workinfo').disable();
						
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
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+WORK_INFO+' '+ sel.data.groupname + '?',
						fn: function(btn){
							if (btn == 'yes'){
								 //grid.getStore().remove(sel);
								 var conn = new Ext.data.Connection();
								 conn.request({
								 	url: 'EmployeeWorkInfo_Data.php?EmployeeID=' + EmployeeID,
								 	params: {
								 		action: 'delete',
										id: sel.data.id
								 	},
								 	success: function(resp,opt){
								 		grid.getStore().remove(sel);
								 		store.load();
								 	},
								 	failure: function(resp,opt){
								 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+WORK_INFO);
								 	}
								 });
								 grid.bottomToolbar.items.get('add_workinfo').enable();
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