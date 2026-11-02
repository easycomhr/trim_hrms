var gridrule;
var gridgroup;

Ext.onReady(function(){

    var date_format_string = 'd/m/Y';

    function date_format(value){
        try{

            return value ? ((( Ext.Date.dateFormat(value, 'd/m/Y') != '01/01/1970' && Ext.Date.dateFormat(value, 'd/m/Y') != '30/11/00-1')  ?  Ext.Date.dateFormat(value, 'd/m/Y') : '')) : '';

        }
        catch(e){}
    }
    var tabs = Ext.create('Ext.tab.Panel', {
        width: 770,
        height: 400,
        renderTo: 'employee_list',
        items: [gridgroup,gridrule]
    });
});
