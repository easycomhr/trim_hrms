delete Ext.grid.CellSelectionModel.prototype.acceptsNav;
delete Ext.grid.CellSelectionModel.prototype.onEditorKey;
delete Ext.grid.RowSelectionModel.prototype.acceptsNav;
delete Ext.grid.RowSelectionModel.prototype.onEditorKey;
var newCell;
Ext.override(Ext.grid.AbstractSelectionModel, {
    // private
    acceptsNav : function(row, col, cm){
        return !cm.isHidden(col) && cm.isCellEditable(col, row);
    },

    // private
    onEditorKey : function(field, e){
    	
        var k = e.getKey(), g = this.grid, ed = g.activeEditor;
        
        if(k == e.ENTER){
        	
            ed.completeEdit();
            newCell = g.walkCells(ed.row, ed.col + 1, 1, this.acceptsNav, this);
            e.stopEvent();
            
        }else if(k == e.ESC){
        	
            ed.cancelEdit();
            
        }

        if(newCell){
        	
            g.startEditing(newCell[0], newCell[1]);
            
        }

    }
});

Ext.onReady(function(){

	var fm = Ext.form;
	var insert_id = 0;	
	
	var languagetranslate = Ext.data.Record.create([
                                        'languagetranslateid',	                                               
                                        'languagetranslatecode',
                                        'en',
                                        'vn',		  	                        	             
                                        'jp'
	                             		]);
	 	    	    								
	var recordConfig = new Ext.data.Record.create([ 
                                       'languagetranslateid',	                                               
		  	                           'languagetranslatecode',
		  	                           'en',
		  	                           'vn',		  	                        	             
		  	                           'jp'
		  	                       ]);
		
	var cm = new Ext.grid.ColumnModel([
	     new Ext.grid.RowNumberer({header: "No", width: 35}),
	    {	             	
		   header: CODE,
           dataIndex: 'languagetranslatecode',
           width: 280,
           align: 'left',         
           editor: new fm.TextField({            	           	            	
	            allowBlank: true
	        })
        },{		   	           		  
        	header: ENGLISH,
        	dataIndex: 'en',
            width: 280,
            align: 'left',
            editor: new fm.TextField({            	           	            	
	            allowBlank: true
	        })
            
        },{
        	header: VIETNAMESE,
        	dataIndex: 'vn',
            width: 280,
            align: 'left',
            editor: new fm.TextField({            	           	            	
	            allowBlank: true
	        })
            
        },{
        	header:JAPANESE,
        	dataIndex:'jp',
        	width: 285,
        	align :'left',
        	editor: new fm.TextField({            	           	            	
	            allowBlank: true
	        })
        },
    ]);	
    
	cm.defaultSortable = true;
	       
    var store_languagetrans = new Ext.data.Store({
        
        reader: new Ext.data.JsonReader({
              root: "rows", 
			  id: "languagetranslateid",  
			  fields: ['languagetranslateid','languagetranslatecode', 'en', 'vn','jp']
        }),
        proxy: new Ext.data.HttpProxy({
			url: 'LanguageTranslate_Data.php?type=users&action=detail'
		}),
		autoLoad: false,	
		sortInfo:{field:'languagetranslatecode', direction:'ASC'}
      
    });    
    
    store_languagetrans.load();
                        
    var grid_languagetrans = new Ext.grid.EditorGridPanel({
    	
    	title: LANGUAGE_TRANSLATE,
        store: store_languagetrans,
        cm: cm,
		renderTo: 'editor-shiftkeys',
        width:1200,
        height:550,
        lazyRender:true,
		loadMask : true,
        trackMouseOver: true,
        frame:true,        
		listeners: {
	   		afteredit: function(e){
    	    	  			    	
    			var conn = new Ext.data.Connection();

				conn.request({
   					url: 'LanguageTranslate_Data.php', params:{
   						action: 'update',
   						id: e.record.data.languagetranslateid,
   						field: e.field,
   						value: e.value
   					},
   					success: function(resp,opt) {
   						
  						var ms = Ext.util.JSON.decode(
    							resp.responseText
    						).msg; 
  						
  						if (ms == 'Duplicate'){
  							
  							msg(ERROR,THE_CODE+' '+ e.value +' '+IS_ALREADY_EXISTING);
  							e.record.reject();

						}else{
							
       						e.record.commit();
       						
       						if(newCell){
       							e.grid.startEditing(newCell[0], newCell[1]);
       						}
       						
						}
					},//save failure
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
			text: CODE
		},{
			xtype: 'textfield',
			id: 'languagetrans_id',
			width: 80,
			listeners: {
				specialkey: function(s,e){
					if(e.getKey() == Ext.EventObject.ENTER){
						var lantrans = grid_languagetrans.topToolbar.items.get('languagetrans_id').getValue();

						if(lantrans == '' ){
							Ext.Msg.alert(WARNING, PLEASE_INPUT_CODE);
							return;
						}

						store_languagetrans.load({params:{lantrans : lantrans }});
					}
				}
			}
		},'-',{
			xtype: 'tbspacer',
			width:500
		},{
			xtype: 'tbbutton',
			text: FIND,
			cls:'x-btn-text-icon',
			icon: './js/settings/img/find.png',
			handler: function(){
			
				var lantrans = grid_languagetrans.topToolbar.items.get('languagetrans_id').getValue();
									
				if(lantrans == '' ){
					Ext.Msg.alert(WARNING, PLEASE_INPUT_CODE);
					return;
				}
				
				store_languagetrans.load({params:{lantrans : lantrans }});
			}
		}],
		bbar:[{
			id: 'addNew',
			text: ADD_NEW,
			icon: './css/images/ext/table_add.png',
			cls: 'x-btn-text-icon',
			handler: function() {
										
			var lantrans = grid_languagetrans.topToolbar.items.get('languagetrans_id').getValue();
			var conn = new Ext.data.Connection();
			conn.request({
				url: 'LanguageTranslate_Data.php',
				params: {
				
					action: 'insert',	
					lantrans:lantrans
				
				},
				success: function(resp,opt){
					
					var ms = Ext.util.JSON.decode(
						resp.responseText
					).msg;
					
					if (ms == 'Duplicate'){
						msg(ERROR,YOU_ADDED_NEW_RECORD)
						return;
					}
					
					insert_id = Ext.util.JSON.decode(
							resp.responseText
						).languagetranslateid;	
					
					var newgroup = new languagetranslate({languagetranslateid: insert_id, languagetranslatecode: '', en:'', vn:'',jp:''});

					grid_languagetrans.getStore().insert(grid_languagetrans.getStore().getCount(), newgroup);
					grid_languagetrans.startEditing(grid_languagetrans.getStore().getCount()-1,0);
					
				}
			});
		}				
		},{
			id:'remove',
			text: REMOVE,
			icon: './css/images/ext/table_delete.png',
			cls: 'x-btn-text-icon',
			handler: function() {
				var sm = grid_languagetrans.getSelectionModel();
				var sel = sm.getSelected();
				if (sm.hasSelection()){
					Ext.Msg.show({
						title: CONFIRM_DELETE, 
						buttons: Ext.MessageBox.YESNO,
						msg: ARE_YOU_SURE_TO_DELETE_THE+' '+ sel.data.languagetranslatecode + '?',
						fn: function(btn){
							if (btn == 'yes'){
								Ext.Msg.wait(DELETE, DELETING+' '+ PLEASE_WAIT_MINUTE);
								var conn = new Ext.data.Connection();
								conn.request({
									 url: 'LanguageTranslate_Data.php',
									 timeout: 2000000,
									 params:{
										 
									 		action: 'delete',
											id: sel.data.languagetranslateid
											
									 },
									 success: function(resp,opt){
									 		
									 		grid_languagetrans.getStore().commitChanges();
									 		grid_languagetrans.getStore().remove(sel);
									 		msg(DELETE, DELETE_WAS_COMPLETED_SUCCESSFUL);
									 		
									 },
									 failure: function(resp,opt){
									 		
									 		//Do notthing
									 		
									 }
								});
							}
						}
					});
				}		
			}
		},
		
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