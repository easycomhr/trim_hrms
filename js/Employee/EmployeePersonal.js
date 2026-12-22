/*
 * Copyright(c) 2006-2008, Ext JS, LLC.
 * licensing@extjs.com
 * 
 * http://extjs.com/license
 */

Ext.apply(Ext.form.VTypes, {
    daterange : function(val, field) {
        var date = field.parseDate(val);
        if(!date){
            return;
        }
        if (field.startDateField && (!this.dateRangeMax || (date.getTime() != this.dateRangeMax.getTime()))) {
            var start = Ext.getCmp(field.startDateField);
            start.setMaxValue(date);
            start.validate();
            this.dateRangeMax = date;
        } 
        else if (field.endDateField && (!this.dateRangeMin || (date.getTime() != this.dateRangeMin.getTime()))) {
            var end = Ext.getCmp(field.endDateField);
            end.setMinValue(date);
            end.validate();
            this.dateRangeMin = date;
        }
        /*
         * Always return true since we're only using this vtype to set the
         * min/max allowed values (these are tested for after the vtype test)
         */
        return true;
    }
});

Ext.onReady(function(){

	var FORM_URL = 'Employee_Data.php';
    Ext.QuickTips.init();
    var date_format_string = 'd/m/Y';
	function formatDate(value){
		try{
			value = value ? ( (value.dateFormat(date_format_string) != '01/01/1970' && value.dateFormat(date_format_string) != '31/12/1969') ? value.dateFormat(date_format_string):'' ) : '';
			return value;
		}catch(e){}
    };
    var fp;
    var employeeCardHistory = Ext.data.Record.create([
                               			'id',
                               			'employeecardid',
                               			'fromdate'
                               		]);
    var gridEmployeeCard;
    
    deleteCard = function(value){
    	var sm = gridEmployeeCard.getSelectionModel();
		var sel = sm.getSelected();	
    
    	Ext.Msg.show({
			title: CONFIRM_DELETE, 
			buttons: Ext.MessageBox.YESNO,
			msg: ARE_YOU_SURE_TO_DELETE_THE+' '+EMPLOYEE_CARD_ID+' '+ sel.data.employeecardid + '?',
			fn: function(btn){
				if (btn == 'yes'){
			    	var conn = new Ext.data.Connection();
					conn.request({
					 	url: 'Employee_Data.php',
					 	params: {
					 		action: 'deleteCard',
							employeeCardID: value
					 	},
					 	success: function(resp,opt){
					 		gridEmployeeCard.getStore().remove(sel);
					 	},
					 	failure: function(resp,opt){			
					 		Ext.Msg.alert(ERROR, UNABLE_TO_DELETE+' '+EMPLOYEE_CARD_ID+' '+ sel.data.employeecardid);
					 	}
					 });
				}
    		}	
    	});	
    }
    
    function deleteEmployeeCard(value){
    	return '<a href="#" onclick="javascript:deleteCard(\''+value+'\');">Delete</a>';
    }	
    function moveEmployeeCardID(){
    	var currentEmployeeCardID = fp.getForm().findField('CurrentEmployeeCardID').getValue();
    	var button = Ext.getCmp('btnMoveEmployee');
    	if (currentEmployeeCardID != employeecardid){
    		Ext.Msg.alert(ERROR, EMPLOYEE_CARD_ID+' '+IS_INVALID);
    		return;
    	}	
    	Ext.Msg.show({
			title: MOVE+' '+EMPLOYEE_CARD_ID, 
			buttons: Ext.MessageBox.YESNO,
			msg: ARE_YOU_SURE_TO_MOVE+' '+EMPLOYEE_CARD_ID+' '+ currentEmployeeCardID + '?',
			fn: function(btn){
				if (btn == 'yes'){
			    	var conn = new Ext.data.Connection();
					conn.request({
					 	url: 'Employee_Data.php',
					 	params: {
					 		action: 'moveCard',
							employeeCardID: currentEmployeeCardID,
							userid: EmployeeID
					 	},
					 	success: function(resp,opt){
					 		fp.getForm().findField('CurrentEmployeeCardID').setValue('');
					 		employeecardid = '';
					 		var insert_id = Ext.util.JSON.decode(resp.responseText).id;

					 		var empHis = new employeeCardHistory({id: insert_id,employeecardid: currentEmployeeCardID,fromdate: new Date()});
					 		gridEmployeeCard.getStore().insert(gridEmployeeCard.getStore().getCount(), empHis);
					 		button.disable();
					 	},
					 	failure: function(resp,opt){		
					 		Ext.Msg.alert(ERROR, UNABLE_TO_MOVE+' '+EMPLOYEE_CARD_ID+' '+ currentEmployeeCardID);
					 	}
					 });
				}
    		}	
    	});
    }	
    
    // turn on validation errors beside the field globally
    Ext.form.Field.prototype.msgTarget = 'side';
	
    // create the Data Store 
    var store_employeecard = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'employeecardid', {name:'fromdate', type:'date',dateFormat:'Y-m-d'}]
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Employee_Data.php?employeecard=true&EmployeeID='+EmployeeID
		}),
		autoLoad: true,
		sortInfo: {field:'fromdate', direction:'ASC'}
    });
    
    
	 var store_countries = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'country', 'abbreviation', 'countryareacode']
           }),
        proxy: new Ext.data.HttpProxy({
			url: 'Settings_Data.php?type=countries'
		}),
		autoLoad: true,
		sortInfo: {field:'country', direction:'ASC'}
    });

    var storeStatus = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'userstatus']
           }),
        proxy: new Ext.data.HttpProxy({
        	url: 'Settings_Data.php?action=status'
		}),
		autoLoad: true,
		sortInfo:{field:'userstatus', direction:'ASC'}
    });
    
    
	function selectCountry(value){
		return	 value;
	}
	var personal = new Ext.form.FieldSet({
            	title: PERSONAL_INFORMATION,
				autoHeight: true,
				style: 'margin-bottom: 3px; padding-left: 10px; padding-right: 5px; padding-top: 3px; padding-bottom: 0;',
				items:{
					layout: 'column',
            		defaults: {
                		border: false
            		},
			 		items: [{
						bodyStyle: Ext.isIE ? '' : 'padding-right:20px; padding-left: 5px;',
						width: Ext.isIE ? 210 : 250,
						xtype:'fieldset',
						layout: 'form',
						labelWidth: 60,
                    	autoHeight: true,
							items:[{
								xtype: 'datefield',
								width: 90,
		                    	name: 'Birthday',
		                    	fieldLabel: BIRTH_DAY,
								id: 'Birthday',
								format: date_format_string,
								value: birth_date,
								//readOnly: true,
        						vtype: 'daterange',
								listeners: {
									specialkey: function(s, e){
										if(e.getKey() == Ext.EventObject.ENTER)
											set_focus(s.id);
									}
								}
	
							},
							{
								width:107,
								xtype: 'textfield',
		                    	name: 'Religion',
		                    	fieldLabel: RELIGION,
								value: religion,
								id: 'Religion',
								listeners: {
									specialkey: function(s, e){
										if(e.getKey() == Ext.EventObject.ENTER)
											set_focus(s.id);
									}
								}	
							}]
            		},
					{
					xtype:'fieldset',
					bodyStyle: Ext.isIE ? '' : 'padding-right:20px;padding-left:35px;',
					width: Ext.isIE ? 250 : 310,
					layout: 'form',
					labelWidth: 90,
                    autoHeight: true,
					items:[{
								xtype: 'textfield',
								width:127,
		                    	name: 'BirthPlace',
								id: 'BirthPlace',
								value: birthplace,
		                    	fieldLabel: BIRTH_PLACE,
								listeners: {
									specialkey: function(s, e){
										if(e.getKey() == Ext.EventObject.ENTER)
											set_focus(s.id);
									}
								}	
							},
							{
								xtype: 'combo',
								store: store_countries,
								displayField: 'country',
								valueField : 'id',
						        typeAhead: true,
						        mode: 'local',
						        forceSelection: true,
						        triggerAction: 'all',
						        emptyText:SELECT_A_COUNTRY,
								fieldLabel: NATIVE_COUNTRY,
								editable: true,
								width:110,
								minListWidth: 151,
								name: 'selected_country',
								id: 'selected_country',
								listeners: {
									specialkey: function(s, e){
										if(e.getKey() == Ext.EventObject.ENTER)
											set_focus(s.id);
									}
								},
								lazyRender:     true,
								value: country,
								hiddenName: 'selected_country_id',
								selectOnFocus:true			
							},{
								xtype : 'hidden',
								value : 'true',
								name: 'persopnal'
							},{
								xtype : 'hidden',
								value : EmployeeID,
								name: 'EmployeeID'
							}]
					},
					{
						//bodyStyle: 'padding-right:5px;',
						xtype:'fieldset',
						bodyStyle: Ext.isIE ? '' : 'padding-right:0px; ',
						width: Ext.isIE ? 180 : 170,
						layout: 'form',
						labelWidth: 50,
	                    autoHeight: true,
						items:[{
									xtype: 'checkbox',
									fieldLabel: '',
	                        		labelSeparator: '',
	                        		boxLabel: MARRIED,
	                        		name: 'Married',
									checked: married,
									id: 'Married',
									listeners: {
										specialkey: function(s, e){
											if(e.getKey() == Ext.EventObject.ENTER)
												set_focus(s.id);
										}
									}
								}]
						}
				]}
			});
	var fm = Ext.form;
	var cm = new Ext.grid.ColumnModel([{
        header: EMPLOYEE_CARD_ID,
        dataIndex: 'employeecardid',
        width: 120
     },{
	        header: FROM_DATE,
		   	dataIndex: 'fromdate',
		   	sortable: true,
		   	width: 100,
		   	renderer: formatDate,
		   	editor: new fm.DateField({
	        	   allowBlank: false, 
	        	   format: date_format_string
	        })
        },{
            header: ACTION,
            sortable: true,
            dataIndex: 'id',
            renderer: deleteEmployeeCard,
            width: 80
         }]);

	
    fp = new Ext.FormPanel({
        url: FORM_URL,
		frame: true,
        //labelWidth: 110,
        width: 727,
        renderTo:'form-personal',
        bodyStyle: 'padding:0 10px 0;',
        
        items: [personal,
		{
			xtype:'fieldset',
			style: 'margin: 0px; padding-left: 3px; padding-right: 0px; padding-top: 3px; padding-bottom: 0;',
			autoHeight: true,
			items:[
			{
				items:{
				layout: 'column',
            	border: false,
            	defaults: {
                	columnWidth: '.5',
                	border: false
            	},
			 	items: [
					{
						width: 330,
						bodyStyle: 'padding-right:5px;',
						items: [
							{
								xtype:'fieldset',
								style: 'margin: 0px; padding-left: 10px; padding-right: 0px; padding-top: 3px; padding-bottom: 0;',
								title: HOME_ADDRESS_TRANSPORTATION,
								autoHeight: true,
								items:[{
											xtype: 'textfield',
					                    	name: 'HomePhone',
											id: 'HomePhone',
					                    	fieldLabel: HOME_PHONE,
											value: homephone,
											width:200,
											listeners: {
												specialkey: function(s, e){
													if(e.getKey() == Ext.EventObject.ENTER)
														set_focus(s.id);
												}
											}	
										},
										{
											xtype: 'textfield',
											width:200,
					                    	name: 'PrivateEmail',
											id: 'PrivateEmail',
											value: privateemail,
					                    	fieldLabel: HOME_EMAIL,
											listeners: {
												specialkey: function(s, e){
													if(e.getKey() == Ext.EventObject.ENTER)
														set_focus(s.id);
												}
											}
										},
										{
											xtype: 'textarea',
											width: Ext.isIE ? 197 : 200,
											height:50,
											id: 'HomeAddress',
					                    	name: 'HomeAddress',
											value: homeaddress,
					                    	fieldLabel: PERMANENT_ADDRESS,
											listeners: {
												specialkey: function(s, e){
													if(e.getKey() == Ext.EventObject.ENTER)
														set_focus(s.id);
												}
											}
										},
										{
											xtype: 'textarea',
											width: Ext.isIE ? 197 : 200,
											height: 50, 
					                    	name: 'TempAddress',
											id: 'TempAddress',
											value: tempaddress,
					                    	fieldLabel: TEMP_ADDRESS,
											listeners: {
												specialkey: function(s, e){
													if(e.getKey() == Ext.EventObject.ENTER)
														set_focus(s.id);
												}
											}
										}]
							},
							{
								bodyStyle: 'padding-left:0px;',
								xtype:'fieldset',
								style: 'margin: 0px; padding-left: 10px; padding-right: 0px; padding-top: 3px; padding-bottom: 0;',
			                    title: ACCOUNT,
								height: 85,
								items:[{
									xtype: 'textfield',
								width:200,
								name: 'BankAccountNumber',
								id:'BankAccountNumber',
								fieldLabel: ACCOUNT_NO,
								value: bankaccountnumber
							},{
								xtype: 'textfield',
								width:200,
								name: 'taxCode',
								id:'taxCode',
								fieldLabel: TAX_CODE,
								value: taxCode
							},{
								xtype: 'textfield',
								width:200,
								name: 'accCode',
								id:'accCode',
								fieldLabel: 'Mã TKKT',
								value: accCode
							}]
							},
							{
								bodyStyle: 'padding-left:0px;',
								xtype:'fieldset',
								style: 'margin: 0px; padding-left: 10px; padding-right: 0px; padding-top: 3px; padding-bottom: 0;',
			                    title: EMPLOYEE_STATUS+' '+'[6]',
			                    height: 80,
								items:[{
									xtype : 'combo',
									width: 183,
									name : 'employeeStatusID1',
									id : 'employeeStatus_ID',
									fieldLabel: CURRENT_STATUS,
									store: storeStatus,
									valueField: 'id',
									displayField: 'userstatus',
									mode: 'local',
									minListWidth: 183,
									typeAhead: true,
									triggerAction: 'all',
									editable: true,
									value: employeeStatus,
									hiddenName: 'statusId',
									hiddenValue: employeeStatusID,
									disabled: true
								},{
									xtype: 'datefield',
									width: 183,
									name: 'FromDateStatus',
									id: 'FromDateStatus',
									fieldLabel: FROM_DATE,
									format: date_format_string,
									value: fromDateStatus,
									disabled: true
								},{
                                    xtype: 'checkbox',
                                    fieldLabel: '',
                                    labelSeparator: '',
                                    boxLabel: LABEL_HAVE_BABY,
                                    name: 'is_have_baby',
                                    checked: is_have_baby,
                                    id: 'is_have_baby',
                                    listeners: {
                                        specialkey: function(s, e){
                                            if(e.getKey() == Ext.EventObject.ENTER)
                                                set_focus(s.id);
                                        }
                                    }
                                }]
							}	
						]
					
            		},
					{
						width: 360,
						bodyStyle: 'padding-right:0px;',
						items: [
							{
					items:{
					width:358,			
					xtype:'fieldset',
					title: ID_CARD_PASSPORT,
					style: 'margin: 0px; padding-left: 10px; padding-right: 0px; padding-top: 3px; padding-bottom: 1px;',
                    autoHeight: true,
					items:[{
								xtype: 'textfield',
								width: 233,
		                    	name: 'IDCardNo',
								id: 'IDCardNo',
								value: idcardinfo,
		                    	fieldLabel: ID_CARD_NO,
								listeners: {
									specialkey: function(s, e){
										if(e.getKey() == Ext.EventObject.ENTER)
											set_focus(s.id);
									}
								}	
							},
							{
								xtype: 'datefield',
								width: 216,
		                    	name: 'IssueDateCard',
								id: 'IssueDateCard',
		                    	fieldLabel: ISSUE_DATE,
								format: 'd/m/Y',
								value: issue_date_card,
								vtype: 'daterange',
								listeners: {
									specialkey: function(s, e){
										if(e.getKey() == Ext.EventObject.ENTER)
											set_focus(s.id);
									}
								}
							},
							{
								xtype: 'textfield',
								width:233,
		                    	name: 'IssuePlaceCard',
								id: 'IssuePlaceCard',
								value: issue_place_card,
		                    	fieldLabel: ISSUE_PLACE,
								listeners: {
									specialkey: function(s, e){
										if(e.getKey() == Ext.EventObject.ENTER)
											set_focus(s.id);
									}
								}
							},
							{
								xtype: 'textfield',
								width:233,
		                    	name: 'PassportNo',
								id: 'PassportNo',
								value: passport_no,
		                    	fieldLabel: PASSPORT_NO,
								listeners: {
									specialkey: function(s, e){
										if(e.getKey() == Ext.EventObject.ENTER)
											set_focus(s.id);
									}
								}
							},
							{
								xtype: 'datefield',
								width: 216,
		                    	name: 'IssueDatePassport',
		                    	fieldLabel: ISSUE_DATE,
								id: 'IssueDatePassport_1',
								format: date_format_string,
								value: (issue_date_passport != "1970-01-01") ? issue_date_passport : '',
								//readOnly: true,
        						vtype: 'daterange',
								listeners: {
									specialkey: function(s, e){
										if(e.getKey() == Ext.EventObject.ENTER)
											set_focus(s.id);
									}
								}
							},
							{
								xtype: 'datefield',
		                    	name: 'ExpriedDatePassport',
								width: 216,
		                    	fieldLabel: EXPRIED_DATE,
								id: 'ExpriedDatePassport_1',
								format: date_format_string,
								value: (expried_date_passport != "1970-01-01") ? expried_date_passport : '',
								//readOnly: true,
        						vtype: 'daterange',
								listeners: {
									specialkey: function(s, e){
										if(e.getKey() == Ext.EventObject.ENTER)
											set_focus(s.id);
									}
								}
							},
							{
								xtype: 'textfield',
								width:233,
		                    	name: 'IssuePlacePassport',
								id: 'IssuePlacePassport',
								value: issue_place_passport,
		                    	fieldLabel: ISSUE_PLACE,
		                    	style : Ext.isIE ? 'margin-bottom: 8px;' : 'margin-bottom: 3px;',
								listeners: {
									specialkey: function(s, e){
										if(e.getKey() == Ext.EventObject.ENTER)
											set_focus(s.id);
									}
								}
							}
							]
						}
					},
							{
								bodyStyle: 'padding-left:0px;',
								xtype:'fieldset',
								width:358,
			                    title: EMPLOYEE_CARD_ID+' '+'[5]',
			                    style: 'margin-bottom: 3px; padding-left: 10px; padding-right: 0px; padding-top: 3px; padding-bottom: 3px;',
								autoHeight: true,
								items:[{
											layout: 'column',
											border: false,
											defaults: {
												border: false
											},
											items: [{
														labelWidth: 130,
														layout: 'form',
														width: 260,
														items:[{
															xtype: 'textfield',
															width:110,
															style: 'margin-bottom: 3px;',
									                    	name: 'CurrentEmployCardID',
															id:'CurrentEmployeeCardID',
									                    	fieldLabel: CURRENT_EMPLOYEE_CARD_ID,
															value: employeecardid,
															listeners: {
																specialkey: function(s, e){
																	if(e.getKey() == Ext.EventObject.ENTER)
																		set_focus(s.id);
																}
															}	
														}]
											       },{
														xtype: 'button',
														text: MOVE,
														id:'btnMoveEmployee',
														disabled: (employeecardid == '' || read_only) ? true: false,
														tooltip: MOVE_CURRENT_EMPLOYEE_CARD_ID_TO_EMPLOYEE_CARD_HISTORY,
														style: 'margin-left:5px; margin-bottom: 3px;',
														handler: function(){
															moveEmployeeCardID();
														}
													}
											       ]
								       },
								       gridEmployeeCard = new Ext.grid.EditorGridPanel({
								    	   		id: 'GridEmployeeCardID',
										        store: store_employeecard,
										        cm: cm,
										        clicksToEdit: click_to_edit,
										        width:339,
										        height:99,
										        title:'',
										        viewConfig: {
										            forceFit:true
										        },
										        listeners: {
										       		afteredit: function(e){
										       			if(e.field == 'fromdate' && e.value == ''){
										       				Ext.Msg.alert(ERROR, FROM_DATE+' '+NOT_EMPTY);
															e.record.reject();
										       			}else{
										       				var conn = new Ext.data.Connection();
															var update_id = e.record.id;
															post_data = e.value.dateFormat('Y-m-d');														
															conn.request({
										       					url: 'Employee_Data.php?UpdateFromDate=Yes', 
										       					params:{
										       						entrancecardid: update_id,
										       						fromdate: post_data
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
												})
											})
										]
							}	
						]
					
            		}	
				]}
			}
			]
		}],
        buttons: [{
            text: SAVE,
            disabled: (read_only)? true : false,
            handler: function(){
        		fp.getForm().findField('EmployeeID').setValue(EmployeeID);

        		var countryHidden = fp.getForm().findField('selected_country_id');
        		if(countryHidden && countryHidden.getValue() == country){
        			countryHidden.setValue(countryid);
        		}

				var empcardid = fp.getForm().findField('CurrentEmployeeCardID').getValue();

				fp.getForm().submit({
					method:'POST',
					waitTitle:CONNECTING,
					waitMsg:SENDING_DATA,
					success: function(f, a){
						var countryCombo = Ext.getCmp('selected_country');
						if(countryCombo && countryCombo.getRawValue() != ''){
							country = countryCombo.getRawValue();
							countryid = countryCombo.getValue();
						}
						if(empcardid != ''){
							Ext.getCmp('btnMoveEmployee').enable();
						}else{
							Ext.getCmp('btnMoveEmployee').disable();
						}
						msg(INFO, SAVING_DATA_SUCCESS);
						employeecardid = empcardid;
					},
					failure: function(f, a){

						var obj = Ext.util.JSON.decode(a.response.responseText);
						if (obj.msg == 'Existed'){
							Ext.Msg.show({
								title: ERROR_DATA_INPUT,
								buttons: Ext.MessageBox.YESNO,
								msg: EMPLOYEE_CARD_ID+' '+empcardid+' '+EXISTED_USED_BY_EMPLOYEE_ID+' '+ obj.userid +' '+ARE_YOU_SURE_UPDATE_THIS_CARD_FOR+' '+ EmployeeID + '?',
								fn: function(btn){
									if (btn == 'yes'){
										var conn = new Ext.data.Connection();
										conn.request({
											url: 'Employee_Data.php',
											params: {
												action: 'MoveUpdate',
												employeeCardID: empcardid,
												userold: obj.userid,
												usernew: EmployeeID
											},
											success: function(resp,opt){
												fp.getForm().submit({
													method:'POST',
													waitTitle:CONNECTING,
													waitMsg:SENDING_DATA,
													success: function(f, a){
														Ext.getCmp('btnMoveEmployee').enable();
														msg(INFO, SAVING_DATA_SUCCESS);
														employeecardid = empcardid;
													},
													failure: function(f, a){
														msg(ERROR, obj.errors.reason, Ext.MessageBox.ERROR);
													}
												});
											},
											failure: function(resp,opt){
												Ext.Msg.alert(ERROR, UNABLE_TO_MOVE+' '+EMPLOYEE_CARD_ID+' '+ currentEmployeeCardID);
											}
										});
									}
								}
							});
						}else{
							msg(ERROR, obj.errors.reason, Ext.MessageBox.ERROR);
						}

					}
				});
        		
            }
        },
		{
			 text: CANCEL,
			 handler: function(){
			 	window.location.href = BACK_URL;
			 }
		}]
    });

	Ext.getCmp('GridEmployeeCardID').getStore().reload();
	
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
	
	function set_focus(s_id){
		try{
			var arr = ['Birthday', 'Religion', 'BirthPlace', 'selected_country', 'HomePhone', 'PrivateEmail', 'HomeAddress', 'TempAddress', 'transportation_id', 'BankAccountNumber', 'employeeStatus_ID', 'IDCardNo', 'IssueDateCard', 'IssuePlaceCard', 'PassportNo', 'IssueDatePassport_1', 'ExpriedDatePassport_1', 'IssuePlacePassport', 'CurrentEmployeeCardID', 'btnMoveEmployee', 'GridEmployeeCardID'];
			for(i =0; i < arr.length; i++){
				if(arr[i] == s_id){
					break;
				}
			}
			if(i >= arr.length){
				return;
			}
				
			Ext.getCmp(arr[i+1]).focus();
		}catch(e){}
		
	}
});