<?php
include_once ('includes/session.inc');
set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
require_once 'PHPExcel.php';
require_once 'PHPExcel/RichText.php';
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';

$userId = $_REQUEST['user_id'];
$fromDate = $_REQUEST['from_date'];
$toDate = $_REQUEST['to_date'];
$dateType = $_REQUEST['date_type'];
$dateField = Num($dateType) == 1 ? 'probationstart' : 'permanent_date';

$condition = '';

if($fromDate != ''){
    $condition = " AND $dateField>='$fromDate'";
}

if($toDate != ''){
    $condition = " AND $dateField<='$toDate'";
}

if($userId != ''){
    $condition = " AND userid='$userId'";
}

$fieldName = $_REQUEST['FieldName'];
$fieldNameArr = explode(',',$fieldName);

$fieldNameTmp = explode('contractno',$fieldName);

if (isset($fieldNameTmp[1]))
	$fieldName = $fieldNameTmp[0].'lbc.contractno'.$fieldNameTmp[1];
	
else 
	$fieldName = $fieldNameTmp[0];

$join = "";

$orderBy = "";

if (in_array('departmentname',$fieldNameArr)){
	$join .= " LEFT JOIN tbldepartments dpm ON us.departmentid=dpm.departmentid ";
	$orderBy .= "departmentname,";
}

if (in_array('division',$fieldNameArr)){
	$join .= " LEFT JOIN tbldivisions divi ON us.divisionid=divi.divisionid ";
}

if (in_array('companyposition',$fieldNameArr)){
	$join .= " LEFT JOIN tblemployeepositions epp ON us.userid=epp.userid LEFT JOIN tblcompanypositions cpp ON epp.companypositionid = cpp.companypositionid ";
}

if (in_array('country',$fieldNameArr)){
	$join .= " LEFT JOIN tblcountries ct ON us.countryid=ct.countryid ";
}

if (in_array('userstatus',$fieldNameArr)){
	$join .= " LEFT JOIN tbluserstatus ust ON us.userstatusid=ust.userstatusid ";
}

if (in_array('officename',$fieldNameArr)){
	$join .= " LEFT JOIN tbloffices of ON us.officeid=of.officeid ";
}

if (in_array('contractno',$fieldNameArr)){
	$join .= " LEFT JOIN (SELECT * FROM `tbllabourcontracts` group by tbllabourcontracts.userid) lbc ON lbc.userid=us.userid ";
}

$not_work = isset($_REQUEST['not_work'])  ? $_REQUEST['not_work']: 0;
$where = "";
if(Num($not_work) == 1){
    $where = " WHERE us.userstatusid=". $TERMINATE_STATUS_ID;
}else{
	$where = " WHERE (terminatedate='0000-00-00' OR terminatedate>'".date('Y-m-d')."')";
}

$where .= " AND sys=0 ";

$sql =  " SELECT $fieldName, cast(us.userid as SIGNED ) id" .
		" FROM tblusers us " . $join .
		$where . $condition .
		" ORDER BY ".$orderBy." id ";

$result = DB_query($sql, $db);
$num_row = DB_num_rows($result);

$hashTrFa = array(1 => 'Male', 0 => 'Female',-1 => 'Male',);
$hashYesNo = array(1 => 'YES', 0 => 'NO');
$hashColumn = array( 1 => 'A',
					 2 => 'B',
					 3 => 'C',
					 4 => 'D',
					 5 => 'E',
					 6 => 'F',
					 7 => 'G',
					 8 => 'H',
					 9 => 'I',
					 10 => 'J',
					 11 => 'K',
					 12 => 'L',
					 13 => 'M',
					 14 => 'N',
					 15 => 'O',
					 16 => 'P',
					 17 => 'Q',
					 18 => 'R',
					 19 => 'S',
					 20 => 'T',
					 21 => 'U',
					 22 => 'V',
					 23 => 'W',
					 24 => 'X',
					 25 => 'Y',
					 26 => 'Z',
					 27 => 'AA',
					 28 => 'AB',
					 29 => 'AC',
					 30 => 'AD',
					 31 => 'AE',
					 32 => 'AF',
					 33 => 'AG',
					 34 => 'AH',
					 35 => 'AI',
					 36 => 'AJ',
					 37 => 'AK',
					 38 => 'AL',
					 39 => 'AM',
					 40 => 'AN',
					 41 => 'AO');


$border_thin = array (
	'style' => PHPExcel_Style_Border :: BORDER_THIN,
);
$border_right = array (
	'borders' => array (
		'right' => $border_thin
	)
);
$border_left = array (
	'borders' => array (
		'left' => $border_thin
	)
);
$border_bottom = array (
	'borders' => array (
		'bottom' => $border_thin
	)
);
$beginRow = 1;

// Create new PHPExcel object
$objPHPExcel = new PHPExcel();

$objPHPExcel->getProperties()->setCreator("Maarten Balliauw");
$objPHPExcel->getProperties()->setLastModifiedBy("Maarten Balliauw");
$objPHPExcel->getProperties()->setTitle("Office 2007 XLSX Test Document");
$objPHPExcel->getProperties()->setSubject("Office 2007 XLSX Test Document");
$objPHPExcel->getProperties()->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.");
$objPHPExcel->getProperties()->setKeywords("office 2007 openxml php");
$objPHPExcel->getProperties()->setCategory("Test result file");

