<?php

//-------------------------------------------------------------------------------------------
// Coded by: 	Tran Hong Quang - email: quangth@vtm.co.jp
//
// CODEMARKER is my own concept to position the beginning of codes where I implement tasks
//
// The main purpose of this page is listing all user (employee)
//
//-------------------------------------------------------------------------------------------
// TASKS:
//
// TASK 1:  Get & set Options
//  - CODEMARKER=GET_SET_OPTION
//  Step 1: search for expected value, if not yet exist, add it in with default parameter
//  Step 2: Update the selection of user
//
// TASK 2: Create control for search, show, sort
//
// TASK 3: Search or move to Next page
//
//-------------------------------------------------------------------------------------------

$pageSecurity=15;
$customizedForm = 'userform';

include_once('includes/session.inc');

$title = _('User Maintenance');
include_once('includes/xheader.inc');

// TASK 1:  Get & set Options
// - CODEMARKER=GET_SET_OPTION
// Below code quick set display form option
// Step 1: search for expected value, if not yet exist, add it in with default parameter
if (isset($_GET['Option'])){
	$sql = 	" SELECT confvalue " .
			" FROM tblconfig" .
			" WHERE (confname='$customizedForm')";
	$result = DB_query($sql,$db);
	if ($result){
		if (DB_num_rows($result)>0) {
			$myrow = DB_fetch_array($result);
			$selectedForm = $myrow['confvalue'];
			if ($selectedForm=='') {
				$selectedForm = 'Long_Form';
			}
			if($result){
				DB_free_result($result);
			}	
		} else {
			if($result){
				DB_free_result($result);
			}	
			// The customized configuration for User Form hasn't setup. Do it now.
			$sql =	" INSERT INTO tblconfig (confname,confvalue,comment)" .
					" VALUES ('$customizedForm','Long_Form','Resolution of user monitor can be varying, need two forms to adapt')";
			$result = DB_query($sql,$db);
			$selectedForm = 'Long_Form';		
		}
	}
	
	$arrValue = array('Long_Form','Short_Form');
	$arrValueText = array('Long Form','Short Form');
	echo '<FORM name=UserCustomization action=' . $_SERVER['PHP_SELF'] . ' method=POST>';
	echo '<CENTER>';
	echo '<br/>';
	echo 'You can select one of following display option<br>';
	echo "<SELECT name='UserSelectedForm' style = 'width: 100px;' onchange=document.UserCustomization.submit()>";
		for($i=0;$i < count($arrValue);$i++){
			if($arrValue[$i]==$selectedForm){
				echo "<option value='" . $arrValue[$i] . "' selected>$arrValueText[$i]</option>";
			} else {
				echo "<option value='" . $arrValue[$i] . "'>$arrValueText[$i]</option>";
			}
		}		
	echo '</SELECT>';
	echo '<br/>';
	$returnpage=$_SERVER['PHP_SELF'];
	echo "<input type='button' name='cancel' value='" . _('Back') . "' style = 'width: 100px;' onClick='goToPage(\"$returnpage\")'>";
	
	echo '</CENTER>';
	echo '</FORM>'; 		
	include_once('includes/xfooter.inc');
	exit;
}

// Step 2: Update the selection of user
if (isset($_POST['UserSelectedForm'])) {
	$sql =	" UPDATE tblconfig SET confvalue = '" . $_POST['UserSelectedForm'] . "'" .
			" WHERE (confname='$customizedForm') ";
	$result = DB_query($sql,$db);
	
	unset($_POST['UserSelectedForm']);
}

$page_range = 100;
$recordPerPage = isset($_SESSION['DisplayRecordsMax'])?$_SESSION['DisplayRecordsMax']:50;  
												 

// $token should be unique. This variable used as ID for each time you add data to avoid the problem of duplicating if
// user refresh browser.
$token = md5(uniqid(rand(), true));

if (isset($_GET['UserID'])){
	$selectedUserID = $_GET['UserID'];
} elseif (isset($_POST['UserID'])){
	$selectedUserID = $_POST['UserID'];
}

if (Num($maxEmployees)>0){
	echo "License for maximum $maxEmployees employees/users"; 
}

