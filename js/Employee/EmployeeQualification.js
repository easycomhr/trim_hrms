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
	var qualification = Ext.data.Record.create([
			'id',
			'qualificationid',
			'qualification',
			'levelgradeid',
			'levelgrade',
			'obtaineddate',
			'issued',
			'note'
		]);
	var storeQualification = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              //totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'qualification']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeQualification_Data.php?comboqualification=qualificationname'
		}),
		autoLoad: true
    });
	storeQualification.on('load', function(){
		Ext.getCmp('gridQuanlification').getStore().reload(); 
	});
	
	function render_qualification_name(value){
		try{
			if(value == null || value == '')
				return '';
			return storeQualification.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.qualification;
		}
		catch(e){}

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
			url: 'EmployeeQualification_Data.php?combolevelgrade=levelgradename'
		}),
		autoLoad: true
    });
	storeLevelGrade.on('load', function(){
		Ext.getCmp('gridQuanlification').getStore().reload(); 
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
    	id: 'qualification',
    	header: QUALIFICATION,
        dataIndex: 'qualificationid',
        width: 90,
        renderer: render_qualification_name,
        editor: new fm.ComboBox({
            store: storeQualification,
            displayField:'qualification',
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
    	header: OBTAINED_DATE,
	    dataIndex: 'obtaineddate',
	    width: 90,
	    renderer: formatDate,
	    editor: new fm.DateField({
	    	   allowBlank: false, 
	    	   format: date_format_string
	    })
    },{	  
    	header: ISSUED,
	    dataIndex: 'issued',
	    width: 90,
	    editor: new fm.TextField({
        	allowBlank: false
        })
    },{     
	    header: NOTES,
	    dataIndex: 'note',
	    width: 350,
	    align: 'left',
	    editor: new fm.TextField({
        	allowBlank: false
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
			  fields: ['id', 'qualificationid', 'qualification', 'levelgradeid', 'levelgrade',{name:'obtaineddate', type:'date',dateFormat:'Y-m-d'}, 'issued','note']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeQualification_Data.php?EmployeeID=' + EmployeeID
		}),
		autoLoad: true
    });  
           
    
    // create the editor grid
    var grid = new Ext.grid.EditorGridPanel({
    	id:'gridQuanlification',
    	title: '',
        store: store,
        cm: cm,
        renderTo: 'editor-qualification',
        width:727,
        height:420,
        frame:true,
		clicksToEdit: click_to_edit,
        trackMouseOver: true,
		loadMask : true,
        listeners: {
       		afteredit: function(e){
       			if(e.field == 'obtaineddate' && (!e.value || e.value.dateFormat('Y-m-d') == '')){
       				Ext.Msg.alert(ERROR, DATA_NOT_EMPTY);
					e.record.reject();
       			}else{
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					if(e.field == 'obtaineddate'){
						post_data = e.value ? e.value.dateFormat('Y-m-d') : '0000-00-00';
					}else{
						post_data = e.value;
					}	
					if(insert_id == update_id){
						update_id = new_inser_id;
						e.record.id = new_inser_id;
						insert_id = 0;
					}
       				conn.request({
       					url: 'EmployeeQualification_Data.php?EmployeeID=' + EmployeeID, params:{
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
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+QUALIFICATION+' '+ sel.data.qualification + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'EmployeeQualification_Data.php?EmployeeID=' + EmployeeID,
									 	params: {
									 		action: 'delete',
											id: sel.data.id
									 	},
									 	success: function(resp,opt){
									 		grid.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+QUALIFICATION);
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
			text: ADD_NEW,
			disabled: (read_only)? true : false,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'EmployeeQualification_Data.php?EmployeeID=' + EmployeeID,
					params: {
						action: 'insert'
					},
					success: function(resp,opt){
						insert_id = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id = insert_id;
						
						var newqualification = new qualification({id: insert_id, qualificationid: '2',levelgradeid: '1',obtaineddate: new Date(),issued:'',note:''})
						insert_id = newqualification.id;

						grid.getStore().insert(grid.getStore().getCount(), newqualification);
						grid.startEditing(grid.getStore().getCount()-1,0);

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
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+QUALIFICATION+' '+ sel.data.qualification + '?',
						fn: function(btn){
							if (btn == 'yes'){
								 //grid.getStore().remove(sel);
								 var conn = new Ext.data.Connection();
								 conn.request({
								 	url: 'EmployeeQualification_Data.php?EmployeeID=' + EmployeeID,
								 	params: {
								 		action: 'delete',
										id: sel.data.id
								 	},
								 	success: function(resp,opt){
								 		grid.getStore().remove(sel);
								 	},
								 	failure: function(resp,opt){
								 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+QUALIFICATION);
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