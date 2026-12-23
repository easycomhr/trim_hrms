<?php
include_once('includes/session.inc');
$translate = translate("'MAIN_MENU'",$_SESSION['language']);

$title = $translate['MAIN_MENU'];
$_SESSION['MenuSystem'] = 'horizontal';

$sql = "UPDATE tblusers SET menusystem = 'horizontal' WHERE userid  = '".$_SESSION['UserID']."'";
$result = DB_query($sql,$db);

/**
 * The length of Module name can be differrent. This make the problem of 
 */
function spaceToMakeTheSameWidth($target, $expectedLength, $token){   
	if($expectedLength <= mb_strlen($target,'UTF-8') + 1) // I don't insert space if the length difference is just one
		return "";
	
	$sb = $token; // Since the width of space seem to be reserved a smaller width than average characters, I put one more space
	$to = Num($expectedLength) - mb_strlen($target,'UTF-8');
	$to = (int)(Num($to) - fmod(Num($to),2))/2;
	for($i=0; $i<$to; $i++)
		$sb = $sb . $token;
	
	return $sb;
	
} // spaceToMakeTheSameWidth

$moduleLink = array();
$moduleList = array();

$module_sql =	" SELECT am.applicationmoduleid, lt.".$_SESSION['language']." AS applicationmodule " .
				" FROM tblapplicationmodules am " .
				" LEFT JOIN tbllanguagetranslate lt ON am.applicationmodule=lt.languagetranslatecode ".
				" WHERE hidden=0 " .
				" ORDER BY displayorder";
$module_result = DB_query($module_sql,$db);
$i=0;
$longest_module_name = 0;

while ($myrow = DB_fetch_array($module_result)){
	$moduleLink[$i]=$myrow['applicationmoduleid'];
	$moduleList[$i++]=$myrow['applicationmodule'];
	if (mb_strlen($myrow['applicationmodule'],'UTF-8')>$longest_module_name) $longest_module_name = mb_strlen($myrow['applicationmodule'],'UTF-8');
}

if( $module_result ) {
	DB_free_result($module_result);
}

if (isset($_GET['Application'])){ /*This is sent by this page (to itself) when the user clicks on a tab */
	$_SESSION['Module'] = $_GET['Application'];
}

include_once('includes/header.inc');

// Generate Module on the TOP
echo "<table class='main_menu' border='0' width='100%' id='module_frame'>";
echo '<tr>';
echo "<td class='main_menu'>";
echo "<table class='main_menu' cellspacing='0' id='module_display_area'>";
echo '<tr>';

// Load the frame on the screen
$i=0;

while ($i < count($moduleLink)){

	// This determines if the user has display access to the module see config.php and header.inc
	// for the authorisation and security code
	if (isset($_SESSION['ModulesEnabled']) && is_array($_SESSION['ModulesEnabled']) || $_SESSION['IsSysAdmin']){
		if ($_SESSION['IsSysAdmin'] || in_array($moduleLink[$i], $_SESSION['ListOfMod'])){

			// If this is the first time the application is loaded then it is possible that
			// SESSION['Module'] is not set if so set it to the first module that is enabled for the user
			if (!isset($_SESSION['Module']) || $_SESSION['Module']==''){
				$_SESSION['Module'] = $moduleLink[$i];
			}

			// I prefer adjusting the width of each module by inserting some more spaces
			// to using style of TD, since it is abit difficult to convert between character width
			// and pixel
			if ($moduleLink[$i] == $_SESSION['Module']){
				echo "<td class='main_menu_selected'>" . spaceToMakeTheSameWidth($moduleList[$i],$longest_module_name,'&nbsp;') . "<a href='" . $_SERVER['PHP_SELF'] . '?Application='. $moduleLink[$i] . "'>". $moduleList[$i] . "</a>" . spaceToMakeTheSameWidth($moduleList[$i],$longest_module_name,'&nbsp;') . '</td>';
			} else {
				echo "<td class='main_menu_unselected'>" . spaceToMakeTheSameWidth($moduleList[$i],$longest_module_name,'&nbsp;') . "<a href='" . $_SERVER['PHP_SELF'] . '?Application='. $moduleLink[$i] . "'>". $moduleList[$i] . "</a>" . spaceToMakeTheSameWidth($moduleList[$i],$longest_module_name,'&nbsp;') . '</td>';
			}
		} // if ($_SESSION['ModulesEnabled'][$i]==$moduleLink[$i])
	}

	$i++;
} // while

echo '</tr>';
echo '</table>'; // id='module_display_area'
echo '</td>';
echo '</tr>';
echo '</table>'; // id='module_frame'
// End of generating Module on the TOP

