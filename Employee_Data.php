<?php
include_once('includes/session.inc');
$type = '';

//General info or personal info
if(isset($_REQUEST['type'])){
    $type = $_REQUEST['type'];
}

$is_personal = (isset($_REQUEST['persopnal']) and ($_REQUEST['persopnal'] != '')) ? $_REQUEST['persopnal'] : false;
$is_general = (isset($_REQUEST['general']) and ($_REQUEST['general'] != '')) ? $_REQUEST['general'] : false;
$employeecard = (isset($_REQUEST['employeecard']) and ($_REQUEST['employeecard'] != '')) ? $_REQUEST['employeecard'] : 'false';
$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : '';
$updateFromDate = (isset($_REQUEST['UpdateFromDate']) and ($_REQUEST['UpdateFromDate'] != '')) ? $_REQUEST['UpdateFromDate'] : '';
$isFirstClick = (isset($_REQUEST['isFirstClick']) and $_REQUEST['isFirstClick'] !='undefined') ? $_REQUEST['isFirstClick'] : '';
$oldID = isset($_REQUEST['oldEmpID']) ? $_REQUEST['oldEmpID'] : '';
$translate = translate("'EMPLOYEE_ID','ARE_EXISTED','THE_SELECTED_USER_HAS_BEEN_UPDATED'",$_SESSION['language']);

if($updateFromDate == 'Yes'){

    $entrancecardid = (isset($_REQUEST['entrancecardid']) and ($_REQUEST['entrancecardid'] != '')) ? $_REQUEST['entrancecardid'] : '';
    $fromdate = (isset($_REQUEST['fromdate']) and ($_REQUEST['fromdate'] != '')) ? $_REQUEST['fromdate'] : '';

    $sql = "UPDATE tblentrancecards SET fromdate='$fromdate' WHERE entrancecardid = ".$entrancecardid;
    $result = DB_query($sql,$db);

    if(!$result){
        echo '{success: false, msg:'. $sql. '}';
    }else{
        echo "{success:true, msg: $sql}";
    }

}

