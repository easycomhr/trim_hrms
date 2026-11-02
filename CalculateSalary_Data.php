<?php
include_once('includes/session.inc');

$store = isset($_REQUEST['store']) ? $_REQUEST['store'] : '';
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
$translate = translate("'DOES_NOT_EXIST_AT_USER'",$_SESSION['language']);

if ($store == 'YES'){

    $data = "{success:true";

    $sql = 	" SELECT * FROM tbldepartments";
    $result = DB_query($sql,$db);
    $num_row =	DB_num_rows($result);

    $data .= ", 'rows': [";

    while($row = DB_fetch_array($result)){
        $data .= sprintf('{ "departmentid": "%d", "departmentname": "%s" },'
            , $row['departmentid'],
            $row['departmentname']);
    }

    if(Num($num_row) > 0){
        $data = substr($data, 0, strlen($data) -1);
    }

    $data .= ']';
    $data .= '}';
    echo $data;
    exit();

}elseif ($action == 'update'){

    $approveBy = isset($_REQUEST['ApproveBy']) ? $_REQUEST['ApproveBy'] : '';
    $salPeriod = isset($_REQUEST['salPeriod']) ? $_REQUEST['salPeriod'] : '';
    $employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
    $department = isset($_REQUEST['department']) ? $_REQUEST['department'] : '';

    $sql = "SELECT standardworkingday, fromdate, todate, is_month13, is_lock, MONTH(todate) AS month, YEAR(todate) AS year FROM tblsalaryperiods WHERE salaryperiodid=$salPeriod";
    $result = DB_query($sql,$db);
    $row = DB_fetch_array($result);
    DB_free_result($result);

    $isMonth13 = $row['is_month13'];
    $isLock = Num($row['is_lock']) == 1 ? true : false;
    $ofMonth = $row['month'];
    $ofMonthStr = str_pad($ofMonth, 2, 0, STR_PAD_LEFT);
    $ofYear = $row['year'];
    $lastDay = getLastDayOfMonth($ofMonth, $ofYear);
    $fromDate = $row['fromdate'];
    $toDate = $row['todate'];
    //$standardWorkingDay = $row['standardworkingday'];
    $standardWorkingDay = 25;
    $dateCalcPIT = "$ofYear-$ofMonthStr-15";

    if($isLock){
        echo "{success:false, status:1}";
        exit;
    }

    //region Get parameters config
    $sqlParam = "SELECT DISTINCT confname FROM tblparameters WHERE applieddate<='$toDate'";
    $resultParam = DB_query($sqlParam,$db);
    $param = array();

    while($rowParam = DB_fetch_array($resultParam)){

        $sqlPA = "SELECT * FROM tblparameters WHERE confname='".$rowParam['confname']."' AND applieddate<='$toDate' ORDER BY applieddate DESC LIMIT 0,1";
        $resultPA = DB_query($sqlPA,$db);
        $rowPA = DB_fetch_array($resultPA);
        $param[$rowPA['confname']] = $rowPA['confvalue'];

    }

    $insuranceMax = $param['Max of SI'];
    $maxInsuranceJ = $param['Max of UI'];

    $PITDeductDependent = $param['PIT'];
    $PITDeduction = $param['TaxDeduction'];

    $socialInsurance = $param['EE_SIns'];
    $healthInsurance = $param['EE_HIns'];
    $empInsurance = $param['EE_JIns'];

    $socialInsuranceComp = $param['ER_SIns'];
    $healthInsuranceComp = $param['ER_HIns'];
    $empInsuranceComp = $param['ER_JIns'];

    $baseUnionFee = $param['Union'];

    $mealAmount = $param['MEAL_OT'];

    $maxLeaveHourPerYear = $param['Max_Leave_Hour_Per_Year'];
    //endregion

    if($isMonth13){

        include_once('CalculateSalary13thMonth.php');

    }else{

        //Get holiday
        $sqlHoliday = "SELECT * FROM tblholidays WHERE holidaydate BETWEEN '$fromDate' AND '$toDate'";
        $resultHoliday = DB_query($sqlHoliday, $db);
        $arrHoliday = array();

        while ($rowHoliday = DB_fetch_array($resultHoliday)){
            $arrHoliday[] = $rowHoliday['holidaydate'];
        }
        //End get holiday

        $arrOTRate = array();
        $sqlOTType = "SELECT * FROM tblovertime";
        $resultOTType = DB_query($sqlOTType,$db);

        while($record = DB_fetch_assoc($resultOTType)){
            $arrOTRate[$record['overtimeid']] = Num($record['otvalueinpercent'])/100;
        }

        //Get Allowance
        $sqlAllowance = "SELECT * FROM tblallowancetypes ORDER BY allowancename";
        $resultAllowance = DB_query($sqlAllowance, $db);
        $arrAllowanceID = array();

        while($rowAllowance = DB_fetch_array($resultAllowance)){
            $arrAllowanceID[] = $rowAllowance['allowancetypeid'];
        }
        //End get allowance

        $where = '';

        if ( $approveBy == 'EmployeeID'){

            $where = " AND us.userid='$employeeID'";

        }elseif( $approveBy == 'Department'){

            $where = " AND us.departmentid='$department'";

        }

        $sql =  "SELECT us.*, fts.*, posname.companypositionid, adv.advance FROM tblusers us ".

            "LEFT JOIN ( SELECT ep.userid, ep.companypositionid, cp.companyposition ".
            "FROM tblemployeepositions ep, tblcompanypositions cp ".
            "WHERE ep.companypositionid=cp.companypositionid) posname ".
            "ON us.userid = posname.userid ".

            "LEFT JOIN tblfinaltimesheet fts ON fts.userid=us.userid AND fts.ofmonth='$ofMonth' AND fts.ofyear='$ofYear' ".
            "LEFT JOIN tbladvance adv ON adv.user_id=us.userid AND adv.ofmonth='$ofMonth' AND adv.ofyear='$ofYear' ".

            "WHERE us.sys=0 AND is_foreigner=0 AND (us.terminatedate='0000-00-00' OR us.terminatedate>='$fromDate') AND us.probationstart<='$toDate' $where ";

        $result = DB_query($sql, $db);

        while($row = DB_fetch_array($result)){

            $userID = $row['userid'];
            $userName = $row['realname'];
            $accCode = $row['acc_code'];
            $sex = $row['sex'];
            $departmentId = $row['departmentid'];
            $positionId = $row['companypositionid'];
            $officeId = $row['officeid'];
            $probationDate = $row['probationstart'];
            $permanentDate = $row['probationend'];
            $isOffice = $row['is_office'];
            $terminateDate = $row['terminatedate'];
            $arrTerminate = explode("-", $terminateDate);
            $isTerminate = $row['is_terminate'];
            $isCleaner = $positionId == $CLEANER_POS_ID ? true : false;

            $isPIT10 = 0;
            $isIns = 0;

            //GET STATUS
            $tmpDate = Date_Add_In_YMDFormat($toDate, 1);
            $sqlStatus = "SELECT * FROM tbluserstatushistory ".
                "WHERE userid='$userID' AND ondate<='$toDate' ".
                "ORDER BY ondate DESC LIMIT 0,2";

            $resultStatus = DB_query($sqlStatus,$db);
            $numStatus = DB_num_rows($resultStatus);
            $recordStatus = DB_fetch_array($resultStatus);

            $statusId = isset($recordStatus['userstatusid']) ? $recordStatus['userstatusid'] : 0;
            $statusFromDate = isset($recordStatus['ondate']) ? $recordStatus['ondate'] : 0;

            if(Num($numStatus) > 1){

                $recordStatusOld = DB_fetch_array($resultStatus);
                $statusIdOld = isset($recordStatusOld['userstatusid']) ? $recordStatusOld['userstatusid'] : 0;
                $statusDateOld = isset($recordStatusOld['ondate']) ? $recordStatusOld['ondate'] : 0;

            }else{

                $statusIdOld = 0;
                $statusDateOld = '';

            }

            if(Num(differenceDateTime($toDate, $permanentDate)) >= 0){

                $isPIT10 = 1;

            }else if(Num(differenceDateTime($toDate, $permanentDate)) < 0 && Num(differenceDateTime($fromDate, $permanentDate)) >= 0){

                if(Num(differenceDateTime($permanentDate, "$ofYear-$ofMonth-15")) > 0){
                    $isIns = 1;
                }else{
                    if(Num(differenceDateTime($probationDate, $permanentDate)) > 0){
                        $isPIT10 = 1;
                    }
                }

            }else if(in_array($statusId, $ARR_TERMINATE_STATUS_ID) || in_array($statusId, $ARR_LONG_LEAVE_STATUS_ID)){

                if(Num(differenceDateTime($statusFromDate, "$ofYear-$ofMonth-15")) < 0){
                    $isIns = 1;
                }

            }else if(in_array($statusId, $ARR_NORMAL_WORKING_STATUS_ID) && in_array($statusIdOld, $ARR_LONG_LEAVE_STATUS_ID)){

                if(Num(differenceDateTime($statusFromDate, "$ofYear-$ofMonth-15")) >= 0){
                    $isIns = 1;
                }

            }else{

                $isIns = 1;

            }

            if($isTerminate){

                if(Num(differenceDateTime($permanentDate, $terminateDate)) >= 0){
                    if(Num(differenceDateTime("$ofYear-$ofMonth-15", $terminateDate)) >= 0 && Num(differenceDateTime($permanentDate, "$ofYear-$ofMonth-15")) > 0) {
                        $isIns = 1;
                        $isPIT10 = 0;
                    }else{
                        $isIns = 0;
                        $isPIT10 = 0;
                    }
                }else{

                    $isIns = 0;
                    $isPIT10 = 1;

                }

            }

            $advance = $row['advance'];

            $yellowCard = $row['yellow_card'];
            $perfectPoint = $row['perfect_point'];

            $ot150Hour = $row['ot150hour'];
            $ot150Amount = 0;
            $ot200Hour = $row['ot200hour'];
            $ot200Amount = 0;
            $ot300Hour = $row['ot300hour'];
            $ot300Amount = 0;

            $ot150AmountUntax = 0;
            $ot200AmountUntax = 0;
            $ot300AmountUntax = 0;
            $totalOTUntax = 0;

            $ot150Hour_old = $row['ot150hour_old'];
            $ot150Amount_Old = 0;
            $ot200Hour_old = $row['ot200hour_old'];
            $ot200Amount_Old = 0;
            $ot300Hour_old = $row['ot300hour_old'];
            $ot300Amount_Old = 0;

            $paidLeave = $row['paidleave'];
            $paidLeave_Old = $row['paidleave_old'];

            $paidLeave70 = $row['paidleave70'];
            $paidLeave_Old70 = $row['paidleaveold_70'];

            $paidLeave50 = $row['paidleave_50'];
            $paidLeave_Old50 = $row['paidleaveold_50'];

            $unpaidLeave = $row['unpaidleave'];

            $unpaidLeave_Old = $row['unpaidleave_old'];
            $baseUnpaidLeave = $row['base_unpaid_leave'];

            if($unpaidLeave > $standardWorkingDay * 8){
                $unpaidLeave = $standardWorkingDay * 8;
            }

            $late = $row['latehour'];
            $late_Old = $row['latehour_old'];

            $early = $row['earlyhour'];
            $early_Old = $row['earlyhour_old'];

            $lateEarly = Num($early) + Num($late);

            $totalUnpaid = Num($unpaidLeave) + Num($lateEarly);

            $mealDays = $row['meal_days'];
            $totalMeal = Num($mealDays) * Num($mealAmount);

            $eeHIns = 0;
            $eeSIns = 0;
            $eeJIns = 0;

            $erHIns = 0;
            $erSIns = 0;
            $erJIns = 0;

            $allowanceTax = 0;
            $allowanceUnTax = 0;

            $allowanceToCalcIns = 0;
            $allowanceToCalcOT = 0;

            $additionTax = 0;
            $additionUnTax = 0;

            $deductionTax = 0;
            $deductionUnTax = 0;

            $annualLeavePay = 0;

            $workDays = $row['workdays'];
            $workDaysOld = $row['workdays_old'];

            //DEPENDANT
            $sqlDependent = "SELECT COUNT(*) total FROM tblfamilyinfo ".
                "WHERE userid='$userID' AND tax=1 AND taxcodeeffectivedate<='$ofYear-$ofMonth-15'";
            $resultDependent = DB_query($sqlDependent, $db);
            $rowDependent = DB_fetch_array($resultDependent);

            $numberOfDependent = isset($rowDependent['total']) ? $rowDependent['total'] : 0;
            //END DEPENDANT

            $arrAllowanceTax = array();
            $arrAllowanceUnTax = array();
            $arrAllowanceOT = array();

            //Get Allowance Array
            foreach ($arrAllowanceID as $allowanceID){

                $sqlGetAllowance =  " SELECT ba.*, at.is_tax, at.is_ins FROM `tblbasicallowances` ba ".
                    "LEFT JOIN tblallowancetypes at ON at.allowancetypeid=ba.allowancetypeid ".
                    " WHERE ba.allowancetypeid=$allowanceID AND userid='".$userID."' AND fromdate<='$toDate'".
                    " ORDER BY fromdate DESC LIMIT 0,1 ";

                $resultGetAllowance = DB_query($sqlGetAllowance,$db);
                $recordGetAllow = DB_fetch_array($resultGetAllowance);

                $allowToDate = $recordGetAllow['todate'];
                $allowFromDate = $recordGetAllow['fromdate'];

                if(Num(differenceDateTime($allowFromDate, $terminateDate)) > 0 || $terminateDate == '0000-00-00'){

                    if(Num(differenceDateTime($allowToDate, "$ofYear-$ofMonth-15")) <= 0 || empty($allowToDate) || $allowToDate == '0000-00-00'){

                        $allowanceAmount = $recordGetAllow['amount'];
                        $tmpLastDay = $lastDay;

                        if(Num(differenceDateTime($fromDate, $allowFromDate)) > 0 && Num(differenceDateTime($toDate, $allowFromDate)) <= 0){

                            if(Num(differenceDateTime($fromDate, $terminateDate)) > 0 && Num(differenceDateTime($toDate, $terminateDate)) <= 0){
                                $tmpLastDay = Num($arrTerminate[2]) - 1;
                            }

                            $countWKDays = countWorkingDay($allowFromDate, $tmpLastDay, $ofMonth, $ofYear, $permanentDate, $userID);

                            if(Num($countWKDays) < $standardWorkingDay){
                                $allowanceAmount = Num($allowanceAmount) / $standardWorkingDay * Num($countWKDays);
                            }

                        }else if(Num(differenceDateTime($fromDate, $terminateDate)) > 0 && Num(differenceDateTime($toDate, $terminateDate)) <= 0){

                            $tmpLastDay = Num($arrTerminate[2]) - 1;
                            $countWKDays = countWorkingDay($fromDate, $tmpLastDay, $ofMonth, $ofYear, $permanentDate, $userID);

                            if(Num($countWKDays) < $standardWorkingDay){
                                $allowanceAmount = Num($allowanceAmount) / $standardWorkingDay * Num($countWKDays);
                            }

                        }

                        if(Num($allowanceID) == 4 && Num($baseUnpaidLeave) > 0){
                            $allowanceAmount = 0;
                        }

                        if(Num($recordGetAllow['is_tax']) == 1){
                            $arrAllowanceTax[$allowanceID] = $allowanceAmount;
                        }else{
                            $arrAllowanceUnTax[$allowanceID] = $allowanceAmount;
                        }

                        if(Num($recordGetAllow['is_ins']) == 1){
                            $arrAllowanceOT[$allowanceID] = $allowanceAmount;
                            $allowanceToCalcIns = Num($allowanceToCalcIns) + Num($allowanceAmount);
                        }

                    }

                }

            }

            $sqlDel = "DELETE FROM tbl_allowance_per_month ".
                "WHERE userid='$userID' AND ofyear=$ofYear AND ofmonth=$ofMonth";
            DB_query($sqlDel, $db);

            foreach($arrAllowanceTax as $key => $value){

                $allowanceAmount = $value;

                if(Num($baseUnpaidLeave) >= 8){

                    $allowanceAmount = Num($value) - (Num($value) / $standardWorkingDay / 8 * Num($baseUnpaidLeave));
                }

                if($baseUnpaidLeave == $standardWorkingDay * 8){
                    $allowanceAmount = 0;
                }

                if(isset($arrAllowanceOT[$key])){
                    $allowanceToCalcOT = Num($allowanceToCalcOT) + Num($allowanceAmount);
                }

                $allowanceTax = Num($allowanceTax) + Num($allowanceAmount);

                if(Num($allowanceAmount) > 0){
                    insertAllowance($userID, $ofYear, $ofMonth, $key, $allowanceAmount, $db);
                }

            }

            foreach($arrAllowanceUnTax as $key => $value){

                $allowanceAmount = $value;

				if(Num($ofMonth) == 10 && Num($ofYear) == 2022 && Num($key) == 2){
					$baseUnpaidLeave = Num($baseUnpaidLeave) + 8;
				}
					
                if(Num($baseUnpaidLeave) >= 8){
                    $allowanceAmount = Num($value) - (Num($value) / $standardWorkingDay / 8 * Num($baseUnpaidLeave));
                }

                if(isset($arrAllowanceOT[$key])){
                    $allowanceToCalcOT = Num($allowanceToCalcOT) + Num($allowanceAmount);
                }

                $allowanceUnTax = Num($allowanceUnTax) + Num($allowanceAmount);

                if(Num($allowanceAmount) > 0){
                    insertAllowance($userID, $ofYear, $ofMonth, $key, $allowanceAmount, $db);
                }

            }

            $sqlSalaryHistory = " SELECT * FROM tblsalaryhistory sh ".
                " LEFT JOIN tblusers us ON us.userid=sh.userid ".
                " WHERE applieddate <='$toDate' AND sh.userid='".$userID."'".
                " ORDER BY applieddate DESC LIMIT 0,2";

            $resultGetSal = DB_query($sqlSalaryHistory,$db);
            $recordGetSal = DB_fetch_array($resultGetSal);

            $numSalary = DB_num_rows($resultGetSal);
            $salApplyDate = $recordGetSal['applieddate'];
            $isApply = isset($recordGetSal['is_calc_ins']) ? $recordGetSal['is_calc_ins'] : 0;
            $is_hIns = isset($recordGetSal['h_insurance_included']) ? $recordGetSal['h_insurance_included'] : 0;
            $is_sIns = isset($recordGetSal['s_insurance_included']) ? $recordGetSal['s_insurance_included'] : 0;
            $salary = isset($recordGetSal['salary']) ? $recordGetSal['salary'] : 0;
            $averageSalary = $salary;

            $diffSalaryChange = 0;

            if(Num(differenceDateTime($salApplyDate, $toDate)) >= 0 && Num(differenceDateTime($fromDate, $salApplyDate)) > 0 && Num($numSalary) > 1){

                $isChangeSalary = 1;
                $recordOldSal = DB_fetch_array($resultGetSal);
                $oldSalary =  isset($recordOldSal['salary']) ? $recordOldSal['salary'] : 0;

                $tmpOld = Num($oldSalary) / $standardWorkingDay * Num($workDaysOld);
                $tmpNew = Num($salary) / $standardWorkingDay * Num($workDays);
                $averageSalary = Num($tmpOld) + Num($tmpNew);
                //$diffSalaryChange = $tmpOld + $tmpNew - $oldSalary;

            }

            $salPerDay = Num($salary) / $standardWorkingDay;
            $salPerHour = Num($salPerDay) / 8;
            $salPerMin = Num($salPerHour) / 60;

            $salToCalcIns = Num($salary) + Num($allowanceToCalcIns);
            $salToCalcOT = (Num($salary) + Num($allowanceToCalcOT)) / $standardWorkingDay / 8 / 60;

            $ot150Amount = Num($ot150Hour) * Num($salToCalcOT) * Num($arrOTRate[1]);
            $ot200Amount = Num($ot200Hour) * Num($salToCalcOT) * Num($arrOTRate[3]);
            $ot300Amount = Num($ot300Hour) * Num($salToCalcOT) * Num($arrOTRate[5]);

            $ot150AmountUntax = Num($ot150Hour) * Num($salToCalcOT) * (Num($arrOTRate[1]) - 1);
            $ot200AmountUntax = Num($ot200Hour) * Num($salToCalcOT) * (Num($arrOTRate[3]) - 1);
            $ot300AmountUntax = Num($ot300Hour) * Num($salToCalcOT) * (Num($arrOTRate[5]) - 1);

            $totalOTUntax = Num($ot150AmountUntax) + Num($ot200AmountUntax) + Num($ot300AmountUntax);
            $totalOTAmount = Num($ot150Amount) + Num($ot200Amount) + Num($ot300Amount);

            //annual
            if(Num($isTerminate) == 1){
                $sqlAnnual = "SELECT * FROM tblannualleaves WHERE userid='$userID' AND ofyear='$ofYear'";
                $resultAnnual = DB_query($sqlAnnual,$db);
                $rowAnnual = DB_fetch_array($resultAnnual);

                if(DB_num_rows($resultAnnual) != 0){

                    if(Num($rowAnnual['ispaid']) == 0 || $rowAnnual['monthpaid'] == $ofMonth){

                        $annualLeaveRemain = $rowAnnual['actualbalance'];

                        $annualLeavePay = Num($salPerDay) * Num($annualLeaveRemain);
                        $annualLeavePay = round(Num($annualLeavePay));

                        $sqlUpdate = "UPDATE tblannualleaves SET ispaid=1,monthpaid='$ofMonth' ".
                            "WHERE userid='".$userID."' AND ofyear='$ofYear'";
                        DB_query($sqlUpdate, $db);

                        $tableName = '';

                        if(Num($annualLeavePay) > 0){
                            $tableName = 'tblinputaddition';
                        }else if(Num($annualLeavePay) < 0){
                            $tableName = 'tblinputdeductions';
                        }

                        $amount = abs(Num($annualLeavePay));

                        if($tableName != ''){
                            $sqlCheck = "SELECT * FROM $tableName WHERE ofmonth=$ofMonth AND ofyear=$ofYear AND userid='$userID' AND note='Trả phép năm'";
                            $resultCheck = DB_query($sqlCheck, $db);

                            if(DB_num_rows($resultCheck) == 0){
                                $sqlUpdate = "INSERT INTO $tableName(userid, ofyear, ofmonth, amount, note) ".
                                    "VALUES ('$userID', $ofYear, $ofMonth, $amount, 'Trả phép năm')";
                            }else{
                                $sqlUpdate = "UPDATE $tableName SET amount=$amount ".
                                    "WHERE ofmonth=$ofMonth AND ofyear=$ofYear AND userid='$userID' AND note='Trả phép năm'";
                            }
                            DB_query($sqlUpdate, $db);
                        }

                    }

                }

            }

            $sqlDeduction = "SELECT * FROM `tblinputdeductions` ".
                "WHERE `ofyear`='$ofYear' AND `ofmonth`='$ofMonth' AND userid='$userID'";
            $resultDeduction = DB_query($sqlDeduction, $db);

            $deductionTax = 0;
            $deductionUnTax = 0;

            while($rowDeduction = DB_fetch_array($resultDeduction)){
                if(Num($rowDeduction['tax']) == 1){
                    $deductionTax = Num($deductionTax) + Num($rowDeduction['amount']);
                }else{
                    $deductionUnTax = Num($deductionUnTax) + Num($rowDeduction['amount']);
                }
            }

            $deduction = Num($deductionTax) + Num($deductionUnTax);


            $sqlAddition = "SELECT * FROM `tblinputaddition`".
                " WHERE `ofyear`='$ofYear' AND `ofmonth`='$ofMonth' AND userid='$userID'";
            $resultAddition = DB_query($sqlAddition, $db);

            $additionTax = 0;
            $additionUnTax = 0;

            while($rowAddition = DB_fetch_array($resultAddition)){
                if(Num($rowAddition['tax']) == 1){
                    $additionTax = Num($additionTax) + Num($rowAddition['amount']);
                }else{
                    $additionUnTax = Num($additionUnTax) + Num($rowAddition['amount']);
                }
            }

            $addition = Num($additionTax) + Num($additionUnTax);

            $otherAllowance = Num($addition) - Num($deduction) + $diffSalaryChange;

            if(!$isCleaner){
                if($isApply){

                    if (Num($is_hIns) != 0){
                        if ($salToCalcIns >= Num($insuranceMax)){
                            $eeHIns = Num($insuranceMax) * Num($healthInsurance);
                            $erHIns = Num($insuranceMax) * Num($healthInsuranceComp);
                        }else{
                            $eeHIns = Num($salToCalcIns) * Num($healthInsurance);
                            $erHIns = Num($salToCalcIns) * Num($healthInsuranceComp);
                        }
                    }

                    if (Num($is_sIns) != 0){
                        if ($salToCalcIns >= Num($insuranceMax)){
                            $eeSIns = Num($insuranceMax) * Num($socialInsurance);
                            $erSIns = Num($insuranceMax) * Num($socialInsuranceComp);
                        }else{
                            $eeSIns = Num($salToCalcIns) * Num($socialInsurance);
                            $erSIns = Num($salToCalcIns) * Num($socialInsuranceComp);
                        }
                    }

                    if (Num($is_sIns) != 0){
                        if ($salToCalcIns >= Num($maxInsuranceJ)){
                            $eeJIns = Num($maxInsuranceJ) * Num($empInsurance);
                            $erJIns = Num($maxInsuranceJ) * Num($empInsurance);
                        }else{
                            $eeJIns = Num($salToCalcIns) * Num($empInsurance);
                            $erJIns = Num($salToCalcIns) * Num($empInsurance);
                        }
                    }

                }else if($isIns && $unpaidLeave < $standardWorkingDay * 8){

                    if ($salToCalcIns >= Num($insuranceMax)){
                        $eeHIns = Num($insuranceMax) * Num($healthInsurance);
                        $erHIns = Num($insuranceMax) * Num($healthInsuranceComp);

                        $eeSIns = Num($insuranceMax) * Num($socialInsurance);
                        $erSIns = Num($insuranceMax) * Num($socialInsuranceComp);
                    }else{
                        $eeHIns = Num($salToCalcIns) * Num($healthInsurance);
                        $erHIns = Num($salToCalcIns) * Num($healthInsuranceComp);

                        $eeSIns = Num($salToCalcIns) * Num($socialInsurance);
                        $erSIns = Num($salToCalcIns) * Num($socialInsuranceComp);
                    }

                    if ($salToCalcIns >= Num($maxInsuranceJ)){
                        $eeJIns = Num($maxInsuranceJ) * Num($empInsurance);
                        $erJIns = Num($maxInsuranceJ) * Num($empInsurance);
                    }else{
                        $eeJIns = Num($salToCalcIns) * Num($empInsurance);
                        $erJIns = Num($salToCalcIns) * Num($empInsurance);
                    }

                }
            }

            $totalIns = Num($eeSIns) + Num($eeHIns) + Num($eeJIns);

            $unionFee = Num($totalIns) > 0 ? $baseUnionFee : 0;

            $unpaidSalary = Num($salPerHour) * Num($totalUnpaid);

            $unpaidSalary30 = Num($salPerHour) * Num($paidLeave70) * 0.15;
            $unpaidSalary50 = Num($salPerHour) * Num($paidLeave50) * 0.5;

            $totalUnpaidSalary = Num($unpaidSalary) + Num($unpaidSalary30);
            $totalUnpaidSalary = round(Num($totalUnpaidSalary));

            $totalIncome = Num($averageSalary) + Num($totalOTAmount) + Num($otherAllowance) + Num($allowanceTax) + Num($allowanceUnTax) + Num($totalMeal);
            $totalIncome = round(Num($totalIncome));

            $PITDeductionAmount = Num($PITDeduction) + Num($numberOfDependent) * Num($PITDeductDependent);

            if($isPIT10){

                $taxableIncome = Num($totalIncome) - Num($allowanceUnTax) - Num($totalIns) - Num($unpaidSalary) - Num($unpaidSalary30) - Num($totalMeal) - Num($totalOTUntax);
                $taxableIncome = Num($taxableIncome) > 0 ? round(Num($taxableIncome)) : 0;

                $taxAmount = Num($taxableIncome) * 10 / 100;

            }else{

                $taxableIncome = Num($totalIncome) - Num($allowanceUnTax) - Num($totalIns) - Num($PITDeductionAmount) - Num($unpaidSalary) - Num($unpaidSalary30) - Num($totalMeal) - Num($totalOTUntax);
                $taxableIncome = Num($taxableIncome) > 0 ? round(Num($taxableIncome)) : 0;
				
				$PIT = $taxableIncome;

                if (Num($PIT) > 0 && Num($PIT) <= 5000000){
                    $taxAmount = Num($PIT) * 0.05;
                }elseif (Num($PIT) > 5000000 && Num($PIT) <= 10000000){
                    $taxAmount = (Num($PIT) - 5000000)*0.1 + 250000;
                }elseif (Num($PIT) > 10000000 && Num($PIT) <= 18000000){
                    $taxAmount = (Num($PIT) - 10000000)*0.15 + 750000;
                }elseif (Num($PIT) > 18000000 && Num($PIT) <= 32000000){
                    $taxAmount = (Num($PIT) - 18000000)*0.2 + 1950000;
                }elseif (Num($PIT) > 32000000 && Num($PIT) <= 52000000){
                    $taxAmount = (Num($PIT) - 32000000)*0.25 + 4750000;
                }elseif (Num($PIT) > 52000000 && Num($PIT) <= 80000000){
                    $taxAmount = (Num($PIT) - 52000000)*0.3 + 9750000;
                }elseif (Num($PIT) > 80000000){
                    $taxAmount = (Num($PIT) - 80000000)*0.35 + 18150000;
                }else{
                    $taxAmount = 0;
                }

            }

            if($positionId == $CLEANER_POS_ID){
                $taxableIncome = 0;
                $taxAmount = 0;
            }

            $taxAmount = round(Num($taxAmount));

            $paymentAfterPIT = Num($totalIncome) - Num($taxAmount) - Num($totalIns) - Num($totalUnpaidSalary);
            $netPayment = Num($totalIncome) - Num($taxAmount) - Num($totalIns) - Num($unionFee) - Num($totalUnpaidSalary) - Num($advance);
            $netPayment = round(Num($netPayment));

            if(Num($workDays) > 0){

                $sqlCheckExist = "SELECT COUNT(*) AS total FROM tbldetailusersalarybymonthhistories WHERE userid='$userID' AND ofyear=$ofYear AND ofmonth=$ofMonth";
                $resultCheckExist = DB_query($sqlCheckExist,$db);
                $rowCheckExist = DB_fetch_array($resultCheckExist);

                $userName = addslashes($userName);

                if(Num($rowCheckExist['total']) == 0){

                    $sql = " INSERT INTO `tbldetailusersalarybymonthhistories` (".
                        " `ofyear` , `ofmonth` , `userid` , `username`, `office_id`, `department_id`, `position_id`, `acc_code`, ".
                        " `salary`, `diff_salary_change`, `salary_calc_ins`, `salary_per_day`, `salary_per_hour`, `salary_per_min`, `base_workday`, `workdays` , ".
                        " `ot150hour` , `ot200hour` , `ot300hour` ,".
                        " `ot150amount`, `ot200amount` , `ot300amount`, `total_ot_amount`,".
                        " `allowancetax` ,`allowanceuntax` ,`other_allowance`, ".
                        " `totalincome` , `socialinspersonal` , `healthinspersonal` , `joblessinspersonal` ,".
                        " `inlatehour` , `outearlyhour` , `leavehour`, `unpaid_salary_hour`, `unpaid_salary_amount`, `unpaid_salary_hour30`, `unpaid_salary_amount30`, `unpaid_salary_hour50`, `unpaid_salary_amount50` ,".
                        " `unionfee`, `meal_ot_allowance` , `taxableincome` , `tax`, `payment_after_pit`, `advance`, `netpayment` , `socialinscompany` , `healthinscompany` ,".
                        " `joblessinscompany` , `numberofdependent`, `is_pit10`, `is_terminate`)".
                        " VALUES ( '$ofYear', '$ofMonth', '$userID', '$userName', '$officeId', '$departmentId', '$positionId', '$accCode', ".
                        " '$averageSalary', '$diffSalaryChange', '$salToCalcIns', '$salPerDay', '$salPerHour', '$salPerMin', '$standardWorkingDay', '$workDays', ".
                        " '$ot150Hour', '$ot200Hour', '$ot300Hour',".
                        " '$ot150Amount','$ot200Amount', '$ot300Amount', '$totalOTAmount',".
                        " '$allowanceTax', '$allowanceUnTax', '$otherAllowance',".
                        " '$totalIncome', '$eeSIns', '$eeHIns',".
                        " '$eeJIns', '$late', '$early','$unpaidLeave', '$totalUnpaid', '$unpaidSalary', '$paidLeave70', '$unpaidSalary30', '$paidLeave50', '$unpaidSalary50',".
                        " '$unionFee', '$totalMeal', '$taxableIncome','$taxAmount', '$paymentAfterPIT', '$advance', '$netPayment', '$erSIns', '$erHIns',".
                        " '$erJIns', '$numberOfDependent', '$isPIT10', '$isTerminate')";

                }else{

                    $sql = " UPDATE `tbldetailusersalarybymonthhistories` SET".
                        " `username` = '$userName', office_id='$officeId', department_id='$departmentId', position_id='$positionId', acc_code='$accCode', ".
                        " `salary` = '$averageSalary', diff_salary_change='$diffSalaryChange', salary_calc_ins='$salToCalcIns', salary_per_day='$salPerDay', salary_per_hour='$salPerHour', salary_per_min='$salPerMin', `base_workday`='$standardWorkingDay', `workdays` = '$workDays', ".
                        " `ot150hour` = '$ot150Hour', `ot200hour` = '$ot200Hour', `ot300hour` = '$ot300Hour',".
                        " `ot150amount` = '$ot150Amount', `ot200amount` = '$ot200Amount', `ot300amount` = '$ot300Amount', total_ot_amount='$totalOTAmount', ".
                        " `allowancetax` = '$allowanceTax', `allowanceuntax`='$allowanceUnTax', `other_allowance`='$otherAllowance', ".
                        " `totalincome` = '$totalIncome', `socialinspersonal` = '$eeSIns', `healthinspersonal` = '$eeHIns',".
                        " `joblessinspersonal` = '$eeJIns', `inlatehour` = '$late', `outearlyhour` = '$early',`leavehour` = '$unpaidLeave', `unpaid_salary_hour` = '$totalUnpaid', `unpaid_salary_amount` = '$unpaidSalary', `unpaid_salary_hour30` = '$paidLeave70', `unpaid_salary_amount30` = '$unpaidSalary30', `unpaid_salary_hour50` = '$paidLeave50', `unpaid_salary_amount50` = '$unpaidSalary50',".
                        " `unionfee` = '$unionFee', `meal_ot_allowance` = '$totalMeal', `taxableincome` = '$taxableIncome', `tax` = '$taxAmount', `payment_after_pit`='$paymentAfterPIT' , `advance`='$advance' ,".
                        " `netpayment` = '$netPayment', `socialinscompany` = '$erSIns', `healthinscompany` = '$erHIns', `joblessinscompany` = '$erJIns', `numberofdependent` = '$numberOfDependent', `is_pit10` = '$isPIT10', `is_terminate` = '$isTerminate' ".
                        " WHERE userid='$userID' AND ofyear=$ofYear AND ofmonth=$ofMonth";

                }

            }else{
                $sql = "DELETE FROM tbldetailusersalarybymonthhistories WHERE userid='$userID' AND ofmonth=$ofMonth AND ofyear=$ofYear";
            }

            DB_query($sql,$db);


        }

        echo "{success:true}";
        exit();

    }


}

