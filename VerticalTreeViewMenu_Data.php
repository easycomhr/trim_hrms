<?php 
$pageSecurity = 15;
include_once('includes/session.inc');

$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';
$icon = '';
if ($action == 'GetTree'){
	
	$node = (isset($_REQUEST['node']) and ($_REQUEST['node'] != '')) ? $_REQUEST['node'] : '0';
	$real_data = explode ('/', $node);	
	$len = count($real_data);
	$nodes = array();
	
	if(Num($len) == 1){

		$moduleLink = array();
		$moduleList = array();
		$moduleIcon = array();

		$module_sql =	" SELECT am.*, lt.".$_SESSION['language']." AS applicationmodule " .
						" FROM tblapplicationmodules am " .
						" LEFT JOIN tbllanguagetranslate lt ON am.applicationmodule=lt.languagetranslatecode ".
						" WHERE hidden=0 " .
						" ORDER BY displayorder";
		$module_result = DB_query($module_sql, $db);

		$i=0;
		$longest_module_name = 0;

		while ($myrow = DB_fetch_array($module_result)){

			if ($_SESSION['IsSysAdmin'] || in_array($myrow['applicationmoduleid'], $_SESSION['ListOfMod'])){

			}
			$moduleLink[$i] = $myrow['applicationmoduleid'];
			$moduleList[$i++] = $myrow['applicationmodule'];
			$moduleIcon[$myrow['applicationmoduleid']]= (isset($myrow['imagename']) && $myrow['imagename'] != '') ? $myrow['imagename'] : 'module.png' ;
			if (mb_strlen($myrow['applicationmodule'],'UTF-8')>$longest_module_name){
				$longest_module_name = mb_strlen($myrow['applicationmodule'],'UTF-8');
			}

		}
		
		if( $module_result ) {
			DB_free_result($module_result);
		}
		
		$i=0;
		while ($i < count($moduleLink)){

			if (isset($_SESSION['ModulesEnabled']) and is_array($_SESSION['ModulesEnabled'])){
				$icon = $moduleIcon[$moduleLink[$i]];
				$nodes[] = array('text'=> '<b>' . $moduleList[$i] . '</b>' , 'id'=>$real_data[0] . '/' . $moduleLink[$i], 'icon'=>'css/images/module/'.$icon,'cls'=>'tree-new-icon', 'expandable' => 'true');
			}

			$i++;
		}
		
	}elseif(Num($len) == 2){	
		
		$functiongroup_sql =	" SELECT afg.*, lt.".$_SESSION['language']." AS applicationfunctiongroup " .
								" FROM tblapplicationfunctiongroups  afg" .
								" LEFT JOIN tbllanguagetranslate lt ON afg.applicationfunctiongroup = lt.languagetranslatecode ".
								" WHERE applicationmoduleid = " . $real_data[1] .
								" ORDER BY displayorder";

		$functiongroup_result = DB_query($functiongroup_sql, $db);
		
		while($funcgroup_row = DB_fetch_array($functiongroup_result)){

			$sqlCheckChild = "SELECT COUNT(*) AS total FROM tblfunctionassignment WHERE applicationfunctiongroupid =".$funcgroup_row['applicationfunctiongroupid'];
			$resultCheckChild = DB_query($sqlCheckChild, $db);
			$rowCheckChild = DB_fetch_array($resultCheckChild);

			if(Num($rowCheckChild['total']) > 0){
				$leaf = false;
			}else{
				$leaf = true;
			}

			$nodes[] = array('text'=> $funcgroup_row['applicationfunctiongroup'] , 'id'=> $real_data[0].'/'.$real_data[1].'/'.$funcgroup_row['applicationfunctiongroupid'], 'icon'=>'css/images/group_function/' .$funcgroup_row['imagefile'] , 'cls'=>'tree-new-icon', 'leaf'=>$leaf);
		}

		if( $functiongroup_result ) {
			DB_free_result($functiongroup_result);
		}

	}elseif(Num($len) == 3){	
		
		$functionassignment_sql =	" SELECT fa.*, ar.applicationresource, ar.filename, ar.imagename, lt.".$_SESSION['language']." AS applicationresource " .
									" FROM tblfunctionassignment fa ".
									" INNER JOIN tblapplicationresources ar ON fa.applicationresourceid = ar.applicationresourceid " .
									" INNER JOIN tbllanguagetranslate lt ON ar.applicationresource=lt.languagetranslatecode ".
									" WHERE applicationfunctiongroupid = $real_data[2]" .
									" ORDER BY displayorder";

		$functionassignment_result = DB_query($functionassignment_sql, $db);
		
		while ($funcassignment_row = DB_fetch_array($functionassignment_result)){

			if ($_SESSION['IsSysAdmin'] || in_array($funcassignment_row['applicationresourceid'], $_SESSION['ListOfFunc'])) {
				$nodes[] = array('text'=> $funcassignment_row['applicationresource'] , 'id'=> $real_data[0].'/'.$real_data[1].'/'.$real_data[2].'/'.$funcassignment_row['functionassignmentid'], 'icon'=>'css/images/function/'.$funcassignment_row['imagename'], 'cls'=>'tree-new-icon', 'leaf'=>true, 'qtip' => $funcassignment_row['filename']);
			}

		}
		
		if( $functionassignment_result ) {
			DB_free_result($functionassignment_result);
		}
		
	}
	
	echo json_encode($nodes);
	exit();
}

?>