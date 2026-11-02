Ext.onReady(function(){ 
	
    var storeGroup = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
            totalProperty: 'results',
            root: "rows",
            id: "id",
            fields: [ 'id', 'groupname']
        }),
        proxy: new Ext.data.HttpProxy({
            url: 'EmployeeSecurity_Data.php?action=getListGroup'
        }),
        autoLoad: true
    });
    
    function render_group(value){
        try{
            if(value == null || value == '' )
                return 'None';
           
            return storeGroup.queryBy(function(rec){
                return rec.data.id == value;
            }).itemAt(0).data.groupname;
        }catch(e){return value;}
    }	
    
    var payroll = new Ext.FormPanel({
    	url: 'EmployeeSecurity_Data.php',
        frame:true,
        bodyStyle:'padding:5px 5px 0px 5px',
        width: 730,
        renderTo:'editor-security',

        items: [{
            xtype:'fieldset',
            title: SECURITY,
            autoHeight:true,
            labelWidth: 200,
            items :[
            new Ext.form.ComboBox({
                id: 'groupid',
                store: storeGroup,
                fieldLabel: CHOOSE_GROUP,
                displayField:'groupname',
                valueField: 'id',
                typeAhead: true,
                mode: 'local',
                value : groupName,
                renderer: render_group,
                triggerAction: 'all',
                emptyText:GROUP+'...',
                minListWidth: 300,
                width:300
            }),{
   	            xtype: 'textfield',
   	         	inputType: 'password', 
   	         	width:315,
   	            fieldLabel: PASSWORD,
   				id: 'password'
   	        },{
   	            xtype: 'textfield',
   	         	inputType: 'password', 
   	         	width:315,
   	            fieldLabel: CONFIRM_PASSWORD,
   				id: 'confirmpassword'
   	        }]
		}],
        buttons: [{ text: UPDATE,
        			id: 'btnUpdate',
	                handler: function() {
	                	
	                	var pass = payroll.getForm().findField('password').getValue();
						var confirmpass = payroll.getForm().findField('confirmpassword').getValue();
						
						if (pass != confirmpass){
							Ext.Msg.alert('Error', 'Password do not match!');
							return;
						}
						
						var groupid = payroll.getForm().findField('groupid').getValue();

	    				var conn = new Ext.data.Connection();
	    				conn.request({
	    					url: 'EmployeeSecurity_Data.php',
	    					params: {
	    						action: 'update',
	    						userid: EmployeeID,
	    						password: payroll.getForm().findField('password').getValue(),
	    						groupid: groupid
	    					},
	    					success: function(resp,opt){
	    						result = Ext.util.JSON.decode(
	    							resp.responseText
	    						);
	    						
	    						if(result.success == 'true'){
	    							
	    							Ext.Msg.alert('Status', 'Update data success!');
	    							
	    						}else if(result.msg == 'approved'){
	    							
	    							Ext.Msg.alert('Status', 'Please uncheck approved box to modify');
	    							
                            	}
	    					}
	    				});
	    			}
	            },{
		            text: CANCEL,
		            handler: function(){
		                window.location.href='index.php';
		            }
		        }]
	    });
	});