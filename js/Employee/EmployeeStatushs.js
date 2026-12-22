Ext.onReady(function(){
	var fm = Ext.form;
	var grid_al;
	var addnew = false;
	var new_inser_id_leave_type = ''; 
	var date_format_string = 'd/m/Y';
	var insert_id_us = '';
	var isloaded = false;
	
	var currentDate = new Date();
    var currentMonth = currentDate.getMonth() + 1;
    var currentYear = currentDate.getFullYear();
    
    function formatDate(value){
		try{
			return value ? ( (value.dateFormat(date_format_string) != '01/01/1970') ? value.dateFormat(date_format_string):'' ) : '';
		}catch(e){}
    };
    
    function formatNumber(number){
    	number = '' + number;
    	if (number.length > 3) {
    		var mod = number.length % 3;
    		var output = (mod > 0 ? (number.substring(0,mod)) : '');
    		for (i=0 ; i < Math.floor(number.length / 3); i++) {
    			if ((mod == 0) && (i == 0)){
    				output += number.substring(mod+ 3 * i, mod + 3 * i + 3);
    			}else{
    				output+= ',' + number.substring(mod + 3 * i, mod + 3 * i + 3);
    			}
    		}
    		return (output);
    	}else{
    		return number;
    	}
    };
	var recordUS = new Ext.data.Record.create([ 
	                                         'id',	
	                                         'userstatusid',
	                        	             'userstatusidold',
	                        	             'ondate'
	                        	             ]);
	
	var storeLoadStatus = new Ext.data.Store({
		proxy: new Ext.data.HttpProxy({
			url: GET_MASTER_DATA_URL + '?action=getStatus'
		}),
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: "rows",
			id: "id",
			fields: ['id','userstatus']			
       }),
       autoLoad: true,
       listeners: {
           load: function(){
               if (grid_al && grid_al.rendered) {
                   grid_al.getView().refresh();
               }
           }
       }
	});

	function render_LoadStatus(value){
		try{
			if(value == null || value == '')
				return '';
			return storeLoadStatus.queryBy(function(rec){
				return rec.data.id == value;
			}).itemAt(0).data.userstatus;
			
		}catch(e){}

	}
	var storeSHE = new Ext.data.Store({
		proxy: new Ext.data.HttpProxy({
			url: 'EmployeeStatushs_Data.php?action=get&EmployeeID='+EmployeeID
		}),
		reader: new Ext.data.JsonReader({
			totalProperty: 'results',
			root: "rows",
			id: "id",
			fields: ['id','userstatusid','userstatusidold',{name:'ondate', type:'date',dateFormat:'Y-m-d'}, 'note']
       }),
       autoLoad: true
	});
	
	var cmConfig = new Ext.grid.ColumnModel([{
		   header: 'Tình trạng',
		   dataIndex: 'userstatusid',
		   width: 200,
		   editable: read_only ? false:true,
		   renderer: render_LoadStatus,
		   editor: new fm.ComboBox({
			   typeAhead: true,
			   triggerAction: 'all',
			   displayField: 'userstatus',
			   valueField: 'id',
			   store: storeLoadStatus,
			   mode: 'local',
			   listClass: 'x-combo-list-small'
			})
		},{
			header: "Từ ngày",
			dataIndex: 'ondate',
			width: 100,
			renderer: formatDate,
			editable: read_only? false:true,
			editor: new Ext.form.DateField({
			   allowBlank: false,
			   format: date_format_string
			 })
		},{
		   header: "Ghi chú",
		   dataIndex: 'note',
		   width: 300,
		   editable: read_only? false:true,
		   editor: new Ext.form.TextField({
			   allowBlank: false
		   })
		}
	]);

	var grid_al = new Ext.grid.EditorGridPanel({
    	id: 'gridUS',
        store: storeSHE,
        cm: cmConfig,
        renderTo: 'form-employeestatushs',
        width: 728,
        height: 424,
		loadMask : true,
        clicksToEdit: 2,
        trackMouseOver: true,
        frame:true,
        listeners: {
   		afteredit: function(e){
   				var conn = new Ext.data.Connection();
				var update_id = e.record.id;	
				
				if(insert_id_us != 0){
					update_id = insert_id_us;
					e.record.id = insert_id_us;
					insert_id_us = 0;
				}
				
				if(e.field == 'ondate'){
					e.value = e.value ? e.value.dateFormat('Y-m-d') : '0000-00-00';
				}

   				conn.request({
   					url: 'EmployeeStatushs_Data.php', params:{
   						action: 'update',
   						id: update_id,
   						field: e.field,
   						value: e.value,
   						EmployeeID:EmployeeID
   				},
				success: function(resp,opt) {										
					e.record.commit();
					
					if(e.field=='userstatusid'){
						employeeStatusID = e.value;
					}
				},
				failure: function(resp,opt){
					e.record.reject();
					return;
				}
			});
   		}
    },
    sm: new Ext.grid.RowSelectionModel({
		singleSelect: true
	}),
	keys: [
			{
				key: 46,
				fn: function(key,e){
					var sm = grid_al.getSelectionModel();
					var sel = sm.getSelected();
					if (sm.hasSelection() && !read_only){
						Ext.Msg.show({
							title: 'Confirm delete', 
							buttons: Ext.MessageBox.YESNO,
							msg: 'Xóa tính trạng này?',
							fn: function(btn){
								if (btn == 'yes'){
									 var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'EmployeeStatushs_Data.php',
									 	params: {
									 		action: 'delete',
											id: sel.data.id
									 	},
									 	success: function(resp,opt){
									 		grid_al.getStore().remove(sel);
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert('Error', 'Không thể xóa');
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
			id: 'add_country',
			text: 'Add new',
			disabled: read_only? true:false,
			icon: './css/images/ext/table_add.png',	
			cls: 'x-btn-text-icon',
			handler: function() {
				var conn = new Ext.data.Connection();
				conn.request({
					url: 'EmployeeStatushs_Data.php',
					params: {
						action: 'insert',
						EmployeeID: EmployeeID
					},
					success: function(resp,opt){
						var msg = Ext.util.JSON.decode(resp.responseText).msg;
						var result = Ext.util.JSON.decode(
							resp.responseText
						);
						insert_id_us = Ext.util.JSON.decode(
							resp.responseText
						).id;
						addnew = true;

						var newSH = new recordUS({id: insert_id_us , userstatusid: 8, insurancepaid:'', totalmonthwithoutui:'',note: '', ondate:currentDate , todate:currentDate});
						grid_al.getStore().insert(grid_al.getStore().getCount(), newSH);
						grid_al.startEditing(grid_al.getStore().getCount()-1,0);
					}
				});
			}
		},'-',{
			text: 'Remove',
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			disabled: read_only? true:false,
			handler: function() {
				var sm = grid_al.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: 'Confirm delete', 
						buttons: Ext.MessageBox.YESNO,
						msg: 'Xóa tình trạng này?',
						fn: function(btn){
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
									 conn.request({
									 	url: 'EmployeeStatushs_Data.php',
									 	params: {
									 		action: 'delete',
									 		id: sel.data.id										
									 	},
									 	success: function(resp,opt){
									 		grid_al.getStore().remove(sel);								 		
									 	},
									 	failure: function(resp,opt){
									 		Ext.Msg.alert('Error', 'Không thể xóa');
									 	}
									 });
							}
						}
					});
				}
			}
		}]
	});
});