function insertAllowance($userId, $ofYear, $ofMonth, $allowanceId, $allowanceAmount, $db){

    $sqlCheck = "SELECT * FROM tbl_allowance_per_month ".
        "WHERE userid='$userId' AND ofyear=$ofYear AND ofmonth=$ofMonth AND allowance_id=$allowanceId";
    $resultCheck = DB_query($sqlCheck, $db);

    if(DB_num_rows($resultCheck) == 0){
        $sql = "INSERT INTO tbl_allowance_per_month (userid, ofyear, ofmonth, allowance_id, allowance_amount) ".
            "VALUES ('$userId', '$ofYear', '$ofMonth', '$allowanceId', '$allowanceAmount')";
    }else{
        $sql = "UPDATE tbl_allowance_per_month SET allowance_amount=$allowanceAmount ".
            "WHERE userid='$userId' AND ofyear=$ofYear AND ofmonth=$ofMonth AND allowance_id=$allowanceId";
    }

    DB_query($sql, $db);

}

function countWorkingDay($fromDay, $lastDay, $month, $year, $permanentDate, $userId){
    global $arrHoliday;
    global $ARR_TERMINATE_STATUS_ID;
    global $ARR_LONG_LEAVE_STATUS_ID;
    global $db;

    $month = str_pad($month, 2, 0, STR_PAD_LEFT);

    $tmp = explode("-", $fromDay);
    $day = $tmp[2];

    $count = 0;

    for($i = $day; $i <= $lastDay; $i++){

        $i = str_pad($i, 2, 0, STR_PAD_LEFT);
        $tmpDate = "$year-$month-$i";
        $statusId = getCurrentStatus($userId, $tmpDate);

        if(!in_array($statusId, $ARR_TERMINATE_STATUS_ID) && !in_array($statusId, $ARR_LONG_LEAVE_STATUS_ID)){

            if(dayOfWeek($i, $month, $year) != 'Sun'){

                $count++;

                /*if(differenceDateTime($tmpDate, $permanentDate) > 0){

                    if(!in_array($tmpDate, $arrHoliday)){
                        $count++;
                    }else{
                        $sql = "SELECT * FROM tbluserworkhours WHERE userid='$userId' AND dateworked='$tmpDate'";
                        $result = DB_query($sql, $db);

                        if(DB_num_rows($result) > 0){
                            $row = DB_fetch_array($result);

                            if($row['fromdatetime'] != '0000-00-00 00:00:00' && $row['fromdatetime'] != '' && $row['todatetime'] != '0000-00-00 00:00:00' && $row['todatetime'] != ''){

                                $count++;
                            }
                        }
                    }

                }else{

                    $count++;

                }*/

            }

        }

    }

    return $count;

}

?>