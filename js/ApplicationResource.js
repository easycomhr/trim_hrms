Ext.onReady(function(){	 	
	var fm = Ext.form;	 
	var insert_id = 0;
	var update_id = '';
		    	    
	var resource = Ext.data.Record.create([
	                             			'applicationresourceid',
	                             			'applicationresource',
	                             			'filename',
	                             			'comment'
	                             		]);
	
	 var store_resource = new Ext.data.Store({
	        
	        reader: new Ext.data.JsonReader({
	              root: "rows", 
				  id: "applicationresourceid",  
				  fields: ['applicationresourceid','applicationresource', 'filename', 'comment']
	        }),
	        proxy: new Ext.data.HttpProxy({
				url: 'ApplicationResource_Data.php?type=resource&action=detail'
			}),
			autoLoad: true,
			remoteSort: true,
			sortInfo:{field:'applicationresourceid', direction:'ASC'}
	    });
	
	var cm = new Ext.grid.ColumnModel([
	     {
        	header: FUNCTION_NAME,
            dataIndex: 'applicationresource',
            width: 240,
            align: 'left',
            editor : new fm.TextField({
				allowBlank : false
			})
         },{
		    header: FILE_NAME,
            dataIndex: 'filename',
            width: 240,
            align: 'left',
            editor : new fm.TextField({
				allowBlank : false
			})
        },{
        	header: NOTES,
        	dataIndex: 'comment',
            width: 250,
            align: 'left',
            editor : new fm.TextField({
				allowBlank : true
			})
        },
    ]);	
	cm.defaultSortable = true;
	                                  
    var grid_resource = new Ext.grid.EditorGridPanel({
    	title: FUNCTION_MANAGEMENT,
        store: store_resource,
        cm: cm,
		renderTo: 'applicationresource',
        width:760,
        height:450,
        lazyRender:true,
		loadMask : true,
        trackMouseOver: true,
        frame:true,        
		listeners: {
	   		afteredit: function(e){
	   			var update_id = e.record.data.applicationresourceid;
	   			if (update_id == null || update_id == '') {
					update_id = insert_id;
				}
	   			   				   		
    			var conn = new Ext.data.Connection();									
				conn.request({
   					url: 'ApplicationResource_Data.php', params:{
   						action: 'update',
   						id: update_id,
   						field: e.field,
   						value: e.value
   					},
   					success: function(resp,opt) {
   						e.record.commit();
   					},
   					failure: function(resp,opt){
   						e.record.reject();
   					}
   				});
    		}
	    },
	    sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
        tbar: [{
        	xtype: 'tbtext',
			text: FILE_NAME+': '
        },{
        	xtype: 'textfield',
			id: 'file_name',
			width: 150	
        },'-',{
			xtype: 'tbtext', 
			text: FUNCTION_NAME+': '
		},{
			xtype: 'textfield',
			id: 'resource',
			width: 150			
		},'-',{
			xtype: 'tbspacer',
			width:500
		},{
			xtype: 'tbbutton',
			text: FIND,
			tooltip: 'Find EmployeeID',
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){
						
				store_resource.load({
					params : {
						resource : grid_resource.topToolbar.items.get('resource').getValue(),
						filename : grid_resource.topToolbar.items.get('file_name').getValue()
					}
				});
				
			}
		}],
		bbar:[{
			id: 'addNew',
			text: ADD_NEW,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
			
			var appresource = grid_resource.topToolbar.items.get('resource').getValue();
			var filename = grid_resource.topToolbar.items.get('file_name').getValue();

			if (appresource == '' || appresource == null){
				Ext.Msg.alert('Error', 'Please input Application Resource');
				return;
			}
			if(filename== '' || filename==null){
				Ext.Msg.alert('Error', 'Please input File Name');
				return;
			}
			
			var conn = new Ext.data.Connection();
			conn.request({
				url: 'ApplicationResource_Data.php',
				params: {
					action: 'insert',
					resource: appresource,
					filename: filename

				},
				success: function(resp,opt){
					var result = Ext.util.JSON.decode(
						resp.responseText
					);
					
					if (result.msg == 'Exist'){
						Ext.Msg.show({
							title: 'Error Add New', 
							buttons: Ext.MessageBox.OK,
							msg: 'This resource file was added already. You can start to use, no need to add it again.',
							fn: function(btn){
								if (btn == 'ok'){
									return;
								}
							}
						});						
					}else{
						insert_id = Ext.util.JSON.decode(
									resp.responseText
									).applicationresourceid;

						var newgroup = new resource({applicationresourceid: insert_id, applicationresource: appresource, filename:filename});

						grid_resource.getStore().insert(grid_resource.getStore().getCount(), newgroup);
						grid_resource.startEditing(grid_resource.getStore().getCount()-1,0);
					}
				}
			});
		}				
		},{
			id:'remove',
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_resource.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: 'Confirm delete', 
						buttons: Ext.MessageBox.YESNO,
						msg: 'Are you sure to delete the application resource ' + sel.data.applicationresource + ' ?',
						fn: function(btn){
							
							if (btn == 'yes'){
								Ext.Msg.wait('Deleting Data...', 'Please wait');
								var conn = new Ext.data.Connection();
								conn.request({
									 url: 'ApplicationResource_Data.php',
									 timeout: 2000000,
									 params:{
									 		action: 'delete',
											id: sel.data.applicationresourceid
									 },
									 success: function(resp,opt){
										 	var result = Ext.util.JSON.decode(
													resp.responseText
												);
										 	if(result.msg == 'found'){
										 		msg('Error', 'Cannot delete '+sel.data.applicationresource+' because they have assigment record');
										 		return;
										 	}else{
												grid_resource.getStore().commitChanges();
												grid_resource.getStore().remove(sel);
										 		msg('Delete Employee', 'Delete application resource successful!');
										 	}
									 },
									 failure: function(resp,opt){
									 		Ext.Msg.alert('Error', 'Unable to delete application resource');
									 }
								});
							}
						}
					});
				}		
			}
		}
		
		]
    });        		
});

var msg = function(title, msg, icon){
    Ext.Msg.show({
        title: title, 
        msg: msg,
        minWidth: 250,
        modal: true,
        icon: (icon != null) ? icon : Ext.Msg.INFO,
        buttons: Ext.Msg.OK
    });
};

  