// TASK 2: Create control for search, show, sort
echo '<br/>';
echo '<FORM name=Users method=post action=' . $_SERVER['PHP_SELF'] . '>';
echo '<CENTER>';
echo '<TABLE>';
	echo '<TR>';
		echo '<TD>' . _('Search') . ':</TD>';
		echo '<TD>';
			$searchValue = isset($_POST['searchValue'])?$_POST['searchValue']:'';
			echo '<input type=Text size=24 maxlength=48 name=searchValue value="' . $searchValue . '">';
		echo '</TD>';

		echo '<TD>' . _('By') . ':</TD>';
		echo '<TD>';
			$arrSearchBy = array('nickname','realname','userid','employeecardid','realname','title','department','employeecode','systemuser');
			$arrSearchByText = array('Nick Name','Full Name','UserID','Employee Card ID','UserID','Title','Department','Employee Code','System/Hidden Users');
			echo '<SELECT name=searchBy>';
				for($i=0;$i < count($arrSearchBy);$i++){
					if(isset($_POST['searchBy']) and ($arrSearchBy[$i]==$_POST['SearchBy'])){
						echo "<option value='" . $arrSearchBy[$i] . "' selected>$arrSearchByText[$i]</option>";
					} else {
						echo "<option value='" . $arrSearchBy[$i] . "'>$arrSearchByText[$i]</option>";
					}
				}		
			echo '</SELECT>';
		echo '</TD>';	
	echo '</TR>';

	echo '<TR>';
		echo '<TD>' . _('Sort By') . ':</TD>';
		echo '<TD>';
			$arrOrderBy = array('nickname','realname','userid','employeecardid','realname','title','employeecode');
			$arrOrderByText = array('Nick Name','Full Name','UserID','Employee Card ID','UserID','Title','Employee Code');
			echo '<SELECT name=sortBy>';
				for($i=0;$i < count($arrOrderBy);$i++){
					if(isset($_POST['sortBy']) and ($arrOrderBy[$i]==$_POST['sortBy'])){
						echo "<option value='" . $arrOrderBy[$i] . "' selected>$arrOrderByText[$i]</option>";
					} else {
						echo "<option value='" . $arrOrderBy[$i] . "'>$arrOrderByText[$i]</option>";
					}
				}		
			echo '</SELECT>';
		echo '</TD>';		
		
		echo '<TD></TD>';		// There is no caption for sort by, just put one empty cell

		echo '<TD>';
			$arr = array('ASC','DESC');
			echo '<SELECT name=sortDirection>';
				for($i=0;$i < count($arr);$i++){
					if(isset($_POST['sortDirection']) and ($arr[$i]==$_POST['sortDirection'])){
						echo "<option value='" . $arr[$i] . "' selected>$arr[$i]</option>";
					} else {
						echo "<option value='" . $arr[$i] . "'>$arr[$i]</option>";
					}
				}		
			echo '</SELECT>';
		echo '</TD>';	
		
	echo '</TR>';
echo '</TABLE>';

echo "<a href='" . $_SERVER['PHP_SELF'] . "?Option=yes'>Option</a>";

echo '<TABLE>';
	echo '<TR>';
		echo '<TD>';
			echo '<INPUT type=submit name=Search value=' . _('Search') . " style = 'width: 100px;' >";
		echo '</TD>';
		if (Num($maxEmployees)>0){
			$createdUsers=CountMe('userid','tblusers','',$db);
			if ($createdUsers<$maxEmployees){
				echo '&nbsp;<TD>';
					echo "<INPUT type=button name=AddNew value='" . _('Add New') . "' style = 'width: 100px;' onClick='goToPage(\"AddEditUsers.php\")'>";
				echo '</TD>';
			}
		} else {
			echo '&nbsp;<TD>';
				echo "<INPUT type=button name=AddNew value='" . _('Add New') . "' style = 'width: 100px;' onClick='goToPage(\"AddEditUsers.php\")'>";
			echo '</TD>';
		}
	echo '</TR>';	
	echo '<TR></TR>';
echo '</TABLE>';
echo '</CENTER>';

