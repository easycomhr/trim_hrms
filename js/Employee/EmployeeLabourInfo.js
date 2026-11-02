Ext.onReady(function(){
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
		var labourinfo = Ext.data.Record.create([
				'id',
				'insurancenumber',
				'healthcareinsurancenumber',
				'probationstart',
				'probationend',
				'contractno',
				'workingterm',
				'contractstartday',
				'contractendday'
			]);
		
		var updatelabour = function(){
			var probationstart = grid.topToolbar.items.get('probationstart').getValue();
			var probationend = grid.topToolbar.items.get('probationend').getValue();
			var socialnumber = grid.topToolbar.items.get('insurancenumber').getValue();
			var healthnumber = grid.topToolbar.items.get('healthcareinsurancenumber').getValue();

			if (probationstart != null && probationstart != '')
				probationstart = probationstart.dateFormat('Y-m-d');
			else
				probationstart = '0000-00-00';
			
			if (probationend != null && probationend != '')
				probationend = probationend.dateFormat('Y-m-d');
			else
				probationstart = '0000-00-00';

			var conn = new Ext.data.Connection();
			conn.request({
					url: 'EmployeeLabourInfo_Data.php?UpdateProb=yes&EmployeeID=' + EmployeeID, params:{
						action: 'update',
						probationstart: probationstart,
						probationend: probationend,
						socialnumber: socialnumber,
						healthnumber: healthnumber
					},//save success
					success: function(resp,opt) {
						Ext.Msg.alert('Update Labour', 'Update successfully!');
					},//save failure
					failure: function(resp,opt){
						e.record.reject();
					}
				});
		};
		/* ---------------Group------------------- */
	    // the column model has information about grid columns
	    // dataIndex maps the column to the specific data field in
	    // the data store (created below)
	    var cm = new Ext.grid.ColumnModel([{
	    	header: CONTRACT_NO,
		   	dataIndex: 'contractno',
		   	width: 150,
		   	editor: new fm.TextField({
		       allowBlank: true
		   	})
	    },{	        
	    	header: LABOUR_NAME,
		   	dataIndex: 'workingterm',
		   	width: 200,
		   	editor: new fm.TextField({
		       allowBlank: true
		   	})
	    },{	        
		    header: START_FROM,
		    dataIndex: 'contractstartday',
		    width: 110,
		    renderer: formatDate,
		    editor: new fm.DateField({
		    	   allowBlank: true, 
		    	   format: date_format_string
		    })
	    },{	        
	    	header: END_AT,
		    dataIndex: 'contractendday',
		    width: 110,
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
				  fields: ['id', 'contractno', 'workingterm', {name:'contractstartday', type:'date',dateFormat:'Y-m-d'}, {name:'contractendday', type:'date',dateFormat:'Y-m-d'}]
	           }),
	        proxy: new Ext.data.HttpProxy({
				url: 'EmployeeLabourInfo_Data.php?EmployeeID=' + EmployeeID
			}),
			autoLoad: true
	    });
	    
	    
	    
	    var storeProb = new Ext.data.Store({
	        // the return will be XML, so lets set up a reader
	        reader: new Ext.data.JsonReader({
	              //totalProperty: 'results', // The property which contains the total dataset size (optional)
	              root: "rows", // The property which contains an Array of row objects
				  id: "id",  // The property within each row object that provides an ID for the record (optional)
				  fields: ['id', 'insurancenumber', 'healthcareinsurancenumber',{name:'probationstart', type:'date',dateFormat:'Y-m-d'}, {name:'probationend', type:'date',dateFormat:'Y-m-d'}]
	           }),
	        proxy: new Ext.data.HttpProxy({
				url: 'EmployeeLabourInfo_Data.php?GetProb=yes&EmployeeID='+ EmployeeID
			}),
			autoLoad: true,
			listeners:{
	    		load:{
	    			fn: function(store, records, options){
	    				if(store.getAt(0) == null || store.getAt(0).data == null)
	    					return;
				    	grid.topToolbar.items.get('insurancenumber').setValue (store.getAt(0).data.insurancenumber);
				    	grid.topToolbar.items.get('healthcareinsurancenumber').setValue (store.getAt(0).data.healthcareinsurancenumber);
				    	grid.topToolbar.items.get('probationstart').setValue (store.getAt(0).data.probationstart);
	    				grid.topToolbar.items.get('probationend').setValue (store.getAt(0).data.probationend);

	    			}
	    		}
	    	}
	    });

	    // create the editor grid
	    var grid = new Ext.grid.EditorGridPanel({
	        store: store,
	        cm: cm,
	        renderTo: 'editor-labourinfo',
	        width:727,
	        height:394,
	        frame:true,
			loadMask : true,
			clicksToEdit: 2,
        	trackMouseOver: true,
	        listeners: {
	       		afteredit: function(e){
			    	if (read_only){
						e.record.reject();
						return;
					}
	       			if(e.field == 'contractstartday' && e.value == ''){
	       				Ext.Msg.alert(ERROR, DATA_NOT_EMPTY);
						e.record.reject();
	       			}else if(e.field == 'contractendday' && e.value == ''){
	       				Ext.Msg.alert(ERROR, DATA_NOT_EMPTY);
						e.record.reject();
	       			}else{
	       				//send back to server
	       				var conn = new Ext.data.Connection();
						var update_id = e.record.id;
						if(e.field == 'contractstartday' || e.field == 'contractendday'){
							post_data = e.value.dateFormat('Y-m-d');
						}else{
							post_data = e.value;
						}	
						if(insert_id == update_id){
							update_id = new_inser_id;
							e.record.id = new_inser_id;
							insert_id = 0;
							grid.bottomToolbar.items.get('add_labourinfo').enable();
							
						}
	       				conn.request({
	       					url: 'EmployeeLabourInfo_Data.php?EmployeeID=' + EmployeeID, params:{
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
								msg: ARE_YOU_SURE_TO_DELETE_THE+' '+LABOUR+' '+ sel.data.workingterm + '?',
								fn: function(btn){
									if (btn == 'yes'){
										 //grid.getStore().remove(sel);
										 var conn = new Ext.data.Connection();
										 conn.request({
										 	url: 'EmployeeLabourInfo_Data.php?EmployeeID=' + EmployeeID,
										 	params: {
										 		action: 'delete',
												id: sel.data.id
										 	},
										 	success: function(resp,opt){
										 		grid.getStore().remove(sel);
										 	},
										 	failure: function(resp,opt){
										 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+LABOUR);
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
				id: 'add_labourinfo',
				text: ADD_NEW,
				disabled: (read_only)? true : false,
				icon: './css/images/ext/table_add.png',
				cls: 'x-btn-text-icon',
				handler: function() {
					
					var conn = new Ext.data.Connection();
					conn.request({
						url: 'EmployeeLabourInfo_Data.php?EmployeeID=' + EmployeeID,
						params: {
							action: 'insert'
						},
						success: function(resp,opt){
							insert_id = Ext.util.JSON.decode(
								resp.responseText
							).id;
							addnew = true;
							new_inser_id = insert_id;
							
							var newlabourinfo = new labourinfo({id: insert_id, contractno: '', workingterm: '',contractstartday: new Date(),contractendday: ''})
							insert_id = newlabourinfo.id;

							grid.getStore().insert(grid.getStore().getCount(), newlabourinfo);
							grid.startEditing(grid.getStore().getCount()-1,0);
							grid.bottomToolbar.items.get('add_labourinfo').disable();
							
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
							msg: ARE_YOU_SURE_TO_DELETE_THE+' '+LABOUR+' '+ sel.data.workingterm + '?',
							fn: function(btn){
								if (btn == 'yes'){
									 //grid.getStore().remove(sel);
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'EmployeeLabourInfo_Data.php?EmployeeID=' + EmployeeID,
									 	params: {
									 		action: 'delete',
											id: sel.data.id
									 	},
									 	success: function(resp,opt){
									 		grid.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+LABOUR);
									 	}
									 });
								}
							}
						});
					}
				}
			}],
			tbar:[{
				xtype: 'label', 
				text: SOCIAL_NO
				
			},{
				xtype: 'textfield',
	            id: 'insurancenumber',
	            width: 70
			},{
				xtype: 'label', 
				text: HEALTH_NO,
				style: 'padding-left: 5px;'
			},{
				xtype: 'textfield',
	            id: 'healthcareinsurancenumber',
	            width: 75
			},{
				xtype: 'label',
				text: PROB_START,
				style: 'padding-left: 5px;'
			},{
				xtype: 'datefield',
				format: date_format_string,
	            id: 'probationstart',
	            width: 63
			},{xtype: 'tbspacer'},{
				xtype: 'label',
				text: PROB_END,
				style: Ext.isIE ? 'width: 30px; padding-left: 25px;' : 'padding-left: 85px;'
			},{
				xtype: 'datefield',
	            id: 'probationend',
	            format: date_format_string,
	            cls: 'x-btn-icon',
	            width: 63
			},{xtype: 'tbspacer'},{
				xtype: 'tbbutton',
				text: UPDATE,
				disabled: (read_only)? true : false,
				tooltip: FILTER_EMPLOYEE,
				width : 80,
				style: Ext.isIE ? 'margin-left: 30px;' : 'width: 150px; padding-left: 85px;',
				handler: function(){
					updatelabour();
				}
			}]
	    });
	    
		// render it
	    grid.render();
	    
		/* ---------------/Group------------------- */
	})
})