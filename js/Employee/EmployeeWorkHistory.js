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
	var fm = Ext.form;
	var workhistory = Ext.data.Record.create([
			'id',
			'companyname',
			'companyaddress',
			'position',
			'lastsalary',
			'workfrom',
			'workto',
			'reasontoretire'
		]);

    var cm = new Ext.grid.ColumnModel([{
        header: COMPANY_NAME,
        dataIndex: 'companyname',
        width: 110,
        editor: new fm.TextField({
        	allowBlank: true
        })
        },{
	        header: COMPANY_ADDRESS,
		   	dataIndex: 'companyaddress',
		   	width: 170,
		   	editor: new fm.TextField({
		       allowBlank: true
		   	})
        },{
		   header: POSITION,
           dataIndex: 'position',
           width: 85,
           editor: new fm.TextField({
               allowBlank: true
           })
        },{
		   header: LAST_SALARY,
           dataIndex: 'lastsalary',
           width: 80,
           editor: new fm.TextField({
               allowBlank: true
           })
        },{
		   header: WORK_FROM,
           dataIndex: 'workfrom',
           width: 75,
           renderer: formatDate,
           editor: new fm.DateField({
        	   allowBlank: false, 
        	   format: date_format_string
            })
        },{
		   header: WORK_TO,
           dataIndex: 'workto',
           width: 70,
           renderer: formatDate,
           editor: new fm.DateField({
        	   allowBlank: true, 
        	   format: date_format_string
            })
        },{
           id: "reasontoretire",
		   header: REASON_TO_RESIGN,
           dataIndex: 'reasontoretire',
           width: 103,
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
			  fields: ['id', 'companyname', 'companyaddress', 'position', 'lastsalary', {name:'workfrom', type:'date',dateFormat:'Y-m-d'}, {name:'workto', type:'date',dateFormat:'Y-m-d'}, 'reasontoretire']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'EmployeeWorkHistory_Data.php?EmployeeID=' + EmployeeID
		}),
		autoLoad: true
    });
        
    
    // create the editor grid
    var grid = new Ext.grid.EditorGridPanel({
    	id: 'gridWorkHistory',
    	title: '',
        store: store,
        cm: cm,
        renderTo: 'editor-workhistory',
        width:727,
        height:420,
		loadMask : true,
        clicksToEdit: click_to_edit,
        trackMouseOver: true,
        frame:true,
        listeners: {
       		afteredit: function(e){
		    	if (read_only){
					e.record.reject();
					return;
				}
       			if(e.field == 'workfrom' && e.value == ''){
       				Ext.Msg.alert(ERROR, WORK_FROM+' '+NOT_EMPTY);
					e.record.reject();
       			}else{
       				//send back to server
       				var conn = new Ext.data.Connection();
					var update_id = e.record.id;
					var post_data = e.value;
					if(e.field == 'workfrom' || e.field == 'workto'){
						post_data = e.value ? e.value.dateFormat('Y-m-d') : '0000-00-00';
					}
					if(insert_id == update_id){
						update_id = new_inser_id;
						e.record.id = new_inser_id;
						insert_id = 0;
						grid.bottomToolbar.items.get('add_workhistory').enable();
					}
       				conn.request({
       					url: 'EmployeeWorkHistory_Data.php', params:{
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
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+WORK_HISTORY+' '+ sel.data.companyname + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'EmployeeWorkHistory_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id
									 	},
									 	success: function(resp,opt){
									 		grid.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+WORK_HISTORY);
									 	}
									 });
									 grid.bottomToolbar.items.get('add_workhistory').enable();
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
			id: 'add_workhistory',
			text: ADD_NEW,
			disabled: (read_only)? true : false,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				/*var newid = -100;
				grid.getStore().insert(grid.getStore().getCount(), new group({id: newid, groupno:'',groupname:'',description:''}));
				grid.startEditing(grid.getStore().getCount()-1,0);
				*/
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'EmployeeWorkHistory_Data.php?EmployeeID=' + EmployeeID,
					params: {
						action: 'insert'
					},
					success: function(resp,opt){
						insert_id = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;
						new_inser_id = insert_id;
						var newworkhistory = new workhistory({id: insert_id, companyname:'',companyaddress:'',position:'', lastsalary:'',workfrom: new Date(),workto:'',reasontoretire:''})
						insert_id = newworkhistory.id;

						grid.getStore().insert(grid.getStore().getCount(), newworkhistory);
						grid.startEditing(grid.getStore().getCount()-1,0);
						grid.bottomToolbar.items.get('add_workhistory').disable();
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
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+WORK_HISTORY+' '+ sel.data.companyname + '?',
						fn: function(btn){
							if (btn == 'yes'){
								 //grid.getStore().remove(sel);
								 var conn = new Ext.data.Connection();
								 conn.request({
								 	url: 'EmployeeWorkHistory_Data.php',
								 	params: {
								 		action: 'delete',
										id: sel.data.id
								 	},
								 	success: function(resp,opt){
								 		grid.getStore().remove(sel);
								 	},
								 	failure: function(resp,opt){
								 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+WORK_HISTORY);
								 	}
								 });
								 grid.bottomToolbar.items.get('add_workhistory').enable();
							}
						}
					});
				}
			}
		}]
    });
    
	// render it
    grid.render();

})