// TASK 3: Search or move to Next page
if (isset($_POST['Search']) or isset($_GET['Search']) or isset($_POST['Page']) or isset($_POST['Next']) or isset($_POST['Previous'])) {
	// - Step 1: Create sql for Search case
	// Create Where clause and Order By clause 
	
	if(isset($_POST['Search'])){ 
		$_POST['Page'] = 1;
	}
	if (!isset($_POST['Page'])){
		$_POST['Page'] = 1;
	}
	
	if (isset($_POST['searchValue'])) {
		$searchValue=$_POST['searchValue'] . '%';
		switch ($_POST['searchBy']) {
			case 'department':
				$whereClause = " WHERE ((sys=0) AND (tblusers.departmentid IN (SELECT departmentid FROM tbldepartments WHERE (departmentname LIKE '$searchValue')))) ";
				break;
			case 'systemuser':
				$whereClause = " WHERE ((sys=1) AND (tblusers.userid LIKE '$searchValue')) ";
				break;	
			default:
				$whereClause = " WHERE ((sys=0) AND (tblusers." . $_POST['searchBy'] . " LIKE '$searchValue')) ";
		}
	} else {
		if (isset($_POST['searchBy'])){
			switch ($_POST['searchBy']) {
				case 'systemuser':
					$whereClause = " WHERE (sys=1) "; 
					break;
				default:
					$whereClause = " WHERE (sys=0) ";
					break;
			}
		} else {
			$whereClause = " WHERE (sys=0) ";
		}		
	}
	
	// Do not insert space next to DOT (after tblusers) otherwise it makes wrong SQL syntax
	if (isset($_POST['sortBy'])){
		$orderByClause = ' ORDER BY tblusers.' . $_POST['sortBy'] . ' ';
	} else {
		$orderByClause = ' ORDER BY tblusers.nickname ';
	}		
	
	if (isset($_POST['sortDirection']) and ($_POST['sortDirection']=='DESC')) {
		$orderByClause .= ' DESC';
	}	
		
	$sqlCount =	" SELECT count(userid) AS TotalUser " .
				" FROM tblusers " .
				$whereClause .
				$orderByClause;
	$userlist_sql =	" SELECT userid,nickname,realname,title,phone,companyemail,lastvisitdate,resignationdate,joindate,fullaccess,pagesize " .
					" FROM tblusers " .
					$whereClause .
					$orderByClause;
			
	
} elseif (isset($_GET['Delete']) or isset($_GET['delete'])) {
    CompletelyDeleteUserRelatedData($selectedUserID);
    unset($selectedUserID);
}

