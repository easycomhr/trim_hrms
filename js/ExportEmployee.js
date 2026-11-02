Ext.onReady(function(){
	var flagCheck = true;

    var storeDateType = new Ext.data.SimpleStore({
        fields: ['id', 'name'],
        data : [['1','Ngày vào'],['2','Ngày chính thức']]
    });

    var tree = new Ext.tree.TreePanel({
        renderTo:'exportemployee',
        title: EXPORT_EMPLOYEE,
        height: 450,
        width: 450,
        useArrows:true,
        autoScroll:true,
        animate:true,
        enableDD:true,
        containerScroll: true,
        rootVisible: false,
        frame: true,
        root: {
            nodeType: 'async'
        },
        dataUrl: 'js/FieldName.json',
        listeners: {
            'checkchange': function(node, checked){
                if(checked){
                    node.getUI().addClass('complete');
                }else{
                    node.getUI().removeClass('complete');
                }
            }
        },
        
        bbar: [{
			xtype: 'tbtext', 
			text: '&nbsp;&nbsp;&nbsp;'
		},new Ext.form.Checkbox({
			checked: true,
        	handler: function(){
				flagCheck = !flagCheck;
	        	var i;
	            for (i=0; i< tree.root.childNodes.length; i++){
	            	if (!flagCheck && tree.root.childNodes[i].ui.isChecked())
	            		tree.root.childNodes[i].ui.toggleCheck();
	            	else if(flagCheck && !tree.root.childNodes[i].ui.isChecked())
	            		tree.root.childNodes[i].ui.toggleCheck();
	            }
	            
        	}
        }),{
			xtype: 'tbtext', 
			text: CHECK_UNCHECK_ALL
		},{xtype: 'tbfill'},{
            text: EXPORT,
            disabled: read_only,
            icon: './css/images/ext/export.png',
            cls: 'x-btn-text-icon',
            handler: function(){
                var message = '', selNodes = tree.getChecked();
                Ext.each(selNodes, function(node){
                	if(message.length > 0){
                        message += ',';
                    }
                    if ( node.text == 'Mã NV')
                    	message += 'us.userid';
                    else if ( node.text == 'Bộ phận')
                        message += 'division';
                    else if ( node.text == 'Phòng ban')
                    	message += 'departmentname';
                    else if ( node.text == 'Họ và tên')
                    	message += 'realname';
                    else if ( node.text == 'Biệt danh')
                    	message += 'nickname';
                    else if ( node.text == 'Chức danh')
                    	message += 'companyposition';
                    else if ( node.text == 'Giới tính')
                    	message += 'sex';
                    else if ( node.text == 'Đ/C thường trú')
                    	message += 'homeaddress';
                    else if ( node.text == 'Đ/C tạm trú')
                    	message += 'tempaddress';
                    else if ( node.text == 'CMND')
                    	message += 'idnumber';
                    else if ( node.text == 'Mã thẻ')
                    	message += 'employeecardid'; 
                    else if ( node.text == 'Có gia đình')
                    	message += 'married';
                    else if ( node.text == 'Ngày sinh')
                    	message += 'birthdate';
                    else if ( node.text == 'Nơi sinh')
                    	message += 'birthplace';
                    else if ( node.text == 'Quốc tịch')
                    	message += 'country';
                    else if ( node.text == 'Tình trạng')
                    	message += 'userstatus';
                    else if ( node.text == 'Khu vực')
                    	message += 'officename';
                    else if ( node.text == 'TK ngân hàng')
                    	message += 'bankaccountnumber';
                    else if ( node.text == 'Ngày vào làm')
                    	message += 'probationstart';
                    else if ( node.text == 'Ngày KT thử việc')
                    	message += 'probationend';
                    else if ( node.text == 'Ngày nghỉ việc')
                    	message += 'terminatedate';
                    else if ( node.text == 'Loại hợp đồng')
                    	message += 'workingterm';
                    else if ( node.text == 'Số hợp đồng')
                    	message += 'contractno';
                    else if ( node.text == 'Ngày kí hợp đồng')
                    	message += 'contractstartday';
                    else if ( node.text == 'Ngày KT hợp đồng')
                    	message += 'contractendday';
                    else if ( node.text == 'Khối văn phòng')
                        message += 'is_office';
                    else if ( node.text == 'Tiền cơm trưa')
                        message += 'is_lunch_allow';
                    else if ( node.text == 'ĐT văn phòng')
                        message += 'office_phone';
                    else if ( node.text == 'Extension')
                        message += 'extension';
                    else if ( node.text == 'ĐT di động')
                        message += 'mobilephone';
                    else if ( node.text == 'Email văn phòng')
                        message += 'companyemail';
                    else if ( node.text == 'Mã số thuế')
                        message += 'taxcode';
                    else if ( node.text == 'Mã TKKT')
                        message += 'acc_code';
                    else if ( node.text == 'Số BHXH')
                        message += 'insurancenumber';
                    else if ( node.text == 'Số BHYT')
                        message += 'healthcareinsurancenumber';
                });
                
                if (message == ''){
                	warning(WARNING,PLEASE_CHECK_AT_LEAST_A_FIELD);
                	return;
                }

                var userId = Ext.getCmp('employee_id').getValue();
                var fromDate = Ext.getCmp('from_date').getValue();
                var toDate = Ext.getCmp('to_date').getValue();
                var dateTypeId = Ext.getCmp('date_type').getValue();


                window.location.href='ExportEmployee_Data.php?not_work=' + not_work + '&FieldName=' + message + '&user_id='+userId + '&from_date='+fromDate + '&to_date='+toDate + '&date_type='+dateTypeId;
            }
        }],
        tbar: new Ext.Panel({
            items:[{
                xtype: 'toolbar',
                id: 'firsttbar',
                items:[{
                    xtype: 'tbtext',
                    text: 'Loại ngày'
                },new Ext.form.ComboBox({
                    id: 'date_type',
                    store: storeDateType,
                    mode: 'local',
                    triggerAction: 'all',
                    emptyText: 'Loại ngày',
                    selectOnFocus:true,
                    displayField:'name',
                    valueField: 'id',
                    value: 1,
                    width: 100
                }),'-',{
                    xtype: 'tbtext',
                    text: 'Từ ngày'
                },{
                    xtype: 'datefield',
                    id: 'from_date',
                    cls: 'x-btn-icon',
                    width : 85,
                    format: date_format_string
                },'-',{
                    xtype: 'tbtext',
                    text: 'Đến ngày'
                },{
                    xtype: 'datefield',
                    id: 'to_date',
                    cls: 'x-btn-icon',
                    width : 85,
                    format: date_format_string
                }]
            },{
                xtype: 'toolbar',
                id: 'secondtoolbar',
                items:[{
                    xtype: 'tbtext',
                    text: 'Mã NV:&nbsp&nbsp&nbsp&nbsp'
                },{
                    xtype: 'textfield',
                    id: 'employee_id',
                    width: 100
                },{xtype: 'tbfill'},{
                    xtype: 'tbbutton',
                    text: 'Đặt lại',
                    tooltip: 'Clear Filter',
                    cls:'x-btn-text-icon',
                    icon: './js/settings/img/find.png',
                    handler: function(){
                        Ext.getCmp('fromdate').setValue('');
                        Ext.getCmp('todate').setValue('');
                        Ext.getCmp('employee_id').setValue('');
                    }
                }]
            }]
        })
    });

    tree.getRootNode().expand(true);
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