
Ext.onReady(function(){
	var fp_report = new Ext.FormPanel({
        frame:true,
        title: 'Danh sách nhân viên đã nghỉ việc',
        bodyStyle:'padding:5px 5px 0',
        width: 250,
        renderTo:'export-terminal',
        items: [{
        	layout: 'form',
			labelWidth: 80,
			width: 240,
			items:[{
				fieldLabel:"Từ ngày",
				xtype:'datefield',				
				id:'fromdate',
				name: 'formdate',
			    allowBlank: false,
			    format: 'd/m/Y',
				value: new Date()
			},{
				fieldLabel: 'Đến ngày',
				xtype:'datefield',				
				id:'todate',
				name: 'todate',
				allowBlank: false,
				format: 'd/m/Y',
				value: new Date()
			}]
        }] , buttons: [{
            text: 'Xuất báo cáo',
            handler: function(){ 
				var from = fp_report.findById('fromdate').getValue().dateFormat('Y-m-d');
				var to = fp_report.findById('todate').getValue().dateFormat('Y-m-d');
				if(from == null ||to == null){
					Ext.Msg.show('Error','Vui lòng chọn ngày');
				}
				else{
					window.location.href = 'ExportEmployeeTerminated_Data.php?from='+from+'&to='+to;
				}
			}
        }]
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
	var warning = function(title, message, icon){
        msg(title, message, Ext.MessageBox.WARNING)
    };
});