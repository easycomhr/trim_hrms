Ext.onReady(function(){
	
	var info = new Ext.FormPanel({
		labelWidth: 1,
        frame:true,
        title: 'Company Info',
        bodyStyle: 'padding:5px 5px 0px 0px',
        width: 450,
        renderTo:'companyinfo',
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
            			columnWidth:.35,
            			labelWidth: 1,
            			layout:'form',            			
            			items:[{
            				xtype:'label',
            				cls: 'x-form-item-label x-form-item',
            				style:'padding-top:5px',
            				height: 20,
            				text:'Company Name:'
            				}]
            				           				
            			},{
            				
            			columnWidth:.65,
            			labelWidth: 1,
        				layout:'form',  
        				items:[{
        					xtype:'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				width: 265,
            				value: coyname,
            				id:'companyname'
            				}]
            		}]     		
            	},{
            		layout:'column',
            		items:[{
            			columnWidth:.35,
            			labelWidth: 1,
            			layout:'form',            			
            			items:[{
            				xtype:'label',
            				style:'padding-top:5px',
            				cls: 'x-form-item-label x-form-item',
            				height: 20,
            				text:'Official Company Number:'
            				}]
            				          				
            			},{
            				
            			columnWidth:.65,
            			labelWidth: 1,
        				layout:'form',  
        				items:[{
        					xtype:'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				width: 265,
            				value: companynumber,
            				id:'officialname'
            				}]
            		}] 
            	},{
            		layout:'column',
            		items:[{
            			columnWidth:.35,
            			labelWidth: 1,
            			layout:'form',            			
            			items:[{
            				xtype:'label',
            				style:'padding-top:5px',
            				cls: 'x-form-item-label x-form-item',
            				height: 20,
            				text:'Address Line 1:'
            				}]
           				
            			},{
            				
            			columnWidth:.65,
        				layout:'form',  
        				labelWidth: 1,
        				items:[{
        					xtype:'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				width: 265,
            				value: regoffice1,
            				id:'add1'
            				}]
            		}] 
            	},{
            		layout:'column',
            		items:[{
            			columnWidth:.35,
            			layout:'form',   
            			labelWidth: 1,
            			items:[{
            				xtype:'label',
            				style:'padding-top:5px',
            				height: 20,
            				cls: 'x-form-item-label x-form-item',
            				text:'Address Line 2:'
            				}]
            				
            				
            			},{
            				
            			columnWidth:.65,
        				layout:'form',  
        				labelWidth: 1,
        				items:[{
        					
        					xtype:'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				width: 265,
            				value: regoffice2,
            				id:'add2'
							
            				}]
            		}] 
            	},{
            		layout:'column',
            		items:[{
            			columnWidth:.35,
            			layout:'form',    
            			labelWidth: 1,
            			items:[{
            				xtype:'label',
            				style:'padding-top:5px',
            				height: 20,
            				cls: 'x-form-item-label x-form-item',
            				text:'Address Line 3:'
            				}]
            				           				
            			},{
            				
            			columnWidth:.65,
        				layout:'form',  
        				labelWidth: 1,
        				items:[{
        					
        					xtype:'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				value:regoffice3,
            				width: 265,
            				id:'add3'
							
            				}]
            		}] 
            	},{
            		layout:'column',
            		items:[{
            			columnWidth:.35,
            			layout:'form',
            			labelWidth: 1,
            			items:[{
            				xtype:'label',
            				style:'padding-top:5px',
            				height: 20,
            				
            				cls: 'x-form-item-label x-form-item',
            				text:'Address Line 4:'
            				}]
            				           				
            			},{
            				
            			columnWidth:.65,
        				layout:'form',
        				labelWidth: 1,
        				items:[{
        					xtype : 'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				id:'newpassword',
            				width: 265,
            				value:regoffice4,
            				name:'add4'
            				}]
            		}] 
            	},{
            		layout:'column',
            		items:[{
            			columnWidth:.35,
            			layout:'form',
            			labelWidth: 1,
            			items:[{
            				xtype:'label',
            				style:'padding-top:5px',
            				height: 20,            				
            				cls: 'x-form-item-label x-form-item',
            				text:'Address Line 5:'
            				}]
            				
            				
            			},{
            				
            			columnWidth:.65,
        				layout:'form',  
        				items:[{
            				xtype:'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				value:regoffice5,
            				width: 265,
            				id:'add5'
            				}]
            		}] 
            	},{
            		
            		layout:'column',
            		items:[{
            			columnWidth:.35,
            			layout:'form',
            			labelWidth: 1,
            			items:[{
            				xtype:'label',
            				style:'padding-top:5px',
            				height: 20,
            				cls: 'x-form-item-label x-form-item',
            				text:'Address Line 6:'
            				}]
            				
            				
            			},{
            				
            			columnWidth:.65,
        				layout:'form',  
        				items:[{
            				xtype:'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				value:regoffice6,
            				width: 265,
            				id:'add6'
            				}]
            		}]
        		
            	},{
            		
            		layout:'column',
            		items:[{
            			columnWidth:.35,
            			layout:'form',
            			labelWidth: 1,
            			items:[{
            				xtype:'label',
            				style:'padding-top:5px',
            				height: 20,
            				cls: 'x-form-item-label x-form-item',
            				text:'Telephone Number:'
            				}]
            				
            				
            			},{
            				
            			columnWidth:.65,
        				layout:'form',  
        				items:[{
            				xtype:'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				width: 265,
            				value: telephone,
            				id:'telephonenumber'
            				}]
            		}]
            		
            		
            		
            	},{
            		
            		layout:'column',
            		items:[{
            			columnWidth:.35,
            			layout:'form',
            			labelWidth: 1,
            			items:[{
            				xtype:'label',
            				style:'padding-top:5px',
            				height: 20,
            				cls: 'x-form-item-label x-form-item',
            				text:'Facsimile Number:'
            				}]
            				
            				
            			},{
            				
            			columnWidth:.65,
        				layout:'form',  
        				items:[{
            				xtype:'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				width: 265,
            				value:fax,
            				id:'facsimilenumber'
            				}]
            		}]
            		
            		
            	},{
            		
            		layout:'column',
            		items:[{
            			columnWidth:.35,
            			layout:'form',
            			labelWidth: 1,
            			items:[{
            				xtype:'label',
            				style:'padding-top:5px',
            				height: 20,
            				cls: 'x-form-item-label x-form-item',
            				text:'Email Address:'
            				}]
            				
            				
            			},{
            				
            			columnWidth:.65,
        				layout:'form',  
        				items:[{
            				xtype:'textfield',
            				fieldLabel : '',
            				hideLabel  : true,
            				width: 265,
            				value:email,
            				id:'email'
            				}]
            		}]
            		
            	}]			
			}]
        }],

        buttons: [{
            text: 'Update',
            id: 'update',
            handler: function(){
            	
            	var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
           	
				var coyname = info.getForm().findField('companyname').getValue();
				var coynumber= info.getForm().findField('officialname').getValue();
				var add1 = info.getForm().findField('add1').getValue();
				var add2 = info.getForm().findField('add2').getValue();
				var add3 = info.getForm().findField('add3').getValue();
				var add4 = info.getForm().findField('add4').getValue();
				var add5 = info.getForm().findField('add5').getValue();
				var add6 = info.getForm().findField('add6').getValue();
				var telephone = info.getForm().findField('telephonenumber').getValue();
				var fax = info.getForm().findField('facsimilenumber').getValue();
				var email = info.getForm().findField('email').getValue();
				
				if(coyname.length > 50 || coyname.length == 0){
					
					Ext.Msg.alert('Error', 'The company name must be entered and be fifty characters or less long.');
					return;
					
				}else if(coynumber.length > 20){
					
					Ext.Msg.alert('Error', 'Company Number must be 20 characters or less long.');
					return;
				
				}else if(add1.length > 40){
					
					Ext.Msg.alert('Error', 'The Line 1 of the address must be forty characters or less long.');
					return;
					
				}else if(add2.length > 40){
					
					Ext.Msg.alert('Error', 'The Line 2 of the address must be forty characters or less long.');
					return;
					
				}else if(add3.length > 40){
					
					Ext.Msg.alert('Error', 'The Line 3 of the address must be forty characters or less long..');
					return;
					
				}else if(add4.length > 40){
					
					Ext.Msg.alert('Error', 'The Line 4 of the address must be forty characters or less long.');
					return;
					
				}else if(add5.length > 20){
					
					Ext.Msg.alert('Error', 'The Line 5 of the address must be twenty characters or less long.');
					return;
					
				}else if(add6.length > 15){
					
					Ext.Msg.alert('Error', 'The Line 6 of the address must be fifteen characters or less long.');
					return;
					
				}else if(telephone.length > 25){
					
					Ext.Msg.alert('Error', 'The telephone number must be 25 characters or less long.');
					return;
					
				}else if(fax.length > 25){
					
					Ext.Msg.alert('Error', 'The fax number must be 25 characters or less long.');
					return;
					
				}else if(email.length > 55){
					
					Ext.Msg.alert('Error', 'The email address must be 55 characters or less long.');
					return;
					
				}else if(email != '' && email != null){
					
					if(!filter.test(email)){
						Ext.Msg.alert('Error', 'Wrong private email address format');
						info.getForm().findField('email').focus(true, true);
						return false;
					}
				}
				
				info.getForm().submit({
						method:'POST', 
						url:'CompanyInfo_Data.php',
                        waitTitle:'Connecting', 
                        waitMsg:'Sending Data',
						success: function(f, a){
							
							var obj = Ext.util.JSON.decode(a.response.responseText);
							if(obj.msg == 'ok'){
																
								msg('SUCCESS','Company preferences updated!');	
								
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