// Small blank band under module layer
echo "<table class='main_menu' id='blank_area' width='100%'>";
echo '<tr>';
echo '<td>';
echo '</td>';
echo '</tr>';
echo '</table>'; // id='blank_area'

if (is_numeric($_SESSION['Module'])) {
	$functiongroup_sql =	" SELECT afg.applicationfunctiongroupid, afg.imagefile, lt.".$_SESSION['language']." AS applicationfunctiongroup" .
		" FROM tblapplicationfunctiongroups afg ".
		" LEFT JOIN tbllanguagetranslate lt ON afg.applicationfunctiongroup = lt.languagetranslatecode " .
		" WHERE applicationmoduleid = " . $_SESSION['Module'] .
		" ORDER BY displayorder";
	$functiongroup_result = DB_query($functiongroup_sql,$db);

	echo "<table width='100%' id='module_detail'>";
	echo '<tr>';
	echo "<td class='menu_group_area'>";
	echo "<table width='100%' id='menu_group_area'>";
	echo '<tr>';

	// Writing middle header
	while ($funcgroup_row = DB_fetch_array($functiongroup_result)){
		$functiongroupname = $funcgroup_row['applicationfunctiongroup'];

		if($_SESSION['IsSysAdmin'] || in_array($funcgroup_row['applicationfunctiongroupid'], $_SESSION['ListOfGroupFunc'])){

			echo "<td class='menu_group_headers'>";
			echo '<table>';
			echo '<tr>';
			echo '<td>';
			echo "<img style='height:20px;width:20px;' src=$rootpath/css/theme_$theme/images/" . $funcgroup_row['imagefile'] . " TITLE='" . _("$functiongroupname") . "' ALT=''>";
			echo '</td>';
			echo "<td class='menu_group_headers_text'>";

			echo _("$functiongroupname");
			echo '</td>';
			echo '</tr>';
			echo '</table>';
			echo '</td>';

		}
	} // while

	echo '</tr>';

	// Display function
	echo '<tr>';
	DB_data_seek($functiongroup_result, 0); // return to the first record
	while ($funcgroup_row = DB_fetch_array($functiongroup_result)){
		if($_SESSION['IsSysAdmin'] || in_array($funcgroup_row['applicationfunctiongroupid'], $_SESSION['ListOfGroupFunc'])){

			echo "<td class='menu_group_items'>";
			echo "<table width='100%' class='table_index'>";

			$functiongroupnameid = $funcgroup_row['applicationfunctiongroupid'];

			// Get funtions which available for this Function Group into a 2-way array
			$functionassignment_sql =	" SELECT ar.applicationresourceid, ar.filename, ar.pagesecurity, fa.comment AS fa_comment, lt.".$_SESSION['language']." AS applicationresource" .
				" FROM tblfunctionassignment fa ".
				" INNER JOIN tblapplicationresources ar ON fa.applicationresourceid = ar.applicationresourceid " .
				" INNER JOIN tbllanguagetranslate lt ON ar.applicationresource=lt.languagetranslatecode".
				" WHERE applicationfunctiongroupid = $functiongroupnameid" .
				" ORDER BY displayorder";
			$functionassignment_result = DB_query($functionassignment_sql,$db);
			while ($funcassignment_row = DB_fetch_array($functionassignment_result)){
				if ($_SESSION['IsSysAdmin'] || in_array($funcassignment_row['applicationresourceid'], $_SESSION['ListOfFunc'])) {
					echo '<tr>';
					echo "<td class='menu_group_item'>";
					$applicationresource = $funcassignment_row['applicationresource'];
					if ($funcassignment_row['fa_comment'] === 'deprecated') {
						echo "<a class='menu-deprecated' style='text-decoration:line-through;color:#888;pointer-events:none;' href='#' tabindex='-1'><li>" . _("$applicationresource") . '</li></a>';
					} else {
						echo "<a href='" . $rootpath . "/" . $funcassignment_row['filename'] . "'><li>" . _("$applicationresource") . '</li></a>';
					}
					echo '</td>';
					echo '</tr>';
				}
			} // while
			if( $functionassignment_result ) {
				DB_free_result($functionassignment_result);
			}

			echo '</table>';
			echo '</td>';
		}
	} // while
	echo '</tr>';

	echo '</table>'; // id='menu_group_area'
	echo '</td>';
	echo '</tr>';
	echo '</table>'; // id='module_detail'

	if( $functiongroup_result ) {
		DB_free_result($functiongroup_result);
	}
}
include_once('includes/xfooter.inc');
?>