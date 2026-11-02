Ext.onReady(function(){
    var FORM_URL = 'ImportSalaryHistory_Data.php';

    // turn on validation errors beside the field globally
    //Ext.form.Field.prototype.msgTarget = 'side';

    var fp = new Ext.FormPanel({
        url: FORM_URL,
        frame: true,
        fileUpload: true,
        width: '300px',
        title: IMPORT_SALARY_HISTORY,
        renderTo: 'importsalary',
        bodyStyle: 'padding:0;',

        items: {
            autoHeight: true,
            bodyStyle: 'padding:10 10px 0;',
            items: [{
                width:'100%',
                autoHeight: true,
                items:[{
                    width: 268,
                    xtype: 'fileuploadfield',
                    id: 'fileupload',
                    emptyText: SELECT_A_FILE,
                    fieldLabel: CHOOSE_FILE,
                    name: 'fileupload',
                    //accept: 'vnd.ms-excel',
                    buttonCfg: {
                        text: '',
                        iconCls: 'upload-icon'
                    },
                    anchor: '0'
                }]
            }]
        },

        buttons: [{
            text: IMPORT,
            handler: function(){

                var fileupload = fp.getForm().findField('fileupload').getValue();

                if(fileupload == ''){
                    warning(WARNING, PLEASE_SELECT_FILE_EXCEL+' '+SALARY);
                    return;
                }else{
                    var file_pat = /(.*?)\.(xls)$/
                    if(!file_pat.test(fileupload)){
                        warning(WARNING, PLEASE_SELECT_FILE_EXCEL);
                        return;
                    }
                }

                try{
                    fp.getForm().submit({
                        method:'POST',
                        waitTitle:IMPORT_SALARY_HISTORY,
                        waitMsg:IMPORTING_DATA,
                        timeout: 100000,
                        success: function(f, a){
                            var result = Ext.util.JSON.decode(a.response.responseText);
                            msg(IMPORT_SALARY_HISTORY, IMPORT_WAS_COMPLETED_SUCCESSFUL+' '+ result.result + ' record.', Ext.MessageBox.INFO);
                        },
                        failure: function(f, a){
                            //var obj = Ext.util.JSON.decode(a.response.responseText);
                            msg(ERROR, obj.msg, Ext.MessageBox.ERROR);
                        }
                    });
                }
                catch(e){}
            }
        },{
            text: 'Mẫu',
            handler: function(){
                window.location.href = 'tmp/import_sample/Import_luong.xls';
            }
        }, {
            text: CANCEL,
            hidden: menuVertical == 'Yes'?true:false,
            handler: function(){
                window.location.href = 'index.php';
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