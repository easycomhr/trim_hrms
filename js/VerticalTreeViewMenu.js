Ext.onReady(function(){

    Ext.state.Manager.setProvider(new Ext.state.CookieProvider());

    var tabs = new Ext.TabPanel({
        region:'center',
        id:'main-tab',
        margins:'3 3 3 0',
        deferredRender:false,
        activeTab:0,
        enableTabScroll:true,
        listeners: {
            beforetabchange : function(tab, newtab, currenttab){
		    	var tmp = newtab.id.split("/");
				var parent1 = tmp[0]+'/'+tmp[1];
				var parent2 = tmp[0]+'/'+tmp[1]+'/'+tmp[2];
				tree.getNodeById(parent1).expand();
				tree.getNodeById(parent2).expand();
    			tree.getNodeById(newtab.id).select();
    			document.title = newtab.title;
            }          
        }
    });
    
    var Tree = Ext.tree;
    var tree = new Tree.TreePanel({
        animate:true,
        autoScroll:true,
        loader: new Tree.TreeLoader({dataUrl:'VerticalTreeViewMenu_Data.php?action=GetTree'}),
        containerScroll: true,
        border: false,
        height: 530,
        rootVisible: false,
        bodyStyle: 'text-align: left',
        listeners:{
			 click : function(node, e){
    			
	   			var tmpNode = new Array();		
    			tmpNode = node.id.split("/");
    			if(tmpNode.length == 4){
    				if(tabs.getItem(node.id) == null){
    					
    					tabs.add({
        					id : node.id,
        		            title: node.text,
        		            iconCls: 'tabs',
        		            closable:true,
        		            autoScroll: true,
        		            listeners:{
        						destroy : function(){
        							if (tabs.items.length == 0){	
        								tabs.setHeight(578);
        							}	
        						}
        					},
        		            bodyCfg : {
    			                tag : 'iframe',
    			                frameBorder : 0,
    			                src : node.attributes.qtip+(node.attributes.qtip.indexOf('?')<0?'?':'&')+'MenuVertical=Yes',
    			                width : '100%',
    			                height: '100%'
        		            }
        		        }).show();
    					document.title = node.text;
    				} else {
    					
    					tabs.activate(tabs.getItem(node.id));
    					document.title = node.text;
    				}
    				
    			}
    			
			}
		}
    });
//    new Tree.TreeSorter(tree, {folderSort:true});
    var root = new Tree.AsyncTreeNode({
        text: '',
        draggable:false, 
        id:'src',
        style: 'text-align: left'
    });
    tree.setRootNode(root);
    //root.expand(false, /*no anim*/ false);       
       
   	var MenuVertical = new Ext.FormPanel({
        frame:false,
		height: 565,
        renderTo:'MenuVertical',
        layout:'border',
        style: 'margin:0px;',
        items: [{
	            region:'west',
	            id:'west-panel',
	            title: MAIN_MENU,
	            split:true,
	            width: 200,
	            height:535,
	            minSize: 150,
	            maxSize: 400,
	            collapsible: true,
	            margins:'3 0 3 3',
	            layoutConfig:{
	                animate:true
	            },
	            items: [tree]
	        },
	        	tabs
        ]
    });

});