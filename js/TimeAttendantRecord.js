Ext.onReady(function(){
	var date_format_string = 'd/m/Y';
	
    var store_timerecord = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
        	  totalProperty: 'results',
              root: "rows", 
			  id: "timerecorderlogid",  
			  fields: ['timerecorderlogid',
                       'ondate',
                       'attime',
                       'employeecardid',
                       'direction',
                       'realname',
                       'userid']
        }),
        proxy: new Ext.data.HttpProxy({
			url: 'TimeAttendantRecord_Data.php?action=get'
		}),
		autoLoad: false,
		//remoteSort: true,
		sortInfo:{field:'timerecorderlogid', direction:'ASC'}
    });
    
    var cm = new Ext.grid.ColumnModel([ new Ext.grid.RowNumberer({header: NUMBER_ORDER, width: 35,
        renderer: function(v, p, record, rowIndex) {
            if (this.rowspan) {
                p.cellAttr = 'rowspan="'+this.rowspan+'"';
            }
            var st = record.store;
            if (st.lastOptions.params && st.lastOptions.params.start != undefined && st.lastOptions.params.limit != undefined) {
                var page = Math.floor(st.lastOptions.params.start/st.lastOptions.params.limit);
                var limit = st.lastOptions.params.limit;
                return limit*page + rowIndex+1;
            }else{
                return rowIndex+1;
            }
        }
    }),{        	
		   header: EMPLOYEE_ID,
		   dataIndex: 'userid',
		   width: 55
		},{
		   header: FULL_NAME,
		   dataIndex: 'realname',
		   width: 120
	   },{
		   header: EMP_CARD_ID,
		   dataIndex: 'employeecardid',
		   width: 110
	   },{
		   header: ON_DATE,
		   dataIndex: 'ondate',
		   width: 80
	   },{
		   header: AT_TIME,
		   dataIndex: 'attime',
		   width: 80
	   },{
		   header: DIRECTION,
		   dataIndex: 'direction',
		   width: 70
	   }
	]);
  	cm.defaultSortable = true;
                              	
  	var grid_timerecord = new Ext.grid.EditorGridPanel({
        store: store_timerecord,
        cm: cm,
        width: 590,
        height: 450,
        lazyRender:true,
		loadMask : true,
        trackMouseOver: true,
        frame:true,
	    sm: new Ext.grid.RowSelectionModel({
			singleSelect: true
		}),                           	                               		
		bbar:[
		new Ext.PagingToolbar({
		    store: store_timerecord,
		    pageSize: 30
			})
		
		]
    });
	

	var timeAttendant = new Ext.FormPanel({
        frame:true,
        title: TIME_ATTENDANT_RECORD,
        bodyStyle: 'padding:5px 1px 0px 2px',
        width: 590,
        renderTo:'timeattendant',
        items: [{
        	xtype:'fieldset',
            title: '',
            height: 75,
            style: 'padding-top: 12px;',
            items :[{
            	layout:'column',
                items:[{
                    columnWidth:.15,
                    layout: 'form',
                    labelWidth: 60,
                    width:100,
                    items: [{
                		hideLabel: true,
						boxLabel : EMPLOYEE_ID,
						height: 20,
						name : 'findBy',
						id : 'ByEmpId',
						xtype : 'radio',
						inputValue : 'EmployeeID',
						checked: true,
						listeners: { 
                			check: function(checkbox, checked){ 
                				if (checked){
                					timeAttendant.getForm().findField('EmployeeID').setDisabled(false);
                					timeAttendant.getForm().findField('EmployeeCardID').setDisabled(true);
                					
                				}
                			}
                		}
                    },{
	        	        xtype:'label',
	        	        text: FROM_DATE,
	        	        style: 'padding-top:5px; padding-left:17px;',
	        	        cls: 'x-form-item-label x-form-item'
	                }]
                },{
                    columnWidth:.2,
                    layout: 'form',
                    width:100,
                    bodyStyle: 'padding-top: 1px;',
                    items: [{
                    	hideLabel: true,
	                    xtype:'textfield',
	                    width: 100,
	                    name: 'EmployeeID',
	                    disabled: false
	                    
                    },{
	                	hideLabel: true,
	        	        xtype:'datefield',
	        	        width: 100,
	        	        allowBlank: true,
	        			format: date_format_string,
	        			id: 'FromDate',
	        			value: fromdate
	                }]
            	},{
                    columnWidth:.15,
                    layout: 'form',
					bodyStyle: 'padding-left: 10px;',
                    width:100,
                    items: [{
                    	hideLabel: true,
						boxLabel : EMP_CARD_ID,
						name : 'findBy',
						id : 'ByEmpCardId',
						xtype : 'radio',
						height: 20,
						inputValue : 'EmployeeCardID',
						listeners: { 
                			check: function(checkbox, checked){
                    			if (checked){
                    				
                    				timeAttendant.getForm().findField('EmployeeID').setDisabled(true);
                    				timeAttendant.getForm().findField('EmployeeCardID').setDisabled(false);
                    				
                    			}
                			}
                		}
                    },{
	        	        xtype:'label',
	        	        text: TO_DATE,
	        	        style: 'padding-top:5px; padding-left:16px;',
	        	        cls: 'x-form-item-label x-form-item'
	                }]
            	},{
                    columnWidth:.3,
                    layout: 'form',
                    width:100,
                    bodyStyle: 'padding-top: 1px;',
                    items: [{
                    	hideLabel: true,
	                    xtype:'textfield',
	                    width: 100,
	                    name: 'EmployeeCardID',
	                    disabled: true
                    },{
                    	hideLabel: true,
	    	            xtype:'datefield',
	    	            width: 100,
	    	            value: todate,	    	           
	    				allowBlank: false,
	    				format: date_format_string,
	    				id: 'ToDate'
	                }]
            	},{
                    columnWidth:.2,
                    layout: 'form',
                    width:100,
                    items: [{
                    	
                    	hideLabel: true,
						boxLabel : ALL,
						name : 'findBy',
						id : 'findByAll',
						height : 23,
						xtype : 'radio',
						inputValue : 'All',
						listeners: { 
                			check: function(checkbox, checked){ 
                    			if (checked){
                    				
                    				timeAttendant.getForm().findField('EmployeeID').setDisabled(true);
                    				timeAttendant.getForm().findField('EmployeeCardID').setDisabled(true);
                    				
                    			}
                			}
                		}
                    },{
                    	xtype: 'tbbutton',
            			text: FIND,
            			cls:'x-btn-text-icon',
            			icon: './js/settings/img/find.png',
            			handler: function(){
            				
            				doFind();
            				
            			}
                    	
                    }]
            	}]
            }]
        },
        
        grid_timerecord]
                                                                                      	          
    });
	
	store_timerecord.on('beforeload', function(){
		
		var rb = $$("input[name='findBy']:checked").first().value;
    	var value = "";

    	if(rb == 'EmployeeID' ){
    		
    		value = timeAttendant.getForm().findField('EmployeeID').getValue();
        	
    		if(value == null || value == ''){
    			warning(WARNING, PLEASE_INPUT_EMPLOYEE_ID);
    			return;
    		}
    		
    	}else if(rb == 'EmployeeCardID'){
    		
    		value = timeAttendant.getForm().findField('EmployeeCardID').getValue();
    		if(value == null || value == ''){
    			warning(WARNING, PLEASE_INPUT+' '+EMP_CARD_ID);
    			return;
    		}
    		            		
    	}else{
    		value = 'All';
    	}
    	
    	var fromDate = timeAttendant.getForm().findField('FromDate').getValue().dateFormat('Y-m-d');
        var toDate = timeAttendant.getForm().findField('ToDate').getValue().dateFormat('Y-m-d');
        
        if(fromDate == '' || fromDate == null){
        	warning(WARNING, PLEASE_INPUT+' '+FROM_DATE);
			return;
        }

        store_timerecord.baseParams.findBy = rb;
        store_timerecord.baseParams.value = value;
        store_timerecord.baseParams.fromDate = fromDate;
        store_timerecord.baseParams.toDate = toDate;
        
	});
	
	function doFind(){
    	store_timerecord.load({params:{start: 0, limit: 30}});
	}
	
	var msg = function(title, msg, icon){
				    Ext.Msg.show({
				        title: title, 
				        msg: msg,
				        minWidth: 200,
				        modal: true,
				        icon: (icon != null) ? icon : Ext.Msg.INFO,
				        buttons: Ext.Msg.OK
				    });
				};
	
	var warning = function(title, message, icon){
						msg(title, message, Ext.MessageBox.WARNING)
					};

});