elseif ($action == 'MoveUpdate'){

    $empCardId = (isset($_REQUEST['employeeCardID']) and ($_REQUEST['employeeCardID'] != '')) ? $_REQUEST['employeeCardID'] : 0;
    $userold = (isset($_REQUEST['userold']) and ($_REQUEST['userold'] != '')) ? $_REQUEST['userold'] : '';
    $usernew = (isset($_REQUEST['usernew']) and ($_REQUEST['usernew'] != '')) ? $_REQUEST['usernew'] : '';
    $date = date('Y-m-d');

    $sql_move = "UPDATE tblusers SET employeecardid=NULL WHERE userid='$userold'";
    DB_query($sql_move,$db);

    $sql = "INSERT INTO  tblentrancecards  (userid,employeecardid,fromdate) VALUES('$userold','$empCardId','$date') ";
    $result = DB_query($sql,$db);

    if($result)
        echo '{success:true,id:'.DB_Last_Insert_ID($db, 'tblentrancecards', '').'}';
    else
        echo '{success:false, msg: '. $sql. '}';

}elseif ($action == 'deleteCard'){

    $empCardId = (isset($_REQUEST['employeeCardID']) and ($_REQUEST['employeeCardID'] != '')) ? $_REQUEST['employeeCardID'] : 0;

    $sql = "DELETE FROM tblentrancecards  WHERE entrancecardid = ".$empCardId;
    $result = DB_query($sql,$db);

    if(!$result){
        echo '{success: false, msg:'. $sql. '}';
    }else{
        echo "{success:true, msg: $sql}";
    }

}elseif ($action == 'moveCard'){

    $empCardId = (isset($_REQUEST['employeeCardID']) and ($_REQUEST['employeeCardID'] != '')) ? $_REQUEST['employeeCardID'] : 0;
    $userid = (isset($_REQUEST['userid']) and ($_REQUEST['userid'] != '')) ? $_REQUEST['userid'] : '';
    $date = date('Y-m-d');

    $sql_move = "UPDATE tblusers SET employeecardid=NULL WHERE userid='".$userid."'";
    DB_query($sql_move,$db);

    $sql = "INSERT INTO  tblentrancecards  (userid,employeecardid,fromdate) VALUES('".$userid."','".$empCardId."','".$date."') ";
    $result = DB_query($sql,$db);

    if($result)
        echo '{success:true,id:'.DB_Last_Insert_ID($db, 'tblentrancecards', '').'}';
    else
        echo '{success:false, msg: '. $sql. '}';

}elseif ($employeecard == 'true'){

    $employeeID = isset($_REQUEST['EmployeeID'])?$_REQUEST['EmployeeID']:'';

    $data = "{success:true";

    $sql = 	" SELECT * FROM tblentrancecards WHERE userid='$employeeID'";
    $result = DB_query($sql,$db);
    $num_row =	DB_num_rows($result);

    $data .= ", 'rows': [";

    while($row = DB_fetch_array($result))
    {
        $data .= sprintf("{ 'id': %d, 'employeecardid': '%s', 'fromdate': '%s'},"
            , $row['entrancecardid'],
            $row['employeecardid'],
            $row['fromdate']);
    }

    if(Num($num_row) > 0){
        $data = substr($data, 0, strlen($data) -1);
    }
    $data .= ']';

    $data .= '}';
    echo $data;

}elseif($is_general == true){

    $selectedEmployeeID = isset($_REQUEST['SelectedEmployeeID'])?$_REQUEST['SelectedEmployeeID']:'';
    $addGeneral = (isset($_REQUEST['AddGeneral']) and ($_REQUEST['AddGeneral'] != '')) ? $_REQUEST['AddGeneral'] : false;
    $department = (isset($_REQUEST['Department']) and ($_REQUEST['Department'] != '')  and $_REQUEST['Department'] != 'undefined') ? $_REQUEST['Department'] : '';
    $employeeID = (isset($_REQUEST['EmployeeID']) and ($_REQUEST['EmployeeID'] != '')) ? $_REQUEST['EmployeeID'] : '';
    $FaxNumber = (isset($_REQUEST['FaxNumber']) and ($_REQUEST['FaxNumber'] != '')) ? $_REQUEST['FaxNumber'] : '';
    $fullName = (isset($_REQUEST['FullName']) and ($_REQUEST['FullName'] != '')) ? $_REQUEST['FullName'] : '';
    $mobilePhone = (isset($_REQUEST['MobilePhone']) and ($_REQUEST['MobilePhone'] != '')) ? $_REQUEST['MobilePhone'] : '';
    $nickName = (isset($_REQUEST['NickName']) and ($_REQUEST['NickName'] != '')) ? $_REQUEST['NickName'] : '';
    $notes = (isset($_REQUEST['Notes']) and ($_REQUEST['Notes'] != '')) ? $_REQUEST['Notes'] : '';
    $office = (isset($_REQUEST['Office']) and ($_REQUEST['Office'] != '') and $_REQUEST['Office'] != 'undefined') ? $_REQUEST['Office'] : 0;
    $officeEmail = (isset($_REQUEST['OfficeEmail']) and ($_REQUEST['OfficeEmail'] != '')) ? $_REQUEST['OfficeEmail'] : '';
    $officePhoneExtension = (isset($_REQUEST['OfficePhoneExtension']) and ($_REQUEST['OfficePhoneExtension'] != '')) ? $_REQUEST['OfficePhoneExtension'] : '';
    $extension = (isset($_REQUEST['Extension']) and ($_REQUEST['Extension'] != '')) ? $_REQUEST['Extension'] : '';
    $positionTitle = (isset($_REQUEST['PositionID']) and ($_REQUEST['PositionID'] != '') and $_REQUEST['PositionID'] != 'undefined') ? $_REQUEST['PositionID'] : '';
    $Settlement = (isset($_REQUEST['Settlement']) and ($_REQUEST['Settlement'] != '') and $_REQUEST['Settlement'] != 'undefined') ? $_REQUEST['Settlement'] : '';
    $sex = (isset($_REQUEST['Sex']) and ($_REQUEST['Sex'] != '')) ? $_REQUEST['Sex'] : '';
    $photopath = (isset($_REQUEST['photopath']) and ($_REQUEST['photopath'] != '')) ? $_REQUEST['photopath'] : '';
    $Division = (isset($_REQUEST['Division']) and ($_REQUEST['Division'] != '') and $_REQUEST['Division'] != 'undefined') ? $_REQUEST['Division'] : '';
    $stopDate = (isset($_REQUEST['stopdate']) and ($_REQUEST['stopdate'] != '') and $_REQUEST['stopdate'] != 'undefined') ? $_REQUEST['stopdate'] : '00-00-0000';
    $stopDate = substr($stopDate, 6, 4).'-'.substr($stopDate, 3, 2).'-'.substr($stopDate, 0, 2);
    $joinDate = (isset($_REQUEST['joindate']) and ($_REQUEST['joindate'] != '') and $_REQUEST['joindate'] != 'undefined') ? $_REQUEST['joindate'] : '00-00-0000';
    $joinDate = substr($joinDate, 6, 4).'-'.substr($joinDate, 3, 2).'-'.substr($joinDate, 0, 2);
    $permanentDate = (isset($_REQUEST['permanent_date']) and ($_REQUEST['permanent_date'] != '') and $_REQUEST['permanent_date'] != 'undefined') ? $_REQUEST['permanent_date'] : '00-00-0000';
    $permanentDate = substr($permanentDate, 6, 4).'-'.substr($permanentDate, 3, 2).'-'.substr($permanentDate, 0, 2);
    $seniorDate = (isset($_REQUEST['senior_date']) and ($_REQUEST['senior_date'] != '') and $_REQUEST['senior_date'] != 'undefined') ? $_REQUEST['senior_date'] : '00-00-0000';
    $seniorDate = substr($seniorDate, 6, 4).'-'.substr($seniorDate, 3, 2).'-'.substr($seniorDate, 0, 2);
    $isLunchAllow = isset($_POST['IsLunchAllow']) ? ($_POST['IsLunchAllow'] == 'on' ? 1: 0): 0;
    $isForeigner = isset($_POST['IsForeigner']) ? ($_POST['IsForeigner'] == 'on' ? 1: 0): 0;
    $isOffice = isset($_POST['IsOffice']) ? ($_POST['IsOffice'] == 'on' ? 1: 0): 0;
    //Add new employee

    if($addGeneral == 'true'){

        $fullName = trim($fullName);
        $tmpName = explode(" ", convert_vi_to_en($fullName));
        $shortName = $tmpName[count($tmpName)-1];

        for($i = 0; $i < count($tmpName)-1; $i++){
            $tmp = substr($tmpName[$i], 0, 1);
            $shortName .= $tmp;
        }

        $shortName = strtoupper($shortName);
        $shortDate = date('ymd', strtotime($joinDate));
        $employeeID = "$shortDate-$shortName";

        $sql = "SELECT userid FROM tblusers WHERE userid='$employeeID'";
        $result = DB_query($sql, $db);

        if(DB_num_rows($result) > 0){
            echo "{ success: false, msg: 'Mã NV $employeeID đã tồn tại'}";
            exit();
        }

        $field_name = array();
        $field_value = array();

        if($fullName != ''){
            $field_name[] = 'realname';
            $field_value[] = "'$fullName'";
        }
        if($nickName != ''){
            $field_name[] = 'nickname';
            $field_value[] = "'$nickName'";
        }
        if($employeeID != ''){
            $field_name[] = 'userid';
            $field_value[] = "'$employeeID'";
        }

        if ($Division != ''){
            $field_name[] = 'divisionid';
            $field_value[] = "'$Division'";
        }
        if($sex != ''){
            $field_name[] = 'sex';
            $field_value[] = "'$sex'";
        }
        if($department != ''){
            $field_name[] = 'departmentid';
            $field_value[] = "'$department'";

        }else{

            $field_name[] = 'departmentid';
            //Get first department name
            $sql_emp = "SELECT departmentid FROM `tbldepartments` WHERE sys=0 ORDER BY departmentname;";
            $result = DB_query($sql_emp,$db);

            if($result && $row = DB_fetch_array($result)){
                $field_value[] =$row['departmentid'];
            }else{
                $field_value[] = 1;
            }

        }
        if($office != ''){
            $field_name[] = 'officeid';
            $field_value[] = "'$office'";
        }
        if($officePhoneExtension != ''){
            $field_name[] = 'office_phone';
            $field_value[] = "'$officePhoneExtension'";
        }
        if($extension != ''){
            $field_name[] = 'extension';
            $field_value[] = "'$extension'";
        }
        if($mobilePhone != ''){
            $field_name[] = 'mobilephone';
            $field_value[] = "'$mobilePhone'";
        }
        if($officeEmail != ''){
            $field_name[] = 'companyemail';
            $field_value[] = "'$officeEmail'";
        }
        if($notes != ''){
            $field_name[] = 'notes';
            $field_value[] = "'$notes'";
        }
        if($joinDate != ''){
            $field_name[] = 'probationstart';
            $field_value[] = "'$joinDate'";
        }
        if($permanentDate != ''){
            $field_name[] = 'probationend';
            $field_value[] = "'$permanentDate'";
        }
        if($seniorDate != ''){
            $field_name[] = 'senior_date';
            $field_value[] = "'$seniorDate'";
        }else{
            $field_name[] = 'senior_date';
            $field_value[] = "'$permanentDate'";
        }

        $field_name[] = 'is_lunch_allow';
        $field_value[] = "'$isLunchAllow'";

        $field_name[] = 'is_foreigner';
        $field_value[] = "'$isForeigner'";

        $field_name[] = 'is_office';
        $field_value[] = "'$isOffice'";

        $sql_users = "INSERT INTO tblusers(".join(',', $field_name).") VALUES(".join(',', $field_value).")";
        $result = DB_query($sql_users,$db);

        $field_name = array();
        $field_value = array();

        if($employeeID != ''){
            $field_name[] = 'userid';
            $field_value[] = "'$employeeID'";
        }
        if($positionTitle != ''){
            $field_name[] = 'companypositionid';
            $field_value[] = "'$positionTitle'";
        }

        $sql_position = " INSERT INTO  tblemployeepositions(".join(',', $field_name).") VALUES(".join(',', $field_value).")";
        DB_query($sql_position,$db);

        //create annual
        if($joinDate != ''){

            $tmpDate = explode("-", $joinDate);
            $ofYear = $tmpDate[0];
            $ofMonth = $tmpDate[1];
            $startDay = $tmpDate[2];

            $annualRemain = 0;

            if(Num($startDay) == 1){
                $annualRemain = 1;
            }else if(Num($startDay) <= 3){
                $dayOfWeek = dayOfWeek(Num($startDay)-1, $ofMonth, $ofYear);
                if($dayOfWeek == 'Sun'){
                    $annualRemain = 1;
                }
            }

            $annualRemain = 0;

            $sqlAnnual = "INSERT INTO tblannualleaves (userid, ofyear, annual_remain, total_annual) ".
                "VALUES ('$employeeID','$ofYear','$annualRemain','$annualRemain')";
            $resultAnnual = DB_query($sqlAnnual, $db);

            writeAnnualLog($employeeID, $joinDate, 'Create Emp', 'Add New', 0, 0, $annualRemain, $annualRemain);

        }

        echo "{success: true, 'userid':'$employeeID', insert: true}";

    }
    //update exist employee
    else{
        //update tblusers
        $sql =	" UPDATE tblusers SET ";
        if($fullName != '')
            $sql .= " realname = '" . $fullName . "',";

        if($nickName != '')
            $sql .= " nickname = '" . $nickName ."',";

        if($employeeID != '')
            $sql .=	" userid = '" . $employeeID ."',";

        if($sex != '')
            $sql .=	" sex = '" . $sex ."',";

        if ($Division != ''){
            $sql .=	" divisionid = '" . $Division ."',";
        }
        if($department != '')
            $sql .=	' departmentid = "' . $department . '",';// Settlement chinh la Department

        if($office != '')
            $sql .=	" officeid = '" . $office ."',";

        if($officePhoneExtension != '')
            $sql .=	" office_phone = '" . $officePhoneExtension ."',";

        if($extension != '')
            $sql .=	" extension = '" . $extension ."',";

        if($mobilePhone != '')
            $sql .=	" mobilephone = '" . $mobilePhone ."',";

        if($officeEmail != '')
            $sql .=	" companyemail = '" . $officeEmail ."',";

        if($notes != '')
            $sql .=	" notes = '" . $notes ."',";

        if($photopath != '')
            $sql .=	" photopath = '" . $photopath ."',";

        $sql .= " is_lunch_allow='$isLunchAllow',"." is_foreigner='$isForeigner', is_office='$isOffice', ";
        $sql .= " terminatedate='$stopDate',probationstart='$joinDate',probationend='$permanentDate',senior_date='$seniorDate', ";
        $index = strrpos($sql, ',');
        $sql = substr($sql, 0, Num($index));
        $sql .= " WHERE userid = '$selectedEmployeeID'";
        $result = DB_query($sql,$db);

        //update tblemployeepositions for Position
        $sqlEmpPosID = "SELECT MAX(employeepositionid) employeepositionid FROM tblemployeepositions WHERE userid = '$selectedEmployeeID'";
        $resultEmpPosID = DB_query($sqlEmpPosID, $db);
        $rowEmpPosID = DB_fetch_array($resultEmpPosID);
        DB_free_result($resultEmpPosID);

        if(isset($rowEmpPosID['employeepositionid']) && $rowEmpPosID['employeepositionid'] !=''){
            $sql_position = " UPDATE tblemployeepositions SET " .
                " companypositionid = '" . $positionTitle .
                "' WHERE employeepositionid = ".$rowEmpPosID['employeepositionid'];
            DB_query($sql_position,$db);

        }else{

            $sql_position = " INSERT INTO tblemployeepositions (userid,companypositionid) " .
                " VALUES('$selectedEmployeeID', '" . $positionTitle ."')";
            DB_query($sql_position,$db);
        }

        //update annual
        if($stopDate != '0000-00-00') {

            $tmpEnd = explode("-", $permanentDate);
            $endYear = $tmpEnd[0];
            $endMonth = $tmpEnd[1];
            $endDay = $tmpEnd[2];

            $isOver1Year = true;

            if(Num($endDay) == 1){

                $endMonth = Num($endMonth) + 1;
                if(Num($endMonth) == 13){
                    $endYear = Num($endYear) + 1;
                    $endMonth = 1;
                }

                $testDate = (Num($endYear)+1)."-".$endMonth."-".$endDay;
            }else{
                $endMonth = Num($endMonth) + 2;
                if(Num($endMonth) == 13){
                    $endYear = Num($endYear) + 1;
                    $endMonth = 1;
                }else if(Num($endMonth) == 14){
                    $endYear = Num($endYear) + 1;
                    $endMonth = 2;
                }
                $testDate = (Num($endYear)+1)."-".$endMonth."-01";
            }

            $dateTMP = explode("-", $stopDate);
            $ofMonthAnnual = $dateTMP[1];
            $ofYearAnnual = $dateTMP[0];
            $ofDayAnnual = $dateTMP[2];

            if(Num(differenceDateTime($testDate, $stopDate)) >= 0){ //If over 12 months

                $actualBalance = 0;
                $annualDeduct = 12 - Num($ofMonthAnnual);

                if($ofDayAnnual < getLastDayOfMonth($ofMonthAnnual, $ofYearAnnual)){
                    $annualDeduct++;
                }

                $sqlCheckAnnual = "SELECT * FROM tblannualleaves " .
                    "WHERE ofyear='$ofYearAnnual' AND userid='$selectedEmployeeID'";
                $resultCheckAnnual = DB_query($sqlCheckAnnual, $db);
                $rowCheckAnnual = DB_fetch_array($resultCheckAnnual);

                if (DB_num_rows($resultCheckAnnual) != 0) {

                    $balance = $rowCheckAnnual['annual_remain'];
                    $actualBalance = Num($balance) - Num($annualDeduct);

                    $sqlAnnual = "UPDATE tblannualleaves SET terminatedate='$stopDate', actualbalance='$actualBalance'" .
                        "WHERE annualleaveid='" . $rowCheckAnnual['annualleaveid'] . "'";
                    $resultAnnual = DB_query($sqlAnnual, $db);

                    writeAnnualLog($selectedEmployeeID, $stopDate, 'Termination', 'Calc', 0, 0, 0, $actualBalance);

                }

            }else{

                /*$tmpMonth = $ofMonthAnnual - 1;
                $tmpYear = $ofYearAnnual;
                if($tmpMonth == 0){
                    $tmpMonth = 12;
                    $tmpYear -= 1;
                }

                $sqlCheckAnnual = "SELECT * FROM tbl_annual_by_month " .
                    "WHERE year='$tmpYear' AND month='$tmpMonth' AND user_id='$selectedEmployeeID'";
                $resultCheckAnnual = DB_query($sqlCheckAnnual, $db);
                $rowCheckAnnual = DB_fetch_array($resultCheckAnnual);

                $actualBalance = $rowCheckAnnual['end_annual'];*/

                $sqlCheckAnnual = "SELECT * FROM tblannualleaves " .
                    "WHERE ofyear='$ofYearAnnual' AND userid='$selectedEmployeeID'";
                $resultCheckAnnual = DB_query($sqlCheckAnnual, $db);

                if (DB_num_rows($resultCheckAnnual) != 0) {

                    $rowCheckAnnual = DB_fetch_array($resultCheckAnnual);
                    $actualBalance = $rowCheckAnnual['annual_remain'];

                    $sqlAnnual = "UPDATE tblannualleaves SET terminatedate='$stopDate', actualbalance='$actualBalance'" .
                        "WHERE annualleaveid='" . $rowCheckAnnual['annualleaveid'] . "'";
                    $resultAnnual = DB_query($sqlAnnual, $db);

                    writeAnnualLog($selectedEmployeeID, $stopDate, 'Termination', 'Calc', 0, 0, 0, $actualBalance);

                }

            }

            //Status
            $sqlStatus = "SELECT * FROM tbluserstatushistory WHERE userid='$selectedEmployeeID' AND ondate='$stopDate'";
            $resultStatus = DB_query($sqlStatus, $db);

            if(DB_num_rows($resultStatus) == 0){
                $sqlStatus = "INSERT INTO tbluserstatushistory(userid, ondate, userstatusid) VALUES('$selectedEmployeeID', '$stopDate', $TERMINATE_STATUS_ID)";
            }else{
                $sqlStatus = "UPDATE  tbluserstatushistory SET userstatusid=$TERMINATE_STATUS_ID WHERE userid='$selectedEmployeeID' AND ondate='$stopDate'";
            }
            DB_query($sqlStatus, $db);

        }

        echo "{ success: true, msg: ".json_encode($sql).", sql: ".json_encode($sql_position).", isFirstClick: '$isFirstClick'}";
        exit();

    }

}else if($is_personal){

    $selectedEmployeeID = isset($_POST['EmployeeID'])?$_POST['EmployeeID']:'';
    $empCardId = isset($_POST['CurrentEmployCardID']) ? $_POST['CurrentEmployCardID'] : '';
    $birthPlace = isset($_POST['BirthPlace'])?$_POST['BirthPlace']:'';
    $religion = isset($_POST['Religion'])?$_POST['Religion']:'';
    $countryID = isset($_POST['selected_country_id'])?$_POST['selected_country_id']:'';
    $homePhone = isset($_POST['HomePhone'])?$_POST['HomePhone']:'';
    $privateEmail = isset($_POST['PrivateEmail'])?$_POST['PrivateEmail']:'';
    $permanentAddress = isset($_POST['HomeAddress'])? addslashes($_POST['HomeAddress']):'';
    $tempAddress = isset($_POST['TempAddress'])? addslashes($_POST['TempAddress']):'';
    $bankAccountNumber = isset($_POST['BankAccountNumber'])?$_POST['BankAccountNumber']:'0';
    $married = isset($_POST['Married'])? ($_POST['Married'] == 'on' ? 1: 0): 0;
    $is_have_baby = isset($_POST['is_have_baby'])? ($_POST['is_have_baby'] == 'on' ? 1: 0): 0;

    $taxCode = isset($_POST['taxCode'])?$_POST['taxCode']:'';
    $accCode = isset($_POST['accCode'])?$_POST['accCode']:'';
    $idCardNo = isset($_POST['IDCardNo'])?$_POST['IDCardNo']:'';

    $issueDateCard = isset($_POST['IssueDateCard']) && $_POST['IssueDateCard'] != '' ? ConvertUserDateToSQLDate($_POST['IssueDateCard']) : '0000-00-00';
    $birthDay = isset($_POST['Birthday']) && $_POST['Birthday'] != '' ? ConvertUserDateToSQLDate($_POST['Birthday']) : '0000-00-00';
    $issueDatePassport = isset($_POST['IssueDatePassport']) && $_POST['IssueDatePassport'] != '' ? ConvertUserDateToSQLDate($_POST['IssueDatePassport']) : '0000-00-00';
    $expriedDatePassport = isset($_POST['ExpriedDatePassport']) && $_POST['ExpriedDatePassport'] != '' ? ConvertUserDateToSQLDate($_POST['ExpriedDatePassport']) : '0000-00-00';

    $issuePlaceCard = isset($_POST['IssuePlaceCard'])?$_POST['IssuePlaceCard']:'';
    $passportNo = isset($_POST['PassportNo'])?$_POST['PassportNo']:'';
    $issuePlacePassport = isset($_POST['IssuePlacePassport'])?$_POST['IssuePlacePassport']:'';

    $sql =	" UPDATE tblusers SET birthdate = '".$birthDay. "'" ;

    if($birthPlace != '')
        $sql .= " ,birthplace = '" . $birthPlace."'";

    if($religion != '')
        $sql .= " ,religion = '" . $religion."'";

    if($countryID != '')
        $sql .= " ,countryid = '" . $countryID."'";

    if($homePhone != '')
        $sql .= " ,homephone = '" . $homePhone."'";

    if($privateEmail != '')
        $sql .= " ,privateemail = '" . $privateEmail."'";

    if($permanentAddress != '')
        $sql .= " ,homeaddress = '" . $permanentAddress."'";

    if($tempAddress != '')
        $sql .= " ,tempaddress = '" . $tempAddress."'";

    if($bankAccountNumber != '')
        $sql .= " ,bankaccountnumber = '".$bankAccountNumber."'";

    if($empCardId)
        $sql .= " ,employeecardid='" . $empCardId."'";

    if($idCardNo != '')
        $sql .= ",idnumber = '" . $idCardNo."'";

    if($issueDateCard != '')
        $sql .= ",idissuedate = '" . $issueDateCard."'";

    if($issuePlaceCard != '')
        $sql .= ",idissueplace = '" . $issuePlaceCard."'";

    if($passportNo != '')
        $sql .= ",passportno = '" . $passportNo."'";

    if($issueDatePassport != '')
        $sql .= ",passportissuedate = '" . $issueDatePassport."'";

    if($expriedDatePassport != '')
        $sql .= ",passportexprieddate = '" . $expriedDatePassport."'";

    if($issuePlacePassport != '')
        $sql .= ",passportissueplace = '" . $issuePlacePassport."'";

    if($taxCode != '')
        $sql .= ",taxcode = '" .$taxCode."'";

    if($accCode != '')
        $sql .= ",acc_code = '" .$accCode."'";

    $sql .= " ,married = " . $married;
    $sql .= " ,is_have_baby = " . $is_have_baby;

    $sql .= "  WHERE userid= '$selectedEmployeeID' ";

    $result = DB_query($sql,$db);
    echo "{ success: true, msg:".json_encode($sql)."}";
    exit();

}
?>