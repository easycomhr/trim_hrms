<?php
$pageSecurity = 1;
include_once('includes/session.inc');

$translate = translate("'MAIN_MENU','VERTICAL_TREE_VIEW_MENU'",$_SESSION['language']);
$title = $translate['VERTICAL_TREE_VIEW_MENU'];
echo
"<script>

	var MAIN_MENU = '".$translate['MAIN_MENU']."';
	
</script>";

include_once('includes/header_VerticalTreeViewMenu.inc');
$_SESSION['MenuSystem'] = 'vertical';
 
$sql =	" UPDATE tblusers SET menusystem = 'vertical' " .
		" WHERE (userid  = '" . $_SESSION['UserID'] . "') ";
$result = DB_query($sql,$db);

?>

<style type="text/css">
    html, body {
        font:normal 12px verdana;
        margin:0;
        padding:0;
        border:0 none;
        overflow:hidden;
    }
    p {
        margin:5px;
    }
    .settings {
        background-image:url(/css/images/folder_wrench.png);
    }
    .nav {
        background-image:url(/css/images/folder_go.png);
    }
    
    #west-panel-xcollapsed{
    	margin-top: 3px !important;
    	margin-left: 0px !important;
    	margin-right: 0px !important;
    	margin-bottom: 3px !important;
    	left: 3px !important;
    	right: 3px !important;
    	height: 555px !important; 
    	align: left; 
    }
    #west-panel-xsplit{
    	width: 2px !important;
    }
    
    #main-tab{    	
    	height: 557px !important; 
    }
    
    .tabs {
	    background-image:url(css/images/function16x16.png) !important;
	}
	
	.tree-new-icon .x-tree-node-icon{background-image:url(none); height:25px; width: 25px; padding-top: 1px; padding-bottom: 1px;}
	.icon-node-parent .x-tree-node-icon{background-image:url(none);}
	.x-tree-icon, .x-tree-ec-icon, .x-tree-elbow-line, .x-tree-elbow, .x-tree-elbow-end, .x-tree-elbow-plus, .x-tree-elbow-minus, .x-tree-elbow-end-plus, .x-tree-elbow-end-minus {
	    background-repeat: no-repeat;
	    border: 0 none;
	    height: 25px;
	    margin: 0;
	    padding: 0;
	    vertical-align: center;
	    width: 16px;
	}
	.x-tree-node-el {
	    cursor: pointer;
	    line-height: 25px;
	    vertical-align: center !important;
	}
</style>

<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>


<script type="text/javascript" src="js/VerticalTreeViewMenu.js"></script>

<div id="MenuVertical" style="height:550px; margin:0px; padding:0px;">
	<div id="west">
	</div>
	<div id="center">
	</div>
</div>


<?php 	
include_once('includes/xfooter.inc'); 
?>