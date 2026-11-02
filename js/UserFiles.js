
Ext.onReady(function(){
	
	var date_format_string = 'd/m/Y';
	var fm = Ext.form;
	
	 var cm = new Ext.grid.ColumnModel([{
	        header: "File Name",
	        dataIndex: 'filename',
	        width: 500
        },{
	        header: "Last Modify",
	        dataIndex: 'modifydate',
	        width: 200
        }
    ]);
	cm.defaultSortable = true;
	    
    var store_cv = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              root: "rows",
			  id: "id",  
			  fields: ['filename','modifydate']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'UserFiles_Data.php?action=get&EmployeeID='+EmployeeID
		}),
		autoLoad: true
    });
    
    var grid_cv = new Ext.grid.EditorGridPanel({
    	title: 'File List',
    	id: 'gridFiles',
        store: store_cv,
        cm: cm,
		renderTo: 'form-files',
        width:725,
        height:500,
		loadMask : true,
        trackMouseOver: true,
        frame:true,
        sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),
		listeners: {
			celldblclick: function(grid, row, column, e){
				var sm = grid_cv.getSelectionModel();
				if(sm.hasSelection()){
					selectFile(sm.getSelected());
				}
			}
		},
		bbar: [{
			text: 'Remove',
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			disabled : read_only,
			handler: function() {
				var sm = grid_cv.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: 'Confirm delete',
						buttons: Ext.MessageBox.YESNO,
						msg: 'Are you sure to delete Config ' + sel.data.confname + '?',
						fn: function(btn){
							if (btn == 'yes'){
								var conn = new Ext.data.Connection();
								conn.request({
									url: 'UserFiles_Data.php',
									params: {
										action: 'delete',
										filename: sel.data.filename,
										id: EmployeeID
									},
									success: function(resp,opt){
										grid_cv.getStore().remove(sel);
									},
									failure: function(resp,opt){
										Ext.Msg.alert('Error', 'Unable to delete config');
									}
								});
							}
						}
					});
				}
			}
		}]
		
    });
    
	selectFile= function(file){
		var url = 'tmp/files/'+EmployeeID+'/'+file.data.filename;
    	window.open(url, '_blank', 'fullscreen=yes');
	}
	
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

});



	