$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setName('Times New Roman');
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getBorders()->getLeft()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getAlignment()->setVertical(PHPExcel_Style_Alignment :: VERTICAL_CENTER);

$col = 1;
foreach($fieldNameArr as $key => $value ){
	
	if ( $value == 'us.userid'){
    	$value = 'Emp. ID';
    	$fieldNameArr[$key]= 'userid';
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(15);
	}else if ( $value == 'division'){
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(20);
		$value = 'Bộ phận';
	}else if ( $value == 'departmentname'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(20);
    	$value = 'Department';
    }else if ( $value == 'realname'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(30);
    	$value = 'Full Name';
    }else if ( $value == 'nickname'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(15);
    	$value = 'Call Name';
    }else if ( $value == 'companyposition'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(25);
    	$value = 'Position';
    }else if ( $value == 'photopath'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(10);
    	$value = 'Photo';
    }else if ( $value == 'sex'){    	
    	$value = 'Sex';
    }else if ( $value == 'homeaddress'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(45);
    	$value = 'Permanent Address';
    }else if ( $value == 'tempaddress'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(40);
    	$value = 'Temp Address';
    }else if ( $value == 'idnumber'){    	    	     
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(15);
		$value = 'ID Number';
	}else if ( $value == 'idissuedate'){   
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(15);
		$value = 'ID Issue Date';
	}else if ( $value == 'idissueplace'){   
		$value = 'ID Issue Place'; 
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(20);
    }else if ( $value == 'employeecardid'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(20);
    	$value = 'Card ID';
    }else if ( $value == 'married')
    	$value = 'Marital';
    else if ( $value == 'birthdate'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(12);
    	$value = 'BirthDay';
    }else if ( $value == 'birthplace'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(15);
    	$value = 'BirthPlace';
    }else if ( $value == 'country'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(15);
    	$value = 'Country';
    }else if ( $value == 'userstatus'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(18);
    	$value = 'Emp. Status';
    }else if ( $value == 'officename') {
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(20);
		$value = 'Văn phòng';
	}else if ( $value == 'bankaccountnumber'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(18);
    	$value = 'TK ngân hàng';
    } else if ( $value == 'probationstart'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(15);
    	$value = 'Ngày vào làm';
    }else if ( $value == 'probationend'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(15);
    	$value = 'Ngày KT thử việc';
    }else if ( $value == 'workingterm'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(17);
    	$value = 'Loại hợp đồng';
    }else if ( $value == 'contractno'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(15);
    	$value = 'Contract No';
    }else if ( $value == 'contractstartday'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(17);
    	$value = 'Contract Start';
    }else if ( $value == 'contractendday'){
    	$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(17);
    	$value = 'Contract End';
    }else if ( $value == 'is_office'){
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(17);
		$value = 'Khối văn phòng';
	}else if ( $value == 'is_lunch_allow'){
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(17);
		$value = 'Tiền cơm trưa';
	}else if ( $value == 'office_phone'){
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(17);
		$value = 'ĐT văn phòng';
	}else if ( $value == 'extension'){
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(17);
		$value = 'Extension';
	}else if ( $value == 'mobilephone'){
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(17);
		$value = 'ĐT di động';
	}else if ( $value == 'companyemail'){
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(17);
		$value = 'Email văn phòng';
	}else if ( $value == 'taxcode'){
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(17);
		$value = 'Mã số thuế';
	}else if ( $value == 'acc_code'){
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(12);
		$value = 'Mã TKKT';
	}else if ( $value == 'insurancenumber'){
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(14);
		$value = 'Số BHXH';
	}else if ( $value == 'healthcareinsurancenumber'){
		$objPHPExcel->getActiveSheet()->getColumnDimension($hashColumn[$col])->setWidth(14);
		$value = 'Số BHYT';
	}
 
	$objPHPExcel->getActiveSheet()->setCellValue($hashColumn[$col].$beginRow, $value);
	$col ++;
	
}
$col --;
$objPHPExcel->getActiveSheet()->duplicateStyle($objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow), "B$beginRow:$hashColumn[$col]$beginRow");

$beginRow ++;

