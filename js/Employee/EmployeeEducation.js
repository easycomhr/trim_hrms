Ext.onReady(function(){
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
	var education = Ext.data.Record.create([
			'id',
			'educationtypeid',
			'educationtype',
			'levelgradeid',
			'levelgrade',
			'fromdate',
			'todate',
			'place'
		]);
	var storeEducation = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              //totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'educationtype']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeEducation_Data.php?comboeducation=educationname'
		}),
		autoLoad: true
    });
	storeEducation.on('load', function(){
		Ext.getCmp('gridEducation').getStore().reload(); 
	});
	
	function render_education_name(value){
		try{
			if(value == null || value == '')
				return '';
			return storeEducation.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.educationtype;
		}catch(e){}

	}
	
	var storeLevelGrade = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              //totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'levelgrade']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeEducation_Data.php?combolevelgrade=levelgradename'
		}),
		autoLoad: true
    });
	storeLevelGrade.on('load', function(){
		Ext.getCmp('gridEducation').getStore().reload(); 
	});
	
	function render_levelgrade_name(value){
		try{
			if(value == null || value == '')
				return '';
			return storeLevelGrade.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.levelgrade;
		}catch(e){}

	}
	/* ---------------Group------------------- */
    // the column model has information about grid columns
    // dataIndex maps the column to the specific data field in
    // the data store (created below)
    var cm = new Ext.grid.ColumnModel([{
    	id: 'educationtype',
    	header: SCHOOL_TYPE,
        dataIndex: 'educationtypeid',
        width: 90,
        renderer: render_education_name,
        editor: new fm.ComboBox({
            store: storeEducation,
            displayField:'educationtype',
            valueField: 'id',
            emptyText:SELECT_A_STATE,
            typeAhead: true,
            triggerAction: 'all',
            lazyRender:true,
			mode: 'local',
            listClass: 'x-combo-list-small'
        })
    },{	        
    	id: 'levelgrade',
    	header: LEVEL_GRADE,
        dataIndex: 'levelgradeid',
        width: 90,
        renderer: render_levelgrade_name,
        editor: new fm.ComboBox({
            store: storeLevelGrade,
            displayField:'levelgrade',
            valueField: 'id',
            emptyText:SELECT_A_STATE,
            typeAhead: true,
            triggerAction: 'all',
            lazyRender:true,
            listClass: 'x-combo-list-small'
        })
    },{	        
    	header: FROM_DATE,
	    dataIndex: 'fromdate',
	    width: 90,
	    renderer: formatDate,
	    editor: new fm.DateField({
	    	   allowBlank: true, 
	    	   format: date_format_string
	    })
    },{	  
    	header: TO_DATE,
	    dataIndex: 'todate',
	    width: 90,
	    renderer: formatDate,
	    editor: new fm.DateField({
	    	   allowBlank: true, 
	    	   format: date_format_string
	    })
    },{     
	    header: PLACE,
	    dataIndex: 'place',
	    width: 350,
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
			  fields: ['id', 'educationtypeid', 'educationtype', 'levelgradeid', 'levelgrade',{name:'fromdate', type:'date',dateFormat:'Y-m-d'}, {name:'todate', type:'date',dateFormat:'Y-m-d'},'place']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeEducation_Data.php?EmployeeID=' + EmployeeID
		}),
		autoLoad: true
    });  
           
    
    // create the editor grid
    var grid = new Ext.grid.EditorGridPanel({
    	id: 'gridEducation',
    	title: '',
        store: store,
        cm: cm,
        renderTo: 'editor-education',
        width:727,
        height:420,
        frame:true,
		loadMask : true,
		clicksToEdit: click_to_edit,
        trackMouseOver: true,
        listeners: {
       		afteredit: function(e){
		    	if (read_only){
					e.record.reject();
					return;
				}
       			if(e.field == 'fromdate' && e.value == ''){
       				Ext.Msg.alert(ERROR, DATA_NOT_EMPTY);
					e.record.reject();
       			}else if(e.field == 'todate' && e.value == ''){
       				Ext.Msg.alert(ERROR, DATA_NOT_EMPTY);
					e.record.reject();
       			}else{
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					if(e.field == 'fromdate' || e.field == 'todate'){
						post_data = e.value ? e.value.dateFormat('Y-m-d') : '0000-00-00';
					}else{
						post_data = e.value;
       				}
					if(insert_id == update_id){
						update_id = new_inser_id;
						e.record.id = new_inser_id;
						insert_id = 0;
						grid.bottomToolbar.items.get('add_education').enable();
						
					}
       				conn.request({
       					url: 'EmployeeEducation_Data.php?EmployeeID=' + EmployeeID, params:{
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
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+EDUCATION+' '+ sel.data.educationtype + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'EmployeeEducation_Data.php?EmployeeID=' + EmployeeID,
									 	params: {
									 		action: 'delete',
											id: sel.data.id
									 	},
									 	success: function(resp,opt){
									 		grid.getStore().remove(sel);
									 		grid.bottomToolbar.items.get('add_education').enable();
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+EDUCATION);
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
			id: 'add_education',
			text: ADD_NEW,
			disabled: (read_only)? true : false,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'EmployeeEducation_Data.php?EmployeeID=' + EmployeeID,
					params: {
						action: 'insert'
					},
					success: function(resp,opt){
						insert_id = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id = insert_id;
						
						var neweducation = new education({id: insert_id, educationtypeid: '1',levelgradeid: '1',fromdate: new Date(),todate: new Date(),place:''})
						insert_id = neweducation.id;

						grid.getStore().insert(grid.getStore().getCount(), neweducation);
						grid.startEditing(grid.getStore().getCount()-1,0);
						grid.bottomToolbar.items.get('add_education').disable();
						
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
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+EDUCATION+' '+ sel.data.educationtype + '?',
						fn: function(btn){
							if (btn == 'yes'){
								 //grid.getStore().remove(sel);
								 var conn = new Ext.data.Connection();
								 conn.request({
								 	url: 'EmployeeEducation_Data.php?EmployeeID=' + EmployeeID,
								 	params: {
								 		action: 'delete',
										id: sel.data.id
								 	},
								 	success: function(resp,opt){
								 		grid.getStore().remove(sel);
								 		grid.bottomToolbar.items.get('add_education').enable();
								 	},
								 	failure: function(resp,opt){
								 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+EDUCATION);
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