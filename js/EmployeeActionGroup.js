var gridgroup;
Ext.onReady(function(){


    var insert_groupid = '';
    var selected_group = '';
    var groupSelectedName = '';
        Ext.define('recordConfiggroup', {
        extend: 'Ext.data.Model',
        fields: [
            {name: 'groupactionid'},
            {name: 'groupname'},
        ]
    });
    var storegroup = Ext.create('Ext.data.Store', {
        fields: ['groupactionid',  'groupname','comment'],
        proxy: {
            timeout: 9999999,
            type: 'ajax',
            url: 'EmployeeActionGroup_Data.php?action=getgroup',
            reader: {
                type: 'json',
                root: 'rows',
                totalProperty: 'results'
            }
        },
        autoLoad: true
    });

    function render_set_group(value){
        try{
            if(value == null || value == '' || value=='0')
                return 0;
            return 1;

        }catch(e){}
    }

    var cellEditing1 = Ext.create('Ext.grid.plugin.CellEditing', {
        clicksToEdit: 2
    });

    gridgroup = Ext.create('Ext.grid.Panel',{
        title: ACTION_GROUPS,
        id: 'gridgroup',
        width: 500,
        height: 450,
        multiSelect: true,
        store: storegroup,
        border: true,
        columnLines:true,
        loadMask : true,
        frame: true,
        plugins: [cellEditing1],
        listeners: {
            edit: function(e){
                var conn = new Ext.data.Connection();
                var update_id = e.context.record.data.groupactionid;
                conn.request({
                    url: 'EmployeeActionGroup_Data.php', params:{
                        action: 'updategroup',
                        id: update_id,
                        field: e.context.field,
                        value: e.context.value
                    },
                    success: function(resp,opt) {
                        var result = Ext.JSON.decode(
                            resp.responseText
                        );
                        if(result.msg=='exit')
                        {
                            msg.alert(ERROR,'Unable To Update');
                            e.context.record.reject();
                            return;
                        }
                        e.context.record.commit();
                    },
                    failure: function(resp,opt){
                        e.context.record.reject();
                    }
                });

            },
            beforeshow : function(){
                Ext.getCmp('gridgroup').getStore().load();
            }
        },
        columns: [{
            header: ACTION_GROUP_ID,
            dataIndex: 'groupactionid',
            hidden : true,
            width: 100
        },{
            header: ACTION_GROUP_NAME,
            dataIndex: 'groupname',
            id : "groupNameId",
            width: 330,
            align: 'left',
            editor: {
                fieldStyle: 'width: 320px',
                xtype: 'textfield',
                allowBlank: false
            }
        },{
            header: NOTES,
            dataIndex: 'comment',
            width: 290,
            align: 'left',
            editor: {
                fieldStyle: 'width: 280px',
                xtype: 'textarea',
                allowBlank: false
            }
        }],

        tbar: [{
            xtype: 'tbtext',
            text: ACTION_GROUP_NAME
        },{
            xtype: 'textfield',
            id: 'group_name',
            fieldStyle: 'width: 130px'
        },'-',{
            xtype: 'button',
            text: FIND,
            icon:'./images/find.png',
            handler: function(){
                storegroup.load({params:{name: Ext.getCmp('group_name').getValue()}});
            }
        }],

        bbar:[{
            id: 'addEmployeeGroup',
            text: 'Add Employee',
            hidden : true,
            icon: './images/table_add.png',
            tooltip:'Add a new row',
            iconCls:'add',

            handler: function() {
                var sm = gridgroup.getSelectionModel();
                var sel = sm.getSelection();
                if(sel.length!=0){
                    var id = sel[0].data.groupactionid;
                    selected_group = id;
                    store_user.removeAll();
                    Ext.getCmp('employeeid').setValue('') ;
                    store_user.load({params:{groupactionid: selected_group}});
                    store_user.reload();
                    groupSelectedName = sel[0].data.groupname;
                    employees_list_window.setTitle('Add Employees to Group '+groupSelectedName);
                    employees_list_window.show();
                }else{
                    msg.alert("Error",'Please select group to add');
                    return;
                }
            }
        },{
            id: 'addGroup',
            text: ADD_NEW,
            icon: './images/table_add.png',
            tooltip:'Add a new row',
            iconCls:'add',

            handler: function() {

                var conn = new Ext.data.Connection();
                conn.request({
                    url: 'EmployeeActionGroup_Data.php',
                    params: {
                        action: 'insertgroup'
                    },
                    success: function(resp,opt){

                        var result = Ext.JSON.decode(
                            resp.responseText
                        );
                        if(result.msg=='exit')
                        {
                            msg.alert(ERROR,'No Insert');
                            return;
                        }
                        var newConfig = new recordConfiggroup({groupactionid:result.id});
                        gridgroup.getStore().insert(gridgroup.getStore().getCount(), newConfig);
                        cellEditing1.startEdit(gridgroup.getStore().getAt(gridgroup.getStore().getCount()-1), gridgroup.columns[1]);
                    }
                });
            }
        },{
            text: REMOVE,
            tooltip:'Remove the selected item',
            icon: './images/table_delete.png',
            iconCls:'remove',
            handler: function() {

                var sm = gridgroup.getSelectionModel();
                var sel = sm.getSelection();

                var id = sel[0].data.groupactionid;
                var name = sel[0].data.groupname;
                /*for (var i = 0, len = sel.length; i < len; i++) {
                    id += sel[i].data.groupactionid + ",";
                    name += sel[i].data.groupname + ",";
                };*/
                name = name.substr(0,(name.length) - 1);
                if (sm.hasSelection()){
                    Ext.Msg.show({

                        title: CONFIRM_DELETE,
                        buttons: Ext.MessageBox.YESNO,
                        msg: 'Are You sure to delete'+' ?',
                        fn: function(btn){
                            if (btn == 'yes'){
                                var conn = new Ext.data.Connection();
                                conn.request({
                                    url: 'EmployeeActionGroup_Data.php',
                                    params: {
                                        action: 'deletegroup',
                                        id: id

                                    },
                                    success: function(resp,opt){
                                        var result = Ext.JSON.decode(
                                            resp.responseText
                                        );
                                        if(result.msg=='exit')
                                        {
                                            msg.alert(ERROR,'Unable To Delete');
                                            return;
                                        }
                                        gridgroup.getStore().remove(sel);
                                    },
                                    failure: function(resp,opt){
                                        msg.alert(ERROR,'Unable To Delete');
                                    }
                                });
                            }
                        }
                    });
                }
            }
        }]
    });



    /*
     ************************************************WINDOWN************************************************************
     */

    var store_user = Ext.create('Ext.data.Store', {
        fields: ['userid',  'realname','groupactionid','active'],
        proxy: {
            timeout: 9999999,
            type: 'ajax',
            url: 'EmployeeActionGroup_Data.php?action=users&groupactionid=' + selected_group,
            reader: {
                type: 'json',
                root: 'rows',
                totalProperty: 'results'
                //idProperty: 'id'
            }
        },
        autoLoad: false,
        sortInfo:{field:'userid', direction:'ASC'}
    });

    var grid_user = new Ext.grid.GridPanel({
        loadMask: true,
        id: 'gridUser',
        autoScroll: true,
        store: store_user,
        columns:[{
            header: 'Employee ID',
            dataIndex: 'userid',
            width: 120
        },{
            header: 'Full Name',
            dataIndex: 'realname',
            width: 200
        },{
            xtype : 'checkcolumn',
            header : 'Group/UnGroup',
            dataIndex : 'active',
            listeners : {
                checkchange : function(record,rowIndex,e,checked){
                    var userid = e.data.userid;
                    var check = checked;
                    var conn = new Ext.data.Connection();
                    conn.request({
                        url: 'EmployeeActionGroup_Data.php', params:{
                            action: 'updateemployeegroup',
                            id: userid,
                            checked : check,
                            groupactionid : selected_group
                        },
                        success: function(resp,opt) {

                        },
                        failure: function(resp,opt){
                            //e.context.record.reject();
                        }
                    });
                }
            }
        }],
        tbar: [{
            xtype: 'tbtext',
            text: 'Full Name'
        },{
            xtype: 'textfield',
            id: 'employeeid',
            fieldStyle: 'width: 130px'
        },'-',{
            xtype: 'button',
            text: 'Find',
            icon:'./images/find.png',
            handler: function(){
                store_user.load({params:{realname: Ext.getCmp('employeeid').getValue()}});
            }
        },{
            xtype: 'button',
            text: 'Close',
            docked: 'right',
            handler: function(){
                employees_list_window.hide();

            }
        }]
    });

    var employees_list_window = new Ext.Window({
        width: 500,
        height: 300	,
        layout: 'fit',
        id: 'windowPanel',
        bodyStyle: 'padding:5px;',
        buttonAlign: 'center',
        items: [grid_user] ,
        closable: false,
        modal: true
    });

    /*
     *********************************************************************************************************************
     */



    var msg = Ext.create('Ext.window.MessageBox',{
        style:"text-align:center;",
        maxWidth:300,
        modal:true
    });

});