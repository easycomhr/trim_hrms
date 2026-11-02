<?php

//-------------------------------------------------------------------------------------------
// Coded by Tran Hong Quang - quangth@vtm.co.jp
// CODEMARKER is my own concept to position the beginning of codes where I implement tasks
// 
// The main purpose of this page is settings system-wide variables
//
//-------------------------------------------------------------------------------------------
// TASKS:
//
//
//-------------------------------------------------------------------------------------------

$pageSecurity =15;

include_once('includes/session.inc');

$title = _('System Configuration');
include_once('includes/xheader.inc');

if (isset($_POST['Update'])) {

	//initialise no input errors assumed initially before we test
	$inputError = 0;
	
	if (strlen($_POST['X_TaxAuthorityReferenceName']) >25) {
		$inputError = 1;
		prnMsg(_('The Tax Authority Reference Name must be 25 characters or less long'),'error');
	} elseif (strlen($_POST['X_DefaultDisplayRecordsMax']) > 3 || !is_numeric($_POST['X_DefaultDisplayRecordsMax']) || 
		Num($_POST['X_DefaultDisplayRecordsMax']) < 1 ) {
		$inputError = 1;
		prnMsg(_('Default maximum number of records to display must be between 1 and 500'),'error');
	} elseif (!is_date($_POST['StartDate'])){
		$inputError = 1;
		prnMsg(_('Start Date contain wrong value. It must be a date.'),'error');
	} elseif (strlen($_POST['X_MaxImageSize']) > 5 || !is_numeric($_POST['X_MaxImageSize']) || 
		Num($_POST['X_MaxImageSize']) < 1 ) {
		$inputError = 1;
		prnMsg(_('The maximum size of item image files must be between 1K and 99999KB'),'error');
	} elseif (strlen($_POST['X_MaxDocSize']) > 5 || !is_numeric($_POST['X_MaxDocSize']) || 
		Num($_POST['X_MaxDocSize']) < 1 ) {
		$inputError = 1;
		prnMsg(_('The maximum size of document files must be between 1K and 99999KB'),'error');
	} elseif (strlen($_POST['DecimalPlaces']) > 1 || !is_numeric($_POST['DecimalPlaces']) || 
		Num($_POST['DecimalPlaces']) < 0 ) {
		$inputError = 1;
		prnMsg(_('You should take integer for Decimal Places. Normally, it is 0, 1, 2, 3 or 4'),'error');
	}

	if ($inputError != 1){
		
		$sql = array();
		
		if ($_SESSION['DefaultDateFormat'] != $_POST['X_DefaultDateFormat'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . DB_escape_string($_POST['X_DefaultDateFormat']) . "' WHERE confname = 'DefaultDateFormat'";
		}
		if ($_SESSION['StartDate'] != $_POST['StartDate'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . $_POST['StartDate'] . "' WHERE confname = 'StartDate'";
		}
		if ($_SESSION['DefaultTheme'] != $_POST['X_DefaultTheme'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . $_POST['X_DefaultTheme'] . "' WHERE confname = 'DefaultTheme'";
		}
		if ($_SESSION['TaxAuthorityReferenceName'] != $_POST['X_TaxAuthorityReferenceName'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . DB_escape_string($_POST['X_TaxAuthorityReferenceName']) . "' WHERE confname = 'TaxAuthorityReferenceName'";
		}
		if ($_SESSION['YearEnd'] != $_POST['X_YearEnd'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . $_POST['X_YearEnd'] . "' WHERE confname = 'YearEnd'";
		}
		if ($_SESSION['DefaultDisplayRecordsMax'] != $_POST['X_DefaultDisplayRecordsMax'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . $_POST['X_DefaultDisplayRecordsMax'] . "' WHERE confname = 'DefaultDisplayRecordsMax'";
		}
		if ($_SESSION['MaxImageSize'] != $_POST['X_MaxImageSize'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . $_POST['X_MaxImageSize'] . "' WHERE confname = 'MaxImageSize'";
		}
		if ($_SESSION['MaxDocSize'] != $_POST['X_MaxDocSize'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . $_POST['X_MaxDocSize'] . "' WHERE confname = 'MaxDocSize'";
		}
		if ($_SESSION['HTTPS_Only'] != $_POST['X_HTTPS_Only'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['X_HTTPS_Only']) . "' WHERE confname = 'HTTPS_Only'";
		}
		if ($_SESSION['DecimalPlaces'] != $_POST['DecimalPlaces'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['DecimalPlaces']) . "' WHERE confname = 'DecimalPlaces'";
		}
		if ($_SESSION['DecimalPoint'] != $_POST['DecimalPoint'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['DecimalPoint']) . "' WHERE confname = 'DecimalPoint'";
		}
		if ($_SESSION['OnMouseMove'] != $_POST['OnMouseMove'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['OnMouseMove']) . "' WHERE confname = 'OnMouseMove'";
		}
		if ($_SESSION['DefaultPayrollReport'] != $_POST['DefaultPayrollReport'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['DefaultPayrollReport']) . "' WHERE confname = 'DefaultPayrollReport'";
		}
		if ($_SESSION['OverTimeOnSaturday'] != $_POST['OverTimeOnSaturday'] ) {
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['OverTimeOnSaturday']) . "' WHERE confname = 'OverTimeOnSaturday'";
		}
		if ($_SESSION['OverTimeOnSunday'] != $_POST['OverTimeOnSunday'] ) {	
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['OverTimeOnSunday']) . "' WHERE confname = 'OverTimeOnSunday'";
		}
		if ($_SESSION['OverTimeOnPublicHoliday'] != $_POST['OverTimeOnPublicHoliday'] ) {		
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['OverTimeOnPublicHoliday']) . "' WHERE confname = 'OverTimeOnPublicHoliday'";
		}
		if ($_SESSION['OverNightShiftSalaryFactor'] != $_POST['OverNightShiftSalaryFactor'] ) {		
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['OverNightShiftSalaryFactor']) . "' WHERE confname = 'OverNightShiftSalaryFactor'";
		}
		if ($_SESSION['OverNightShiftOTFactor'] != $_POST['OverNightShiftOTFactor'] ) {		
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['OverNightShiftOTFactor']) . "' WHERE confname = 'OverNightShiftOTFactor'";
		}
		if ($_SESSION['AutoCreateTimesheetDetailRecord'] != $_POST['AutoCreateTimesheetDetailRecord'] ) {		
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['AutoCreateTimesheetDetailRecord']) . "' WHERE confname = 'AutoCreateTimesheetDetailRecord'";
		}
		if ($_SESSION['SalaryScheme'] != $_POST['SalaryScheme'] ) {		
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['SalaryScheme']) . "' WHERE confname = 'SalaryScheme'";
		}
		if ($_SESSION['FixedMonthlyWorkDays'] != $_POST['FixedMonthlyWorkDays'] ) {		
			$sql[] = " UPDATE tblconfig SET confvalue = '" . ($_POST['FixedMonthlyWorkDays']) . "' WHERE confname = 'FixedMonthlyWorkDays'";
		}
		
		$errMsg =  _('The system configuration could not be updated because');
		if (sizeof($sql) > 0 ) {
			$result = DB_query('BEGIN',$db,$errMsg);
			foreach ( $sql as $line ) {
				$result = DB_query($line,$db,$errMsg);
			}
			$result = DB_query('COMMIT',$db,$errMsg);
		}
		prnMsg(_('System configuration updated'),'success');

		include('includes/GetConfig.php');	// DO NOT change to include_once since GetConfige was included inside session.inc.
											// If changed to include_once, new value won't take effect because this command will be ignored
	} else {
		prnMsg( _('Validation failed') . ', ' . _('no updates or deletes took place'),'warn');
	}

} /* end of if submit */

echo '<br/>';
echo '<FORM name=frm method=post action=' . $_SERVER['PHP_SELF'] . '>';
echo '<CENTER><TABLE border=1>';

	$TableHeader =	'<TR><TD class=tableheader>' . _('System Variable Name') . '</TD>' .
					'<TD class=tableheader>' . _('Value') . '</TD>' .
					'<TD class=tableheader>' . _('Notes') . '</TD>';

	echo '<TR><TD colspan=3 class=tableheader><CENTER>' . _('General Settings') . '</CENTER></TD></TR>';
	echo $TableHeader;

	// DefaultDateFormat
	echo '<TR>';
		echo '<TD>' . _('Default Date Format') . ' (' . _('for input and to appear on reports') . '):</TD>';
			echo '<TD>';
				echo "<SELECT Name='X_DefaultDateFormat'>";
					echo '<OPTION ' . (($_SESSION['DefaultDateFormat']=='d/m/Y')?' SELECTED ':'') . "Value='d/m/Y'>d/m/Y";
					echo '<OPTION ' . (($_SESSION['DefaultDateFormat']=='m/d/Y')?' SELECTED ':'') . "Value='m/d/Y'>m/d/Y";
				echo '</SELECT>';
			echo '</TD>';
		echo '<TD>' . _('Date Format that you prefer') . '</TD>';
	echo '</TR>';

	// Start Date
	echo '<TR>';
		echo '<TD>' . _('Start Date') . ':</TD>';
		echo '<TD>';
			echo "<input type='Text' Name='StartDate' size=13 maxlength=11 value='" . $_SESSION['StartDate'] . "'>";
			echo "<a id=StartDate_Anchor title='Click here' onclick='cal.select(document.forms[\"frm\"].StartDate,\"StartDate_Anchor\",\"" . DateFormatForCalendar() . "\"); return false;' href='#' name=StartDate_Anchor><img border='0' src='$rootpath/css/$theme/images/b_calendar.png' valign='middle'> </a>";
		echo '</TD>';
		echo '<TD>' . _('Enter the date you started to use this software. So that time before that will not be displayed') . '</TD>';
	echo '</TR>';

	// DefaultTheme
	echo '<TR>';
		echo '<TD>' . _('New Users Default Theme') . ':</TD>';
		echo '<TD>';
			echo "<SELECT Name='X_DefaultTheme'>";
				$themeDirectory = dir('css/');
				while (false != ($themeName = $themeDirectory->read())){
					if (is_dir("css/$themeName") and ($themeName != '.') and ($themeName != '..') and ($themeName != 'CVS') and ($themeName != '.svn')){
						if ($_SESSION['DefaultTheme'] == $themeName){
							echo "<OPTION SELECTED value='$themeName'>$themeName</OPTION>";
						} else {
							echo "<OPTION value='$themeName'>$themeName</OPTION>";
						}
					}
				}
			echo '</SELECT>';
		echo '</TD>';
		echo '<TD>' . _('Default Theme for newly-created account.') . '</TD>';
	echo '</TR>';
	
	// HTTPS_Only
	echo '<TR>';
		echo '<TD>' . _('Only allow secure socket connections') . ':</TD>';
		echo '<TD>';
			echo "<SELECT Name='X_HTTPS_Only'>";
				echo '<OPTION ' . ($_SESSION['HTTPS_Only']?' SELECTED ':'') . "value='1'>" . _('Yes');
				echo '<OPTION ' . (!$_SESSION['HTTPS_Only']?' SELECTED ':'') . "value='0'>" . _('No');
			echo '</SELECT>';
		echo '</TD>';
		echo '<TD>' . _('Only acess by using HTTPS.') . '</TD>';
	echo '</TR>';
		
	// YearEnd
	$MonthNames = array(1=>_('January'),
						2=>_('February'),
						3=>_('March'),
						4=>_('April'),
						5=>_('May'), 
						6=>_('June'),
						7=>_('July'), 
						8=>_('August'), 
						9=>_('September'), 
						10=>_('October'), 
						11=>_('November'), 
						12=>_('December') );
	echo '<TR>';
		echo '<TD>' . _('Financial Year Ends On') . ':</TD>';
		echo '<TD>';
			echo "<SELECT Name='X_YearEnd'>";
				for ($i=1; $i <= sizeof($MonthNames); $i++ ){
					echo '<OPTION ' . (Num($_SESSION['YearEnd']) == $i ? ' SELECTED ' : '') . "value='" . $i . "'>" . $MonthNames[$i];
				}
			echo '</SELECT>';
		echo '</TD>';
		echo '<TD>' . _('Financial Year Ends On.') . '</TD>';
	echo '</TR>';
	
	// Default Payroll Report
	echo '<TR>';
		echo '<TD>' . _('Default Payroll Report') . ':</TD>';
			$sql = 	" SELECT confvalue " .
					" FROM tblconfig " .
					" WHERE (confname = 'DefaultPayrollReport')";
			$result = DB_query($sql, $db);
			if ($result){
   				$myrow = DB_fetch_array($result);
   				$selectedreport=$myrow['confvalue'];
   				DB_free_result($result);
			}		
			$arrValue = array('1','2');
			$arrValueByText = array('Form No 1','Form No 2');
			echo '<TD>';
				echo "<SELECT Name='DefaultPayrollReport'>";
					for($i=0;$i < count($arrValue);$i++){
						if($arrValue[$i]==$selectedreport){
							echo "<option value='" . $arrValue[$i] . "' selected>$arrValueByText[$i]</option>";
						} else {
							echo "<option value='" . $arrValue[$i] . "'>$arrValueByText[$i]</option>";
						}
					}
				echo '</SELECT>';
			echo '</TD>';
		echo '<TD>' . _('Default Payroll Report.') . '</TD>';
	echo '</TR>';
	
	// OT on Saturday
	echo '<TR>';
		echo '<TD>' . _('Over Time On Saturday') . ':</TD>';
			$sql = 	" SELECT confvalue " .
					" FROM tblconfig " .
					" WHERE (confname = 'OverTimeOnSaturday')";
			$result = DB_query($sql, $db);
			if ($result){
   				$myrow = DB_fetch_array($result);
   				$overTimeOnSaturday=$myrow['confvalue'];
   				DB_free_result($result);
			}	
						
			$overtimelevel =	" SELECT overtimelevelid, overtimealias " .
								" FROM tblovertimelevel ";
			$result = DB_query($overtimelevel, $db);
			echo '<TD>';
				echo "<SELECT Name='OverTimeOnSaturday'>";
					while ($myrow = DB_fetch_array($result)) {
   						echo '<OPTION ' . (($overTimeOnSaturday==$myrow['overtimelevelid'])?' SELECTED ':'') . ' value=' . $myrow['overtimelevelid'] . '>' . $myrow['overtimealias'];	
   					}
				echo '</SELECT>';
			echo '</TD>';
			if ($result) {
				DB_free_result($result);				
			}		
			
		echo '<TD>' . _('Employees work on Saturday will be paid by that Overtime level.') . '</TD>';
	echo '</TR>';
	
	// OT on Sunday
	echo '<TR>';
		echo '<TD>' . _('Over Time On Sunday') . ':</TD>';
			$sql = 	" SELECT confvalue " .
					" FROM tblconfig " .
					" WHERE (confname = 'OverTimeOnSunday')";
			$result = DB_query($sql, $db);
			if ($result){
   				$myrow = DB_fetch_array($result);
   				$overTimeOnSaturday=$myrow['confvalue'];
   				DB_free_result($result);
			}	
						
			$overtimelevel =	" SELECT overtimelevelid, overtimealias " .
								" FROM tblovertimelevel ";
			$result = DB_query($overtimelevel, $db);
			echo '<TD>';
				echo "<SELECT Name='OverTimeOnSunday'>";
					while ($myrow = DB_fetch_array($result)) {
   						echo '<OPTION ' . (($overTimeOnSaturday==$myrow['overtimelevelid'])?' SELECTED ':'') . ' value=' . $myrow['overtimelevelid'] . '>' . $myrow['overtimealias'];	
   					}
				echo '</SELECT>';
			echo '</TD>';
			if ($result) {
				DB_free_result($result);				
			}		
			
		echo '<TD>' . _('Employees work on Sunday will be paid by that Overtime level.') . '</TD>';
	echo '</TR>';
	
	// OT on Public Holiday
	echo '<TR>';
		echo '<TD>' . _('Over Time On Public Holiday') . ':</TD>';
			$sql = 	" SELECT confvalue " .
					" FROM tblconfig " .
					" WHERE (confname = 'OverTimeOnPublicHoliday')";
			$result = DB_query($sql, $db);
			if ($result){
   				$myrow = DB_fetch_array($result);
   				$overTimeOnSaturday=$myrow['confvalue'];
   				DB_free_result($result);
			}	
						
			$overtimelevel =	" SELECT overtimelevelid, overtimealias " .
								" FROM tblovertimelevel ";
			$result = DB_query($overtimelevel, $db);
			echo '<TD>';
				echo "<SELECT Name='OverTimeOnPublicHoliday'>";
					while ($myrow = DB_fetch_array($result)) {
   						echo '<OPTION ' . (($overTimeOnSaturday==$myrow['overtimelevelid'])?' SELECTED ':'') . " value=" . $myrow['overtimelevelid'] . '>' . $myrow['overtimealias'];	
   					}
				echo '</SELECT>';
			echo '</TD>';
			if ($result) {
				DB_free_result($result);				
			}		
			
		echo '<TD>' . _('Employees work on National Public Holiday will be paid by that Overtime level.') . '</TD>';
	echo '</TR>';
	
	// OT on night shift
	
	$sql = 	" SELECT confvalue " .
			" FROM tblconfig " .
			" WHERE (confname = 'OverNightShiftSalaryFactor')";
	$result = DB_query($sql, $db);
	if ($result){
		$myrow = DB_fetch_array($result);
		$overNightShiftSalaryFactor=$myrow['confvalue'];
		DB_free_result($result);
	}
			
	$sql = 	" SELECT confvalue " .
			" FROM tblconfig " .
			" WHERE (confname = 'OverNightShiftOTFactor')";
	$result = DB_query($sql, $db);
	if ($result){
		$myrow = DB_fetch_array($result);
		$overNightShiftOTFactor=$myrow['confvalue'];
		DB_free_result($result);
	}
			
	$selectObject_OverNightShiftSalaryFactor = "<SELECT Name='OverNightShiftSalaryFactor'>";
	$selectObject_OverNightShiftOTFactor = "<SELECT Name='OverNightShiftOTFactor'>";
	$overtimelevel =	" SELECT overtimelevelid, overtimealias " .
						" FROM tblovertimelevel ";
	$result = DB_query($overtimelevel, $db);
			
	while ($myrow = DB_fetch_array($result)) {
		$selectObject_OverNightShiftSalaryFactor .= '<OPTION ' . (($overNightShiftSalaryFactor==$myrow['overtimelevelid'])?' SELECTED ':'') . " value=" . $myrow['overtimelevelid'] . '>' . $myrow['overtimealias'];
		$selectObject_OverNightShiftOTFactor .= '<OPTION ' . (($overNightShiftOTFactor==$myrow['overtimelevelid'])?' SELECTED ':'') . " value=" . $myrow['overtimelevelid'] . '>' . $myrow['overtimealias'];	
	}
		
	if ($result) {
		DB_free_result($result);				
	}		
	$selectObject_OverNightShiftSalaryFactor .= '</SELECT>';
	$selectObject_OverNightShiftOTFactor .= '</SELECT>';
			
			
	echo '<TR>';
		echo '<TD>' . _('OverNight Shift Salary Factor') . ':</TD>';
		echo '<TD>' . $selectObject_OverNightShiftSalaryFactor . '</TD>';		
		echo '<TD>' . _('Employees work over night, whole shift will be paid by that factor.') . '</TD>';
	echo '</TR>';
	
	echo '<TR>';
		echo '<TD>' . _('OverNight Shift OT Factor') . ':</TD>';
		echo '<TD>' . $selectObject_OverNightShiftOTFactor . '</TD>';
		echo '<TD>' . _('Employees work over night, if has overtime, it will be paid by that factor.') . '</TD>';
	echo '</TR>';
	
	// DefaultDisplayRecordsMax
	echo '<TR>';
		echo '<TD>' . _('Default Maximum Number of Records to Show') . ':</TD>';
		echo '<TD>';
			echo "<input type='Text' Name='X_DefaultDisplayRecordsMax' size=4 maxlength=3 value='" . $_SESSION['DefaultDisplayRecordsMax'] . "'>";
		echo '</TD>';
		echo '<TD>' . _('Number on form. This factor to be used for page breaking.') . '</TD>';
	echo '</TR>';

	// MaxImageSize
	echo '<TR>';
		echo '<TD>' . _('Maximum Size in KB of uploaded images') . ':</TD>';
		echo '<TD>';
			echo "<input type='Text' Name='X_MaxImageSize' size=7 maxlength=5 value='" . $_SESSION['MaxImageSize'] . "'>";
		echo '</TD>';
		echo '<TD>&nbsp;</TD>';
	echo '</TR>';

	// MaxDocSize
	echo '<TR>';
		echo '<TD>' . _('Maximum Size in KB of uploaded document file') . ':</TD>';
		echo '<TD>';
			echo "<input type='Text' Name='X_MaxDocSize' size=7 maxlength=5 value='" . $_SESSION['MaxDocSize'] . "'>";
		echo '</TD>';
		echo '<TD>&nbsp;</TD>';
	echo '</TR>';
	
	// Decimal Places
	echo '<TR>';
		echo '<TD>' . _('Decimal Places') . ':</TD>';
		echo '<TD>';
			echo "<input type='Text' Name='DecimalPlaces' size=4 maxlength=3 value='" . $_SESSION['DecimalPlaces'] . "'>";
		echo '</TD>';
		echo '<TD>&nbsp;</TD>';
	echo '</TR>';

	// Decimal Point
	echo '<TR>';
		echo '<TD>' . _('Decimal Point') . ':</TD>';
		echo '<TD>';
			$arrValue = array('.',',');
			echo "<SELECT Name='DecimalPoint'>";
				for($i=0;$i < count($arrValue);$i++){
					if($arrValue[$i]==$_SESSION['DecimalPoint']){
						echo "<option value='" . $arrValue[$i] . "' selected>$arrValue[$i]</option>";
					} else {
						echo "<option value='" . $arrValue[$i] . "'>$arrValue[$i]</option>";
					}
				}		
			echo '</SELECT>';
		echo '</TD>';
		echo '<TD>&nbsp;</TD>';
	echo '</TR>';
	
	/*On Mouse Move*/
	echo '<TR>';
		echo '<TD>' . _('Special Effect of On Mouse Move') . ':</TD>';
		echo '<TD>';
			$arrValue = array(1,2,3);
			$arrText = array('Change Color Only','Change Color & Click to Edit','No Speciall Effect');
			echo "<SELECT name='OnMouseMove'>";
				for($i=0;$i < count($arrValue);$i++){
					if($arrValue[$i]==$_SESSION['OnMouseMove']){
						echo "<option value='" . $arrValue[$i] . "' selected>$arrText[$i]</option>";
					} else {
						echo "<option value='" . $arrValue[$i] . "'>$arrText[$i]</option>";
					}
				}		
			echo '</SELECT>';
		echo '</TD>';
		echo '<TD>&nbsp;</TD>';
	echo '</TR>';

	/* Auto create default timesheet record for current month*/
	echo '<TR>';
		echo '<TD>' . _('Auto Create Timesheet Detail Record For Current Month') . ':</TD>';
		echo '<TD>';
			$arrValue = array(0,1);
			$arrText = array('DoNot-Create','Auto-create');
			echo "<SELECT name='AutoCreateTimesheetDetailRecord'>";
				for($i=0;$i < count($arrValue);$i++){
					if($arrValue[$i]==$_SESSION['AutoCreateTimesheetDetailRecord']){
						echo "<option value='" . $arrValue[$i] . "' selected>$arrText[$i]</option>";
					} else {
						echo "<option value='" . $arrValue[$i] . "'>$arrText[$i]</option>";
					}
				}		
			echo '</SELECT>';
		echo '</TD>';
		echo '<TD>' . _('Trigger automatically creating an empty timesheet of the month when employee logon.') . '</TD>';
	echo '</TR>';

	/* Auto create default timesheet record for current month*/
	echo '<TR>';
		echo '<TD>' . _('Salary Mode') . ':</TD>';
		echo '<TD>';
			$arrValue = array(0,1);
			$arrText = array('Casually','Matrix');
			echo "<SELECT name='SalaryScheme'>";
				for($i=0;$i < count($arrValue);$i++){
					if($arrValue[$i]==$_SESSION['SalaryScheme']){
						echo "<option value='" . $arrValue[$i] . "' selected>$arrText[$i]</option>";
					} else {
						echo "<option value='" . $arrValue[$i] . "'>$arrText[$i]</option>";
					}
				}		
			echo '</SELECT>';
		echo '</TD>';
		echo '<TD>' . _('Casually - input salary figure directly, Matrix - create Salary Matrix then assign') . '</TD>';
	echo '</TR>';

	// FixedMonthlyWorkDays
	echo '<TR>';
		echo '<TD>' . _('Fixed Monthly Work Days') . ':</TD>';
		echo '<TD>';
			$fixedMonthlyWorkDay = isset($_SESSION['FixedMonthlyWorkDays'])?$_SESSION['FixedMonthlyWorkDays']:0;
			echo "<input type='Text' Name='FixedMonthlyWorkDays' size=4 maxlength=3 value='" . $fixedMonthlyWorkDay . "'>";
		echo '</TD>';
		echo '<TD>If greather than zero, company will record Leave date to calculate Working Day in a month.</TD>';
	echo '</TR>';
		
	echo '<TR><TD colspan=3 class=tableheader><CENTER>' . _('Accounts Receivable/Payable Settings') . '</CENTER></TD></TR>';
		
	// TaxAuthorityReferenceName
	echo '<TR>';
		echo '<TD>' . _('Tax Authority Reference Name') . ':</TD>';
		echo '<TD>';
			echo "<input type='Text' Name='X_TaxAuthorityReferenceName' size=16 maxlength=25 value='" . $_SESSION['TaxAuthorityReferenceName'] . "'>";
		echo '</TD>';
		echo '<TD>' . _('This text will be displayed on Invoice if any.') . '</TD>';
	echo '</TR>';
	
echo '</TABLE>';

echo '<br/>';
echo "<input type=submit Name='Update'  style = 'width: 100px;' value='" . _('Update') . "'></CENTER></FORM>";

include_once('includes/xfooter.inc');
?>