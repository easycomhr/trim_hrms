var gridrule;
Ext.onReady(function(){


    var insert_id = '';
    Ext.define('recordEmployeeAction', {
        extend: 'Ext.data.Model',
        fields: [
            {name: 'id'},
            {name: 'groupid'},
            {name: 'actionid'},
            {name: 'applicationresourceid'},
            {name: 'comment'},
        ]
    });

    var storeGroup = Ext.create('Ext.data.Store', {
        fields: ['groupactionid', 'groupname'],
        proxy: {
            type: 'ajax',
            url: 'EmployeeActionGroup_Data.php?action=getgroup',
            reader: {
                type: 'json',
                root: 'rows',
                successProperty: 'success'
            }
        },
        autoLoad: true
    });

    function render_groupname(value){

        if(value == null || value == '' || value==-1){
            return '';
        }

        console.log(storeGroup.queryBy(function(rec){
            return rec.data.groupactionid == value;
        }).items[0]);
        return storeGroup.queryBy(function(rec){
            return rec.data.groupactionid == value;
        }).items[0].data.groupname;
    }

    function renderResources(value){
        try{
            /*var record_id = storeResource.find('id', value);
            console.log(record_id);
            if(record_id != -1){
                var record = storeResource.getAt(record_id);
                return record.data.name;
            }else{
                return value;
            }*/
            if(value == null || value == '' || value==-1)
                return '';
            return storeResource.queryBy(function(rec){
                return rec.data.id == value;
            }).items[0].data.name;
        }catch(e){
            return value;
        }
    }

    function renderAction(value){
        try{
            if(value == null || value == '' || value==-1)
                return '';
            return storeActions.queryBy(function(rec){
                return rec.data.id == value;
            }).items[0].data.name;
        }catch(e){
            return value;
        }
    }

    var storeActions = new Ext.data.Store({
        fields: ['id', 'name'],
        proxy: {
            timeout: 9999999,
            type: 'ajax',
            url: 'EmployeActionEditor_Data.php?type=actions',
            reader: {
                type: 'json',
                root: 'rows',
                totalProperty: 'results'
                //idProperty: 'id'
            }
        },
        autoLoad: true
    });

    var storeResource = new Ext.data.Store({
        fields: ['id', 'name'],
        proxy: {
            timeout: 9999999,
            type: 'ajax',
            url: 'EmployeActionEditor_Data.php?type=resources',
            reader: {
                type: 'json',
                root: 'rows',
                totalProperty: 'results'
                //idProperty: 'id'
            }
        },
        autoLoad: true
    });




    var store = Ext.create('Ext.data.Store', {
        fields: ['id', 'groupid', 'actionid', 'applicationresourceid', 'comment','groupname'],
        proxy: {
            timeout: 9999999,
            type: 'ajax',
            url: 'EmployeeActionGroup_Data.php?action=rulelist',
            reader: {
                type: 'json',
                root: 'rows',
                totalProperty: 'results'
                //idProperty: 'id'
            }
        },
        autoLoad: false
    });



    var cellEditing = Ext.create('Ext.grid.plugin.CellEditing', {
        clicksToEdit: 2

    });

    gridrule = Ext.create('Ext.grid.Panel',{
        title: GROUP_ACTION,
        id: 'gridrule',
        width: 770,
        height: 450,
        multiSelect: true,
        store: store,
        columnLines:true,
        border: true,
        loadMask : true,
        frame: true,
        plugins: [cellEditing],
        listeners: {
            edit: function(e){
                var conn = new Ext.data.Connection();
                var update_id = e.context.record.data.id;
                conn.request({
                    url: 'EmployeeActionGroup_Data.php', params:{
                        action: 'updateRule',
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

                    },//save failure
                    failure: function(resp,opt){
                        e.context.record.reject();
                    }
                });
            },
            beforeshow : function(){
                Ext.getCmp('gridrule').getStore().load();
            }
        },
        columns: [{
            header: ACTION_GROUP_NAME,
            dataIndex: 'groupid',
            width: 150,
            renderer: render_groupname,
            editor: {
                xtype:'combobox',
                store: storeGroup,
                valueField: 'groupactionid',
                displayField: 'groupname',
                queryMode: 'local',
                minListWidth: '100',
                typeAhead: true,
                triggerAction: 'all',
                editable: true
            }
        },{
            header: FUNCTION_NAME,
            dataIndex: 'applicationresourceid',
            width: 250,
            renderer: renderResources,
            editor: {
                xtype:'combobox',
                store: storeResource,
                displayField: 'name',
                valueField: 'id',
                queryMode: 'local',
                minListWidth: '100',
                typeAhead: true,
                triggerAction: 'all',
                editable: true
            }
        },{
            header: ACTION,
            dataIndex: 'actionid',
            renderer: renderAction,
            width: 150,
            editor: {
                xtype:'combobox',
                store: storeActions,
                displayField: 'name',
                valueField: 'id',
                queryMode: 'local',
                minListWidth: '100',
                typeAhead: true,
                triggerAction: 'all',
                editable: true
            }
        },{
            header: NOTES,
            dataIndex: 'comment',
            width: 120,
            align: 'left',
            editor: {
                fieldStyle: 'width: 119px',
                xtype: 'textarea',
                //inputType : 'password',
                allowBlank: false
            }
        }],

        tbar: [{

                xtype: 'tbtext',
                text: SELECT +' '+ ACTION_GROUP
        },{
            xtype:'combobox',
            store: storeGroup,
            id : 'selectGroup',
            valueField: 'groupactionid',
            displayField: 'groupname',
            emptyText : '',
            queryMode: 'local',
            minListWidth: '100',
            typeAhead: true,
            triggerAction: 'all',
            editable: true
        },'-',{
            xtype: 'button',
            text: FIND,
            tooltip: 'Find EmployeeID',
            icon:'./images/find.png',
            handler: function(){
            	
                var groupactionid = Ext.getCmp('selectGroup').getValue();
                store.load({params: {groupactionid: groupactionid}});
                
            }
        }],

        bbar:[{
            id: 'addhotel',
            text: ADD_NEW,
            icon: './images/table_add.png',
            tooltip:'Add a new row',
            iconCls:'add',
            disabled: false,
            handler: function() {
                var groupid = '';
                var conn = new Ext.data.Connection();
                var selectGroup = Ext.getCmp('selectGroup').getValue() ;

                if(selectGroup==null || selectGroup=='' ){
                    Ext.Msg.alert('Warning', 'Please select group');
                }else{
                    conn.request({
                        url: 'EmployeeActionGroup_Data.php',
                        params: {
                            action: 'insertrule',
                            groupid: selectGroup
                        },
                        success: function(resp,opt){
                            var insert_id = Ext.JSON.decode(
                                resp.responseText
                            );
                            var id = insert_id.id;
                            var groupname = insert_id.groupname;

                            var newEmployeeAction= new recordEmployeeAction({id: insert_id.id, groupid: selectGroup, groupname: insert_id.groupname,actionid:'' ,applicationresourceid:'',comment:''});
                            gridrule.getStore().insert(gridrule.getStore().getCount(), newEmployeeAction);
                            updateid=id;
                        }
                    });
                }
            }
        },{
            text: REMOVE,
            tooltip:'Remove the selected item',
            icon: './images/table_delete.png',
            iconCls:'remove',
            disabled: false,
            handler: function() {

                var sm = gridrule.getSelectionModel();
                var sel = sm.getSelection();
                if(sel.length!=0) {
                    var id = sel[0].data.id;
                    var groupname = sel[0].data.groupname;
                    Ext.Msg.show({
                        title: CONFIRM_DELETE,
                        buttons: Ext.MessageBox.YESNO,
                        //msg: ARE_YOU_SURE_TO_DELETE_THE+ ' ' + name + ' ?',
                        msg: 'Are you sure to delete ' + name + ' ?',
                        fn: function (btn) {
                            if (btn == 'yes') {
                                var conn = new Ext.data.Connection();
                                conn.request({
                                    url: 'EmployeeActionGroup_Data.php',
                                    params: {
                                        action: 'deleteRule',
                                        id: id

                                    },
                                    success: function (resp, opt) {
                                        var result = Ext.JSON.decode(
                                            resp.responseText
                                        );
                                        if (result.msg == 'exit') {

                                            msg.alert(ERROR, UNABLE_TO_DELETE);
                                            return;

                                        }

                                        gridrule.getStore().remove(sel);

                                    },
                                    failure: function (resp, opt) {
                                        //msg.alert(ERROR, UNABLE_TO_DELETE);
                                        msg.alert(ERROR, UNABLE_TO_DELETE);
                                    }
                                });
                            }
                        }
                    });
                }else{
                    msg.alert(ERROR, "Please select record to delete");
                }
            }
        }]
    });

    var myMask = new Ext.LoadMask(gridrule, {
        msg:PLEASE_WAIT+"...",
        frame:true
    });

    var msg = Ext.create('Ext.window.MessageBox',{
        style:"text-align:center;",
        maxWidth:300,
        modal:true
    });

});