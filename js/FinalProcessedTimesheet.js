Ext.onReady(function(){

    var fm = Ext.form;
    var URL = 'FinalProcessedTimesheet_Data.php';
    var selected_salary;

    var storePeriod = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
            root: "rows",
            id: "id",
            fields: ['id', 'name', {name: 'fromdate',type: 'date', dateFormat: 'Y-m-d'}, {name: 'todate',type: 'date', dateFormat: 'Y-m-d'}]
        }),
        proxy: new Ext.data.HttpProxy({
            url: URL + '?action=period'
        }),
        autoLoad: true
    });

    var storeDepartment = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
            root: "rows",
            id: "id",
            fields: ['id', 'name']
        }),
        proxy: new Ext.data.HttpProxy({
            url: URL+'?action=department'
        }),
        autoLoad: true
    });

    var storeTimesheet = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
            totalProperty: 'results',
            root: "rows",
            id: "id",
            fields: ['id', 'userid', 'realname', 'departmentname', 'workdays', 'ot150hour', 'ot200hour', 'ot300hour',
                    'unpaidleave', 'paidleave', 'earlyhour', 'latehour']
        }),
        proxy: new Ext.data.HttpProxy({
            url: URL +'?action=get'
        }),
        autoLoad: false,
    });

    var cm = new Ext.grid.ColumnModel([{
        header: EMPLOYEE_ID,
        dataIndex: 'userid',
        width: 75,
        align: 'center'
    },{
        header: FULL_NAME,
        dataIndex: 'realname',
        width: 140
    },{
        header: DEPARTMENT,
        dataIndex: 'departmentname',
        width: 140
    },{
        header: WORKING_DAY,
        dataIndex: 'workdays',
        width: 80,
        editable: !readOnly,
        align: 'center',
        editor: new fm.NumberField({
            allowBlank: false
        })
    },{
        header: OT_150_HOUR,
        dataIndex: 'ot150hour',
        width: 80,
        editable: !readOnly,
        align: 'center',
        editor: new fm.NumberField({
            allowBlank: false
        })
    },{
        header: OT_200_HOUR,
        dataIndex: 'ot200hour',
        width: 80,
        align: 'center',
        editable: !readOnly,
        editor: new fm.NumberField({
            allowBlank: false
        })
    },{
        header: OT_300_HOUR,
        dataIndex: 'ot300hour',
        width: 80,
        align: 'center',
        editable: !readOnly,
        editor: new fm.NumberField({
            allowBlank: false
        })
    },{
        header: UNPAID_LEAVE,
        dataIndex: 'unpaidleave',
        width: 80,
        align: 'center',
        editable: !readOnly,
        editor: new fm.NumberField({
            allowBlank: false
        })
    },{
        header: PAID_LEAVE,
        dataIndex: 'paidleave',
        width: 80,
        align: 'center',
        editable: !readOnly,
        editor: new fm.NumberField({
            allowBlank: false
        })
    },{
        header: OUT_EARLY_HOUR,
        dataIndex: 'earlyhour',
        width: 90,
        align: 'center',
        editable: !readOnly,
        editor: new fm.NumberField({
            allowBlank: false
        })
    },{
        header: IN_LATE_HOUR,
        dataIndex: 'latehour',
        width: 90,
        align: 'center',
        editable: !readOnly,
        editor: new fm.NumberField({
            allowBlank: false
        })
    }
    ]);
    cm.defaultSortable = true;

    // create the editor grid
    var gridTimesheet = new Ext.grid.EditorGridPanel({
        title: FINAL_PROCESSED_TIMESHEET,
        store: storeTimesheet,
        cm: cm,
        renderTo: 'editor-timesheet',
        width: 1050,
        height: 450,
        loadMask : true,
        frame:true,
        sm: new Ext.grid.RowSelectionModel({
            singleSelect: true
        }),
        listeners: {
            afteredit: function(e){
                var conn = new Ext.data.Connection();
                var update_id = e.record.id;

                conn.request({
                    url: URL, params:{
                        action: 'update_timesheet',
                        id: update_id,
                        field: e.field,
                        value: e.value
                    },//save success
                    success: function(resp,opt) {
                        e.record.commit();
                    },//save failure
                    failure: function(resp,opt){
                        e.record.reject();
                    }
                });
            }
        },
        tbar: [{
                xtype: 'tbtext',
                text: PERIOD+':'
            },'-',new Ext.form.ComboBox({
                id:'period',
                store: storePeriod,
                typeAhead: true,
                triggerAction: 'all',
                emptyText: PERIOD,
                selectOnFocus:true,
                displayField:'name',
                valueField: 'id',
                width:100,
                listeners: {
                    specialkey: function(s, e){
                        if(e.getKey() == Ext.EventObject.ENTER)
                            set_focus(s.id);
                    }
                }
            }),'-',{
                xtype: 'tbtext',
                text: DEPARTMENT+':'
            },new Ext.form.ComboBox({
                id:'cbDept',
                store: storeDepartment,
                displayField:'name',
                typeAhead: true,
                triggerAction: 'all',
                emptyText: DEPARTMENT,
                selectOnFocus:true,
                valueField: 'id',
                editable: false,
                width:160,
                listeners: {
                    specialkey: function(s, e){
                        if(e.getKey() == Ext.EventObject.ENTER)
                            set_focus(s.id);
                    }
                }
            }),'-',{
                xtype: 'tbtext',
                text: EMPLOYEE_ID+':'
            },'-',{
                xtype: 'textfield',
                id: 'employee_id',
                width: 60,
                listeners: {
                    specialkey: function(s, e){
                        if(e.getKey() == Ext.EventObject.ENTER){
                            doSearch();
                        }
                    }
                }
            },'-',{
                xtype: 'tbbutton',
                text: FIND,
                tooltip: FIND+' '+EMPLOYEE,
                cls:'x-btn-text-icon',
                icon: './js/settings/img/find.png',
                handler: function(){
                    doSearch();
                }
            },{
                xtype: 'tbfill'
            },{
                xtype: 'tbbutton',
                text: EXPORT_PAYROLL,
                tooltip: EXPORT_PAYROLL,
                cls:'x-btn-text-icon',
                icon: './js/settings/img/find.png',
                handler: function(){
                    window.location.href = 'Payroll.php';
                }
            },{
                xtype: 'tbtext',
                text: '&nbsp;&nbsp;'
            }]
    });

    storeTimesheet.on('beforeload', function(){
        var user_id = gridTimesheet.topToolbar.items.get('employee_id').getValue();
        var department_id = gridTimesheet.topToolbar.items.get('cbDept').getValue();
        var period = gridTimesheet.topToolbar.items.get('period').getValue();

        if(period == ''){
            Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+PERIOD);
            return;
        }

        storeTimesheet.baseParams.userid = user_id;
        storeTimesheet.baseParams.departmentid = department_id;
        storeTimesheet.baseParams.period = period;
    });

    var doSearch = function(){
        var user_id = gridTimesheet.topToolbar.items.get('employee_id').getValue();
        var department_id = gridTimesheet.topToolbar.items.get('cbDept').getValue();
        var period = gridTimesheet.topToolbar.items.get('period').getValue();
        if(period == ''){
            Ext.Msg.alert(WARNING, PLEASE_ENTER+' '+PERIOD);
            return;
        }
        storeTimesheet.load({params:{userid: user_id, departmentid: department_id, period: period}});
    };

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
            var arr = ['department', 'fromdate', 'employee_id'];
            for(i =0; i < arr.length; i++){
                if(arr[i] == s_id){
                    break;
                }
            }
            if(i >= arr.length)
                return;
            gridTimesheet.topToolbar.items.get(arr[i+1]).focus();
        }catch(e){}

    }
});