if (isset($userlist_sql)) {
	$errMsg = _('Searching User request cannot be done because');
	$resultCount = DB_query($sqlCount,$db,$errMsg);
	
	$myrows=DB_fetch_array($resultCount);
	$totalRecordNo = $myrows['TotalUser']; 
	$maxPage = ceil(Num($totalRecordNo) / Num($recordPerPage));
	
	// Calculate PAGE
	if(isset($_POST['Next'])){
		if(Num($_POST['Page']) < $maxPage){
			$_POST['Page'] = Num($_POST['Page']) +1;
		}	
	}
	if(isset($_POST['Previous'])){
		if(Num($_POST['Page']) >1){
			$_POST['Page'] = Num($_POST['Page']) -1;
		}	
	}
	
	if (isset($_POST['Page']) and (is_numeric($_POST['Page']))){
		$userlist_sql .=	' LIMIT ' . (Num($_POST['Page'])-1)*Num($recordPerPage) . ',' . $recordPerPage;
	} else {
		$userlist_sql .=	' LIMIT 0,' . $recordPerPage;
	}
	
	// echo $userlist_sql;
	
	$result = DB_query($userlist_sql,$db);
	
	if(Num($maxPage) > 1){//Show page navigator if maxPage > 1
		echo '<CENTER>';
		echo "<br>There are $totalRecordNo records grouped into multiple pages. Page " . $_POST['Page'] . " of " . $maxPage . " Go to page: ";
		echo "<SELECT name='Page' size='1' onchange=document.Users.submit()>";
			if ((Num($_POST['Page']) - $page_range)>1){
				$count = Num($_POST['Page']) - $page_range;
			} else {
				$count = 1;
			}
			if ((Num($_POST['Page']) + $page_range)> $maxPage) {
				$to_page = $maxPage;
			}  else {
				$to_page = Num($_POST['Page']) + $page_range;
			}
			
    		while($count <= $to_page){
    			if(Num($_POST['Page'])==$count){
    				echo '<option value=' . $count . ' selected>' . $count . '</option>';
    			}else{
    				echo '<option value=' . $count . '>' . $count . '</option>';
	    		}
    			$count = Num($count) +1;
    		} // end of while
		echo '</SELECT>&nbsp;';
			
  		echo "<INPUT type=submit name='Previous' style='width:100px' value='Previous'>&nbsp;";
  		echo "<INPUT type=submit name='Next' style='width:100px' value='Next'>";
  		
		echo '</CENTER>';
		
	}
	
	// Check user-selected form
	$sql_user_selected_form = 	" SELECT confvalue " .
								" FROM tblconfig" .
								" WHERE (confname='$customizedForm')";
	$result_user_selected_form = DB_query($sql_user_selected_form,$db);
	if ($result_user_selected_form){
		if (DB_num_rows($result_user_selected_form)>0) {
			$user_selected_form_row = DB_fetch_array($result_user_selected_form);
			$selectedForm = $user_selected_form_row['confvalue'];
			if ($selectedForm=='') {
				$selectedForm = 'Long_Form';
			}
		}
		DB_free_result($result_user_selected_form);
	} else {
		$selectedForm = 'Long_Form';
	}
	
	echo '<br><CENTER><table border=1>';
		if ($selectedForm == 'Long_Form') {			
			echo '<tr>'.
					'<td class=tableheader>' . _('UserID') . '</td>' .
					'<td class=tableheader>' . _('Full Name') . '</td>' .
					'<td class=tableheader>' . _('Nick Name') . '</td>' .
        			'<td class=tableheader>' . _('Title') . '</td>' .
					'<td class=tableheader>' . _('Telephone') . '</td>' .
					'<td class=tableheader>' . _('Email') . '</td>' .
					'<td class=tableheader>' . _('Last Visit') . '</td>' .
					'<td class=tableheader>' . _('Join Date') . '</td>' .
					'<td class=tableheader>' . _('Resg. Date') . '</td>' .
					'<td class=tableheader>' . _('Security Group') . '</td>' .
					'<td class=tableheader align=center>' . _('Action') . '</td>' .
				'</tr>';
		} else {
			echo '<tr>' .
					'<td class=tableheader>' . _('UserID') . '</td>' .
					'<td class=tableheader>' . _('Full Name') . '</td>' .
					'<td class=tableheader>' . _('Nick Name') . '</td>' .
        			'<td class=tableheader>' . _('Title') . '</td>' .
					'<td class=tableheader>' . _('Join Date') . '</td>' .
					'<td class=tableheader>' . _('Resg. Date') . '</td>' .
					'<td class=tableheader>' . _('Security Group') . '</td>' .
					'<td class=tableheader align=center>' . _('Action') . '</td>' .
				'</tr>';
		}
		
		$k=0; //row colour counter
		$gotopage = 'AddEditUsers.php';
		while ($myrow = DB_fetch_array($result)) {
			if ($k==1){
				$bgcolor = '#CCCCCC';
				$k=0;
			} else {
				$bgcolor='#EEEEEE';
				$k=1;
			}
			switch (Num($_SESSION['User_OnMouseMove'])){
				case 1: // No default action for mouse click on row
					$active_event_color = "onmouseover=\"setPointer(this, 0, 'over', '$bgcolor', '#CCFFCC', '#FFCC99');\" onmouseout=\"setPointer(this, 0, 'out', '$bgcolor', '#CCFFCC', '#FFCC99');\"";
					break;
					
				case 2:
					$on_click_go_to_page = $gotopage . "?UserID=" . $myrow['userid'];
					$active_event_color = "onClick=goToPage('$on_click_go_to_page') onmouseover=\"setPointer(this, 0, 'over', '$bgcolor', '#CCFFCC', '#FFCC99');\" onmouseout=\"setPointer(this, 0, 'out', '$bgcolor', '#CCFFCC', '#FFCC99');\"";
					break;
					
				case 3:
					$active_event_color = '';
					break;
			}
			$row_marker = "<tr bgcolor='$bgcolor' " . $active_event_color . '>';
			echo $row_marker;
							
			$lastVisitDate = ConvertSQLDateToUserDate($myrow['lastvisitdate']);
			
			if ($myrow['resignationdate']=='0000-00-00') {
				$resignationDate = '...';
			} else {
				$resignationDate=ConvertSQLDateToUserDate($myrow['resignationdate']);
			}	
		
			if ($myrow['joindate']=='0000-00-00') {
				$joinDate = '...';
			} else {	
				$joinDate=ConvertSQLDateToUserDate($myrow['joindate']);
			}

			// Make an array of the security roles
			$sql_security_role =	" SELECT secroleid,secrolename " .
									" FROM tblsecurityroles " .
									" ORDER BY secroleid";
			$secResult = DB_query($sql_security_role, $db);
			$securityRoles = array();
			// Now load it into an a ray using Key/Value pairs
			while($secRow = DB_fetch_array($secResult) ) {
				$securityRoles[$secRow['secroleid']] = $secRow['secrolename'];
			}
			if($secResult){
				DB_free_result($secResult);
			}
			$realName = $myrow['realname'];
			if (strlen($realName)==0){
				$realName = '&nbsp;';
			}
			
			if ($selectedForm == 'Long_Form') {
				printf(	"<td bgcolor='$bgcolor'>%s</td> " . 			// userid
						"<td>%s</td> " .								// realname
						"<td>%s</td> " .								// nick name
    	       			"<td>%s</td> " .								// title
						"<td>%s</td> " .								// phone
						"<td>%s</td> " .								// company email
						"<td>%s</td> " .								// lastvisitdate
						"<td>%s</td> " .								// join date
						"<td>%s</td> " .								// resignation date
						"<td>%s</td> " .								// Access/Security Group	
						"<td><a href=\"$gotopage?UserID=%s\">" . _('Edit') . '</a> | ' .
						"<a href=javascript:confirmDelete('%s?UserID=%s&delete=1','%s')>" . _('Delete') . '</a></td> ' .
						'</tr>',
						$myrow['userid'],
						$realName,
						(strlen($myrow['nickname'])>0)?$myrow['nickname']:'&nbsp;',
    		        	$myrow['title']==$myrow['title']?'..':$myrow['title'],
						$myrow['phone']==''?'..':$myrow['phone'],
						$myrow['companyemail']==''?'..':$myrow['companyemail'],
						($lastVisitDate!='')?$lastVisitDate:'&nbsp;',
						$joinDate,
						$resignationDate,
						$securityRoles[($myrow['fullaccess'])],
						$myrow['userid'],
						$_SERVER['PHP_SELF'],$myrow['userid'],$_SERVER['PHP_SELF']
					);
			} else {
				printf(	"<td bgcolor='$bgcolor'>%s</td> " . 			// userid
						"<td>%s</td> " .								// realname
						"<td>%s</td> " .								// nick name
    	       			"<td>%s</td> " .								// title
						"<td>%s</td> " .								// join date
						"<td>%s</td> " .								// resignation date
						"<td>%s</td> " .								// Access/Security Group	
						"<td><a href=\"$gotopage?UserID=%s\">" . _('Edit') . '</a> | ' .
						"<a href=javascript:confirmDelete('%s?UserID=%s&delete=1','%s')>" . _('Delete') . '</a></td> ' .
						'</tr>',
						$myrow['userid'],
						$realName,
						(strlen($myrow['nickname'])>0)?$myrow['nickname']:'&nbsp;',
    		        	$myrow['title']==$myrow['title']?'..':$myrow['title'],
						$joinDate,
						$resignationDate,
						$securityRoles[($myrow['fullaccess'])],
						$myrow['userid'],
						$_SERVER['PHP_SELF'],$myrow['userid'],$_SERVER['PHP_SELF']
					);
			}
		} //END WHILE LIST LOOP
	echo '</TABLE></CENTER>';
	
} // ($userlist_sql<>'')

echo '</FORM>';
include_once('includes/xfooter.inc');
?>