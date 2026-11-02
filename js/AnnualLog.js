Ext.onReady(function(){

    var currentDate = new Date();

    function formatDate(value){
        try{
            return value ? ( (value.dateFormat(date_format_string) != '01/01/1970') ? value.dateFormat(date_format_string):'' ) : '';
        }catch(e){}
    }

    function formatDateTime(value){
        try{
            return value ? ( (value.dateFormat(date_format_string) != '01/01/1970') ? value.dateFormat('d/m/Y H:i:s'):'' ) : '';
        }catch(e){}
    }

    var cmLog = new Ext.grid.ColumnModel([{
        header: "Employee ID",
        dataIndex: 'userid',
        width: 110
    },{
        header: "Employee Name",
        dataIndex: 'engname',
        width: 150
    },{
        header: "On Date",
        dataIndex: 'on_date',
        renderer: formatDate,
        width: 100,
        editable: false
    },{
        header: "Change By",
        dataIndex: 'change_by',
        width: 100,
        editable: false
    },{
        header: "Type",
        dataIndex: 'change_type',
        width: 80,
        editable: false
    },{
        header: "Leave ID",
        dataIndex: 'leave_id',
        width: 80,
        editable: false
    },{
        header: "Annual Remain",
        dataIndex: 'annual_remain',
        width: 100,
        editable: false
    },{
        header: "Annual Deduct",
        dataIndex: 'annual_change',
        width: 100,
        editable: false
    },{
        header: "Annual After Deduct",
        dataIndex: 'annual_after_change',
        width: 120,
        editable: false
    },{
        header: "Created User",
        dataIndex: 'created_user_name',
        width: 120,
        editable: false
    },{
        header: "Created At",
        dataIndex: 'created_at',
        renderer: formatDateTime,
        width: 140,
        editable: false
    }
    ]);
    cmLog.defaultSortable = true;

    var storeLog = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
            totalProperty: 'results',
            root: "rows",
            id: "id",
            fields: ['id', 'userid', 'engname', {name: 'on_date', type:'date', dateFormat:'Y-m-d'}, 'change_by', 'change_type', 'leave_id',
                    'annual_remain', 'annual_change', 'annual_after_change', {name: 'created_at', type:'date', dateFormat:'Y-m-d H:i:s'}, 'created_user_name']
        }),
        proxy: new Ext.data.HttpProxy({
            url: 'AnnualLog_Data.php?action=get'
        }),
        autoLoad: false
    });

    var storeUsers = new Ext.data.Store({
        reader: new Ext.data.JsonReader({
            totalProperty: 'results',
            root: "rows",
            id: "id",
            fields: ['id', 'real_name']
        }),
        proxy: new Ext.data.HttpProxy({
            url: 'GetMasterData.php?action=getCurrentUser'
        }),
        autoLoad: true
    });

    var gridBonus = new Ext.grid.EditorGridPanel({
        title: 'Annual Log',
        store: storeLog,
        cm: cmLog,
        renderTo: 'import',
        width : 1220,
        height : 435,
        frame: true,
        trackMouseOver: true,
        clicksToEdit: 2,
        loadMask : true,
        tbar: [
            new Ext.form.ComboBox({
            id:'employee_id',
            store: storeUsers,
            typeAhead: true,
            mode: 'local',
            triggerAction: 'all',
            emptyText: 'Employee ID',
            selectOnFocus:true,
            displayField:'real_name',
            valueField: 'id',
            editable: true,
            width:150
        }),{
            xtype: 'tbtext',
            text: 'From Date'
        },{
            xtype: 'datefield',
            id: 'from_date',
            cls: 'x-btn-icon',
            width : 90,
            value: currentDate,
            format: DEFAULT_DATE_FORMAT
        },'-',{
            xtype: 'tbtext',
            text: 'To Date'
        },{
            xtype: 'datefield',
            id: 'to_date',
            cls: 'x-btn-icon',
            width : 90,
            value: currentDate,
            format: DEFAULT_DATE_FORMAT
        },{
            xtype: 'tbbutton',
            text: 'Find',
            tooltip: 'Find',
            cls:'x-btn-text-icon',
            icon: './js/settings/img/find.png',
            handler: function(){
                storeLog.load();
            }

        }]
    });

    storeLog.on('beforeload', function(){

        var fromDate = gridBonus.topToolbar.items.get('from_date').getValue();
        var toDate = gridBonus.topToolbar.items.get('to_date').getValue();
        var userId = gridBonus.topToolbar.items.get('employee_id').getValue();

        if(fromDate == '' || toDate == ''){
            msg('Warning','Please Select from date and to date');
            return;
        }

        storeLog.baseParams.from_date = fromDate.dateFormat('Y-m-d');
        storeLog.baseParams.to_date = toDate.dateFormat('Y-m-d');

        if(userId != ''){
            storeLog.baseParams.user_id = userId;
        }

    });
    gridBonus.render();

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
