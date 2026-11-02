Ext.onReady(function(){
	var them = '';
	var lang = '';
	
	var theme = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "theme",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['theme','themename']
           }),
        proxy: new Ext.data.HttpProxy({
        	url: 'UserSetting_Data.php?type=theme',
        	success: function(resp,opt){
				
		 		var msg = Ext.util.JSON.decode(
						resp.responseText
					);
		 		
		 		var them = msg.theme;
		 		setting.getForm().findField('theme').setValue(them);	 												
			}
       
		}),
		autoLoad: true,
		sortInfo:{field:'theme', direction:'ASC'}
    });
	
	var language = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "language",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['language']
           }),
        proxy: new Ext.data.HttpProxy({
        	url: 'UserSetting_Data.php?type=get',
        	success: function(resp,opt){
				
		 		var msg = Ext.util.JSON.decode(
						resp.responseText
					);
		 		
		 		var lang = msg.language;
		 		setting.getForm().findField('language').setValue(lang);		 												
			}
		}),
		autoLoad: true,
		sortInfo:{field:'language', direction:'ASC'}
    });
	
	var setting = new Ext.FormPanel({
		labelWidth: 1,
        frame:true,
        title: 'User Settings',
        bodyStyle: 'padding:5px 5px 0px 0px',
        width: 450,
        renderTo:'usersetting',

        items: [{
        	labelWidth: 1,
            layout: 'form',
            style: 'padding-left:12px',
            items: [{
            	labelWidth: 1,
            	layout:'form',
            	items:[{
            		layout:'column',
            		items:[{
            			columnWidth:.6,
            			labelWidth: 1,
            			layout:'form',            			
            			items:[{
            				xtype:'label',
            				cls: 'x-form-item-label x-form-item',
            				height: 20,
            				text:'User ID:'
            				}]
            				           				
            			},{
            				
            			columnWidth:.4,
            			labelWidth: 1,
        				layout:'form',  
        				items:[{
            				xtype:'label',
            				cls: 'x-form-item-label x-form-item',
            				height: 20,           				
            				text: userid
            				}]
            		}]     		
            	},{
            		layout:'column',
            		items:[{
            			columnWidth:.6,
            			labelWidth: 1,
            			layout:'form',            			
            			items:[{
            				xtype:'label',
            				cls: 'x-form-item-label x-form-item',
            				height: 20,
            				text:'User Name:'
            				}]
            				          				
            			},{
            				
            			columnWidth:.4,
            			labelWidth: 1,
        				layout:'form',  
        				items:[{
            				xtype:'label',
            				cls: 'x-form-item-label x-form-item',
            				height: 20,
            				text: username
            				}]
            		}] 
            	},{
            		layout:'column',
            		items:[{
            			columnWidth:.6,
            			labelWidth: 1,
            			layout:'form',            			
            			items:[{
            				xtype:'label',
            				cls: 'x-form-item-label x-form-item',
            				height: 20,
            				style:'padding-top:5px',
            				text:'Maximum Number of Records to Display:'
            				}]
           				
            			},{
            				
            			columnWidth:.4,
        				layout:'form',  
        				labelWidth: 1,
        				items:[{
            				xtype:'textfield',
            				id: 'record',
            				hideLabel  : true,
            				value: display,
            				width:45
            				}]
            		}] 
            	},{
            		layout:'column',
            		items:[{
            			columnWidth:.6,
            			layout:'form',   
            			labelWidth: 1,
            			items:[{
            				xtype:'label',
            				height: 20,
            				cls: 'x-form-item-label x-form-item',
            				style:'padding-top:5px',
            				text:'Language:'
            				}]
            				
            				
            			},{
            				
            			columnWidth:.4,
        				layout:'form',  
        				labelWidth: 1,
        				items:[{
        					xtype : 'combo',
		                	width: 80,
							id : 'language',
							hideLabel  : true,
							mode: 'local',
							store: language,
							valueField: 'language',
							displayField: 'language',
							editable: true,
							minListWidth: '80',
							typeAhead: true,
		       				triggerAction: 'all'
							
							
            				}]
            		}] 
            	},{
            		layout:'column',
            		items:[{
            			columnWidth:.6,
            			layout:'form',    
            			labelWidth: 1,
            			items:[{
            				xtype:'label',
            				height: 20,
            				cls: 'x-form-item-label x-form-item',
            				style:'padding-top:5px',
            				text:'Theme:'
            				}]
            				           				
            			},{
            				
            			columnWidth:.4,
        				layout:'form',  
        				labelWidth: 1,
        				items:[{
        					xtype : 'combo',
		                	width: 100,
							id : 'theme',
							hideLabel  : true,
							mode: 'local',
							store: theme,
							editable: true,
							valueField: 'theme',
							displayField: 'themename',
							//value: them,
							minListWidth: '100',
							typeAhead: true,
		       				triggerAction: 'all'
							
							
            				}]
            		}] 
            	},{
            		layout:'column',
            		items:[{
            			columnWidth:.6,
            			layout:'form',
            			labelWidth: 1,
            			items:[{
            				xtype:'label',
            				height: 20,
            				cls: 'x-form-item-label x-form-item',
            				style:'padding-top:5px',
            				text:'New Password:'
            				}]
            				           				
            			},{
            				
            			columnWidth:.4,
        				layout:'form',
        				labelWidth: 1,
        				items:[{
        					xtype : 'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				id:'newpassword',
            				value: pass,
            				inputType:'password',
            				name:'newpassword'
            				}]
            		}] 
            	},{
            		layout:'column',
            		items:[{
            			columnWidth:.6,
            			layout:'form',
            			labelWidth: 1,
            			items:[{
            				xtype:'label',
            				height: 20,
            				cls: 'x-form-item-label x-form-item',
            				style:'padding-top:5px',
            				text:'Confirm Password:'
            				}]
            				
            				
            			},{
            				
            			columnWidth:.4,
        				layout:'form',  
        				items:[{
            				xtype:'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				inputType:'password',
            				id:'confirmpassword'
            				}]
            		}] 
            	}]			
			},{
				labelWidth: 1,
				layout:'form',
				items:[{
					xtype:'label',
					height: 20,
    				cls: 'x-form-item-label x-form-item',
					text:'(If you leave the password boxes empty your password will not change)'
					
				}]
			},{
				labelWidth: 1,
				layout:'form',
				style:'padding-top:10px',
				items:[{
					layout:'column',
					items:[{
            			columnWidth:.6,
            			layout:'form',            			
            			items:[{
            				xtype:'label',
            				height: 20,
            				cls: 'x-form-item-label x-form-item',
            				style:'padding-top:5px',
            				text:'Company Email:'
            				}]
            				           				
            			},{
            				
            			columnWidth:.4,
        				layout:'form',  
        				items:[{
            				xtype:'textfield',
            				fieldLabel : '',
            				width:160,
            				hideLabel  : true,
            				value: companyemail,
            				id:'companyemail'
            				}]
            		}]  
				},{
					layout:'column',
					items:[{
            			columnWidth:.6,
            			layout:'form',            			
            			items:[{
            				xtype:'label',
            				height: 20,
            				cls: 'x-form-item-label x-form-item',
            				style:'padding-top:5px',
            				text:'Private Email:'
            				}]
            				           				
            			},{
            				
            			columnWidth:.4,
        				layout:'form',  
        				items:[{
            				xtype:'textfield',
            				fieldLabel : '',
            				width:160,  
            				hideLabel  : true,
            				value: privateemail,
            				id:'privateemail'
            				}]
            		}]  
				}]
			
			}
			
		]
        }],

        buttons: [{
            text: 'Modify',
            id: 'modify',
            disabled: false,
            handler: function(){
            	
            	var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
           	
				var maxdisplay = setting.getForm().findField('record').getValue();
				var language= setting.getForm().findField('language').getValue();
				var theme= setting.getForm().findField('theme').getValue();
				var newpass= setting.getForm().findField('newpassword').getValue();
				var conpass= setting.getForm().findField('confirmpassword').getValue();
				var comemail= setting.getForm().findField('companyemail').getValue();
				var priemail= setting.getForm().findField('privateemail').getValue();
				
				if(maxdisplay < 0){
					Ext.Msg.alert('Error', 'The Maximum Number of Records on Display entered must not be negative (0 will default to system setting)');
					return;
				}
				
				if(newpass != pass && newpass != conpass){
					
					Ext.Msg.alert('Error', 'The password and password confirmation fields entered do not match');
					return;
					
				}
								
				if(comemail != '' && comemail != null){
					if (!filter.test(comemail)) {
						Ext.Msg.alert('Error', 'Wrong company email address format');
						setting.getForm().findField('companyemail').focus(true, true);
						return false;
					}
					if(comemail.length > 55){
						
						Ext.Msg.alert('Error', 'Company Email field must be 55 characters or less long');
						return;
					}
				}
				
				if(priemail != '' && priemail != null){
					if (!filter.test(priemail)) {
						Ext.Msg.alert('Error', 'Wrong private email address format');
						setting.getForm().findField('privateemail').focus(true, true);
						return false;
					}
					if(priemail.length > 55){
						
						Ext.Msg.alert('Error', 'Private Email field must be 55 characters or less long');
						return;
						
					}
				}
							            	
					    setting.getForm().submit({
						method:'POST', 
						url:'UserSetting_Data.php',
                        waitTitle:'Connecting', 
                        waitMsg:'Sending Data',
						success: function(f, a){
							
							var obj = Ext.util.JSON.decode(a.response.responseText);
							if(obj.msg == 'ok'){
																
								msg('INFO','The user settings have been updated!');	
								
							}
						},
						failure: function(f, a){
							var obj = Ext.util.JSON.decode(a.response.responseText);
							msg(ERROR, obj.errors.reason, Ext.MessageBox.ERROR); 
						}
					});
				
       		        		
			}
        },{
            text: 'Cancel',
            //hidden: menuVertical == 'Yes' ? true : false,
            handler: function(){
        		window.location.href='index.php';
			}
        }]
    });

});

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