while ($row = DB_fetch_array($result)) {	
	
	$col = 1;
	foreach($fieldNameArr as $key => $value ){
		if ($value == 'idnumber'){
			$objPHPExcel->getActiveSheet()->getCell("$hashColumn[$col]$beginRow")->setValueExplicit($row[$value], PHPExcel_Cell_DataType::TYPE_STRING);			
			$col++;
		}elseif ($value == 'idissuedate'){
			if(isset($row[$value]) && $row[$value] !=''){	
				$dateArr = preg_split('/[-\.\/ ]/',$row[$value]);				
				if (strlen($dateArr[0]) == 4){
					$day = $dateArr[2];	
					$month = $dateArr[1];
					$year = $dateArr[0];
				}else{
					$day = $dateArr[0];	
					$month = $dateArr[1];
					$year = $dateArr[2];
				}
			}else{
				$day = 0;	
				$month = 0;
				$year = 0;
			}
			$objPHPExcel->getActiveSheet()->getStyle("$hashColumn[$col]$beginRow")->getNumberFormat()->setFormatCode('dd/mm/yyyy');
			$objPHPExcel->getActiveSheet()->setCellValue("$hashColumn[$col]$beginRow", PHPExcel_Shared_Date::PHPtoExcel(CompatGmmktime(0,0,0,$month,$day,$year)));
			$col++;
			unset($date);
			unset($month);
			unset($year);
		}elseif ($value == 'idissueplace'){				
			$objPHPExcel->getActiveSheet()->setCellValue("$hashColumn[$col]$beginRow", $row[$value]);
			$col++;			
		}elseif ($value == 'sex'){
			$objPHPExcel->getActiveSheet()->setCellValue("$hashColumn[$col]$beginRow", $hashTrFa[$row[$value]]);
			$col++;
		}elseif ($value == 'is_office' || $value == 'is_lunch_allow'){
			$objPHPExcel->getActiveSheet()->setCellValue("$hashColumn[$col]$beginRow", $hashYesNo[$row[$value]]);
			$col++;
		}elseif ($value == 'userstatus'){

			$sqlStatus = "SELECT userstatus FROM tbluserstatushistory ush ".
				"LEFT JOIN tbluserstatus us ON us.userstatusid=ush.userstatusid ".
				"WHERE ush.userid='".$row['userid']."' AND ush.ondate<='".date('Y-m-d')."' ORDER BY ondate DESC LIMIT 0,1";
			$resultStatus = DB_query($sqlStatus, $db);
			$rowStatus = DB_fetch_array($resultStatus);

			$objPHPExcel->getActiveSheet()->setCellValue("$hashColumn[$col]$beginRow", $rowStatus['userstatus']);
			$col++;
		}elseif ($value == 'bankaccountnumber' || $value == 'employeecardid' || $value == 'userid'){
			$objPHPExcel->getActiveSheet()->getCell("$hashColumn[$col]$beginRow")->setValueExplicit($row[$value], PHPExcel_Cell_DataType::TYPE_STRING);
			$col++;
		}elseif ($value == 'birthdate' || $value == 'probationstart' || $value == 'probationend' || $value == 'contractstartday' || $value == 'contractendday'){
			if ($row[$value] =='' || $row[$value] == null || $row[$value] == '0000-00-00'){
				$objPHPExcel->getActiveSheet()->setCellValue("$hashColumn[$col]$beginRow", '');
			}else{
				$date = $row[$value];
				$dateArr = preg_split('/[-\.\/ ]/',$date);
				$day = $dateArr[2];
				$month = $dateArr[1];
				$year = $dateArr[0];
				$objPHPExcel->getActiveSheet()->getStyle("$hashColumn[$col]$beginRow")->getNumberFormat()->setFormatCode('dd/mm/yyyy');
				$objPHPExcel->getActiveSheet()->setCellValue("$hashColumn[$col]$beginRow", PHPExcel_Shared_Date::PHPtoExcel(CompatGmmktime(0,0,0,$month,$day,$year)));
				unset($date);
				unset($month);
				unset($year);
			}								
			$col++;

		}else if ( $value == 'insurancenumber' || $value == 'healthcareinsurancenumber'){

			$sqlIns = "SELECT * FROM tbluserinsurances WHERE userid='".$row['userid']."' ORDER BY sidate DESC LIMIT 0,1";
			$resultIns = DB_query($sqlIns, $db);
			$rowIns = DB_fetch_array($resultIns);

			if($value == 'insurancenumber'){
				$objPHPExcel->getActiveSheet()->getCell("$hashColumn[$col]$beginRow")->setValueExplicit($rowIns['insurancenumber'], PHPExcel_Cell_DataType::TYPE_STRING);
			}else{
				$objPHPExcel->getActiveSheet()->getCell("$hashColumn[$col]$beginRow")->setValueExplicit($rowIns['healthcareinsurancenumber'], PHPExcel_Cell_DataType::TYPE_STRING);
			}

			$col++;

		}else{
			$objPHPExcel->getActiveSheet()->setCellValue("$hashColumn[$col]$beginRow", $row[$value]);
			$col++;
		}

	}
	
	$beginRow ++;
}	
$col --;
$objPHPExcel->getActiveSheet()->duplicateStyleArray($border_right, "A1:$hashColumn[$col]1");
$objPHPExcel->getActiveSheet()->getStyle("A2:$hashColumn[$col]".($beginRow-1))->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$objPHPExcel->getActiveSheet()->getStyle("A1:$hashColumn[$col]1")->getFont()->setSize(14);
$objPHPExcel->getActiveSheet()->getStyle("A1:$hashColumn[$col]1")->getAlignment()->setWrapText(true);
$objPHPExcel->getActiveSheet()->getStyle("A1:$hashColumn[$col]1")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB("ffff33");

$objPHPExcel->getActiveSheet()->setTitle('Employee Info');
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("EmployeeInfo.xls");
?>