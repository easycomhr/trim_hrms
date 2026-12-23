Ext.onReady(function(){
	var FORM_URL = 'Employee_Data.php';
	var UPLOAD_URL = 'UploadImage.php';
	var type = 'general';
	var COLUMN_1_WIDTH = 360;
	var COLUMN_2_WIDTH = 330;
	var isFisrtClick = 'true';
	
	function date_format(value){
		value = value ? value.dateFormat(date_format_string) : '';
		value = (value.dateFormat(date_format_string) != '31/12/1969') ? value : '';
		return value;
	}
	
	var storePosition = new Ext.data.Store({
        // the return will be JSON, so lets set up a reader
        reader: new Ext.data.JsonReader({        	  
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'companyposition', 'position_code']
           }),
        proxy: new Ext.data.HttpProxy({
        	timeout: 9999999,
			url: 'Organization_Data.php?type=positions'
		}),
		autoLoad: true,
		sortInfo:{field:'companyposition', direction:'ASC'}
    });

    var storeDivision = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'divisionid', 'division']
           }),
        proxy: new Ext.data.HttpProxy({
        	timeout: 9999999,
        	url: 'Organization_Data.php?type=divisions'
		}),
		autoLoad: true,
		sortInfo:{field:'division', direction:'ASC'}
    });
    
	var storeSettlement = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id','departmentname']
           }),
        proxy: new Ext.data.HttpProxy({
        	timeout: 9999999,
			url: 'Organization_Data.php?type=settlement'
		}),
		autoLoad: true,
		sortInfo:{field:'departmentname', direction:'ASC'}
    });
    // create the Data Store
    var storeOffice = new Ext.data.Store({
        // the return will be XML, so lets set up a reader
        reader: new Ext.data.JsonReader({
              totalProperty: 'results', // The property which contains the total dataset size (optional)
              root: "rows", // The property which contains an Array of row objects
			  id: "id",  // The property within each row object that provides an ID for the record (optional)
			  fields: ['id', 'officename']
           }),
        proxy: new Ext.data.HttpProxy({
        	timeout: 9999999,
			url: 'Settings_Data.php?type=offices'
		}),
		autoLoad: true,
		sortInfo:{field:'officename', direction:'ASC'}
    });
    
	var fl_basic_info = new Ext.form.FieldSet({
		title : BASIC_INFORMATION,
		style: 'margin: 0px;',
		width: 357,
		height: 120,
		items : [{
			layout: 'form',
			labelWidth: 110,
			width: 340,
			items: [{
					xtype : 'textfield',
					name : 'FullName',
					fieldLabel : FULL_NAME+'*',
					value: realname,
					width : 220,
					id: 'FullName',
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				}]
			},{
				layout: 'form',
				labelWidth: 110,
				width: 340,
				items: [{
					xtype : 'textfield',
					name : 'NickName',
					id : 'NickName',
					width : 220,
					fieldLabel : NICK_NAME,
					value: nickname,
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				}]
			},{
				layout: 'form',
				labelWidth: 110,
				width: 340,
				items: [{
					xtype : 'textfield',
					name : 'EmployeeID',
					id : 'EmployeeID',
					width : 220,
					disabled: true,
					fieldLabel : EMPLOYEE_ID,
					value: employeecode,
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				}]
			},{
					layout: 'column',
					width: 330,
					defaults: {
						border: false
					},
					items: [{
								labelWidth: 110,
								layout: 'form',
								width: 210,
								items:[{
									checked : sex == '0',
									fieldLabel : CHOOSE_SEXY,
									boxLabel : FEMALE,
									name : 'Sex',
									id : 'Female',
									xtype : 'radio',
									inputValue : '0'
								}]
					       },{
								labelWidth: 1,
								width: 80,
								items:[{
									labelSeparator : '',
									width: 70,
									fieldLabel : '',
									boxLabel : MALE,
									name : 'Sex',
									id: 'Male',
									xtype : 'radio',
									inputValue : '1',
									checked: sex != '0'
								}]
					       }]
		       	},{
					xtype : 'hidden',
					value : EmployeeID != 0 ? 'false': 'true',
					name: 'AddGeneral'
				},{
					xtype : 'hidden',
					value : 'true',
					name: 'general'
				},{
					xtype : 'hidden',
					value : EmployeeID,
					name: 'SelectedEmployeeID'
				},{
					xtype : 'hidden',
					value : photopath,
					name: 'photopath'
				}]
	});
	var directPhotoInput = null;
	function openDirectPhotoPicker(){
		if(!directPhotoInput){
			directPhotoInput = document.createElement('input');
			directPhotoInput.type = 'file';
			directPhotoInput.accept = 'image/*';
			directPhotoInput.style.display = 'none';
			document.body.appendChild(directPhotoInput);
			directPhotoInput.onchange = function(){
				if(!directPhotoInput.files || !directPhotoInput.files.length){
					return;
				}
				var file = directPhotoInput.files[0];
				var formData = new FormData();
				formData.append('photo-path', file);
				formData.append('file_name', EmployeeID);
				formData.append('EmployeeID', EmployeeID);

				Ext.MessageBox.wait(UPLOADING + ' ' + PHOTO, PLEASE_WAIT_MINUTE);

				var xhr = new XMLHttpRequest();
				xhr.open('POST', UPLOAD_URL, true);
				xhr.onload = function(){
					Ext.MessageBox.hide();
					directPhotoInput.value = '';
					if(xhr.status === 200){
						try{
							var file_obj = Ext.util.JSON.decode(xhr.responseText);
							if(file_obj && file_obj.success){
								var cacheBuster = '?t=' + new Date().getTime();
								Ext.get('photo_image').dom.src = file_obj.thumbnail_path + cacheBuster;
								Ext.get('photo_link').dom.href = file_obj.full_path + cacheBuster;

								photopath = file_obj.file;
								photopath_full = file_obj.full_path;
								thumbnails_path = file_obj.thumbnail_path;

								if(Ext.isIE && Ext.get('photopath')){
									Ext.get('photopath').dom.value = file_obj.file;
								}else if(fp && fp.getForm().findField('photopath')){
									fp.getForm().findField('photopath').setValue(file_obj.file);
								}
								msg(INFO, UPLOAD + ' ' + PHOTO + ' ' + SUCCESSFUL);
							}else{
								msg(ERROR, FAILURE, Ext.MessageBox.ERROR);
							}
						}catch(e){
							msg(ERROR, FAILURE, Ext.MessageBox.ERROR);
						}
					}else{
						msg(ERROR, FAILURE, Ext.MessageBox.ERROR);
					}
				};
				xhr.onerror = function(){
					Ext.MessageBox.hide();
					directPhotoInput.value = '';
					msg(ERROR, FAILURE, Ext.MessageBox.ERROR);
				};
				xhr.send(formData);
			};
		}
		directPhotoInput.value = '';
		directPhotoInput.click();
	}

	var fl_basic_imag = new Ext.form.FieldSet({
		title : IMAGE,
		style: 'margin: 0px;',
		height: Ext.isIE ? 115 : 145,
		items : [{layout: 'column', items:[{
				  xtype: 'box',
				  id: 'photo',
				  autoEl: {id: 'photo_link',tag: 'a', rel:'lightbox', href: photopath_full, html:'<img id="photo_image" src="'+ thumbnails_path + '" width="'+ IMAGE_WIDTH + '" height="'+IMAGE_HEIGHT+'" alt="" />'}
				},{
					xtype: 'button',
					value: 'Insert Image',					
					text: INSERT_IMAGE,
					style: 'margin: 10px;',
					id: 'upload_button',
					disabled: (EmployeeID == 0 || read_only)? true: false,
					handler: function(){
						openDirectPhotoPicker();
					}
				}]
		}]
	});

	var fl_upload_cv = new Ext.form.FieldSet({
		title : 'Files',
		height: Ext.isIE ? 46 : 45,
		items : [{
			xtype: 'button',
			value: 'Upload File',
			disabled: read_only? true:false,
			text: 'Upload File',
			handler: function(){
				upload_window_cv.show();
			}
		}]
	});

	var fp_upload_cv = new Ext.FormPanel({
		fileUpload: true,
		width: 500,
		frame: true,
		autoHeight: true,
		bodyStyle: 'padding: 10px 10px 0 10px;',
		labelWidth: 50,

		defaults: {
			anchor: '95%',
			allowBlank: false,
			msgTarget: 'side'
		},

		items: [{
			xtype: 'textfield',
			fieldLabel: 'Name',
			name: 'file_name',
			hideLabel: true,
			value: EmployeeID,
			hidden: true,
			id: 'file_name'
		},{
			xtype: 'fileuploadfield',
			id: 'cv-path',
			emptyText: 'Select File',
			fieldLabel: 'File',
			name: 'cv-path',
			buttonCfg: {
				text: '',
				iconCls: 'upload-icon'
			}
		}],

		buttons: [{
			text: 'Upload',
			handler: function(){

				if(fp_upload_cv.getForm().isValid()){

					fp_upload_cv.getForm().submit({
						url: 'UploadCV.php',
						waitMsg: 'Đang tải file...',
						success: function(f, o){

							var file_obj = Ext.util.JSON.decode(o.response.responseText);
							msg('Info', 'Tải file thành công');
							upload_window_cv.hide();
							if(Ext.getCmp('gridFiles')){
								Ext.getCmp('gridFiles').getStore().reload();
							}

						},
						failure: function(f, o){
							msg(ERROR, FAILURE, Ext.MessageBox.ERROR);
						}
					});
				}
			}
		},{
			text: 'Cancel',
			handler: function(){
				upload_window_cv.hide();
			}
		}]
	});

    var fl_position = new Ext.form.FieldSet({
				title : POSITION+' '+'&'+' '+OFFICE_LOCATION,
				style: 'margin: 0px;',
				height: 298,
				labelWidth: 110,
				items: [/*{
					xtype : 'combo',
					width: 203,
					minListWidth: 220,
					name : 'Office_ID',
					id : 'Office_ID',
					fieldLabel : 'Khu vực*',
					store: storeOffice,
					valueField: 'id',
					displayField: 'officename',
					mode: 'local',
					typeAhead: true,
					triggerAction: 'all',
					hiddenName: 'Office',
					value: officename,
					editable: true
				},*/{
					xtype : 'combo',
					name : 'Division_ID',
					id : 'Division_ID',
					fieldLabel : 'Bộ phận*',
					width: 203,
					minListWidth: 220,
					store: storeDivision,
					valueField: 'id',
					displayField: 'division',
					mode: 'local',
					typeAhead: true,
					triggerAction: 'all',
					editable: true,
					hiddenName: 'Division',
					value: division,
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				},{
					xtype : 'combo',
					width: 203,
					minListWidth: 220,
					name : 'Department_ID',
					id : 'Department_ID',
					fieldLabel : DEPARTMENT+'*',
					store: storeSettlement,
					valueField: 'id',
					value: departmentname,
					displayField: 'departmentname',
					hiddenName : 'Department',
					mode: 'local',
					typeAhead: true,
					triggerAction: 'all',
					editable: true,
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				},{
					bodyStyle: 'padding-right:3px;',
					xtype : 'combo',
					name : 'Position_ID',
					id : 'Position_ID',
					width: 203,
					minListWidth: 220,
					fieldLabel : 'Chức danh*',
					store: storePosition,
					valueField: 'id',
					displayField: 'companyposition',
					mode: 'local',
					hiddenName: 'PositionID',
					typeAhead: true,
					triggerAction: 'all',
					editable: true,
					value: companyPosition,
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				},{
					xtype: 'datefield',
					id: 'joindate',
					fieldLabel : 'Ngày vào làm*',
					width : 203,
					value: joinDate,
					format: date_format_string
				},{
					xtype: 'datefield',
					id: 'permanent_date',
					fieldLabel : 'Ngày chính thức*',
					width : 203,
					value: permanentDate,
					format: date_format_string
				},{
					xtype: 'datefield',
					id: 'senior_date',
					fieldLabel : 'Ngày thâm niên',
					width : 203,
					value: seniorDate,
					format: date_format_string
				},{
					xtype: 'datefield',
					id: 'stopdate',
					cls: 'x-btn-icon',
					fieldLabel : STOP_DATE,
					width : 203,
					value: terDate,
					format: date_format_string
				},{
					xtype: 'checkbox',
					fieldLabel: '',
					labelSeparator: '',
					boxLabel: 'Người Nhật[Y/N]',
					name: 'IsForeigner',
					checked: isForeigner == 0 ? false : true,
					id: 'IsForeigner',
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				},{
					xtype: 'checkbox',
					fieldLabel: '',
					labelSeparator: '',
					boxLabel: 'Khối văn phòng[Y/N]',
					name: 'IsOffice',
					checked: isOffice == 0 ? false : true,
					id: 'IsOffice',
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				},{
					xtype: 'checkbox',
					fieldLabel: '',
					labelSeparator: '',
					boxLabel: 'Tiền cơm trưa[Y/N]',
					name: 'IsLunchAllow',
					checked: isLunchAllow == 0 ? false : true,
					id: 'IsLunchAllow',
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				}
			]
	});

	var fl_office = new Ext.form.FieldSet({
		title : OFFICE_CONTACT,
		style: 'margin: 0px;',
		autoHeight : true,
		labelWidth : 140,
		defaults: {
			width: 160
		},
		items : [{
				xtype : 'textfield',
				name : 'OfficePhoneExtension',
				id : 'OfficePhoneExtension',
				fieldLabel : OFFICE_PHONE_EXTENSION,
				value: office_phone,
				listeners: {
					specialkey: function(s, e){
						if(e.getKey() == Ext.EventObject.ENTER)
							set_focus(s.id);
					}
				}
			},{
					xtype : 'textfield',
					name : 'MobilePhone',
					id : 'MobilePhone',
					fieldLabel : MOBILE_PHONE,
					value: mobilephone,
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				},{
					xtype : 'textfield',
					name : 'OfficeEmail',
					id : 'OfficeEmail',
					fieldLabel : OFFICE_EMAIL,
					value: companyemail,
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				},{
					xtype : 'textfield',
					name : 'Extension',
					id : 'Extension',
					fieldLabel : 'Extension',
					value: extension,
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				}
		]
	});

	var fl_note = new Ext.form.FieldSet({
		autoHeight : true,
		style: 'margin: 0px;',
		width : 325,
		height: 110,
		title : NOTES,
		items : [{
					xtype : 'textarea', // textarea
					name : 'Notes',
					id : 'Notes',
					width : 305,
					height: 171,
					labelSeparator : '',
					hideLabel : true,
					value: notes,
					listeners: {
						specialkey: function(s, e){
							if(e.getKey() == Ext.EventObject.ENTER)
								set_focus(s.id);
						}
					}
				}]
	});

	var fl_button = new Ext.form.FieldSet({
		autoHeight : true,
		width : 610,
		style: 'margin: 0px;',
		buttons : [{
			text : SAVE,
			id: 'save',
			handler : function() {
				Ext.Msg.wait(SAVE+' '+DATA, PLEASE_WAIT_MINUTE);
				fp.getForm().submit({
					success : function(f, a) {
						Ext.Msg.hide();
						Ext.Msg.alert(WARNING, SUBMIT);
					},
					failure : function(f, a) {
						Ext.Msg.hide();
						if (a.failureType === Ext.form.Action.CONNECT_FAILURE) {
							Ext.Msg.alert(FAILURE, SERVER_REPORTED
											+ a.response.status + ' '
											+ a.response.statusText);
						}
						if (a.failureType === Ext.form.Action.SERVER_INVALID) {
							Ext.Msg.alert(WARNING, a.result.errormsg);
						}
					}
				});
			}
		},{
			text : RESET
		},{
			text : CANCEL
		}]
	});

    Ext.form.Field.prototype.msgTarget = 'side';

    var fp = new Ext.FormPanel({
        frame: true,
        labelWidth: 370,
        width: 727,
        height: 530,
		id: 'form-general',
        renderTo:'form-general',
        bodyStyle: 'padding:0 10px 0;',
        url: FORM_URL,

        items: [{
            layout: 'column',
            border: false,
            bodyStyle: 'margin: 0px;',
            items: [{
                bodyStyle: 'padding-right:3px;',
				width:COLUMN_1_WIDTH,
                items: [fl_basic_info,fl_position, fl_upload_cv]
            },{
                bodyStyle: 'padding-left:3px;',
				width: COLUMN_2_WIDTH,
                items: [fl_basic_imag, fl_office, fl_note]
            }]
        }],
        buttons: [{
            text: SAVE,
            disabled: (read_only)? true : false,
            handler: function(){

        		if(checkInput()){
        			if (fp.getForm().findField('FullName').getValue() == realname)
        				fp.getForm().findField('FullName').setValue(realname);

		        	var posHidden = fp.getForm().findField('PositionID');
		        	if (posHidden.getValue() == companyPosition)
		    			posHidden.setValue(positionid);

		    		var divHidden = fp.getForm().findField('Division');
		    		if (divHidden.getValue() == division)
		    			divHidden.setValue(divisionid);

		    		var deptHidden = fp.getForm().findField('Department');
		    		if (deptHidden.getValue() == departmentname){
		    			deptHidden.setValue(departmentid);
		    		}

					fp.getForm().submit({
						method:'POST',
                        waitTitle:CONNECTING,
                        waitMsg:SENDING_DATA,
						success: function(f, a){

							var obj = Ext.util.JSON.decode(a.response.responseText);

							var posCombo = Ext.getCmp('Position_ID');
							if(posCombo && posCombo.getRawValue() != ''){
								companyPosition = posCombo.getRawValue();
								positionid = posCombo.getValue();
							}
							var divCombo = Ext.getCmp('Division_ID');
							if(divCombo && divCombo.getRawValue() != ''){
								division = divCombo.getRawValue();
								divisionid = divCombo.getValue();
							}
							var deptCombo = Ext.getCmp('Department_ID');
							if(deptCombo){
								departmentname = deptCombo.getRawValue();
								departmentid = deptCombo.getValue();
							}

							msg(INFO, SAVING_DATA_SUCCESS);

							if(obj.userid != '' && obj.insert == true){
								window.location.href='EmployeeEditor.php?EmployeeID='+obj.userid;
							}

						},
						failure: function(f, a){
							var obj = Ext.util.JSON.decode(a.response.responseText);
							msg(ERROR, obj.msg, Ext.MessageBox.ERROR);
						}
					});
				}

            }
        },{
            text: CANCEL,
            handler: function(){
               window.location.href = BACK_URL;
            }
        }]
    });

	var checkInput = function(){

		if (fp.getForm().findField('FullName').getValue() == '') {
			warning(WARNING, PLEASE_ENTER + ' ' + FULL_NAME + ' ' + FOR + ' ' + EMPLOYEE);
			fp.getForm().findField('FullName').focus(true, true);
			return false;
		}
		if (fp.getForm().findField('Position_ID').getValue() == '') {
			warning(WARNING, PLEASE_ENTER + ' ' + POSITION + ' ' + FOR + ' ' + EMPLOYEE);
			fp.getForm().findField('Position_ID').focus(true, true);
			return false;
		}
		if (fp.getForm().findField('Division_ID').getValue() == '') {
			warning(WARNING, PLEASE_ENTER + ' ' + DIVISION + ' ' + FOR + ' ' + EMPLOYEE);
			fp.getForm().findField('Division_ID').focus(true, true);
			return false;
		}

		return true;

	};

