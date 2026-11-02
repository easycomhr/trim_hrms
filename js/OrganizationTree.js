var TreeTest = function(){
    // shorthand
    var Tree = Ext.tree;
    return {
        init : function(){
            var tree = new Tree.TreePanel({
                el:'tree-div',
                animate:true, 
                autoScroll:true,
				loader: new Tree.TreeLoader({dataUrl:'OrganizationTree_Data.php?not_work=' + not_work}),
                enableDD:true,
                containerScroll: true,
				height: 350,
                //dropConfig: {appendOnly:true},
				listeners:{
					 dblclick : function(node, e){
					 	var reg = /\d{1,}\/\d{1,}\/\d{1,}/;
						if(reg.test(node.id)){
							reg = /\d{1,}$/;
							var emp_id = reg.exec(node.id);
							//console.log(emp_id);
							window.location.href = employee_editor + '?EmployeeID=' + emp_id
						}
					}
				}
            });
            
            // add a tree sorter in folder mode
            new Tree.TreeSorter(tree, {folderSort:true,  dir: "ASC"});
            
            // set the root node
            var root = new Tree.AsyncTreeNode({
                text: company_name, 
                draggable:false, // disable root node dragging
               // id:'TimeRecorder'
				id: root_data
            });
            tree.setRootNode(root);
            
            // render the tree
            tree.render();
            
            root.expand(false, /*no anim*/ false);
            tree.on('nodedrop', function(e){
		
				var target = e.target.id;
				var source = e.data.node.id;
				var conn = new Ext.data.Connection();
				conn.request({
       					url: 'OrganizationTree_Data.php', params:{
       						action: 'update',
       						target: target,
       						source: source
       					},//save success
       					success: function(resp,opt) {
       						//e.record.commit();
       					},//save failure
       					failure: function(resp,opt){
       						//e.record.reject();
       					}
       				});
			});
			tree.on('beforenodedrop', function(e){
				var source_id = e.data.node.id;//id of dragged node
				var target_id = e.target.id;//id of target node
				var reg = /\d{1,}\/\d{1,}\/\d{1,}/;
				if(!reg.test(source_id) || !reg.test(target_id)){
					e.cancel = true;
					warning('Warning', 'Invalid moved');
				}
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
        }
    };

}();

Ext.EventManager.onDocumentReady(TreeTest.init, TreeTest, true);