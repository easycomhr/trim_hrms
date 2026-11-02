
function showReminder(){
	
	Ext.onReady(function(){
			
		var fm = Ext.form;
		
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
		   					url: 'ReminderEditor_Data.php',
		   					timeout: 3600000, 
		   					params:{
		   						action: 'read',
		   						id: record.data.id
		   					},
		   					success: function(resp,opt) {
		   						gridReminder.getStore().remove(record);
		   					},
		   					failure: function(resp,opt){
		   						record.reject();
		   					}
		   				});
			        }
		    },
		    renderer : function(v, p, record){
		        p.css += ' x-grid3-check-col-td'; 
		        return '<div class="approved-column x-grid3-check-col'+(v?'-on':'')+' x-grid3-cc-'+this.id+'">&#160;</div>';
		    }
		};
		
		var checkColumn = new Ext.grid.CheckColumn({
		       header: 'Ẩn',
		       dataIndex: 'is_read',
		       align:'center',
		       width: 70
	    });
		
		var reminderRecord = Ext.data.Record.create([
		                                 			'id',
		                                 			'userid', 
		                                 			'realname',
		                                 			'applydate', 
		                                 			'remindertype', 
		                                 			'is_read'
		                                 	]);
		
		var storeReminder = new Ext.data.Store({
	        reader: new Ext.data.JsonReader({
	              totalProperty: 'results', 
	              root: "rows", 
				  id: "id", 
				  fields: ['id', 'userid', 'realname', 'remindertype', {name: 'applydate',type: 'date', dateFormat: 'Y-m-d'}, 'is_read']
	           }),
	        proxy: new Ext.data.HttpProxy({
				url: 'ReminderEditor_Data.php?action=get'
			}),
			autoLoad: true
	    });
		
		function date_format(value){
			return value ? value.dateFormat('d/m/Y') : '';
		}
		
		var cm = new Ext.grid.ColumnModel([{
			   header: "Thông báo",
			   dataIndex: 'remindertype',
		       width: 180
			},{
				header: "Họ và tên",
				dataIndex: 'realname',
				width: 150
			},{
				header: "Ngày",
				dataIndex: 'applydate',
				align: 'center',
				width: 150,
				renderer: date_format
			},checkColumn
		]);
		
		var gridReminder = new Ext.grid.EditorGridPanel({
	        store: storeReminder,
	        cm: cm,
	        width: 595,
	        height: 376,
			loadMask: false,
	        frame: true,
	        plugins: [checkColumn],
	        trackMouseOver: false,
			tbar: [{
				xtype: 'tbfill'
			},
				new Ext.form.Checkbox({
					boxLabel: 'Ẩn tất cả',
					checked: false,
					handler: function(c, e){

						var total_items = storeReminder.getCount();

						if(total_items == 0){
							return;
						}

						var update_list = '';

						for(var i = 0; i < total_items; i++){
							update_list += storeReminder.getAt(i).data.id + ',';
							storeReminder.getAt(i).data.is_read = 1;
						}

						update_list = update_list.substr(0, update_list.length -1);

						if(update_list == ''){
							return;
						}

						var conn = new Ext.data.Connection();
						conn.request({
							url: 'ReminderEditor_Data.php',
							timeout: 99999999,
							params:{
								action: 'read_all',
								id: update_list,
								field: 'is_read',
								value: c.checked ? 1: 0
							},
							success: function(resp,opt) {
								storeReminder.removeAll();
								storeReminder.load();
							},
							failure: function(resp,opt){
							}
						});
					}
				}),{
					xtype: 'tbtext',
					text: '&nbsp;&nbsp;&nbsp;&nbsp;'
				}
			]
		});
		
		new Ext.Window({
			title: 'Reminder',
			width: 595,
			closable: true,
			closeAction : 'hide',
			resizable: false,
			draggable: false,
			modal: true,
			items: [gridReminder],
			listeners: {
				close: function(p){
					formClosed = true;
				}
			}
		}).show();
		
	});
	
}