var fp_upload = new Ext.FormPanel({
        fileUpload: true,
        width: 500,
        frame: true,
        autoHeight: true,
        bodyStyle: 'padding: 10px 10px 0 10px;',
        labelWidth: 60,
        defaults: {
            anchor: '95%',
            allowBlank: false,
            msgTarget: 'side'
        },
        items: [{
            xtype: 'textfield',
            fieldLabel: NAME,
			value: EmployeeID,
			id: 'file_name'
        },{
            xtype: 'fileuploadfield',
            id: 'photo-path',
            emptyText: SELECT_A_IMAGE,
            fieldLabel: PHOTO,
            name: 'photo-path',
            buttonCfg: {
                text: '',
                iconCls: 'upload-icon'
            }
        }],
        buttons: [{
            text: SAVE,
            handler: function(){

        		if(fp_upload.getForm().isValid()){
	                fp_upload.getForm().submit({
	                    url: UPLOAD_URL,
	                    waitMsg: UPLOADING+' '+PHOTO,

	                    success: function(f, o){
							var file_obj = Ext.util.JSON.decode(o.response.responseText);

							Ext.get('photo_image').dom.src = file_obj.thumbnail_path;
							Ext.get('photo_link').dom.href = file_obj.full_path;

							if(Ext.isIE)
								Ext.get('photopath').dom.value = file_obj.file;

							else
								fp.getForm().findField('photopath').setValue(file_obj.file);
							msg(INFO, UPLOAD+' '+PHOTO+' '+SUCCESSFUL);
							upload_window.hide();
	                    }
	                });
                }
            }
        },{
            text: RESET,
            handler: function(){
                fp.getForm().reset();
            }
        },{
            text: CLOSE,
            handler: function(){
                upload_window.hide();
            }
        }]
    });

 	var upload_window = new Ext.Window({
		title: UPLOAD_PHOTO,
		width: 400,
		height: 150	,
		layout: 'fit',
		bodyStyle: 'padding:5px;',
		buttonAlign: 'center',
		items: fp_upload,
		closable: false,
		modal: true
	});

	var upload_window_cv = new Ext.Window({
		title: 'Upload File',
		width: 400,
		height: 150	,
		layout: 'fit',
		bodyStyle: 'padding:5px;',
		buttonAlign: 'center',
		items: fp_upload_cv,
		closable: false,
		modal: true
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
	var warning = function(title, message, icon){
        msg(title, message, Ext.MessageBox.WARNING)
    };

	function set_focus(s_id){
		try{
			var arr = ['FullName', 'NickName', 'EmployeeID', 'upload_button', 'Position_ID', 'Division_ID','Department_ID', 'Office_ID', 'OfficePhoneExtension', 'MobilePhone', 'OfficeEmail', 'FaxNumber', 'Notes', 'save'];
			
			for(i =0; i < arr.length; i++){
				
				if(arr[i] == s_id){
					break;
				}
			}
			if(i >= arr.length){
				console.log('Out of range:' + s_id)
				return;
			}
				
			Ext.getCmp(arr[i+1]).focus();
		}catch(e){}
		
	}
});
